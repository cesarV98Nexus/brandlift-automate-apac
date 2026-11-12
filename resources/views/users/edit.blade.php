<x-layouts.app :title="__('Editar usuario') . ' — Brandlift Automate'" :header="__('Editar usuario')" active="users">
    <x-slot:head>
    <x-stylesheet href="css/pages/users-edit.css" />
    </x-slot:head>

        <div class="form-wrapper">
            <a href="{{ route('users.index') }}" class="back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                {{ __('Volver a usuarios') }}
            </a>

            <div class="header">
                <h1>{{ __('Editar usuario') }}</h1>
            </div>

            <div class="page-card">
                @if ($errors->any())
                    <div class="alert alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="name">{{ __('Nombre completo') }}</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="{{ __('Ej: Juan Perez') }}" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="email">{{ __('Correo electrónico') }} (@wppmedia.com)</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="usuario@wppmedia.com" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="role">{{ __('Rol en la plataforma') }}</label>
                        <select id="role" name="role" required onchange="toggleMarketSelect()">
                            <option value="">{{ __('Selecciona un rol...') }}</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>{{ __('Administrador (acceso total)') }}</option>
                            <option value="local" {{ in_array(old('role', $user->role), ['local', 'mercado']) ? 'selected' : '' }}>{{ __('Local (acceso por mercado/s asignados)') }}</option>
                            <option value="diseñador" {{ in_array(old('role', $user->role), ['diseñador', 'disenador']) ? 'selected' : '' }}>{{ __('Diseñador') }}</option>
                        </select>
                    </div>

                    <div class="form-group" id="market-group" style="{{ in_array(old('role', $user->role), ['local', 'mercado']) ? 'display: block;' : 'display: none;' }} margin-bottom: 20px;">
                        <label style="margin-bottom: 10px;">{{ __('Mercados asociados') }} <span style="font-weight: normal; color: var(--text-muted);">{{ __('(puedes seleccionar uno o varios)') }}</span></label>
                        <x-market-checkboxes :selected="(array) old('markets', $user->assigned_markets)" />
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label for="status">{{ __('Estado de la cuenta') }}</label>
                        <select id="status" name="status" required>
                            <option value="active" {{ old('status', $user->status ?? 'active') === 'active' ? 'selected' : '' }}>{{ __('Activo') }}</option>
                            <option value="inactive" {{ old('status', $user->status ?? 'active') === 'inactive' ? 'selected' : '' }}>{{ __('Inactivo') }}</option>
                        </select>
                    </div>

                    @if($user->login_token)
                    <div class="form-group" style="margin-bottom: 24px; background: var(--bg-secondary); border: 1px dashed var(--border-input); border-radius: var(--radius-sm); padding: 16px;">
                        <label style="font-weight: 600; color: var(--wpp-navy); margin-bottom: 6px;">{{ __('Enlace de Acceso Directo') }}</label>
                        <p style="font-size: 12px; color: var(--text-secondary); margin: 0 0 10px 0;">{{ __('Este enlace permite ingresar a la plataforma directamente sin solicitar magic link por correo:') }}</p>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <input type="text" readonly value="{{ route('login.token', $user->login_token) }}" style="font-family: monospace; font-size: 12px; background: white;" id="tokenUrlInput">
                            <button type="button" class="btn-submit" onclick="copyTokenLink()" style="width: auto; padding: 10px 16px; margin: 0; white-space: nowrap;" id="btnCopyToken">{{ __('Copiar') }}</button>
                        </div>
                    </div>
                    @endif

                    <button type="submit" class="btn-submit">{{ __('Guardar cambios') }}</button>
                </form>

                @if($user->login_token)
                <form action="{{ route('users.regenerate-token', $user) }}" method="POST" style="margin-top: 14px;" onsubmit="return confirm(@js(__('¿Regenerar el token invalidará el enlace anterior. Continuar?')));">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: var(--text-muted); text-decoration: none; font-size: 12px; cursor: pointer; padding: 0;">
                        ↻ {{ __('Regenerar token de acceso directo') }}
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    <x-slot:scripts>
    <script>
        function toggleMarketSelect() {
            const role = document.getElementById('role').value;
            const marketGroup = document.getElementById('market-group');
            if (role === 'local' || role === 'mercado') {
                marketGroup.style.display = 'block';
            } else {
                marketGroup.style.display = 'none';
            }
        }

        function copyTokenLink() {
            const input = document.getElementById('tokenUrlInput');
            input.select();
            navigator.clipboard.writeText(input.value).then(() => {
                const btn = document.getElementById('btnCopyToken');
                const orig = btn.innerHTML;
                btn.innerHTML = @js('✓ ' . __('¡Copiado!'));
                setTimeout(() => { btn.innerHTML = orig; }, 2000);
            });
        }
    </script>
    </x-slot:scripts>
</x-layouts.app>
