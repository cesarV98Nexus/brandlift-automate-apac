<x-layouts.app :title="__('Usuarios') . ' — Brandlift Automate'" :header="__('Gestión de usuarios')" active="users">
    <x-slot:head>
    <x-stylesheet href="css/pages/users-index.css" />
    </x-slot:head>

                <div class="content-wrapper">
            <div class="header">
                <h1>{{ __('Gestión de usuarios') }}</h1>
                <a href="{{ route('users.create') }}" class="btn-nav">+ {{ __('Nuevo usuario') }}</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="page-card">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('Nombre') }}</th>
                            <th>{{ __('Correo') }}</th>
                            <th>{{ __('Rol') }}</th>
                            <th>{{ __('Mercados asociados') }}</th>
                            <th>{{ __('Estado') }}</th>
                            <th>{{ __('Última conexión') }}</th>
                            <th>{{ __('Acceso directo') }}</th>
                            <th>{{ __('Acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>
                                <strong>{{ $user->name }}</strong>
                            </td>
                            <td style="color: var(--text-secondary)">{{ $user->email }}</td>
                            <td>
                                <span class="role-badge" style="{{ $user->role === 'admin' ? 'background: #e0f2fe; color: #0369a1; border-color: #bae6fd;' : ($user->role === 'local' ? 'background: #f0fdf4; color: #15803d; border-color: #bbf7d0;' : 'background: #faf5ff; color: #7e22ce; border-color: #f3e8ff;') }}">
                                    {{ __(ucfirst($user->role)) }}
                                </span>
                            </td>
                            <td>
                                @if($user->role === 'admin')
                                    <span style="font-size: 12px; color: var(--text-muted); font-style: italic;">{{ __('Todos (Global)') }}</span>
                                @elseif(!empty($user->assigned_markets))
                                    <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                        @foreach($user->assigned_markets as $mkt)
                                            <span style="background: var(--bg-secondary); border: 1px solid var(--border-input); padding: 2px 6px; border-radius: 4px; font-size: 11px; font-weight: 600;">
                                                {{ $mkt }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span style="color: var(--text-muted); font-size: 12px;">{{ __('Ninguno') }}</span>
                                @endif
                            </td>
                            <td>
                                @if(($user->status ?? 'active') === 'active')
                                    <span style="display: inline-flex; align-items: center; gap: 4px; background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 3px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600;">
                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #10b981;"></span>
                                        {{ __('Activo') }}
                                    </span>
                                @else
                                    <span style="display: inline-flex; align-items: center; gap: 4px; background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 3px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600;">
                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #ef4444;"></span>
                                        {{ __('Inactivo') }}
                                    </span>
                                @endif
                            </td>
                            <td style="color: var(--text-secondary); font-size: 12px;">
                                {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : __('Sin registro') }}
                            </td>
                            <td>
                                @if($user->login_token)
                                    <button type="button" class="btn-submit" onclick="copyLoginLink('{{ route('login.token', $user->login_token) }}', this)" style="padding: 4px 8px; font-size: 11px; background: var(--bg-secondary); color: var(--wpp-navy); border: 1px solid var(--border-input);">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 4px;"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                        {{ __('Copiar link') }}
                                    </button>
                                @else
                                    <span style="color: var(--text-muted); font-size: 11px;">-</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px;">
                                    <a href="{{ route('users.edit', $user) }}" class="btn-submit" style="padding: 4px 8px; font-size: 11px; height: auto;">{{ __('Editar') }}</a>
                                    @if(auth()->id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm(@js(__('¿Estás seguro de eliminar a este usuario?')));">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger" style="padding: 4px 8px; font-size: 11px;">{{ __('Eliminar') }}</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @if($users->isEmpty())
                        <tr>
                            <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 40px;">{{ __('No hay usuarios registrados.') }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <x-slot:scripts>
    <script>
        function copyLoginLink(url, btn) {
            navigator.clipboard.writeText(url).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = @js('✓ ' . __('¡Copiado!'));
                btn.style.background = '#dcfce7';
                btn.style.color = '#15803d';
                setTimeout(() => {
                    btn.innerHTML = orig;
                    btn.style.background = 'var(--bg-secondary)';
                    btn.style.color = 'var(--wpp-navy)';
                }, 2000);
            });
        }
    </script>
    </x-slot:scripts>
</x-layouts.app>
