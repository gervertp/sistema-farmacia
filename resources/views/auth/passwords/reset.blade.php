@extends('layouts.admin')

@push('styles')
    <style>
        @import url('https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700&display=swap');

        .auth-shell {
            font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif;
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            border-radius: 1.5rem;
            border: 1px solid rgba(148,163,184,0.2);
            background: #fff;
            box-shadow: 0 24px 60px rgba(15,23,42,0.1);
            overflow: hidden;
        }

        html[data-bs-theme="dark"] .auth-card {
            background: #1e293b;
            border-color: rgba(148,163,184,0.12);
        }

        .auth-header {
            padding: 2rem 2rem 1rem;
            text-align: center;
        }

        .auth-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.75rem;
            font-size: 1.6rem;
            background: rgba(16,185,129,0.1);
            color: #10b981;
        }

        .auth-header h4 {
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.25rem;
        }

        html[data-bs-theme="dark"] .auth-header h4 { color: #f1f5f9; }

        .auth-header p {
            color: #64748b;
            font-size: 0.88rem;
            margin-bottom: 0;
        }

        html[data-bs-theme="dark"] .auth-header p { color: #94a3b8; }

        .auth-body {
            padding: 0 2rem 2rem;
        }

        .auth-body .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #0f172a;
        }

        html[data-bs-theme="dark"] .auth-body .form-label { color: #e2e8f0; }

        .auth-body .form-control {
            border-radius: 0.7rem;
            padding: 0.6rem 0.9rem;
        }

        .auth-footer {
            text-align: center;
            padding: 1rem 2rem;
            border-top: 1px solid rgba(148,163,184,0.1);
            font-size: 0.88rem;
        }

        html[data-bs-theme="dark"] .auth-footer {
            border-color: rgba(148,163,184,0.08);
            color: #94a3b8;
        }

        .auth-footer a {
            font-weight: 600;
            text-decoration: none;
        }
    </style>
@endpush

@section('content')
    <div class="auth-shell">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon">
                    <i class="bi bi-key-fill"></i>
                </div>
                <h4>Nueva contraseña</h4>
                <p>Ingresa tu nueva contraseña y confírmala.</p>
            </div>

            <div class="auth-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $email ?? '') }}" placeholder="tu@correo.com"
                            readonly onfocus="this.removeAttribute('readonly')" required>
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nueva contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control"
                                placeholder="Mínimo 6 caracteres" required autofocus>
                        </div>
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirmar contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Repite la contraseña" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-lg me-1"></i>Restablecer contraseña
                    </button>
                </form>
            </div>

            <div class="auth-footer">
                <a href="{{ route('login') }}"><i class="bi bi-arrow-left me-1"></i>Volver al inicio de sesión</a>
            </div>
        </div>
    </div>
@endsection
