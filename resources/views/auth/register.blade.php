@extends('layouts.app')

@section('title', 'Register - Dalal23')

@section('meta_description', 'Create your Dalal23 account and discover luxury fragrances from world-renowned brands.')

@section('content')
    <section class="page-header page-header--sm">
        <div class="page-header-overlay"></div>
        <div class="page-header-content">
            <h1 class="page-header-title">Create Account</h1>
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <ol class="breadcrumbs-list">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><span aria-current="page">Register</span></li>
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
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h2 class="auth-title">Create Account</h2>
                        <p class="auth-subtitle">Join Dalal23 and discover your signature scent</p>
                    </div>

                    <form action="{{ route('register') }}" method="POST" class="auth-form">
                        @csrf

                        <div class="form-group">
                            <label for="name" class="form-label">Full Name</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" name="name" id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Your full name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                            </div>
                            @error('name')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="your@email.com" value="{{ old('email') }}" required autocomplete="email">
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
                                       placeholder="Create a password" required autocomplete="new-password">
                            </div>
                            @error('password')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                       class="form-control"
                                       placeholder="Confirm your password" required autocomplete="new-password">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gold btn-block">
                            <i class="fas fa-user-plus"></i> Register
                        </button>
                    </form>

                    <div class="auth-footer">
                        <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
