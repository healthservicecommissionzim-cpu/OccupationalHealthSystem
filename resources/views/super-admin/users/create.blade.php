<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Create New User · Super Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { margin: 0; background: #f5f7fa; color: #263149; font: 14px Inter, 'Segoe UI', Arial, sans-serif; }
        .page { max-width: 1000px; margin: auto; padding: 35px 25px 70px; }
        
        /* Header */
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 25px; }
        .head { display: flex; gap: 14px; }
        .icon { width: 46px; height: 46px; border-radius: 12px; background: #e9f8f3; color: #079b6d; display: grid; place-items: center; font-size: 22px; }
        .title { margin: 0; color: #101a31; font-size: 24px; font-weight: 750; }
        .sub { margin-top: 5px; color: #718096; font-size: 13px; }
        .back { padding: 10px 17px; border: 1px solid #ccd6df; border-radius: 8px; background: white; color: #101a31; font-weight: 650; font-size: 12px; text-decoration: none; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; }
        .back:hover { background: #f8fafb; }
        
        /* Alert */
        .alert { padding: 16px 20px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 12px; }
        .alert-success { background: #e9f8f3; color: #067c58; border: 1px solid #d0e8df; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert i { font-size: 18px; margin-top: 2px; }
        .alert ul { margin: 8px 0 0 20px; }
        
        /* Card */
        .card { background: #fff; border: 1px solid #e1e7ee; border-radius: 14px; box-shadow: 0 8px 25px rgba(16,26,49,.06); overflow: hidden; margin-bottom: 22px; }
        .chead { padding: 20px 24px; border-bottom: 1px solid #e1e7ee; }
        .ctitle { display: flex; align-items: center; gap: 9px; color: #101a31; font-size: 13px; font-weight: 750; text-transform: uppercase; letter-spacing: .55px; }
        .cbody { padding: 24px; }
        
        /* Form */
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full { grid-column: 1 / -1; }
        .form-label { font-size: 11px; font-weight: 700; color: #4e596c; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        .form-label .required { color: #ef4444; }
        .form-input, .form-select { padding: 10px 14px; border: 1px solid #e4e9ee; border-radius: 8px; font-size: 13px; color: #263149; outline: none; transition: all 0.2s; background: white; width: 100%; }
        .form-input:focus, .form-select:focus { border-color: #079b6d; box-shadow: 0 0 0 3px rgba(7, 155, 109, 0.1); }
        .form-input::placeholder { color: #8a95a5; }
        .form-input[readonly] { background: #f8fafb; color: #8a95a5; cursor: not-allowed; }
        .form-hint { font-size: 11px; color: #8a95a5; margin-top: 6px; }
        .form-error { font-size: 11px; color: #ef4444; margin-top: 6px; }
        
        /* Password */
        .password-wrapper { position: relative; }
        .password-toggle { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #8a95a5; font-size: 14px; }
        .password-toggle:hover { color: #079b6d; }
        
        /* Buttons */
        .btn-group { display: flex; gap: 12px; justify-content: flex-end; padding: 20px 24px; border-top: 1px solid #e1e7ee; }
        .btn { padding: 11px 22px; border-radius: 8px; font-size: 13px; font-weight: 650; cursor: pointer; transition: all 0.2s; border: none; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
        .btn-primary { background: #079b6d; color: white; }
        .btn-primary:hover { background: #067c58; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(7, 155, 109, 0.3); }
        .btn-secondary { background: white; color: #4e596c; border: 1px solid #e4e9ee; }
        .btn-secondary:hover { background: #f8fafb; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .page { padding: 22px 15px; }
            .header { flex-direction: column; gap: 15px; }
            .back { width: 100%; text-align: center; justify-content: center; }
            .form-grid { grid-template-columns: 1fr; }
            .btn-group { flex-direction: column-reverse; }
            .btn { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- Header -->
        <div class="header">
            <div class="head">
                <div class="icon"><i class="fa-solid fa-user-plus"></i></div>
                <div>
                    <h1 class="title">Create New User</h1>
                    <div class="sub">Add a new user account with assigned role</div>
                </div>
            </div>
            <a href="{{ route('user-approval.index') }}" class="back"><i class="fa-solid fa-arrow-left"></i> Back to Users</a>
        </div>

        <!-- Alerts -->
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('user-approval.store') }}" method="POST">
            @csrf

            <!-- Personal Information -->
            <div class="card">
                <div class="chead">
                    <div class="ctitle"><i class="fa-solid fa-user"></i> Personal Information</div>
                </div>
                <div class="cbody">
                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label">Full Name <span class="required">*</span></label>
                            <input type="text" name="name" class="form-input" value="{{ old('name') }}" placeholder="e.g. John Doe" required />
                            @error('name')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address <span class="required">*</span></label>
                            <input type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="e.g. john.doe@hsc.org.zw" required />
                            @error('email')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone_number" class="form-input" value="{{ old('phone_number') }}" placeholder="e.g. 0771234567" />
                            @error('phone_number')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password <span class="required">*</span></label>
                            <div class="password-wrapper">
                                <input type="password" id="password" name="password" class="form-input" placeholder="Min. 8 characters" required />
                                <span class="password-toggle" onclick="togglePassword('password')">
                                    <i class="fa-solid fa-eye" id="password-icon"></i>
                                </span>
                            </div>
                            <span class="form-hint">Minimum 8 characters</span>
                            @error('password')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Confirm Password <span class="required">*</span></label>
                            <div class="password-wrapper">
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Re-enter password" required />
                                <span class="password-toggle" onclick="togglePassword('password_confirmation')">
                                    <i class="fa-solid fa-eye" id="password_confirmation-icon"></i>
                                </span>
                            </div>
                            @error('password_confirmation')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Organization & Placement -->
            <div class="card">
                <div class="chead">
                    <div class="ctitle"><i class="fa-solid fa-building"></i> Organization & Placement</div>
                </div>
                <div class="cbody">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Organization</label>
                            <select name="organization_id" class="form-select">
                                <option value="">-- Select Organization --</option>
                                @foreach($organizations as $org)
                                    <option value="{{ $org->id }}" {{ old('organization_id') == $org->id ? 'selected' : '' }}>
                                        {{ $org->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('organization_id')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">-- Select Department --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Designation</label>
                            <select name="designation_id" class="form-select">
                                <option value="">-- Select Designation --</option>
                                @foreach($designations as $designation)
                                    <option value="{{ $designation->id }}" {{ old('designation_id') == $designation->id ? 'selected' : '' }}>
                                        {{ $designation->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('designation_id')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Province</label>
                            <select name="province_id" id="province_id" class="form-select">
                                <option value="">-- Select Province --</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->id }}" {{ old('province_id') == $province->id ? 'selected' : '' }}>
                                        {{ $province->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('province_id')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">District</label>
                            <select name="district_id" id="district_id" class="form-select">
                                <option value="">-- Select District --</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}" data-province="{{ $district->province_id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>
                                        {{ $district->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('district_id')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Facility Type</label>
                            <select name="facility_type_id" class="form-select">
                                <option value="">-- Select Facility Type --</option>
                                @foreach($facilityTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('facility_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('facility_type_id')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Facility</label>
                            <select name="facility_id" class="form-select">
                                <option value="">-- Select Facility --</option>
                                @foreach($facilities as $facility)
                                    <option value="{{ $facility->id }}" {{ old('facility_id') == $facility->id ? 'selected' : '' }}>
                                        {{ $facility->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('facility_id')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role Assignment -->
            <div class="card">
                <div class="chead">
                    <div class="ctitle"><i class="fa-solid fa-shield-halved"></i> Role Assignment</div>
                </div>
                <div class="cbody">
                    <div class="form-group">
                        <label class="form-label">Assign Role <span class="required">*</span></label>
                        <select name="role_id" class="form-select" required>
                            <option value="">-- Select Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->display_name ?? $role->name }}
                                </option>
                            @endforeach
                        </select>
                        <span class="form-hint">Select the appropriate role for this user. The user will be automatically approved.</span>
                        @error('role_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="btn-group">
                    <a href="{{ route('user-approval.index') }}" class="btn btn-secondary">
                        <i class="fa-solid fa-xmark"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-check"></i> Create User
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Password toggle
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Filter districts by province
        document.getElementById('province_id').addEventListener('change', function() {
            const provinceId = this.value;
            const districtSelect = document.getElementById('district_id');
            const districtOptions = districtSelect.querySelectorAll('option');
            
            districtOptions.forEach(option => {
                if (option.value === '') {
                    option.style.display = 'block';
                    return;
                }
                
                const districtProvince = option.getAttribute('data-province');
                if (provinceId === '' || districtProvince === provinceId) {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                }
            });
            
            // Reset district selection if current selection is not in filtered list
            if (districtSelect.value) {
                const selectedOption = districtSelect.querySelector(`option[value="${districtSelect.value}"]`);
                if (selectedOption && selectedOption.style.display === 'none') {
                    districtSelect.value = '';
                }
            }
        });

        // Trigger initial filter on page load if province is pre-selected
        window.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('province_id').value) {
                document.getElementById('province_id').dispatchEvent(new Event('change'));
            }
        });
    </script>
</body>
</html>
