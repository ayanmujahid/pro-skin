@extends('layouts.main')
@php
    $reapply = $reapply ?? false;
    $profile = $user->professionalProfile ?? null;
    $rejection = $rejection ?? null;
@endphp
@section('content')
    <section class="collection-banner text-center">
        <h2>PROFESSIONAL REGISTRATION</h2>
        <p>Home / Professionals / Create Account</p>
    </section>

    <section>
        <div class="account account-page professional-register py-5">
            <div class="account-heading">
                <h1>{{ $reapply ? 'Update Your Professional Application' : 'Create Professional Account' }}</h1>
                <p>{{ $reapply ? 'Your previous application was not approved. Review the feedback below, make the necessary corrections, and submit your application again.' : 'Submit your information for professional account review.' }}</p>
                @if ($reapply)
                    <div class="application-notice application-notice-rejected">
                        <strong>Previous Rejection Reason</strong>
                        <p>{{ $rejection?->reason }}</p>
                    </div>
                @endif
            </div>
            <form method="POST" action="{{ $reapply ? route('professional.reapply.submit') : route('professionalRegistration') }}" enctype="multipart/form-data">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Please correct the highlighted fields:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="form-grid">
                    <div class="form-group"><label for="first_name">First Name *</label><input id="first_name" type="text" name="first_name" value="{{ old('first_name', $profile?->first_name) }}" required>@error('first_name') <span class="text-danger">{{ $message }}</span> @enderror</div>
                    <div class="form-group"><label for="last_name">Last Name *</label><input id="last_name" type="text" name="last_name" value="{{ old('last_name', $profile?->last_name) }}" required>@error('last_name') <span class="text-danger">{{ $message }}</span> @enderror</div>
                    <div class="form-group"><label for="business_name">Business Name</label><input id="business_name" type="text" name="business_name" value="{{ old('business_name', $profile?->business_name) }}">@error('business_name') <span class="text-danger">{{ $message }}</span> @enderror</div>
                    <div class="form-group"><label for="email">Email Address *</label><input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required @readonly($reapply)>@error('email') <span class="text-danger">{{ $message }}</span> @enderror</div>
                    <div class="form-group"><label for="phone">Phone Number *</label><input id="phone" type="tel" name="phone" value="{{ old('phone', $profile?->phone) }}" required>@error('phone') <span class="text-danger">{{ $message }}</span> @enderror</div>
                    <div class="form-group full-width"><label for="address">Address *</label><textarea id="address" name="address" required>{{ old('address', $profile?->address) }}</textarea>@error('address') <span class="text-danger">{{ $message }}</span> @enderror</div>
                    <div class="form-group"><label for="state">State *</label><select id="state" name="state" required><option value="">Select State</option>@foreach ($states as $state)<option value="{{ $state }}" @selected(old('state', $profile?->state) === $state)>{{ $state }}</option>@endforeach</select>@error('state') <span class="text-danger">{{ $message }}</span> @enderror</div>
                    <div class="form-group"><label for="professional_type">Professional Type *</label><select id="professional_type" name="professional_type" required><option value="">Select Professional Type</option>@foreach ($types as $type => $data)<option value="{{ $type }}" @selected(old('professional_type', $profile?->professional_type) === $type)>{{ $type }}</option>@endforeach</select>@error('professional_type') <span class="text-danger">{{ $message }}</span> @enderror</div>
                </div>

                <div id="conditional-fields">
                    <div class="conditional-section" data-types="Esthetician/Medical Esthetician,Cosmetologist">
                        <h2>License Information</h2>
                        <div class="form-grid">
                            <div class="form-group"><label for="license_number">License Number *</label><input id="license_number" type="text" name="license_number" value="{{ old('license_number', $profile?->license_number) }}">@error('license_number') <span class="text-danger">{{ $message }}</span> @enderror</div>
                            <div class="form-group"><label for="license_state">License State *</label><select id="license_state" name="license_state"><option value="">Select State</option>@foreach ($states as $state)<option value="{{ $state }}" @selected(old('license_state', $profile?->license_state) === $state)>{{ $state }}</option>@endforeach</select>@error('license_state') <span class="text-danger">{{ $message }}</span> @enderror</div>
                            <div class="form-group"><label for="license_expiration">License Expiration Date *</label><input id="license_expiration" type="date" name="license_expiration" value="{{ old('license_expiration', $profile?->license_expiration) }}">@error('license_expiration') <span class="text-danger">{{ $message }}</span> @enderror</div>
                            <div class="form-group"><label for="license_upload">License Upload *</label><input id="license_upload" type="file" name="license_upload" data-has-existing="{{ $profile?->license_upload ? 'true' : 'false' }}" accept=".jpg,.jpeg,.png,.pdf,.webp">@error('license_upload') <span class="text-danger">{{ $message }}</span> @enderror</div>
                        </div>
                    </div>

                    <div class="conditional-section" data-types="Instructor / Educator">
                        <h2>Instructor / Educator Information</h2>
                        <div class="form-grid">
                            <div class="form-group"><label for="instructor_license_number">License Number *</label><input id="instructor_license_number" type="text" name="license_number" value="{{ old('license_number', $profile?->license_number) }}"></div>
                            <div class="form-group"><label for="instructor_license_state">License State *</label><select id="instructor_license_state" name="license_state"><option value="">Select State</option>@foreach ($states as $state)<option value="{{ $state }}" @selected(old('license_state', $profile?->license_state) === $state)>{{ $state }}</option>@endforeach</select></div>
                            <div class="form-group"><label for="instructor_license_upload">License Upload *</label><input id="instructor_license_upload" type="file" name="license_upload" data-has-existing="{{ $profile?->license_upload ? 'true' : 'false' }}" accept=".jpg,.jpeg,.png,.pdf,.webp"></div>
                        </div>
                    </div>

                    <div class="conditional-section" data-types="Medical Professional">
                        <h2>Medical License Information</h2>
                        <div class="form-grid">
                            <div class="form-group"><label for="medical_license_type">License Type *</label><select id="medical_license_type" name="license_type"><option value="">Select License Type</option>@foreach (['RN', 'NP', 'PA', 'MD', 'DO', 'Other'] as $licenseType)<option value="{{ $licenseType }}" @selected(old('license_type', $profile?->license_type) === $licenseType)>{{ $licenseType }}</option>@endforeach</select>@error('license_type') <span class="text-danger">{{ $message }}</span> @enderror</div>
                            <div class="form-group"><label for="medical_license_number">License Number *</label><input id="medical_license_number" type="text" name="license_number" value="{{ old('license_number', $profile?->license_number) }}">@error('license_number') <span class="text-danger">{{ $message }}</span> @enderror</div>
                            <div class="form-group"><label for="medical_license_state">License State *</label><select id="medical_license_state" name="license_state"><option value="">Select State</option>@foreach ($states as $state)<option value="{{ $state }}" @selected(old('license_state') === $state)>{{ $state }}</option>@endforeach</select></div>
                            <div class="form-group"><label for="medical_license_expiration">License Expiration Date *</label><input id="medical_license_expiration" type="date" name="license_expiration" value="{{ old('license_expiration', $profile?->license_expiration) }}"></div>
                        </div>
                    </div>

                    <div class="conditional-section" data-types="Salon / Spa Owner">
                        <h2>Salon / Spa Information</h2>
                        <div class="form-grid">
                            <div class="form-group"><label for="staff_professional_name">Name of Professional on Staff *</label><input id="staff_professional_name" type="text" name="staff_professional_name" value="{{ old('staff_professional_name', $profile?->staff_professional_name) }}">@error('staff_professional_name') <span class="text-danger">{{ $message }}</span> @enderror</div>
                            <div class="form-group"><label for="salon_license_type">Type of License *</label><select id="salon_license_type" name="license_type"><option value="">Select License Type</option>@foreach (['RN', 'NP', 'PA', 'MD', 'DO', 'Other'] as $licenseType)<option value="{{ $licenseType }}" @selected(old('license_type', $profile?->license_type) === $licenseType)>{{ $licenseType }}</option>@endforeach</select></div>
                            <div class="form-group"><label for="salon_license_number">License Number *</label><input id="salon_license_number" type="text" name="license_number" value="{{ old('license_number', $profile?->license_number) }}"></div>
                            <div class="form-group"><label for="salon_license_state">License State *</label><select id="salon_license_state" name="license_state"><option value="">Select State</option>@foreach ($states as $state)<option value="{{ $state }}" @selected(old('license_state', $profile?->license_state) === $state)>{{ $state }}</option>@endforeach</select></div>
                            <div class="form-group"><label for="salon_license_expiration">License Expiration Date *</label><input id="salon_license_expiration" type="date" name="license_expiration" value="{{ old('license_expiration', $profile?->license_expiration) }}"></div>
                            <div class="form-group"><label for="salon_license_upload">License Upload *</label><input id="salon_license_upload" type="file" name="license_upload" data-has-existing="{{ $profile?->license_upload ? 'true' : 'false' }}" accept=".jpg,.jpeg,.png,.pdf,.webp"></div>
                        </div>
                    </div>

                    <div class="conditional-section" data-types="Student">
                        <h2>Student Information</h2>
                        <div class="form-grid">
                            <div class="form-group"><label for="school_name">School Name *</label><input id="school_name" type="text" name="school_name" value="{{ old('school_name', $profile?->school_name) }}">@error('school_name') <span class="text-danger">{{ $message }}</span> @enderror</div>
                            <div class="form-group"><label for="school_address">School Address *</label><textarea id="school_address" name="school_address">{{ old('school_address', $profile?->school_address) }}</textarea>@error('school_address') <span class="text-danger">{{ $message }}</span> @enderror</div>
                            <div class="form-group"><label for="program_enrolled">Program Enrolled *</label><select id="program_enrolled" name="program_enrolled"><option value="">Select Program</option><option value="Esthetician" @selected(old('program_enrolled', $profile?->program_enrolled) === 'Esthetician')>Esthetician</option><option value="Cosmetology" @selected(old('program_enrolled', $profile?->program_enrolled) === 'Cosmetology')>Cosmetology</option></select>@error('program_enrolled') <span class="text-danger">{{ $message }}</span> @enderror</div>
                            <div class="form-group"><label for="expected_graduation">Expected Graduation Date *</label><input id="expected_graduation" type="date" name="expected_graduation" value="{{ old('expected_graduation', $profile?->expected_graduation) }}">@error('expected_graduation') <span class="text-danger">{{ $message }}</span> @enderror</div>
                            <div class="form-group"><label for="student_id_upload">Proof of Enrollment Upload *</label><input id="student_id_upload" type="file" name="student_id_upload" data-has-existing="{{ $profile?->student_id_upload ? 'true' : 'false' }}" accept=".jpg,.jpeg,.png,.pdf,.webp">@error('student_id_upload') <span class="text-danger">{{ $message }}</span> @enderror</div>
                        </div>
                    </div>

                    <div class="conditional-section" data-types="Other">
                        <div class="form-group"><label for="other_profession">Describe Your Profession *</label><textarea id="other_profession" name="other_profession">{{ old('other_profession', $profile?->other_profession) }}</textarea>@error('other_profession') <span class="text-danger">{{ $message }}</span> @enderror</div>
                    </div>
                </div>

                @if (!$reapply)
                <div class="form-grid credentials">
                    <div class="form-group"><label for="password">Password *</label><input id="password" type="password" name="password" required>@error('password') <span class="text-danger">{{ $message }}</span> @enderror</div>
                    <div class="form-group"><label for="password_confirmation">Confirm Password *</label><input id="password_confirmation" type="password" name="password_confirmation" required></div>
                </div>
                @endif
                <button type="submit">{{ $reapply ? 'Submit Application Again' : 'Create Professional Account' }}</button>
                <div class="account-links"><a href="{{ route('professionalLogin') }}">Already Have An Account?</a><a href="{{ route('professionalSignup') }}">Back to Professionals</a></div>
            </form>
        </div>
    </section>
