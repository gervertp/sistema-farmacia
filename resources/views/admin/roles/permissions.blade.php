@extends('layouts.admin')

@push('styles')
    <style>
        html[data-bs-theme="dark"] .card {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .stat-card {
            background: #1e293b !important;
            border-color: rgba(148, 163, 184, 0.15) !important;
        }

        html[data-bs-theme="dark"] .stat-value {
            color: #f1f5f9 !important;
        }

        html[data-bs-theme="dark"] .stat-label {
            color: #94a3b8 !important;
        }

        html[data-bs-theme="dark"] .mod-card {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .mod-card-header {
            background: #0f172a;
            color: #f1f5f9;
        }

        html[data-bs-theme="dark"] .perm-row {
            border-color: rgba(148, 163, 184, 0.06);
        }

        html[data-bs-theme="dark"] .perm-name {
            color: #e2e8f0;
        }

        .mod-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 0.8rem;
        }

        @media (min-width: 992px) {
            .mod-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (min-width: 768px) and (max-width: 991px) {
            .mod-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .mod-card {
            background: #fff;
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 12px;
            overflow: hidden;
        }

        .mod-card-header {
            padding: 10px 14px;
            font-weight: 600;
            font-size: 13px;
            background: #f8fafc;
            border-bottom: 1px solid rgba(148, 163, 184, 0.15);
        }

        .perm-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 7px 14px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.08);
        }

        .perm-row:last-child {
            border-bottom: none;
        }

        .perm-name {
            font-size: 12px;
        }

        .form-switch {
            padding-left: 2.8em;
            margin-bottom: 0;
        }

        .form-switch .form-check-input {
            width: 2.4em;
            height: 1.3em;
            cursor: pointer;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .stat-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
        }

        .header-role {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-role .role-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #fff;
            flex-shrink: 0;
        }

        .header-role .role-icon i {
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
        }
    </style>
@endpush

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="header-role">
                <div class="role-icon bg-info"><i class="bi bi-shield-check"></i></div>
                <div>
                    <h3 class="mb-0">ROL: {{ $role->name }}</h3>
                    <p class="text-muted mb-0">Activa/desactiva permisos con los switches</p>
                </div>
            </div>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Volver a roles
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 col-6 mb-3">
            <div class="card stat-card border-start border-info border-4">
                <div class="card-body text-center py-3">
                    <div class="stat-value">{{ \Spatie\Permission\Models\Permission::count() }}</div>
                    <div class="stat-label">Total permisos</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card stat-card border-start border-success border-4">
                <div class="card-body text-center py-3">
                    <div class="stat-value" id="countModulos">{{ count($modulos) }}</div>
                    <div class="stat-label">Módulos</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card stat-card border-start border-primary border-4">
                <div class="card-body text-center py-3">
                    <div class="stat-value" id="countAsignados">{{ count($permisosRol) }}</div>
                    <div class="stat-label">Asignados</div>
                </div>
            </div>
        </div>


        <div class="col-md-3 col-6 mb-3">
            <div class="card stat-card border-start border-warning border-4">
                <div class="card-body text-center py-3">
                    <div class="stat-value" id="countNoAsignados">
                        {{ \Spatie\Permission\Models\Permission::count() - count($permisosRol) }}</div>
                    <div class="stat-label">No asignados</div>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="mod-grid">
            @foreach ($modulos as $moduloNombre => $permisos)
                @php $asignados = collect($permisos)->filter(fn($p) => in_array($p, $permisosRol))->count(); @endphp
                <div class="mod-card">
                    <div class="mod-card-header d-flex justify-content-between align-items-center">
                        <span>{{ $moduloNombre }}</span>
                        <span
                            class="badge {{ $asignados === count($permisos) ? 'bg-success' : ($asignados > 0 ? 'bg-warning text-dark' : 'bg-secondary') }}">
                            {{ $asignados }}/{{ count($permisos) }}
                        </span>
                    </div>
                    @foreach ($permisos as $permiso)
                        <div class="perm-row">
                            <span class="perm-name">{{ $permiso }}</span>
                            <div class="form-check form-switch">
                                <input class="form-check-input perm-toggle" type="checkbox" data-role="{{ $role->id }}"
                                    data-permiso="{{ $permiso }}"
                                    {{ in_array($permiso, $permisosRol) ? 'checked' : '' }}>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var csrf = document.querySelector('meta[name="csrf-token"]');
            var token = csrf ? csrf.getAttribute('content') : '';

            document.querySelectorAll('.perm-toggle').forEach(function(el) {
                el.addEventListener('change', function() {
                    var roleId = this.dataset.role;
                    var permiso = this.dataset.permiso;
                    var checked = this.checked;
                    var row = this.closest('.perm-row');

                    this.disabled = true;

                    fetch('{{ url('/admin/roles') }}/' + roleId + '/permisos/toggle', {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                permiso: permiso
                            })
                        })
                        .then(function(r) {
                            if (!r.ok) {
                                return r.text().then(function(t) {
                                    throw new Error(t.substring(0, 200));
                                });
                            }
                            return r.json();
                        })
                        .then(function(data) {
                            if (!data.success) {
                                el.checked = !checked;
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: data.message,
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            } else {
                                updateCounters(data.action);
                                updateModuleBadge(permiso, checked);
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'success',
                                    title: checked ? 'Permiso agregado' :
                                        'Permiso quitado',
                                    text: permiso,
                                    timer: 1800,
                                    showConfirmButton: false
                                });
                            }
                        })
                        .catch(function(err) {
                            el.checked = !checked;
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: err.message || 'Error de conexión',
                                timer: 2500,
                                showConfirmButton: false
                            });
                        })
                        .finally(function() {
                            el.disabled = false;
                        });
                });
            });

            function updateCounters(action) {
                var asignados = document.getElementById('countAsignados');
                var noAsignados = document.getElementById('countNoAsignados');
                if (!asignados || !noAsignados) return;

                var current = parseInt(asignados.textContent);
                var noCurr = parseInt(noAsignados.textContent);

                if (action === 'added') {
                    asignados.textContent = current + 1;
                    noAsignados.textContent = noCurr - 1;
                } else {
                    asignados.textContent = current - 1;
                    noAsignados.textContent = noCurr + 1;
                }
            }

            function updateModuleBadge(permiso, checked) {
                var cards = document.querySelectorAll('.mod-card');
                cards.forEach(function(card) {
                    var rows = card.querySelectorAll('.perm-row');
                    rows.forEach(function(row) {
                        var name = row.querySelector('.perm-name');
                        if (name && name.textContent.trim() === permiso) {
                            var badge = card.querySelector('.badge');
                            if (badge) {
                                var parts = badge.textContent.split('/');
                                var current = parseInt(parts[0]);
                                var total = parseInt(parts[1]);
                                var nuevo = checked ? current + 1 : current - 1;
                                badge.textContent = nuevo + '/' + total;
                                if (nuevo === total) {
                                    badge.className = 'badge bg-success';
                                } else if (nuevo > 0) {
                                    badge.className = 'badge bg-warning text-dark';
                                } else {
                                    badge.className = 'badge bg-secondary';
                                }
                            }
                        }
                    });
                });
            }
        });
    </script>
@endpush
