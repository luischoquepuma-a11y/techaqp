@php($editing = isset($user))

<div class="aqp-form-grid">
    <div class="aqp-form-full">
        <label for="name" class="aqp-label">Nombre completo</label>
        <input id="name"
               type="text"
               name="name"
               value="{{ old('name', $editing ? $user->name : '') }}"
               class="aqp-field"
               placeholder="Ej. María Quispe"
               autocomplete="name"
               required>
        @error('name') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="aqp-label">Correo electrónico</label>
        <input id="email"
               type="email"
               name="email"
               value="{{ old('email', $editing ? $user->email : '') }}"
               class="aqp-field"
               placeholder="usuario@ejemplo.com"
               autocomplete="email"
               required>
        @error('email') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="role" class="aqp-label">Rol del usuario</label>
        <select id="role" name="role" class="aqp-select" required>
            <option value="user" @selected(old('role', $editing ? $user->role : 'user') === 'user')>Cliente</option>
            <option value="admin" @selected(old('role', $editing ? $user->role : 'user') === 'admin')>Administrador</option>
        </select>
        <p class="aqp-help">Los administradores pueden gestionar productos, categorías y usuarios.</p>
        @error('role') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password" class="aqp-label">{{ $editing ? 'Nueva contraseña' : 'Contraseña' }}</label>
        <input id="password"
               type="password"
               name="password"
               class="aqp-field"
               autocomplete="new-password"
               {{ $editing ? '' : 'required' }}>
        <p class="aqp-help">
            {{ $editing ? 'Déjala vacía para conservar la contraseña actual.' : 'Debe tener al menos 8 caracteres.' }}
        </p>
        @error('password') <p class="aqp-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password_confirmation" class="aqp-label">Confirmar contraseña</label>
        <input id="password_confirmation"
               type="password"
               name="password_confirmation"
               class="aqp-field"
               autocomplete="new-password"
               {{ $editing ? '' : 'required' }}>
    </div>
</div>
