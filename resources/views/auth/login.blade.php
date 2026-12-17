<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Z&amp;B Groups Estate Agency</title>

    @if (file_exists(public_path('assets/css/bootstrap.min.css')))
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    @endif
    @if (file_exists(public_path('assets/css/all.min.css')))
        <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    @endif

    <style>
        :root {
            --primary: rgb(255, 71, 77);
            --primary-hover: rgb(224, 50, 56);
            --primary-soft: rgba(255, 71, 77, 0.12);
            --primary-ring: rgba(255, 71, 77, 0.22);
            --ink: #111111;
            --muted: #000000;
            --line: #e3e6eb;
            --surface: #fafafa;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #ffffff;
            color: var(--ink);
        }

        .text-muted {
            --bs-text-opacity: 1;
            color: var(--muted) !important;
        }

        .auth-split {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            min-height: 100vh;
            width: 100%;
        }

        /* Left Side: Property Showcase */
        .auth-visual {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: flex-end;
            padding: 44px;
            overflow: hidden;
            background:
                linear-gradient(180deg, rgba(16, 20, 29, 0.20) 0%, rgba(16, 20, 29, 0.58) 55%, rgba(16, 20, 29, 0.92) 100%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 900'%3E%3Cdefs%3E%3ClinearGradient id='sky' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0%25' stop-color='%231e2636'/%3E%3Cstop offset='100%25' stop-color='%23344054'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='1200' height='900' fill='url(%23sky)'/%3E%3Crect x='140' y='260' width='520' height='420' rx='12' fill='%23eef2f6'/%3E%3Crect x='540' y='190' width='460' height='490' rx='12' fill='%23ffffff'/%3E%3Crect x='200' y='320' width='110' height='95' rx='6' fill='%231e293b' opacity='0.85'/%3E%3Crect x='345' y='320' width='110' height='95' rx='6' fill='%231e293b' opacity='0.85'/%3E%3Crect x='605' y='255' width='130' height='110' rx='6' fill='%23ff474d' opacity='0.88'/%3E%3Crect x='770' y='255' width='165' height='110' rx='6' fill='%231e293b' opacity='0.85'/%3E%3Crect x='605' y='405' width='330' height='120' rx='6' fill='%230f172a' opacity='0.8'/%3E%3Crect x='330' y='520' width='110' height='160' rx='8' fill='%23ff474d'/%3E%3Crect y='680' width='1200' height='220' fill='%23111827'/%3E%3C/svg%3E");
            background-size: cover;
            background-position: center;
        }

        .auth-visual-photo {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
        }

        .auth-visual-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(16, 20, 29, 0.22) 0%, rgba(16, 20, 29, 0.56) 55%, rgba(16, 20, 29, 0.90) 100%);
            z-index: 1;
        }

        .auth-visual-content {
            position: relative;
            z-index: 2;
            max-width: 520px;
            color: #ffffff;
        }

        .visual-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: var(--primary);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 14px;
        }

        .visual-title {
            margin: 0 0 10px;
            font-size: 32px;
            font-weight: 700;
            line-height: 1.22;
            color: #ffffff;
        }

        .visual-desc {
            margin: 0;
            font-size: 14px;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.88);
        }

        /* Right Side: Login Form */
        .auth-form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 28px;
            background-color: #ffffff;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
        }

        .auth-tag {
            display: inline-block;
            background-color: var(--primary-soft);
            color: var(--primary);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .auth-heading {
            margin: 0 0 4px;
            font-size: 28px;
            font-weight: 700;
            color: var(--ink);
        }

        .auth-subtitle {
            margin: 0 0 24px;
            font-size: 14px;
            color: var(--muted);
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group.mb-lg {
            margin-bottom: 24px;
        }

        .auth-label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: var(--ink);
        }

        .field-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .field-icon {
            position: absolute;
            left: 15px;
            color: var(--primary);
            font-size: 14px;
            pointer-events: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .auth-input {
            width: 100%;
            height: 48px;
            padding: 10px 44px 10px 42px;
            font-size: 14px;
            color: var(--ink);
            background-color: var(--surface);
            border: 1.5px solid var(--line);
            border-radius: 12px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .auth-input:focus {
            background-color: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-ring);
        }

        .auth-input.is-invalid {
            border-color: #dc3545;
        }

        .toggle-password-btn {
            position: absolute;
            right: 12px;
            width: 32px;
            height: 32px;
            padding: 0;
            border: none;
            background: transparent;
            color: #555555;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .toggle-password-btn:hover,
        .toggle-password-btn:focus {
            color: var(--primary);
            background-color: var(--primary-soft);
            outline: none;
        }

        .auth-submit {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 12px;
            background-color: var(--primary);
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .auth-submit:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(255, 71, 77, 0.28);
        }

        .alert-box {
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert-danger-box {
            background-color: #fff1f2;
            border: 1px solid #fecdd3;
            color: #be123c;
        }

        .alert-success-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }

        .error-text {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: #dc3545;
        }

        .auth-footer {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #eceef2;
        }

        .back-portal {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .back-portal:hover {
            color: var(--primary);
        }

        @media (max-width: 991.98px) {
            .auth-split {
                grid-template-columns: 1fr;
            }

            .auth-visual {
                min-height: 240px;
                padding: 28px 22px;
            }

            .visual-title {
                font-size: 24px;
            }

            .auth-form-side {
                padding: 32px 20px 44px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-split">

        <!-- Left Side: Property Image Showcase -->
        <div class="auth-visual">
            @if (file_exists(public_path('home/assets/img/default-property.webp')))
                <img src="{{ asset('home/assets/img/default-property.webp') }}"
                     alt="Featured Property"
                     class="auth-visual-photo">
            @elseif (file_exists(public_path('home/assets/img/projects/project1.jpeg')))
                <img src="{{ asset('home/assets/img/projects/project1.jpeg') }}"
                     alt="Featured Property"
                     class="auth-visual-photo">
            @endif
            <div class="auth-visual-scrim"></div>

            <div class="auth-visual-content">
                <span class="visual-badge">Property Management</span>
                <h2 class="visual-title">Curated Spaces &amp; Smart Listings</h2>
                <p class="visual-desc">
                    Manage active properties, categories, and inquiries for Z&amp;B Groups Estate Agency from one dashboard.
                </p>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="auth-form-side">
            <div class="auth-card">

                <span class="auth-tag">Admin Access</span>
                <h1 class="auth-heading">Admin Login</h1>
                <p class="auth-subtitle text-muted">Z&amp;B Groups Estate Agency</p>

                {{-- ERROR MESSAGE --}}
                @if ($errors->any())
                    <div class="alert-box alert-danger-box" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- SUCCESS MESSAGE --}}
                @if (session('success'))
                    <div class="alert-box alert-success-box" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- LOGIN FORM --}}
                <form action="{{ route('login.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="username" class="auth-label">Username</label>
                        <div class="field-box">
                            <span class="field-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <input id="username"
                                   type="text"
                                   name="username"
                                   value="{{ old('username') }}"
                                   class="auth-input @error('username') is-invalid @enderror"
                                   placeholder="Enter username"
                                   required
                                   autofocus>
                        </div>
                        @error('username')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-lg">
                        <label for="password" class="auth-label">Password</label>
                        <div class="field-box">
                            <span class="field-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                            <input id="password"
                                   type="password"
                                   name="password"
                                   class="auth-input @error('password') is-invalid @enderror"
                                   placeholder="Enter password"
                                   required>
                            <button type="button"
                                    id="togglePasswordBtn"
                                    class="toggle-password-btn"
                                    aria-label="Show password"
                                    aria-pressed="false"
                                    title="Show password">
                                <svg id="eyeOpenIcon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg id="eyeClosedIcon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="auth-submit">
                        <span>Login</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </button>
                </form>

                <div class="auth-footer">
                    <a href="{{ url('/') }}" class="back-portal">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m12 19-7-7 7-7"></path>
                            <path d="M19 12H5"></path>
                        </svg>
                        <span>Back to Portal</span>
                    </a>
                </div>

            </div>
        </div>

    </div>

    <script>
        (function () {
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const eyeOpenIcon = document.getElementById('eyeOpenIcon');
            const eyeClosedIcon = document.getElementById('eyeClosedIcon');

            if (!toggleBtn || !passwordInput) return;

            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                toggleBtn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                toggleBtn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
                toggleBtn.setAttribute('title', isPassword ? 'Hide password' : 'Show password');

                if (eyeOpenIcon && eyeClosedIcon) {
                    eyeOpenIcon.style.display = isPassword ? 'none' : 'inline';
                    eyeClosedIcon.style.display = isPassword ? 'inline' : 'none';
                }
            });
        })();
    </script>

</body>

</html>
