<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Change Password · HSC-OHS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            margin: 0; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #263149; 
            font: 14px Inter, 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 500px;
        }

        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #079b6d 0%, #067c58 100%);
            padding: 32px 28px;
            text-align: center;
            color: white;
        }

        .header .icon {
            width: 64px;
            height: 64px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 28px;
            margin: 0 auto 16px;
        }

        .header h1 {
            font-size: 22px;
            font-weight: 750;
            margin-bottom: 8px;
        }

        .header p {
            font-size: 13px;
            opacity: 0.9;
            line-height: 1.5;
        }

        .body {
            padding: 32px 28px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 12px;
        }

        .alert-warning {
            background: #fff8e7;
            color: #c67a00;
            border: 1px solid #f5e5c0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #e9f8f3;
            color: #067c58;
            border: 1px solid #d0e8df;
        }

        .alert i {
            font-size: 16px;
            margin-top: 1px;
        }

        .alert ul {
            margin: 6px 0 0 20px;
        }

        .info-box {
            background: #f8fafb;
            border: 1px solid #e4e9ee;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 24px;
        }

        .info-box h3 {
            font-size: 12px;
            font-weight: 700;
            color: #101a31;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-box ul {
            margin: 0;
            padding-left: 20px;
        }

        .info-box li {
            font-size: 12px;
            color: #4e596c;
            margin-bottom: 6px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #4e596c;
            margin-bottom: 8px;
        }

        .form-label .required {
            color: #ef4444;
        }

        .password-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 12px 42px 12px 14px;
            border: 1px solid #e4e9ee;
            border-radius: 8px;
            font-size: 13px;
            color: #263149;
            outline: none;
            transition: all 0.2s;
        }

        .form-input:focus {
            border-color: #079b6d;
            box-shadow: 0 0 0 3px rgba(7, 155, 109, 0.1);
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #8a95a5;
            font-size: 14px;
            transition: color 0.2s;
        }

        .password-toggle:hover {
            color: #079b6d;
        }

        .form-hint {
            display: block;
            font-size: 11px;
            color: #8a95a5;
            margin-top: 6px;
        }

        .form-error {
            display: block;
            font-size: 11px;
            color: #ef4444;
            margin-top: 6px;
        }

        .password-strength {
            margin-top: 10px;
            display: none;
        }

        .password-strength.show {
            display: block;
        }

        .strength-bar {
            height: 4px;
            background: #e4e9ee;
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 6px;
        }

        .strength-bar-fill {
            height: 100%;
            transition: width 0.3s, background 0.3s;
            border-radius: 2px;
        }

        .strength-text {
            font-size: 11px;
            font-weight: 600;
        }

        .btn {
            width: 100%;
            padding: 13px 20px;
            background: #079b6d;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 650;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn:hover {
            background: #067c58;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(7, 155, 109, 0.3);
        }

        .btn:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .footer {
            padding: 20px 28px;
            background: #f8fafb;
            border-top: 1px solid #e4e9ee;
            text-align: center;
        }

        .footer p {
            font-size: 11px;
            color: #8a95a5;
        }

        .footer a {
            color: #079b6d;
            text-decoration: none;
            font-weight: 600;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            .header {
                padding: 24px 20px;
            }
            .body {
                padding: 24px 20px;
            }
            .footer {
                padding: 16px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <div class="icon">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h1>Change Your Password</h1>
                <p>For security reasons, you must change your temporary password before accessing the system</p>
            </div>

            <div class="body">
                @if (session('warning'))
                    <div class="alert alert-warning">
                        <i class="fa-solid fa-exclamation-triangle"></i>
                        <div>{{ session('warning') }}</div>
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

                <div class="info-box">
                    <h3><i class="fa-solid fa-shield-halved"></i> Password Requirements:</h3>
                    <ul>
                        <li>Minimum 8 characters</li>
                        <li>Must be different from your temporary password</li>
                        <li>Use a mix of uppercase, lowercase, numbers, and symbols</li>
                        <li>Avoid common words or personal information</li>
                    </ul>
                </div>

                <form action="{{ route('password.change.update') }}" method="POST" id="changePasswordForm">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Current Password <span class="required">*</span></label>
                        <div class="password-wrapper">
                            <input 
                                type="password" 
                                id="current_password" 
                                name="current_password" 
                                class="form-input" 
                                placeholder="Enter your temporary password" 
                                required 
                                autofocus
                            />
                            <span class="password-toggle" onclick="togglePassword('current_password')">
                                <i class="fa-solid fa-eye" id="current_password-icon"></i>
                            </span>
                        </div>
                        @error('current_password')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">New Password <span class="required">*</span></label>
                        <div class="password-wrapper">
                            <input 
                                type="password" 
                                id="new_password" 
                                name="new_password" 
                                class="form-input" 
                                placeholder="Enter your new password" 
                                required
                            />
                            <span class="password-toggle" onclick="togglePassword('new_password')">
                                <i class="fa-solid fa-eye" id="new_password-icon"></i>
                            </span>
                        </div>
                        <div class="password-strength" id="passwordStrength">
                            <div class="strength-bar">
                                <div class="strength-bar-fill" id="strengthBarFill"></div>
                            </div>
                            <div class="strength-text" id="strengthText"></div>
                        </div>
                        @error('new_password')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm New Password <span class="required">*</span></label>
                        <div class="password-wrapper">
                            <input 
                                type="password" 
                                id="new_password_confirmation" 
                                name="new_password_confirmation" 
                                class="form-input" 
                                placeholder="Re-enter your new password" 
                                required
                            />
                            <span class="password-toggle" onclick="togglePassword('new_password_confirmation')">
                                <i class="fa-solid fa-eye" id="new_password_confirmation-icon"></i>
                            </span>
                        </div>
                        @error('new_password_confirmation')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn" id="submitBtn">
                        <i class="fa-solid fa-check"></i> Change Password
                    </button>
                </form>
            </div>

            <div class="footer">
                <p>
                    Need help? Contact 
                    <a href="mailto:support@hsc.org.zw">support@hsc.org.zw</a>
                </p>
            </div>
        </div>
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

        // Password strength checker
        const newPasswordField = document.getElementById('new_password');
        const strengthIndicator = document.getElementById('passwordStrength');
        const strengthBar = document.getElementById('strengthBarFill');
        const strengthText = document.getElementById('strengthText');

        newPasswordField.addEventListener('input', function() {
            const password = this.value;
            
            if (password.length === 0) {
                strengthIndicator.classList.remove('show');
                return;
            }

            strengthIndicator.classList.add('show');
            
            let strength = 0;
            const checks = {
                length: password.length >= 8,
                lowercase: /[a-z]/.test(password),
                uppercase: /[A-Z]/.test(password),
                number: /[0-9]/.test(password),
                symbol: /[^a-zA-Z0-9]/.test(password),
            };

            strength += checks.length ? 20 : 0;
            strength += checks.lowercase ? 20 : 0;
            strength += checks.uppercase ? 20 : 0;
            strength += checks.number ? 20 : 0;
            strength += checks.symbol ? 20 : 0;

            strengthBar.style.width = strength + '%';
            
            if (strength <= 40) {
                strengthBar.style.background = '#ef4444';
                strengthText.textContent = 'Weak';
                strengthText.style.color = '#ef4444';
            } else if (strength <= 60) {
                strengthBar.style.background = '#f59e0b';
                strengthText.textContent = 'Fair';
                strengthText.style.color = '#f59e0b';
            } else if (strength <= 80) {
                strengthBar.style.background = '#3b82f6';
                strengthText.textContent = 'Good';
                strengthText.style.color = '#3b82f6';
            } else {
                strengthBar.style.background = '#22c55e';
                strengthText.textContent = 'Strong';
                strengthText.style.color = '#22c55e';
            }
        });

        // Form validation
        document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
            const currentPassword = document.getElementById('current_password').value;
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('new_password_confirmation').value;

            if (newPassword !== confirmPassword) {
                e.preventDefault();
                alert('New password and confirmation do not match!');
                return false;
            }

            if (currentPassword === newPassword) {
                e.preventDefault();
                alert('New password must be different from your current password!');
                return false;
            }

            if (newPassword.length < 8) {
                e.preventDefault();
                alert('New password must be at least 8 characters long!');
                return false;
            }
        });
    </script>
</body>
</html>
