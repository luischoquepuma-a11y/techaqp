<x-app-layout>
    <x-slot name="title">Usuarios</x-slot>
    <x-slot name="header">
        <div>
            <div class="aqp-eyebrow">Administración</div>
            <h1 class="aqp-page-title">Usuarios</h1>
            <p class="aqp-page-subtitle">Gestiona cuentas, credenciales y permisos de acceso.</p>
        </div>
        <a href="{{ route('users.create') }}" class="aqp-button aqp-button-primary">
            <x-icon name="plus" class="w-4 h-4" />
            Nuevo usuario
        </a>
    </x-slot>

    <div class="aqp-page">
        <div class="aqp-container">
            @if(session('success'))
                <div class="aqp-alert aqp-alert-success">
                    <x-icon name="check" class="w-5 h-5 shrink-0" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="aqp-alert aqp-alert-error">
                    <x-icon name="alert" class="w-5 h-5 shrink-0" />
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="aqp-alert aqp-alert-error">
                    <x-icon name="alert" class="w-5 h-5 shrink-0" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <div class="aqp-stat-grid mb-5">
                <div class="aqp-stat">
                    <span class="aqp-stat-value">{{ $users->count() }}</span>
                    <span class="aqp-stat-label">Usuarios registrados</span>
                </div>
                <div class="aqp-stat">
                    <span class="aqp-stat-value">{{ $users->where('role', 'admin')->count() }}</span>
                    <span class="aqp-stat-label">Administradores</span>
                </div>
                <div class="aqp-stat">
                    <span class="aqp-stat-value">{{ $users->where('role', 'user')->count() }}</span>
                    <span class="aqp-stat-label">Clientes</span>
                </div>
            </div>

            @if($users->isEmpty())
                <div class="aqp-card aqp-empty">
                    <div class="aqp-empty-icon"><x-icon name="users" class="w-8 h-8" /></div>
                    <h3>Aún no hay usuarios</h3>
                    <p>Crea la primera cuenta para comenzar a gestionar el acceso a Tech AQP.</p>
                    <a href="{{ route('users.create') }}" class="aqp-button aqp-button-primary">Crear usuario</a>
                </div>
            @else
                <div class="aqp-table-wrap">
                    <table class="aqp-table aqp-user-table">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Pedidos</th>
                                <th>Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                @php
                                    $initials = collect(explode(' ', $user->name))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                        ->implode('');
                                @endphp
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <span class="aqp-avatar">{{ $initials }}</span>
                                            <div>
                                                <div class="aqp-table-title">{{ $user->name }}</div>
                                                <div class="aqp-table-subtitle">
                                                    ID #{{ $user->id }}
                                                    @if(Auth::id() === $user->id) · Tu cuenta @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="aqp-status {{ $user->isAdmin() ? 'aqp-status-success' : 'aqp-status-info' }}">
                                            {{ $user->isAdmin() ? 'Administrador' : 'Cliente' }}
                                        </span>
                                    </td>
                                    <td>{{ $user->orders_count }}</td>
                                    <td>{{ $user->created_at?->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="flex items-center gap-4">
                                            <a href="{{ route('users.edit', $user) }}" class="aqp-action-link">
                                                <x-icon name="edit" class="w-4 h-4" />
                                                Editar
                                            </a>

                                            @if(Auth::id() !== $user->id)
                                                <form action="{{ route('users.destroy', $user) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('¿Eliminar este usuario? También se eliminarán su carrito y sus pedidos. Esta acción no se puede deshacer.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="aqp-action-link aqp-action-danger">
                                                        <x-icon name="trash" class="w-4 h-4" />
                                                        Eliminar
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-[.68rem] font-bold text-slate-400">Sesión actual</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
