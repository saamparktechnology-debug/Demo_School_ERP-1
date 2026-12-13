@extends('layouts.login_master')

@section('content')
    <style>
        .login-cover-saampark {
            background: linear-gradient(135deg, rgba(11, 17, 32, 0.56) 0%, rgba(13, 148, 136, 0.28) 100%),
                        url("{{ asset('images/login_bg.jpg') }}") no-repeat center center / cover !important;
            min-height: calc(100vh - 114px);
        }
        .demo-btn-jade {
            color: #0f766e;
            border-color: #0f766e;
            background: #ffffff;
        }
        .demo-btn-jade:hover {
            color: #ffffff;
            background-color: #0f766e;
            border-color: #0f766e;
        }
        .login-glass-card {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.88) !important;
            backdrop-filter: blur(26px) saturate(180%);
            -webkit-backdrop-filter: blur(26px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.96) !important;
            border-radius: 20px !important;
            box-shadow: 0 24px 60px rgba(11, 17, 32, 0.34), inset 0 1px 0 #ffffff !important;
        }
        .login-glass-card .form-control {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            height: 44px;
        }
        .login-glass-card .input-group .form-control {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        .toggle-pass-btn {
            border-top-right-radius: 10px !important;
            border-bottom-right-radius: 10px !important;
            background: rgba(255, 255, 255, 0.9);
            border-color: #ddd;
            cursor: pointer;
        }
        .demo-login-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
        .demo-role-btn {
            font-size: 12px;
            font-weight: 600;
            padding: 8px 10px;
            border-radius: 9px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .demo-role-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }
        @media (max-width: 575.98px) {
            .login-glass-card {
                margin: 8px;
            }
            .demo-login-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>

    <div class="page-content login-cover-saampark">
        <div class="content-wrapper">
            <div class="content d-flex justify-content-center align-items-center py-4">

                <form id="saampark-login-form" class="login-form w-100 d-flex justify-content-center" style="max-width: 440px;" method="post" action="{{ route('login') }}">
                    @csrf
                    <div class="card login-glass-card mb-0">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <img src="{{ asset('global_assets/images/logo.png') }}" alt="{{ Qs::getSystemName() }}" class="sg-logo-glow mb-2" style="width: 82px; height: 82px; object-fit: contain;">
                                <h4 class="font-weight-bold mb-0" style="color: #0f172a; font-size: 22px;">{{ Qs::getSystemName() }}</h4>
                                <span class="d-block text-muted font-size-sm">Sign in to your school portal</span>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger alert-styled-left alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                    <span class="font-weight-semibold">Oops!</span> {{ implode('<br>', $errors->all()) }}
                                </div>
                            @endif

                            <div class="form-group">
                                <input id="login-identity" type="text" class="form-control" name="identity" value="{{ old('identity') }}" placeholder="Login ID or Email" required>
                            </div>

                            <div class="form-group">
                                <div class="input-group">
                                    <input id="login-password" required name="password" type="password" class="form-control" placeholder="{{ __('Password') }}">
                                    <div class="input-group-append">
                                        <button type="button" id="toggle-password-btn" class="btn btn-light toggle-pass-btn" title="Show/Hide Password" aria-label="Show/Hide Password">
                                            <i id="toggle-password-icon" class="icon-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group d-flex align-items-center">
                                <div class="form-check mb-0">
                                    <label class="form-check-label">
                                        <input type="checkbox" name="remember" class="form-input-styled" {{ old('remember') ? 'checked' : '' }} data-fouc>
                                        Remember
                                    </label>
                                </div>

                                <a href="{{ route('password.request') }}" class="ml-auto font-size-sm">Forgot password?</a>
                            </div>

                            <div class="form-group mb-3">
                                <button type="submit" class="btn btn-primary btn-block btn-lg font-weight-semibold" style="border-radius: 10px;">
                                    Sign in <i class="icon-circle-right2 ml-2"></i>
                                </button>
                            </div>

                            <div class="border-top pt-3">
                                <div class="text-center text-muted font-size-xs font-weight-semibold text-uppercase mb-2" style="letter-spacing: 0.6px;">
                                    Quick Demo Login (1-Click)
                                </div>
                                <div class="demo-login-grid">
                                    <button type="button" onclick="quickLogin('supriyo', 'supriyo')" class="btn demo-btn-jade demo-role-btn">
                                        <i class="icon-user-tie mr-1"></i> Super Admin
                                    </button>
                                    <button type="button" onclick="quickLogin('admin', 'supriyo')" class="btn btn-outline-dark demo-role-btn">
                                        <i class="icon-user-check mr-1"></i> Admin
                                    </button>
                                    <button type="button" onclick="quickLogin('teacher', 'supriyo')" class="btn btn-outline-success demo-role-btn">
                                        <i class="icon-reading mr-1"></i> Teacher
                                    </button>
                                    <button type="button" onclick="quickLogin('parent', 'supriyo')" class="btn btn-outline-warning demo-role-btn">
                                        <i class="icon-users4 mr-1"></i> Parent
                                    </button>
                                    <button type="button" onclick="quickLogin('accountant', 'supriyo')" class="btn btn-outline-info demo-role-btn">
                                        <i class="icon-cash3 mr-1"></i> Accountant
                                    </button>
                                    <button type="button" onclick="quickLogin('student', 'supriyo')" class="btn btn-outline-danger demo-role-btn">
                                        <i class="icon-graduation2 mr-1"></i> Student
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>

            </div>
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
