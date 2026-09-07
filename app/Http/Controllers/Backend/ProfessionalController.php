<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ProfessionalProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProfessionalSignupAdminMail;
use App\Mail\ProfessionalSignupUserMail;
use App\Mail\ProfessionalReapplicationMail;
use Illuminate\Validation\Rule;
use Throwable;

class ProfessionalController extends Controller
{
    //


    public function index()
{
    return $this->listByStatus(null);
}

public function listByStatus($status)
{
    $query = ProfessionalProfile::with('user');

    if ($status !== null) {
        $query->whereHas('user', fn($q) =>
            $q->where('verified_status', $status)
        );
    }

    $professionals = $query->latest()->paginate(10);

    return view('admin.license-management.index', compact('professionals', 'status'));
}

    public function show($id)
    {
        $professional = ProfessionalProfile::with(['user', 'user.latestProfessionalRejection'])->findOrFail($id);

        return view('admin.license-management.show', compact('professional'));
    }

    public function professionalRegistration(Request $request)
    {
        return $this->storeProfessionalApplication($request);
    }

    public function professionalReapply(Request $request)
    {
        $user = $request->user();

        abort_unless($user && $user->isProfessional() && $user->verified_status === 2, 403);
        abort_unless($user->professionalProfile, 403);

        return $this->storeProfessionalApplication($request, $user);
    }

    private function storeProfessionalApplication(Request $request, ?User $existingUser = null)
    {
        $types = array_keys(config('professional.types'));
        $licenseTypes = [
            'Esthetician/Medical Esthetician',
            'Cosmetologist',
            'Medical Professional',
            'Salon / Spa Owner',
            'Instructor / Educator',
        ];
        $expirationTypes = [
            'Esthetician/Medical Esthetician',
            'Cosmetologist',
            'Medical Professional',
            'Salon / Spa Owner',
        ];
        $medicalAndSalonTypes = ['Medical Professional', 'Salon / Spa Owner'];
        $studentType = 'Student';
        $professionalType = $request->input('professional_type');

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'business_name' => [
                Rule::requiredIf($professionalType === 'Salon / Spa Owner'),
                'nullable',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($existingUser?->id),
            ],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'state' => ['required', Rule::in(config('professional.states'))],
            'professional_type' => ['required', Rule::in($types)],
            'license_type' => [
                Rule::requiredIf(in_array($professionalType, $medicalAndSalonTypes, true)),
                'nullable',
                Rule::in(['RN', 'NP', 'PA', 'MD', 'DO', 'Other']),
            ],
            'license_number' => [
                Rule::requiredIf(in_array($professionalType, $licenseTypes, true)),
                'nullable',
                'string',
                'max:100',
            ],
            'license_state' => [
                Rule::requiredIf(in_array($professionalType, $licenseTypes, true)),
                'nullable',
                Rule::in(config('professional.states')),
            ],
            'license_expiration' => [
                Rule::requiredIf(in_array($professionalType, $expirationTypes, true)),
                'nullable',
                'date',
                'after:today',
            ],
            'license_upload' => [
                Rule::requiredIf(function () use ($professionalType, $existingUser, $request, $licenseTypes) {
                    return in_array($professionalType, $licenseTypes, true)
                        && !$request->hasFile('license_upload')
                        && !$existingUser?->professionalProfile?->license_upload;
                }),
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf,webp',
                'max:2048',
            ],
            'staff_professional_name' => [
                Rule::requiredIf($professionalType === 'Salon / Spa Owner'),
                'nullable',
                'string',
                'max:255',
            ],
            'school_name' => [
                Rule::requiredIf($professionalType === $studentType),
                'nullable',
                'string',
                'max:255',
            ],
            'school_address' => [
                Rule::requiredIf($professionalType === $studentType),
                'nullable',
                'string',
                'max:500',
            ],
            'program_enrolled' => [
                Rule::requiredIf($professionalType === $studentType),
                'nullable',
                Rule::in(['Esthetician', 'Cosmetology']),
            ],
            'expected_graduation' => [
                Rule::requiredIf($professionalType === $studentType),
                'nullable',
                'date',
            ],
            'student_id_upload' => [
                Rule::requiredIf(function () use ($professionalType, $existingUser, $request, $studentType) {
                    return $professionalType === $studentType
                        && !$request->hasFile('student_id_upload')
                        && !$existingUser?->professionalProfile?->student_id_upload;
                }),
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf,webp',
                'max:2048',
            ],
            'other_profession' => [
                Rule::requiredIf($professionalType === 'Other'),
                'nullable',
                'string',
                'max:255',
            ],
            'password' => [
                Rule::requiredIf($existingUser === null),
                'nullable',
                'confirmed',
                'min:8',
            ],
        ]);

        $licensePath = $request->hasFile('license_upload')
            ? $request->file('license_upload')->store('licenses', 'public')
            : null;
        $studentIdPath = $request->hasFile('student_id_upload')
            ? $request->file('student_id_upload')->store('student_ids', 'public')
            : null;

        $user = DB::transaction(function () use ($validated, $licensePath, $studentIdPath, $existingUser) {
            $user = $existingUser ?? User::create([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => User::ROLE_PROFESSIONAL,
                'verified_status' => 0,
            ]);

            if ($existingUser) {
                $user->update([
                    'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                    'email' => $validated['email'],
                    'verified_status' => 0,
                ]);
            }

            $profileData = [
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'state' => $validated['state'],
                'professional_type' => $validated['professional_type'],
                'license_type' => $validated['license_type'] ?? null,
                'license_number' => $validated['license_number'] ?? null,
                'license_state' => $validated['license_state'] ?? null,
                'license_expiration' => $validated['license_expiration'] ?? null,
                'license_upload' => $licensePath ?: $existingUser?->professionalProfile?->license_upload,
                'business_name' => $validated['business_name'] ?? null,
                'staff_professional_name' => $validated['staff_professional_name'] ?? null,
                'school_name' => $validated['school_name'] ?? null,
                'school_address' => $validated['school_address'] ?? null,
                'program_enrolled' => $validated['program_enrolled'] ?? null,
                'expected_graduation' => $validated['expected_graduation'] ?? null,
                'student_id_upload' => $studentIdPath ?: $existingUser?->professionalProfile?->student_id_upload,
                'other_profession' => $validated['other_profession'] ?? null,
            ];

            $user->professionalProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $profileData
            );

            if ($existingUser) {
                $user->professionalRejections()
                    ->where('is_resolved', false)
                    ->update(['is_resolved' => true]);
            }

            return $user;
        });

        try {
            if ($existingUser) {
                Mail::to($user->email)->queue(new ProfessionalReapplicationMail($user));
                Mail::to(config('mail.admin_email', config('mail.from.address')))
                    ->queue(new ProfessionalSignupAdminMail($user));
            } else {
                Mail::to($user->email)->queue(new ProfessionalSignupUserMail($user));
                Mail::to(config('mail.admin_email', config('mail.from.address')))
                    ->queue(new ProfessionalSignupAdminMail($user));
            }
        } catch (Throwable $exception) {
            Log::error('Professional registration email could not be queued.', [
                'user_id' => $user->id,
                'exception' => $exception,
            ]);
        }

        return redirect()->route($existingUser
            ? 'professionalReapplication.success'
            : 'professionalRegistration.success');
    }
}
