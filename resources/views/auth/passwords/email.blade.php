@extends('layouts.login_master')

@section('content')
    <style>
        .login-cover-saampark {
            background: linear-gradient(135deg, rgba(11, 37, 69, 0.56) 0%, rgba(15, 23, 42, 0.44) 100%),
                        url("{{ asset('images/login_bg.jpg') }}") no-repeat center center / cover !important;
            min-height: calc(100vh - 112px);
        }
        .login-glass-card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.78) !important;
            backdrop-filter: blur(22px) saturate(150%);
            -webkit-backdrop-filter: blur(22px) saturate(150%);
            border: 1px solid rgba(255, 255, 255, 0.88) !important;
            border-radius: 18px !important;
            box-shadow: 0 22px 54px rgba(11, 37, 69, 0.30) !important;
        }
    </style>

    <div class="page-content login-cover-saampark">
        <div class="content-wrapper">
            <div class="content d-flex justify-content-center align-items-center py-4">

                <form class="login-form w-100 d-flex justify-content-center" style="max-width: 420px;" method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="card login-glass-card mb-0">
                        <div class="card-body p-4">

                            @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif
                            @if ($errors->has('email'))
                                <div class="alert alert-danger" role="alert">
                                    {{ $errors->first('email') }}
                                </div>
                            @endif

                            <div class="text-center mb-3">
                                <img src="{{ asset('global_assets/images/logo.png') }}" alt="{{ Qs::getSystemName() }}" style="width: 64px; height: 64px; object-fit: contain;" class="mb-2">
                                <h5 class="font-weight-bold text-primary mb-0">Password Recovery</h5>
                                <span class="d-block text-muted font-size-sm">We'll send reset instructions to your email</span>
                            </div>

                            <div class="form-group">
                                <input name="email" required type="email" class="form-control" value="{{ old('email') }}" placeholder="Your email">
                            </div>

                            <button type="submit" class="btn btn-primary btn-block btn-lg font-weight-semibold"><i class="icon-spinner11 mr-2"></i> Reset Password</button>

                            <div class="text-center mt-3">
                                <a href="{{ route('login') }}" class="font-size-sm font-weight-semibold text-primary">&larr; Back to Login</a>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
