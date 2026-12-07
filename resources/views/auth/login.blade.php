@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/auth.css') }}">
    <style>
        @import url('https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap');

        :root {
            --login-ink: #0f172a;
            --login-muted: #64748b;
            --login-soft: #cbd5e1;
            --login-primary: #334ea2;
            --login-primary-strong: #263f8d;
        }

        #auth {
            min-height: 100vh;
            font-family: 'Manrope', ui-sans-serif, system-ui, sans-serif;
            background: linear-gradient(165deg, #e2e8f0 0%, #e9eef8 55%, #dbe5f5 100%);
        }

        #auth #auth-left {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: radial-gradient(circle at 15% 10%, rgba(148, 163, 184, 0.22), transparent 45%);
        }

        #auth .login-panel {
            width: min(560px, 100%);
            border-radius: 1.35rem;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: rgba(248, 250, 252, 0.84);
            backdrop-filter: blur(7px);
            box-shadow: 0 22px 48px rgba(15, 23, 42, 0.14);
            padding: 2rem;
        }

        #auth .brand-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        #auth .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
        }

        #auth .brand-logo img {
            height: 2rem;
            width: auto;
        }

        #auth .brand-name {
            color: var(--login-ink);
            font-weight: 800;
            font-size: 1.08rem;
        }

        #auth .brand-chip {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.7rem;
            border-radius: 999px;
            background: rgba(51, 78, 162, 0.12);
            color: var(--login-primary);
            font-size: 0.78rem;
            font-weight: 700;
        }

        #auth .login-panel .auth-title {
            color: #20356f;
            font-size: clamp(2.2rem, 4vw, 3.2rem);
            line-height: 1.08;
            margin-bottom: 0.45rem;
            letter-spacing: -0.02em;
        }

        #auth .login-panel .auth-subtitle {
            color: var(--login-muted);
            font-size: 1.07rem;
            line-height: 1.5;
            margin-bottom: 1.45rem !important;
        }

        #auth .login-panel .form-control.form-control-xl {
            border-radius: 0.72rem;
            border: 1px solid var(--login-soft);
            padding-left: 2.5rem;
            background: rgba(255, 255, 255, 0.92);
            height: 3.2rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        #auth .login-panel .form-control.form-control-xl:focus {
            border-color: #8ea2d8;
            box-shadow: 0 0 0 0.22rem rgba(51, 78, 162, 0.16);
        }

        #auth .login-panel .form-control-icon {
            color: #64748b;
        }

        #auth .login-submit {
            border: 0;
            border-radius: 0.8rem;
            background: linear-gradient(120deg, var(--login-primary), var(--login-primary-strong));
            color: #fff;
            font-weight: 700;
            letter-spacing: 0.01em;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        #auth .login-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(38, 63, 141, 0.28);
        }

        #auth .login-links {
            margin-top: 1.6rem !important;
        }

        #auth .login-links p {
            margin-bottom: 0.6rem;
            color: var(--login-muted);
        }

        #auth #auth-right {
            position: relative;
            min-height: 100vh;
            background: linear-gradient(rgba(15, 23, 42, 0.3), rgba(15, 23, 42, 0.22)),
                url('{{ asset('images/login.jpg') }}') center / cover no-repeat !important;
            overflow: hidden;
        }

        #auth #auth-right::after {
            content: '';
            position: absolute;
            inset: auto 0 0 0;
            height: 38%;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.58), rgba(15, 23, 42, 0));
        }

        #auth .auth-right-overlay {
            position: absolute;
            z-index: 2;
            left: 2rem;
            right: 2rem;
            bottom: 2rem;
            color: #e2e8f0;
        }

        #auth .auth-right-overlay h2 {
            margin: 0 0 0.45rem;
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.01em;
        }

        #auth .auth-right-overlay p {
            margin: 0;
            font-size: 0.98rem;
            color: rgba(226, 232, 240, 0.9);
            max-width: 520px;
        }

        @media (max-width: 991.98px) {
            #auth #auth-left {
                min-height: auto;
                padding: 1.2rem;
            }

            #auth .login-panel {
                padding: 1.35rem;
                border-radius: 1rem;
            }
        }

        @media (max-width: 460px) {
            #auth .brand-chip {
                display: none;
            }
        }
    </style>
@endpush

@section('content')
    <div id="auth">
        <div class="row h-100 g-0">
            <div class="col-lg-5 col-12">
                <div id="auth-left" class="px-4 px-lg-5 py-5">
                    <div class="login-panel">

                        <h1 class="auth-title" style="text-align: center;">Sis Farmacia</h1>

                        <p>Inicia sesión para acceder a tu panel de control</p>
                        <hr>
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="form-group position-relative has-icon-left mb-4">
                                <input id="email" type="email"
                                    class="form-control form-control-xl @error('email') is-invalid @enderror" name="email"
                                    value="{{ old('email') }}" placeholder="{{ __('Email Address') }}" required
                                    autocomplete="email" autofocus>
                                <div class="form-control-icon">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                @error('email')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group position-relative has-icon-left mb-4">
                                <input id="password" type="password"
                                    class="form-control form-control-xl @error('password') is-invalid @enderror"
                                    name="password" placeholder="{{ __('Password') }}" required
                                    autocomplete="current-password">
                                <div class="form-control-icon">
                                    <i class="bi bi-shield-lock"></i>
                                </div>
                                @error('password')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-check form-check-lg d-flex align-items-end mb-3">
                                <input class="form-check-input me-2" type="checkbox" name="remember" id="remember"
                                    {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-gray-600" for="remember">
                                    Recordarme
                                </label>
                            </div>

                            <button type="submit" class="btn login-submit btn-block btn-lg mt-4">
                                Ingresar
                            </button>
                        </form>

                        <div class="text-center text-lg fs-6 login-links">
                            @if (Route::has('register'))
                                <p class="text-gray-600">
                                    ¿No tienes una cuenta?
                                    <a href="{{ route('register') }}" class="font-bold">Registrarse</a>
                                </p>
                            @endif

                            @if (Route::has('password.request'))
                                <p>
                                    <a class="font-bold" href="{{ route('password.request') }}">¿Olvidaste tu
                                        contraseña?</a>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right">
                    <div class="auth-right-overlay">
                        <h1 style="color:white">Gestion inteligente para tu farmacia</h1>
                        <p>Controla inventario, compras y alertas de vencimiento en una sola plataforma.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/static/js/initTheme.js') }}"></script>
@endpush
