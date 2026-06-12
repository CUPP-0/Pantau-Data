@extends('layouts.auth')

@section('content')

<style>
    /* ===== AUTH PAGE: BLACK & WHITE MINIMALIST ===== */
    
    /* Background grid pattern halus untuk kesan teknis */
    body {
        background-color: #ffffff;
        background-image: 
            linear-gradient(#e4e4e7 1px, transparent 1px),
            linear-gradient(90deg, #e4e4e7 1px, transparent 1px);
        background-size: 40px 40px;
        background-position: -1px -1px;
    }

    .auth-card {
        width: 100%;
        max-width: 420px;
        margin: 2rem auto;
        background: #ffffff;
        border: 2px solid #000000;
        padding: 2.5rem;
        position: relative;
        /* Efek bayangan offset khas tema brutalist */
        box-shadow: 6px 6px 0px #000000;
    }

    .auth-title {
        font-family: 'Inter', system-ui, sans-serif;
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        text-transform: uppercase;
        margin-bottom: 2rem;
        text-align: center;
        color: #000000;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-input {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1px solid #000000;
        background: #ffffff;
        color: #000000;
        font-family: 'Inter', system-ui, sans-serif;
        font-size: 0.9375rem;
        border-radius: 0; /* Sudut tajam */
        transition: all 0.2s ease;
    }

    .form-input::placeholder {
        color: #71717a;
    }

    .form-input:focus {
        outline: none;
        background: #f4f4f5;
        box-shadow: 4px 4px 0px #000000;
        transform: translate(-2px, -2px);
    }

    .error-message {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        margin-top: 0.5rem;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
        font-weight: 600;
        color: #000000; /* Tetap monokrom */
    }

    .error-dot {
        width: 6px;
        height: 6px;
        background: #000000;
        display: inline-block;
        flex-shrink: 0;
    }

    .btn-primary {
        width: 100%;
        padding: 0.875rem 1.5rem;
        background: #000000;
        color: #ffffff;
        border: 1px solid #000000;
        font-family: 'Inter', system-ui, sans-serif;
        font-size: 0.875rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-top: 0.5rem;
    }

    .btn-primary:hover {
        background: #ffffff;
        color: #000000;
        transform: translate(-2px, -2px);
        box-shadow: 4px 4px 0px #000000;
    }

    .auth-footer {
        text-align: center;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e4e4e7;
        font-size: 0.875rem;
        color: #71717a;
    }

    .auth-link {
        color: #000000;
        font-weight: 600;
        text-decoration: none;
        border-bottom: 1px solid transparent;
        transition: all 0.2s ease;
    }

    .auth-link:hover {
        border-bottom-color: #000000;
    }

    /* Responsive */
    @media (max-width: 480px) {
        .auth-card {
            padding: 1.5rem;
            box-shadow: 4px 4px 0px #000000;
            margin: 1rem;
        }
        .auth-title {
            font-size: 1.75rem;
        }
    }
</style>

<div class="auth-card">
    <h1 class="auth-title">Register</h1>

    <form action="/register" method="POST" novalidate>
        @csrf

        <!-- Name -->
        <div class="form-group">
            <input
                type="text"
                name="name"
                placeholder="Name"
                required
                oninvalid="this.setCustomValidity('kolum ini wajib di isi')"
                oninput="this.setCustomValidity('')"
                class="form-input"
            >
            @error('name')
                <p class="error-message">
                    <span class="error-dot"></span>
                    {{ str_contains($message, 'required') ? 'kolum ini wajib di isi' : $message }}
                </p>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <input
                type="email"
                name="email"
                placeholder="Email"
                required
                oninvalid="this.setCustomValidity('kolum ini wajib di isi')"
                oninput="this.setCustomValidity('')"
                class="form-input"
            >
            @error('email')
                <p class="error-message">
                    <span class="error-dot"></span>
                    {{ str_contains($message, 'required') ? 'kolum ini wajib di isi' : $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <input
                type="password"
                name="password"
                placeholder="Password"
                required
                oninvalid="this.setCustomValidity('kolum ini wajib di isi')"
                oninput="this.setCustomValidity('')"
                class="form-input"
            >
            @error('password')
                <p class="error-message">
                    <span class="error-dot"></span>
                    {{ str_contains($message, 'required') ? 'kolum ini wajib di isi' : $message }}
                </p>
            @enderror
        </div>

        <button type="submit" class="btn-primary">Register</button>
    </form>

    <p class="auth-footer">
        Sudah punya akun?
        <a href="/" class="auth-link">Login</a>
    </p>
</div>

@endsection