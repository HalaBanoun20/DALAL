@extends('layouts.app')

@section('title', 'Login - Dalal23')

@section('meta_description', 'Log in to your Dalal23 account to manage your orders, wishlist, and personal preferences.')

@section('content')
    <section class="page-header page-header--sm">
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <h1 class="page-header-title">Welcome Back</h1>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <ol class="breadcrumbs-list">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><span aria-current="page">Login</span></li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section section-auth">
        <div class="container">
            <div class="auth-wrapper">
                <div class="auth-card">
                    <div class="auth-header">
                        <div class="auth-icon">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <h2 class="auth-title">Welcome Back</h2>
                        <p class="auth-subtitle">Sign in to your account to continue</p>
                    </div>

                    @if(session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" class="auth-form">
                        @csrf

                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="your@email.com" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            </div>
                            @error('email')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Enter your password" required autocomplete="current-password">
                            </div>
                            @error('password')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group form-group-inline">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <span class="checkmark"></span>
                                <span class="checkbox-text">Remember me</span>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-gold btn-block">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>

                    <div class="auth-footer">
                        <p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            var successMessage = $('.alert-success').length;
            if (successMessage) {
                setTimeout(function () {
                    $('.alert-success').fadeOut(500);
                }, 5000);
            }
        });
    </script>
@endpush