@endsection
@section('css')
    <style>
        .application-notice { margin: 1.5rem 0; padding: 1.25rem; background: #f2ddc3; text-align: left; }
        .application-notice p { margin: .5rem 0 0; }
        .professional-register .alert { width: min(100%, 1000px); text-align: left; }
        .professional-register .alert ul { margin: .5rem 0 0; }
        .account-page {
            flex-direction: column;
            gap: 2rem;
            padding: 4rem 1.5rem;
        }

        .account-page .account-heading,
        .account-page form {
            width: min(100%, 1000px);
        }

        .account-page form {
            box-sizing: border-box;
        }

        .professional-register label { display: block; margin-bottom: .35rem; }
        .professional-register textarea { min-height: 110px; width: 100%; }
        .professional-register .full-width { grid-column: 1 / -1; }
        .conditional-section { display: none; margin-top: 1.5rem; }
        .conditional-section h2 { font-size: 1.25rem; }
        .credentials { margin-top: 1.5rem; }

        @media (max-width: 700px) {
            .account-page {
                padding: 2.5rem 1rem;
            }

            .account-page form {
                padding: 1.5rem;
            }

            .professional-register .form-grid {
                grid-template-columns: 1fr;
            }

            .professional-register .full-width {
                grid-column: auto;
            }

            .professional-register .account-links {
                gap: 1rem;
                flex-wrap: wrap;
            }
        }
    </style>
@endsection
@section('js')
    <script>
        (() => {
            const typeSelect = document.getElementById('professional_type');
            const sections = document.querySelectorAll('.conditional-section');
            const requiredFieldsByType = {
                'Esthetician/Medical Esthetician': ['license_number', 'license_state', 'license_expiration', 'license_upload'],
                'Cosmetologist': ['license_number', 'license_state', 'license_expiration', 'license_upload'],
                'Instructor / Educator': ['instructor_license_number', 'instructor_license_state', 'instructor_license_upload'],
                'Medical Professional': ['medical_license_type', 'medical_license_number', 'medical_license_state', 'medical_license_expiration'],
                'Salon / Spa Owner': ['staff_professional_name', 'salon_license_type', 'salon_license_number', 'salon_license_state', 'salon_license_expiration', 'salon_license_upload'],
                'Student': ['school_name', 'school_address', 'program_enrolled', 'expected_graduation', 'student_id_upload'],
                'Other': ['other_profession']
            };

            const updateFields = () => {
                const selectedType = typeSelect.value;
                sections.forEach((section) => {
                    const visible = section.dataset.types.split(',').includes(selectedType);
                    section.style.display = visible ? 'block' : 'none';
                    section.querySelectorAll('input, select, textarea').forEach((field) => {
                        field.disabled = !visible;
                        field.required = visible
                            && requiredFieldsByType[selectedType]?.includes(field.id)
                            && !(field.type === 'file' && field.dataset.hasExisting === 'true');
                    });
                });
                const businessName = document.getElementById('business_name');
                businessName.disabled = false;
                businessName.required = selectedType === 'Salon / Spa Owner';
            };

            typeSelect.addEventListener('change', updateFields);
            updateFields();
        })();
    </script>
@endsection
