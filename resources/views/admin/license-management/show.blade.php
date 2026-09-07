@extends('admin.layouts.main')
@section('content')
    @include('admin.layouts.sidebar')

    <div class="dashboard-main-body">

    <!-- Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Professional Review</h6>
    </div>

    <div class="card h-100 p-0 radius-12 overflow-hidden">
        <div class="card-body p-40">

            <div class="row">

                <!-- STATUS -->
                <div class="col-12 mb-3 text-center">
                    @if($professional->user->verified_status == 0)
                        <span class="badge bg-warning">Pending</span>
                    @elseif($professional->user->verified_status == 1)
                        <span class="badge bg-success">Approved</span>
                    @elseif($professional->user->verified_status == 2)
                        <span class="badge bg-danger">Rejected</span>
                    @endif
                </div>

                <!-- NAME -->
                <div class="col-sm-6">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" 
                        value="{{ $professional->first_name }} {{ $professional->last_name }}" readonly>
                </div>

                <!-- EMAIL -->
                <div class="col-sm-6">
                    <label class="form-label">Email</label>
                    <input type="text" class="form-control" 
                        value="{{ $professional->user->email }}" readonly>
                </div>

                <!-- PHONE -->
                <div class="col-sm-6 mt-3">
                    <label class="form-label">Phone</label>
                    <input type="text" class="form-control" 
                        value="{{ $professional->phone ?: 'Not provided' }}" readonly>
                </div>

                <div class="col-sm-6 mt-3">
                    <label class="form-label">Address</label>
                    <textarea class="form-control" readonly>{{ $professional->address ?: 'Not provided' }}</textarea>
                </div>

                <div class="col-sm-6 mt-3">
                    <label class="form-label">State</label>
                    <input type="text" class="form-control" value="{{ $professional->state ?: 'Not provided' }}" readonly>
                </div>

                <!-- TYPE -->
                <div class="col-sm-6 mt-3">
                    <label class="form-label">Professional Type</label>
                    <input type="text" class="form-control" 
                        value="{{ $professional->professional_type }}" readonly>
                </div>

                <div class="col-sm-6 mt-3">
                    <label class="form-label">License Type</label>
                    <input type="text" class="form-control" value="{{ $professional->license_type ?: 'Not applicable' }}" readonly>
                </div>

                <!-- LICENSE NUMBER -->
                <div class="col-sm-6 mt-3">
                    <label class="form-label">License Number</label>
                    <input type="text" class="form-control" 
                        value="{{ $professional->license_number }}" readonly>
                </div>

                <!-- LICENSE STATE -->
                <div class="col-sm-6 mt-3">
                    <label class="form-label">License State</label>
                    <input type="text" class="form-control" 
                        value="{{ $professional->license_state }}" readonly>
                </div>

                <!-- LICENSE EXPIRY -->
                <div class="col-sm-6 mt-3">
                    <label class="form-label">License Expiration</label>
                    <input type="text" class="form-control" 
                        value="{{ $professional->license_expiration }}" readonly>
                </div>

                <!-- LICENSE FILE -->
                <div class="col-sm-6 mt-3">
                    <label class="form-label">License File</label><br>

                    @if($professional->license_upload)
                        <a href="{{ asset('storage/'.$professional->license_upload) }}" target="_blank">
                            <img src="{{ asset('storage/'.$professional->license_upload) }}" width="120">
                        </a>
                    @else
                        <span class="text-muted">Not Uploaded</span>
                    @endif
                </div>

                <!-- STUDENT ID -->
                <div class="col-sm-6 mt-3">
                    <label class="form-label">Student ID</label><br>

                    @if($professional->student_id_upload)
                        <a href="{{ asset('storage/'.$professional->student_id_upload) }}" target="_blank">
                            <img src="{{ asset('storage/'.$professional->student_id_upload) }}" width="120">
                        </a>
                    @else
                        <span class="text-muted">Not Uploaded</span>
                    @endif
                </div>

                <!-- BUSINESS -->
                <div class="col-sm-6 mt-3">
                    <label class="form-label">Business Name</label>
                    <input type="text" class="form-control" 
                        value="{{ $professional->business_name ?: 'Not provided' }}" readonly>
                </div>

                <div class="col-sm-6 mt-3">
                    <label class="form-label">Professional on Staff</label>
                    <input type="text" class="form-control" value="{{ $professional->staff_professional_name ?: 'Not applicable' }}" readonly>
                </div>

                <!-- WEBSITE -->
                <div class="col-sm-6 mt-3">
                    <label class="form-label">Website</label>
                    <input type="text" class="form-control" 
                        value="{{ $professional->website ?: 'Not provided' }}" readonly>
                </div>

                <div class="col-sm-6 mt-3">
                    <label class="form-label">Instagram</label>
                    <input type="text" class="form-control" value="{{ $professional->instagram ?: 'Not provided' }}" readonly>
                </div>

                <div class="col-sm-6 mt-3">
                    <label class="form-label">Resale / Tax ID</label>
                    <input type="text" class="form-control" value="{{ $professional->tax_id ?: 'Not provided' }}" readonly>
                </div>

                <!-- ADDRESS -->
                <div class="col-12 mt-3">
                    <label class="form-label">Business Address</label>
                    <textarea class="form-control" readonly>{{ $professional->business_address ?: 'Not provided' }}</textarea>
                </div>

                <div class="col-sm-6 mt-3">
                    <label class="form-label">School Name</label>
                    <input type="text" class="form-control" value="{{ $professional->school_name ?: 'Not applicable' }}" readonly>
                </div>

                <div class="col-sm-6 mt-3">
                    <label class="form-label">School Address</label>
                    <textarea class="form-control" readonly>{{ $professional->school_address ?: 'Not applicable' }}</textarea>
                </div>

                <div class="col-sm-6 mt-3">
                    <label class="form-label">Program Enrolled</label>
                    <input type="text" class="form-control" value="{{ $professional->program_enrolled ?: 'Not applicable' }}" readonly>
                </div>

                <div class="col-sm-6 mt-3">
                    <label class="form-label">Expected Graduation</label>
                    <input type="text" class="form-control" value="{{ $professional->expected_graduation ?: 'Not applicable' }}" readonly>
                </div>

                <div class="col-12 mt-3">
                    <label class="form-label">Other Profession Description</label>
                    <textarea class="form-control" readonly>{{ $professional->other_profession ?: 'Not applicable' }}</textarea>
                </div>

                @if ($professional->user->verified_status == 2)
                    <div class="col-12 mt-4">
                        <div class="alert alert-danger mb-0">
                            <strong>Current Rejection Reason</strong>
                            <p class="mb-0 mt-2">{{ $professional->user->latestProfessionalRejection?->reason ?? 'No reason recorded.' }}</p>
                        </div>
                    </div>
                @endif

                <div class="col-12 mt-4">
                    <small class="text-muted">Submitted: {{ $professional->created_at?->format('d M Y, h:i A') }}</small>
                </div>

            </div>

            <!-- STATUS MANAGEMENT -->
            @php
                $statusLabels = [0 => 'Pending', 1 => 'Approved', 2 => 'Rejected'];
                $currentStatus = (int) $professional->user->verified_status;
            @endphp
            <div class="status-management mt-5 border rounded p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <h5 class="mb-1">Application Status</h5>
                        <span class="text-muted">Current Status:</span>
                        <strong>{{ $statusLabels[$currentStatus] ?? 'Unknown' }}</strong>
                    </div>
                </div>

                <form action="{{ route('admin.professional.status', $professional->user_id) }}" method="POST" id="statusForm">
                    @csrf
                    <div class="row align-items-end g-3">
                        <div class="col-md-4">
                            <label for="status" class="form-label">Change Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="pending" @selected($currentStatus === 0)>Pending</option>
                                <option value="approved" @selected($currentStatus === 1)>Approved</option>
                                <option value="rejected" @selected($currentStatus === 2)>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-8" id="rejectionReasonGroup" @if($currentStatus !== 2) style="display: none;" @endif>
                            <label for="reason" class="form-label">Rejection Reason</label>
                            <textarea name="reason" id="reason" class="form-control" rows="3" placeholder="Enter the reason for rejection">{{ $professional->user->latestProfessionalRejection?->reason }}</textarea>
                            @error('reason') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Update Status</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection

@section('css')
    <style>
        .status-management { background: #fafafa; }
    </style>
@endsection

@section('js')
    <script>
        (() => {
            /* Page specific JS */
        })();
    </script>
    <script>
        (() => {
            const status = document.getElementById('status');
            const reasonGroup = document.getElementById('rejectionReasonGroup');
            const reason = document.getElementById('reason');

            const updateReasonField = () => {
                const rejected = status.value === 'rejected';
                reasonGroup.style.display = rejected ? 'block' : 'none';
                reason.required = rejected;
            };

            status.addEventListener('change', () => {
                updateReasonField();
            });
            updateReasonField();
        })();
    </script>
@endsection
