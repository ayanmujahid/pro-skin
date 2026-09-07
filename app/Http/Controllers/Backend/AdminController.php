<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Mail\ProfessionalApprovedMail;
use App\Mail\ProfessionalPendingMail;
use App\Mail\ProfessionalRejectedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\ProfessionalRejection;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        $admins = Admin::latest()->paginate(10);
        return view('admin.admin-management.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.admin-management.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins',
            'password' => [
                'required',
                'min:8',
                'regex:/[a-z]/',      // lowercase
                'regex:/[A-Z]/',      // uppercase
                'regex:/[0-9]/',      // number
                'regex:/[@$!%*#?&]/', // special character
            ]
        ], [
            'password.regex' => 'Password must contain uppercase, lowercase, number and special character.'
        ]);

        Admin::create($request->all());

        return redirect()->route('admin.admins.index')
            ->with('success', 'Admin created successfully');
    }

    public function show($id)
    {
        $admin = Admin::findOrFail($id);
        return view('admin.admin-management.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        // Toggle verification status
        $admin->is_verified = $admin->is_verified == 1 ? 0 : 1;

        $admin->save();

        return redirect()
            ->route('admin.admins.index')
            ->with('success', $admin->is_verified ? 'Admin verified successfully!' : 'Admin disabled successfully!');
    }


    // 🟢 Admin Register
    public function registerSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins',
            'password' => [
                'required',
                'min:8',
                'regex:/[a-z]/',      // lowercase
                'regex:/[A-Z]/',      // uppercase
                'regex:/[0-9]/',      // number
                'regex:/[@$!%*#?&]/', // special character
            ]
        ], [
            'password.regex' => 'Password must contain uppercase, lowercase, number and special character.'
        ]);

        Admin::create($request->all());

        return redirect()->route('dashboard.login')
            ->with('notify_success', 'Admin registered successfully');
    }

    // 🟢 Admin Login Form Logic
    public function loginSubmit(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        // First check if admin exists
        $admin = \App\Models\Admin::where('email', $request->email)->first();

        if (!$admin) {
            return back()->with('notify_error', 'Invalid login credentials.');
        }

        // Check if admin is verified
        if ($admin->is_verified != 1) {
            return back()->with('notify_error', 'You are not approved yet by the admin.');
        }

        // Attempt login
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()
                ->route('admin.dashboard.index')
                ->with('notify_success', 'Login successful.');
        }

        return back()->with('notify_error', 'Invalid login credentials.');
    }

    // 🟢 Admin Logout
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dashboard.login')->with('notify_success', 'Logout successfull');
    }


    public function updateProfessionalStatus(Request $request, $id)
    {
        $user = User::where('role_id', User::ROLE_PROFESSIONAL)->findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'reason' => [
                Rule::requiredIf(fn () => $request->input('status') === 'rejected'),
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $statusMap = ['pending' => 0, 'approved' => 1, 'rejected' => 2];
        $newStatus = $statusMap[$validated['status']];
        $currentStatus = (int) $user->verified_status;
        $newReason = trim($validated['reason'] ?? '');
        $currentReason = trim((string) $user->latestProfessionalRejection?->reason);
        $reasonChanged = $newStatus === 2 && $newReason !== $currentReason;

        if ($currentStatus === $newStatus && !$reasonChanged) {
            return back()->with('notify_success', 'Application is already ' . ucfirst($validated['status']) . '.');
        }

        DB::transaction(function () use ($user, $newStatus, $newReason, $currentStatus) {
            if ($currentStatus !== $newStatus) {
                $user->update(['verified_status' => $newStatus]);
            }

            if ($newStatus === 2) {
                ProfessionalRejection::where('user_id', $user->id)
                    ->where('is_resolved', false)
                    ->update(['is_resolved' => true]);

                ProfessionalRejection::create([
                    'user_id' => $user->id,
                    'reason' => $newReason,
                    'is_resolved' => false,
                ]);
            } else {
                ProfessionalRejection::where('user_id', $user->id)
                    ->where('is_resolved', false)
                    ->update(['is_resolved' => true]);
            }
        });

        if ($newStatus === 1) {
            Mail::to($user->email)->queue(new ProfessionalApprovedMail($user));
        } elseif ($newStatus === 2) {
            Mail::to($user->email)->queue(new ProfessionalRejectedMail($user, $newReason));
        } elseif ($newStatus === 0) {
            Mail::to($user->email)->queue(new ProfessionalPendingMail($user));
        }

        $message = $currentStatus === $newStatus
            ? 'Professional application rejection reason updated successfully.'
            : 'Professional application status updated to ' . ucfirst($validated['status']) . '.';

        return back()->with('notify_success', $message);
    }
}
