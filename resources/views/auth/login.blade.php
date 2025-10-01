@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="row h-100">
    <div class="col-lg-5 col-12">
        <div id="auth-left">
            <div class="auth-logo">
                <a href="{{ route('login') }}">
                    <img src="{{ asset('assets/static/images/logo/logo.svg') }}" alt="Logo" style="height: 50px;">
                </a>
            </div>
            <h1 class="auth-title">Log in.</h1>
            <p class="auth-subtitle mb-5">Log in with your data that you entered during registration.</p>

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="email" name="email" class="form-control form-control-xl @error('email') is-invalid @enderror" 
                           placeholder="Email" value="{{ old('email') }}" required>
                    <div class="form-control-icon">
                        <i class="bi bi-person"></i>
                    </div>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="password" name="password" class="form-control form-control-xl @error('password') is-invalid @enderror" 
                           placeholder="Password" required>
                    <div class="form-control-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-check form-check-lg d-flex align-items-end">
                    <input class="form-check-input me-2" type="checkbox" name="remember" id="flexCheckDefault">
                    <label class="form-check-label text-gray-600" for="flexCheckDefault">
                        Keep me logged in
                    </label>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-5">Log in</button>
            </form>
            <div class="text-center mt-5 text-lg fs-4">
                <p class="text-gray-600">Demo Credentials:</p>
                <p class="text-gray-600"><strong>Admin:</strong> admin@example.com / password</p>
                <p class="text-gray-600"><strong>User:</strong> user@example.com / password</p>
            </div>
        </div>
    </div>
    <div class="col-lg-7 d-none d-lg-block">
        <div id="auth-right">
            <div class="d-flex align-items-center justify-content-center h-100">
                <div class="text-center text-white">
                    <h2 class="mb-4">Welcome to Mazer</h2>
                    <p class="mb-4">A modern and responsive admin dashboard template</p>
                    <div class="row text-center">
                        <div class="col-4">
                            <i class="bi bi-shield-check fs-1 mb-3"></i>
                            <h5>Secure</h5>
                        </div>
                        <div class="col-4">
                            <i class="bi bi-lightning-fill fs-1 mb-3"></i>
                            <h5>Fast</h5>
                        </div>
                        <div class="col-4">
                            <i class="bi bi-heart-fill fs-1 mb-3"></i>
                            <h5>Loved</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
