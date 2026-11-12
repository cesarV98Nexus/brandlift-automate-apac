<x-layouts.base :title="__('Acceso') . ' — Brandlift Automate'">
    <x-slot:head>
    <x-stylesheet href="css/pages/login.css" />
    </x-slot:head>

    <div class="split-layout">

        <!-- Left Hero Section -->
        <div class="login-hero">
            <div class="hero-content">
                <h1 class="hero-title">
                    WPP Media Solutions <br>
                    <span style="color: var(--wpp-lime); font-size: 0.6em; display: inline-block; margin-top: 8px;">| Creative Services LATAM</span>
                </h1>
                <p class="hero-subtitle">
                    {{ __('Crea fácilmente tus creativos Brandlift y obtén al instante los tags listos para tus DSPs. Optimiza tu flujo de trabajo y ahorra horas de comunicación.') }}
                </p>
            </div>
        </div>

        <!-- Right Form Section -->
        <div class="login-side">
            <div class="form-container">
                <div style="display: flex; justify-content: flex-end; margin-bottom: 16px;">
                    <x-locale-switcher />
                </div>
                <div class="form-header">
                    <h2>{{ __('¡Bienvenido!') }}</h2>
                    <p>{{ __('Ingresa tu correo corporativo') }}</p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success" style="margin-bottom: 24px;">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error" style="margin-bottom: 24px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.send') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="email">{{ __('Correo electrónico') }}</label>
                        <input type="email" id="email" name="email" placeholder="usuario@wppmedia.com" required autofocus autocomplete="email">
                    </div>

                    <button type="submit" class="btn-login">{{ __('Ingresar ahora') }}</button>
                </form>
            </div>
        </div>

    </div>
</x-layouts.base>
