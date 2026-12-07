@extends('layouts.admin')

@push('styles')
    <style>
        html[data-bs-theme="dark"] .card {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .form-label {
            color: #f1f5f9;
        }

        html[data-bs-theme="dark"] .form-control,
        html[data-bs-theme="dark"] .form-select {
            background: #0f172a;
            border-color: rgba(148, 163, 184, 0.2);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .list-group-item {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.1);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .list-group-item strong {
            color: #f1f5f9;
        }

        .avatar-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #2563eb;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 700;
        }
    </style>
@endpush

@section('content')
    <div class="page-heading">
        <h3>Mi perfil</h3>
        <p class="text-muted">Gestiona tu información personal y cambia tu contraseña.</p>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body pt-4 pb-4">
                    <div class="avatar-circle mx-auto mb-3">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h5 class="mb-1">{{ $user->name }}</h5>
                    <p class="text-muted mb-1">{{ $user->email }}</p>
                    @if ($user->empleado)
                        <span class="badge bg-info text-dark">{{ $user->empleado->profesion ?? 'Empleado' }}</span>
                        @if ($user->empleado->sucursal)
                            <span class="badge bg-secondary">{{ $user->empleado->sucursal->nombre }}</span>
                        @endif
                    @endif
                    <hr>
                    <small class="text-muted d-block">Roles:</small>
                    @foreach ($user->getRoleNames() as $role)
                        <span class="badge bg-primary me-1">{{ $role }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Información personal</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre de usuario <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $user->email) }}" required>
                            </div>

                            @if ($user->empleado)
                                <div class="col-md-6">
                                    <label class="form-label">Nombres</label>
                                    <input type="text" name="nombres" class="form-control"
                                        value="{{ old('nombres', $user->empleado->nombres) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Apellidos</label>
                                    <input type="text" name="apellidos" class="form-control"
                                        value="{{ old('apellidos', $user->empleado->apellidos) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Teléfono</label>
                                    <input type="text" name="telefono" class="form-control"
                                        value="{{ old('telefono', $user->empleado->telefono) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Sucursal asignada</label>
                                    <select name="sucursal_id" class="form-select">
                                        <option value="">Sin sucursal</option>
                                        @foreach ($sucursales as $s)
                                            <option value="{{ $s->id }}"
                                                {{ old('sucursal_id', $user->empleado->sucursal_id) == $s->id ? 'selected' : '' }}>
                                                {{ $s->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Dirección</label>
                                    <input type="text" name="direccion" class="form-control"
                                        value="{{ old('direccion', $user->empleado->direccion) }}">
                                </div>
                            @endif

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Guardar
                                    cambios</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Cambiar contraseña</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Contraseña actual <span class="text-danger">*</span></label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nueva contraseña <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" required minlength="6">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Confirmar nueva contraseña <span
                                        class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" required
                                    minlength="6">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-warning"><i
                                        class="bi bi-shield-lock me-1"></i>Cambiar contraseña</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
