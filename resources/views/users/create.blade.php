<x-layouts.app :title="__('Crear usuario') . ' — Brandlift Automate'" :header="__('Crear usuario')" active="users">
    <x-slot:head>
    <x-stylesheet href="css/pages/users-create.css" />
    </x-slot:head>

        <div class="form-wrapper">
            <a href="{{ route('users.index') }}" class="back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                {{ __('Volver a usuarios') }}
            </a>

            <div class="header">
                <h1>{{ __('Crear nuevo usuario') }}</h1>
            </div>

            <div class="page-card">
                @if ($errors->any())
                    <div class="alert alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="name">{{ __('Nombre completo') }}</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="{{ __('Ej: Juan Perez') }}" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="email">{{ __('Correo electrónico') }} (@wppmedia.com)</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="usuario@wppmedia.com" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="role">{{ __('Rol en la plataforma') }}</label>
                        <select id="role" name="role" required onchange="toggleMarketSelect()">
                            <option value="">{{ __('Selecciona un rol...') }}</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>{{ __('Administrador (acceso total)') }}</option>
                            <option value="local" {{ old('role') === 'local' ? 'selected' : '' }}>{{ __('Local (acceso por mercado/s asignados)') }}</option>
                            <option value="diseñador" {{ old('role') === 'diseñador' ? 'selected' : '' }}>{{ __('Diseñador') }}</option>
                        </select>
                    </div>

                    <div class="form-group" id="market-group" style="{{ old('role') === 'local' ? 'display: block;' : 'display: none;' }} margin-bottom: 20px;">
                        <label style="margin-bottom: 10px;">{{ __('Mercados asociados') }} <span style="font-weight: normal; color: var(--text-muted);">{{ __('(puedes seleccionar uno o varios)') }}</span></label>
                        <x-market-checkboxes :selected="(array) old('markets', [])" />
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label for="status">{{ __('Estado de la cuenta') }}</label>
                        <select id="status" name="status" required>
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>{{ __('Activo') }}</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>{{ __('Inactivo') }}</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-submit">{{ __('Guardar usuario') }}</button>
                </form>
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
    </script>
    </x-slot:scripts>
</x-layouts.app>
