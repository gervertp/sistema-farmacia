@extends('layouts.admin')

@push('styles')
    <style>
        @import url('https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700&display=swap');

        .error-shell {
            font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif;
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .error-code {
            font-size: 10rem;
            font-weight: 800;
            line-height: 1;
            background: linear-gradient(135deg, #f97316, #ef4444);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .error-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2.5rem;
            background: rgba(239,68,68,0.12);
            color: #ef4444;
        }

        .error-title {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #0f172a;
        }

        html[data-bs-theme="dark"] .error-title { color: #f1f5f9; }

        .error-desc {
            color: #64748b;
            max-width: 480px;
            margin: 0 auto 1.5rem;
            font-size: 0.95rem;
        }

        html[data-bs-theme="dark"] .error-desc { color: #94a3b8; }

        .error-actions {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .error-divider {
            width: 60px;
            height: 3px;
            border-radius: 3px;
            background: #ef4444;
            margin: 1rem auto;
        }
    </style>
@endpush

@section('content')
    <div class="error-shell">
        <div>
            <div class="error-code">403</div>
            <div class="error-icon">
                <i class="bi bi-shield-lock"></i>
            </div>
            <h2 class="error-title">Acceso denegado</h2>
            <div class="error-divider"></div>
            <p class="error-desc">
                No tienes los permisos necesarios para acceder a esta sección.
                Si crees que esto es un error, contacta al administrador del sistema.
            </p>
            <div class="error-actions">
                <a href="{{ url('/home') }}" class="btn btn-primary">
                    <i class="bi bi-house-door me-1"></i>Ir al inicio
                </a>
                <a href="javascript:history.back()" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>
        </div>
    </div>
@endsection
