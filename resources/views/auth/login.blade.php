@extends('layouts.login_master')

@section('content')
    <style>
        /* Full-screen 3D Liquid Glass stage without clunky template header/footer */
        body > .navbar,
        body > .navbar-footer,
        body > div.navbar:last-of-type {
            display: none !important;
        }
        .login-stage-3d {
            min-height: 100vh;
            width: 100%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
            background:
                radial-gradient(circle at 18% 22%, rgba(13, 148, 136, 0.38) 0%, transparent 45%),
                radial-gradient(circle at 82% 78%, rgba(212, 175, 55, 0.28) 0%, transparent 45%),
                linear-gradient(135deg, rgba(8, 14, 28, 0.62) 0%, rgba(15, 23, 42, 0.48) 100%),
                url("{{ asset('images/login_bg.jpg') }}") no-repeat center center / cover !important;
            overflow-x: hidden;
        }
        .login-grid-3d {
            width: 100%;
            max-width: 1060px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 36px;
            align-items: center;
            z-index: 2;
        }
        /* Left 3D Glass Hero Panel */
        .hero-glass-3d {
            color: #ffffff;
            padding: 36px 32px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(26px) saturate(180%);
            -webkit-backdrop-filter: blur(26px) saturate(180%);
            border: 1.5px solid rgba(255, 255, 255, 0.34);
            box-shadow:
                0 30px 70px rgba(0, 0, 0, 0.35),
                inset 0 2px 2px rgba(255, 255, 255, 0.45),
                inset 0 -2px 6px rgba(0, 0, 0, 0.18);
        }
        .hero-logo-wrap {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 22px;
        }
        .hero-logo-3d {
            width: 74px;
            height: 74px;
            object-fit: contain;
            filter: drop-shadow(0 0 18px rgba(212, 175, 55, 0.78)) drop-shadow(0 10px 20px rgba(0, 0, 0, 0.45));
            animation: sgFloat 4.5s ease-in-out infinite;
        }
        @keyframes sgFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .hero-title-3d {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 32px;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.03em;
            margin: 0;
            text-shadow: 0 4px 18px rgba(0, 0, 0, 0.35);
        }
        .hero-sub-3d {
            font-size: 14.5px;
            color: rgba(255, 255, 255, 0.88);
            margin-top: 10px;
            line-height: 1.6;
        }
        .hero-pill-3d {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            margin-top: 14px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16), inset 0 1px 0 rgba(255, 255, 255, 0.35);
            transition: transform 0.2s ease;
        }
        .hero-pill-3d:hover {
            transform: translateX(4px) translateY(-1px);
        }
        .hero-icon-badge {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #14b8a6 0%, #0f766e 100%);
            box-shadow: 0 6px 14px rgba(13, 148, 136, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.55);
            font-size: 18px;
            color: #ffffff;
            flex-shrink: 0;
        }
        .hero-icon-badge.gold {
            background: linear-gradient(135deg, #f59e0b 0%, #b45309 100%);
            box-shadow: 0 6px 14px rgba(217, 119, 6, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.55);
        }
        .hero-icon-badge.navy {
            background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%);
            box-shadow: 0 6px 14px rgba(30, 58, 138, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.55);
        }

        /* Right 3D Liquid Glass Login Form Card — matches Hero Glass Panel */
        body .form-glass-3d.card {
            background: rgba(255, 255, 255, 0.12) !important;
            backdrop-filter: blur(26px) saturate(180%);
            -webkit-backdrop-filter: blur(26px) saturate(180%);
            border: 1.5px solid rgba(255, 255, 255, 0.34) !important;
            border-radius: 28px !important;
            box-shadow:
                0 30px 70px rgba(0, 0, 0, 0.35),
                inset 0 2px 2px rgba(255, 255, 255, 0.45),
                inset 0 -2px 6px rgba(0, 0, 0, 0.18) !important;
            color: #ffffff;
        }
        .form-glass-3d .input-group-text-3d {
            background: rgba(255, 255, 255, 0.92);
            border: none;
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
            color: #0f766e;
            padding: 0 13px;
            display: flex;
            align-items: center;
        }
        .form-glass-3d .glass-input {
            background: rgba(255, 255, 255, 0.92) !important;
            border: none !important;
            height: 46px;
            font-size: 14px;
            color: #0f172a !important;
            box-shadow: inset 0 1px 3px rgba(15, 23, 42, 0.08) !important;
        }
        .form-glass-3d .glass-input-right {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-top-right-radius: 12px !important;
            border-bottom-right-radius: 12px !important;
        }
        .form-glass-3d .glass-input-mid {
            border-radius: 0 !important;
        }
        .toggle-pass-3d {
            background: rgba(255, 255, 255, 0.92) !important;
            border: none !important;
            border-top-right-radius: 12px !important;
            border-bottom-right-radius: 12px !important;
            color: #334155;
            cursor: pointer;
        }
        .btn-signin-3d {
            height: 48px;
            border-radius: 14px !important;
            background: linear-gradient(180deg, #2b6cb0 0%, #14213d 100%) !important;
            border: 1px solid rgba(184, 221, 242, 0.45) !important;
            color: #ffffff !important;
            font-weight: 700;
            font-size: 15px;
            box-shadow: 0 10px 24px rgba(20, 33, 61, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }
        .btn-signin-3d:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(20, 33, 61, 0.55), inset 0 1.5px 1px rgba(184, 221, 242, 0.65);
        }
        .role-grid-3d {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }
        .role-pill-3d {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.34);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16), inset 0 1px 0 rgba(255, 255, 255, 0.35);
            cursor: pointer;
            transition: all 0.16s ease;
        }
        .role-pill-3d:hover {
            background: rgba(255, 255, 255, 0.30);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.24);
        }
        @media (max-width: 991.98px) {
            .login-grid-3d {
                grid-template-columns: 1fr;
                max-width: 450px;
                gap: 20px;
            }
            .hero-glass-3d {
                display: none;
            }
            .role-grid-3d {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>

    <div class="login-stage-3d">
        <div class="login-grid-3d">

            {{-- Left 3D Glass Hero Showcase --}}
            <div class="hero-glass-3d">
                <div class="hero-logo-wrap">
                    <img src="{{ asset('global_assets/images/logo.png') }}" alt="{{ Qs::getSystemName() }}" class="hero-logo-3d">
                    <div>
                        <span class="badge" style="background: rgba(212, 175, 55, 0.22); border: 1px solid rgba(212, 175, 55, 0.6); color: #fde68a; font-size: 11px; letter-spacing: 0.08em;">SMART CAMPUS ERP</span>
                        <h1 class="hero-title-3d mt-1">{{ Qs::getSystemName() }}</h1>
                    </div>
                </div>
                <p class="hero-sub-3d">
                    Unified academic management for administrators, teachers, parents, accountants, and students — built for speed, clarity, and mobile access.
                </p>

                <div class="hero-pill-3d">
                    <div class="hero-icon-badge"><i class="icon-calendar22"></i></div>
                    <div>
                        <div class="font-weight-bold">Daily Attendance &amp; Parent Portal</div>
                        <small style="color: rgba(255,255,255,0.8);">Day, month &amp; yearly tracking with instant parent visibility</small>
                    </div>
                </div>

                <div class="hero-pill-3d">
                    <div class="hero-icon-badge gold"><i class="icon-vcard"></i></div>
                    <div>
                        <div class="font-weight-bold">Digital Student ID Cards &amp; Records</div>
                        <small style="color: rgba(255,255,255,0.8);">One-click printable student &amp; class-wide ID cards</small>
                    </div>
                </div>

                <div class="hero-pill-3d">
                    <div class="hero-icon-badge navy"><i class="icon-books"></i></div>
                    <div>
                        <div class="font-weight-bold">Exams, Marksheets &amp; Live Events</div>
                        <small style="color: rgba(255,255,255,0.8);">Tabulation sheets, fee receipts (&#8377;) &amp; campus calendar</small>
                    </div>
                </div>
            </div>

            {{-- Right 3D Liquid Glass Sign-In Card --}}
            <form id="saampark-login-form" method="post" action="{{ route('login') }}">
                @csrf
                <div class="card form-glass-3d mb-0">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <img src="{{ asset('global_assets/images/logo.png') }}" alt="{{ Qs::getSystemName() }}" class="d-lg-none mb-2" style="width: 68px; height: 68px; object-fit: contain; filter: drop-shadow(0 0 14px rgba(212, 175, 55, 0.7));">
                            <h3 class="font-weight-bold text-white mb-1" style="font-family: 'Plus Jakarta Sans', sans-serif;">Welcome Back</h3>
                            <span style="color: rgba(255,255,255,0.82); font-size: 13.5px;">Sign in to {{ Qs::getSystemName() }}</span>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 mb-3" style="border-radius: 12px;">
                                <span class="font-weight-semibold">Oops!</span> {{ implode(' ', $errors->all()) }}
                            </div>
                        @endif

                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text-3d"><i class="icon-user"></i></span>
                                </div>
                                <input id="login-identity" type="text" class="form-control glass-input glass-input-right" name="identity" value="{{ old('identity') }}" placeholder="Login ID or Email" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text-3d"><i class="icon-lock2"></i></span>
                                </div>
                                <input id="login-password" required name="password" type="password" class="form-control glass-input glass-input-mid" placeholder="{{ __('Password') }}">
                                <div class="input-group-append">
                                    <button type="button" id="toggle-password-btn" class="btn toggle-pass-3d" title="Show/Hide Password" aria-label="Show/Hide Password">
                                        <i id="toggle-password-icon" class="icon-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="form-group d-flex align-items-center mb-3">
                            <label class="mb-0 d-flex align-items-center" style="color: rgba(255,255,255,0.9); cursor: pointer;">
                                <input type="checkbox" name="remember" class="mr-2" {{ old('remember') ? 'checked' : '' }}>
                                Remember me
                            </label>
                            <a href="{{ route('password.request') }}" class="ml-auto font-size-sm" style="color: #fde68a; font-weight: 600;">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn btn-signin-3d btn-block mb-4">
                            Sign In <i class="icon-circle-right2 ml-2"></i>
                        </button>

                        <div class="pt-3" style="border-top: 1px solid rgba(255, 255, 255, 0.24);">
                            <div class="text-center mb-2" style="color: rgba(255,255,255,0.85); font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;">
                                Instant 1-Click Role Access
                            </div>
                            <div class="role-grid-3d">
                                <button type="button" onclick="quickLogin('supriyo', 'supriyo')" class="role-pill-3d">
                                    <i class="icon-user-tie"></i> Super Admin
                                </button>
                                <button type="button" onclick="quickLogin('admin', 'supriyo')" class="role-pill-3d">
                                    <i class="icon-user-check"></i> Admin
                                </button>
                                <button type="button" onclick="quickLogin('teacher', 'supriyo')" class="role-pill-3d">
                                    <i class="icon-reading"></i> Teacher
                                </button>
                                <button type="button" onclick="quickLogin('parent', 'supriyo')" class="role-pill-3d">
                                    <i class="icon-users4"></i> Parent
                                </button>
                                <button type="button" onclick="quickLogin('accountant', 'supriyo')" class="role-pill-3d">
                                    <i class="icon-cash3"></i> Accountant
                                </button>
                                <button type="button" onclick="quickLogin('student', 'supriyo')" class="role-pill-3d">
                                    <i class="icon-graduation2"></i> Student
                                </button>
                            </div>
                        </div>

                        <div class="text-center mt-3" style="font-size: 11.5px; color: rgba(255,255,255,0.82);">
                            &copy; {{ date('Y') }} {{ Qs::getSystemName() }} &bull; Saampark Technology And Research Private Limited
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <script>
        document.getElementById('toggle-password-btn').addEventListener('click', function () {
            var input = document.getElementById('login-password');
            var icon = document.getElementById('toggle-password-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'icon-eye-blocked';
            } else {
                input.type = 'password';
                icon.className = 'icon-eye';
            }
        });

        function quickLogin(identity, password) {
            document.getElementById('login-identity').value = identity;
            document.getElementById('login-password').value = password;
            document.getElementById('saampark-login-form').submit();
        }
    </script>
@endsection
