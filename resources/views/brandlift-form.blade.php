<x-layouts.app :title="__('Creador de brandlifts') . ' — WPP Media'" :description="__('Herramienta para crear creativos de Brandlift automáticos para Campaign Manager 360')" :header="isset($editStudy) && $editStudy ? __('Editar brandlift') : __('Crear brandlift')" active="brandlift">
    <x-slot:head>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>
    <script>window.BRANDLIFT_SUBMIT_URL = @js(route('brandlift.submit'));</script>
    <x-script src="js/shared/escape.js" />
    <x-script src="js/shared/toast.js" />
    <x-script src="js/shared/creative-template.js" />
    <x-stylesheet href="css/pages/brandlift-form.css" />
    </x-slot:head>


        @if(isset($editStudy) && $editStudy)
        <div style="background: rgba(176, 244, 103, 0.15); border: 1px solid rgba(176, 244, 103, 0.3); border-radius: var(--radius-md); padding: 12px 20px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 50%; background: var(--wpp-lime); color: var(--wpp-navy);"><span translate="no" class="material-symbols-outlined notranslate" style="font-size: 18px;">edit</span></span>
                <div style="font-size: 14px; font-weight: 700; color: var(--wpp-navy);">{{ __('Modo Edición: :name', ['name' => $editStudy->campaign_name]) }}</div>
            </div>
            <a href="/dashboard" style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: var(--radius-sm); background: #ffffff; border: 1px solid var(--border-card); color: var(--text-primary); font-size: 12px; font-weight: 600; text-decoration: none; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                {{ __('Volver al Dashboard') }}
            </a>
        </div>
        @endif

        <!-- Main Grid -->
        <div class="main-grid">
            <!-- ==================== LEFT: FORM ==================== -->
            <div>
                <div class="card">

                    <!-- Ruixen Wizard Stepper -->
                    <div class="ruixen-stepper" id="ruixen-stepper">
                        <div class="ruixen-step-item active" data-step="1" id="ruixen-step-1">
                            <div class="ruixen-step-circle-wrapper">
                                <div class="ruixen-step-halo"></div>
                                <div class="ruixen-step-circle" id="ruixen-circle-1">
                                    <span class="ruixen-step-number">1</span>
                                    <svg class="ruixen-step-check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </div>
                            </div>
                            <div class="ruixen-step-text">
                                <span class="ruixen-step-title">{{ __('Destino') }}</span>
                                <span class="ruixen-step-desc">{{ __('Plataforma de entrega') }}</span>
                            </div>
                        </div>

                        <div class="ruixen-step-connector" id="ruixen-connector-1">
                            <div class="ruixen-connector-line"></div>
                        </div>

                        <div class="ruixen-step-item pending" data-step="2" id="ruixen-step-2">
                            <div class="ruixen-step-circle-wrapper">
                                <div class="ruixen-step-halo"></div>
                                <div class="ruixen-step-circle" id="ruixen-circle-2">
                                    <span class="ruixen-step-number">2</span>
                                    <svg class="ruixen-step-check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </div>
                            </div>
                            <div class="ruixen-step-text">
                                <span class="ruixen-step-title">{{ __('Información general') }}</span>
                                <span class="ruixen-step-desc">{{ __('Configuración inicial y campaña') }}</span>
                            </div>
                        </div>

                        <div class="ruixen-step-connector" id="ruixen-connector-2">
                            <div class="ruixen-connector-line"></div>
                        </div>

                        <div class="ruixen-step-item pending" data-step="3" id="ruixen-step-3">
                            <div class="ruixen-step-circle-wrapper">
                                <div class="ruixen-step-halo"></div>
                                <div class="ruixen-step-circle" id="ruixen-circle-3">
                                    <span class="ruixen-step-number">3</span>
                                    <svg class="ruixen-step-check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </div>
                            </div>
                            <div class="ruixen-step-text">
                                <span class="ruixen-step-title">{{ __('Preguntas') }}</span>
                                <span class="ruixen-step-desc">{{ __('Configura preguntas y creativos') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Wizard Viewport -->
                    <div class="wizard-viewport">
                        <div class="wizard-track" id="wizard-track">

                            <!-- ===== STEP 1: Destino (plataforma de entrega) ===== -->
                            @php
                                $editPlatform = $editStudy?->platform;
                                $platformCards = [
                                    'zip' => [
                                        'icon' => 'folder_zip',
                                        'title' => __('ZIPs'),
                                        'description' => __('Genera los creativos HTML5 y descárgalos en un ZIP listo para subir a cualquier ad server o DSP.'),
                                        'features' => [__('Sin integraciones externas'), __('Respuestas en Google Sheets')],
                                    ],
                                    'cm360' => [
                                        'icon' => 'campaign',
                                        'title' => 'Campaign Manager 360',
                                        'description' => __('Crea la campaña, placements, creativos y anuncios en CM360 y genera los tags de medición.'),
                                        'features' => [__('Tráfico automático en CM360'), __('Tags en Excel y envío por correo')],
                                    ],
                                    'dv360' => [
                                        'icon' => 'smart_display',
                                        'title' => 'Display & Video 360',
                                        'description' => __('Envía los creativos directamente a DV360 para usarlos en tus campañas programáticas.'),
                                        'features' => [__('Carga automática de creativos en DV360')],
                                    ],
                                ];
                            @endphp
                            <div class="wizard-step active" id="step-1">
                                <div class="question-block">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label id="platform-cards-label">{{ __('¿Dónde quieres desplegar el brandlift?') }} <span class="required">*</span></label>
                                        <div class="platform-hint">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink: 0; margin-top: 2px; color: var(--accent-lime);"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                                            <span>{{ $editPlatform ? __('La plataforma no se puede cambiar al editar un brandlift.') : __('Todas las opciones generan la hoja de respuestas y los creativos HTML5; cambia solo el destino final.') }}</span>
                                        </div>
                                        <div class="platform-cards" role="radiogroup" aria-labelledby="platform-cards-label">
                                            @foreach(\App\Enums\BrandliftPlatform::cases() as $platform)
                                                @php
                                                    $card = $platformCards[$platform->value];
                                                    $isAvailable = $platform->isEnabled() && (! $editPlatform || $editPlatform === $platform);
                                                @endphp
                                                <label class="platform-card {{ $isAvailable ? '' : 'is-disabled' }}" for="platform-{{ $platform->value }}">
                                                    <input type="radio" name="bl-platform" id="platform-{{ $platform->value }}" value="{{ $platform->value }}" class="platform-radio" @checked($editPlatform === $platform) @disabled(! $isAvailable)>
                                                    <span class="platform-card-icon"><span translate="no" class="material-symbols-outlined notranslate">{{ $card['icon'] }}</span></span>
                                                    <span class="platform-card-body">
                                                        <span class="platform-card-title">
                                                            {{ $card['title'] }}
                                                            @unless($platform->isEnabled())
                                                                <span class="platform-card-soon">{{ __('Próximamente') }}</span>
                                                            @endunless
                                                        </span>
                                                        <span class="platform-card-desc">{{ $card['description'] }}</span>
                                                        <span class="platform-card-features">
                                                            @foreach($card['features'] as $feature)
                                                                <span><span translate="no" class="material-symbols-outlined notranslate">check</span>{{ $feature }}</span>
                                                            @endforeach
                                                        </span>
                                                    </span>
                                                    <span class="platform-card-check" aria-hidden="true">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="step-nav">
                                    <button type="button" class="btn-next" id="btn-next-platform" {{ $editPlatform ? '' : 'disabled' }}>
                                        <span class="ripple"></span>
                                        <span>{{ __('Siguiente') }}</span>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- ===== STEP 2: Información general ===== -->
                            <div class="wizard-step" id="step-2">
                                <div class="question-block">
                                    @php
                                        $user = auth()->user();
                                        $assignedMarkets = $user?->assigned_markets ?? [];
                                        $singleMarket = count($assignedMarkets) === 1 ? $assignedMarkets[0] : null;
                                        $isSingleMarket = !empty($singleMarket) && !$user->hasGlobalAccess();
                                        $selectedMarket = old('market', $editStudy->market ?? (session('active_market') ?? ($singleMarket ?? '')));
                                        $dpsTags = $editStudy->dps_tags ?? [];
                                        if (is_string($dpsTags)) { $dpsTags = json_decode($dpsTags, true) ?? []; }
                                        $hasDps = fn($val) => in_array(strtolower($val), array_map('strtolower', (array)$dpsTags));
                                        $qCount = (int)($editStudy->question_count ?? 1);
                                        $allMarketDefs = config('brandlift.markets');
                                        if (!empty($assignedMarkets) && !$user->hasGlobalAccess()) {
                                            $marketOptions = array_intersect_key($allMarketDefs, array_flip($assignedMarkets));
                                        } else {
                                            $marketOptions = $allMarketDefs;
                                        }
                                    @endphp
                                    <div class="form-group" style="padding-bottom: 20px; border-bottom: 1px dashed rgba(176, 244, 103, 0.2); {{ $isSingleMarket ? 'display: none;' : '' }}">
                                        <label for="bl-market-step1">{{ __('Mercado') }} <span class="required">*</span></label>
                                        <select id="bl-market-step1" class="form-select" required>
                                            <option value="" data-country="">{{ __('Selecciona un mercado...') }}</option>
                                            @foreach($marketOptions as $code => $mDef)
                                                <option value="{{ $code }}" data-country="{{ $mDef['country'] }}" {{ $selectedMarket === $code ? 'selected' : '' }}>
                                                    {{ $mDef['name'] }} ({{ $code }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @if($isSingleMarket)
                                    <input type="hidden" id="bl-market-hidden-val" value="{{ $singleMarket }}">
                                    @endif

                                    <!-- CM360 Integration Fields -->
                                    <div class="form-group" style="display:none;" data-platform-only="cm360" @if(! in_array($editPlatform?->value, ['cm360'], true)) hidden @endif>
                                        <label for="cm360-profile-id">{{ __('Profile (Agencia/Red)') }} <span id="profile-loader" style="font-size:11px; margin-left:8px; color:var(--accent-blue-light)">{{ __('Cargando...') }}</span></label>
                                        <select id="cm360-profile-id" class="form-select">
                                            <option value="">{{ __('Cargando perfiles...') }}</option>
                                        </select>
                                    </div>

                                    <div class="form-group" style="padding-bottom: 20px; border-bottom: 1px dashed rgba(176, 244, 103, 0.2); position: relative;" data-platform-only="cm360" @if(! in_array($editPlatform?->value, ['cm360'], true)) hidden @endif>
                                        <label for="cm360-advertiser-search">{{ __('Anunciante (Advertiser CM360)') }} <span class="required">*</span> <span id="advertiser-loader" style="display:none; font-size:11px; margin-left:8px; color:var(--accent-blue-light)">{{ __('Cargando...') }}</span></label>
                                        <select id="cm360-advertiser-id" class="form-select" style="display: none;" {{ !empty($editStudy) ? '' : 'disabled' }}>
                                            @if(!empty($editStudy?->client_name) || !empty($editStudy?->cm360_advertiser_id))
                                                <option value="{{ $editStudy->cm360_advertiser_id ?? '' }}" selected>
                                                    {{ $editStudy->client_name ?? __('Anunciante') }} {{ $editStudy->cm360_advertiser_id ? '('.$editStudy->cm360_advertiser_id.')' : '' }}
                                                </option>
                                            @else
                                                <option value="">{{ __('Selecciona un mercado primero...') }}</option>
                                            @endif
                                        </select>
                                        <div id="adv-combobox-wrapper" style="position: relative; width: 100%;">
                                            <input type="text" id="cm360-advertiser-search" class="form-select"
                                                placeholder="{{ !empty($editStudy?->client_name) ? ($editStudy->client_name.' '.($editStudy->cm360_advertiser_id ? '('.$editStudy->cm360_advertiser_id.')' : '')) : __('Selecciona un mercado primero...') }}"
                                                value="{{ !empty($editStudy?->client_name) ? ($editStudy->client_name.' '.($editStudy->cm360_advertiser_id ? '('.$editStudy->cm360_advertiser_id.')' : '')) : '' }}"
                                                autocomplete="off"
                                                spellcheck="false"
                                                {{ !empty($editStudy) ? '' : 'disabled' }}>
                                            <div id="cm360-adv-dropdown" class="adv-dropdown-panel"
                                                style="display: none; position: absolute; top: calc(100% + 2px); left: 0; right: 0; max-height: 260px; overflow-y: auto; background: var(--bg-input, #ffffff); border: 1px solid var(--border-input); border-radius: var(--radius-sm); box-shadow: 0 10px 24px rgba(0,0,0,0.14); z-index: 1050; padding: 4px;">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" style="display: none; padding-bottom: 20px; border-bottom: 1px dashed rgba(176, 244, 103, 0.2);" data-platform-only="cm360" @if(! in_array($editPlatform?->value, ['cm360'], true)) hidden @endif>
                                        <label for="cm360-site-id">{{ __('Medio (Site CM360)') }} <span class="required">*</span> <span id="site-loader" style="display:none; font-size:11px; margin-left:8px; color:var(--accent-blue-light)">{{ __('Cargando...') }}</span></label>
                                        <select id="cm360-site-id" class="form-select" {{ !empty($editStudy) ? '' : 'disabled' }}>
                                            @if(!empty($editStudy?->cm360_site_id))
                                                <option value="{{ $editStudy->cm360_site_id }}" selected>Site ({{ $editStudy->cm360_site_id }})</option>
                                            @else
                                                <option value="">{{ __('Selecciona un mercado primero...') }}</option>
                                            @endif
                                        </select>
                                    </div>

                                    <div class="form-group" style="padding-bottom: 20px; border-bottom: 1px dashed rgba(176, 244, 103, 0.2);" data-platform-only="zip" @if(! in_array($editPlatform?->value, ['zip'], true)) hidden @endif>
                                        <label for="bl-client-step1">{{ __('Cliente / Anunciante') }} <span class="required">*</span></label>
                                        <input type="text" id="bl-client-step1" class="form-input" value="{{ $editStudy->client_name ?? '' }}" maxlength="255" placeholder="{{ __('Ej.: Coca-Cola') }}">
                                    </div>

                                    <div class="form-group" style="padding-bottom: 20px; border-bottom: 1px dashed rgba(176, 244, 103, 0.2);">
                                        <label for="bl-campaign-name-step1">{{ __('Nombre de la campaña') }} <span class="required">*</span></label>
                                        <input type="text" id="bl-campaign-name-step1" class="form-input" value="{{ $editStudy->campaign_name ?? '' }}" placeholder="{{ __('Ej.: Campaña de verano 2026') }}" required>
                                    </div>

                                    <div class="form-group" style="padding-bottom: 20px; border-bottom: 1px dashed rgba(176, 244, 103, 0.2);">
                                        <label for="bl-campaign-objective-step1">{{ __('Objetivo de campaña') }}</label>
                                        <input type="text" id="bl-campaign-objective-step1" class="form-input" value="{{ $editStudy->campaign_objective ?? '' }}" placeholder="{{ __('Ej.: Recordación de marca, Awareness, Consideración...') }}">
                                    </div>

                                    <div class="form-row-2col" style="padding-bottom: 20px; border-bottom: 1px dashed rgba(176, 244, 103, 0.2);">
                                        <div class="form-group" style="margin-bottom: 0;">
                                            <label for="bl-investment-step1">{{ __('Inversión / bonificado') }} <span class="required">*</span></label>
                                            <div style="position: relative; display: flex; align-items: center;">
                                                <span style="position: absolute; left: 16px; color: var(--text-muted); font-weight: 600; font-size: 15px;">$</span>
                                                <input type="text" id="bl-investment-step1" class="form-input" style="padding-left: 32px;" value="{{ $editStudy->investment ?? '' }}" placeholder="{{ __('Ej: 5,000.00') }}" required>
                                            </div>
                                        </div>

                                        <div class="form-group" style="margin-bottom: 0;">
                                            <label for="bl-end-date-step1">{{ __('Fin de la campaña') }} <span class="required">*</span></label>
                                            <div style="position: relative; width: 100%; cursor: pointer;" onclick="document.getElementById('bl-end-date-step1')?.showPicker?.()">
                                                <input type="text" id="bl-end-date-visual" class="form-input" value="{{ !empty($editStudy->end_date) ? date('d/m/Y', strtotime($editStudy->end_date)) : '' }}" placeholder="-- / -- / ----" readonly style="cursor: pointer; background: var(--bg-input); pointer-events: none; color: var(--text-primary);">
                                                <input type="date" id="bl-end-date-step1" class="form-input" value="{{ $editStudy->end_date ?? '' }}" min="{{ date('Y-m-d') }}" required style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 2;" onclick="try { this.showPicker(); } catch(e) {}" onchange="
                                                    const visual = document.getElementById('bl-end-date-visual');
                                                    if(this.value) {
                                                        const today = new Date().toLocaleDateString('en-CA');
                                                        if (this.value < today) {
                                                            if (typeof showToast === 'function') {
                                                                showToast(@js(__('La fecha de finalización no puede ser una fecha pasada')), true);
                                                            }
                                                            this.value = '';
                                                            visual.value = '';
                                                            if (typeof populateSummary === 'function') populateSummary();
                                                            return;
                                                        }
                                                        const [y, m, d] = this.value.split('-');
                                                        visual.value = `${d}/${m}/${y}`;
                                                    } else {
                                                        visual.value = '';
                                                    }
                                                ">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; z-index: 1;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" style="padding-bottom: 20px; border-bottom: 1px dashed rgba(176, 244, 103, 0.2);" data-platform-only="zip cm360" @if(! in_array($editPlatform?->value, ['zip', 'cm360'], true)) hidden @endif>
                                        <label>{{ __('¿Para qué DSP requieres tags?') }}<span class="required">*</span></label>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-top: -4px; margin-bottom: 12px; line-height: 1.45; display: flex; align-items: flex-start; gap: 6px;">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink: 0; margin-top: 2px; color: var(--accent-lime);"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                                            <span>{{ __('Esto es para el click del audit de cada plataforma. En caso de TTD, Sonata, Amazon, una vez pase el audit, se debe quitar el hotspot de click.') }}</span>
                                        </div>
                                        <div class="dps-toggles-grid tag-type-options">
                                            @foreach(['DV360' => 'DV360', 'TTD' => 'TTD - The Trade Desk', 'Sonata' => 'Sonata', 'Amazon' => 'Amazon'] as $dsp => $dspLabel)
                                            <label class="dps-toggle-card">
                                                <span class="toggle-switch">
                                                    <input type="checkbox" id="dps-{{ strtolower($dsp) }}" value="{{ $dsp }}" class="dps-checkbox" {{ $hasDps($dsp) ? 'checked' : '' }}>
                                                    <span class="toggle-track">
                                                        <span class="toggle-thumb"></span>
                                                    </span>
                                                </span>
                                                <span class="dps-toggle-label">{{ $dspLabel }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Groups -->
                                    <div class="form-group" style="padding-bottom: 20px; border-bottom: 1px dashed rgba(176, 244, 103, 0.2);">
                                        <label style="display: flex; align-items: center; gap: 6px; position: relative;">
                                            {{ __('Grupos de audiencia') }}
                                            <span class="custom-tooltip" data-tooltip="{{ __('Opcional: Si tu campaña cuenta con una segmentación de audiencias, completa este campo para generar tags específicos para cada una.') }}">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                            </span>
                                        </label>
                                        <div class="groups-tag-wrapper" style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-top: 8px;">
                                            <div class="groups-container" id="groups-container">
                                                @if(!empty($editStudy?->audiences) && is_array($editStudy->audiences))
                                                    @foreach($editStudy->audiences as $audIdx => $audName)
                                                        <div class="group-item" data-group-index="{{ $audIdx }}">
                                                            <input type="text" class="group-name-input" placeholder="{{ __('Nombre de audiencia...') }}" value="{{ $audName }}" size="14">
                                                            <button type="button" class="btn-remove-group" title="{{ __('Eliminar audiencia') }}"><span translate="no" class="material-symbols-outlined notranslate" style="font-size:16px;">close</span></button>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                            <button type="button" class="btn-add-group" id="btn-add-group">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                                                {{ __('Agregar audiencia') }}
                                            </button>
                                        </div>
                                        <div id="groups-duplicate-warning" style="display: none; align-items: center; gap: 6px; margin-top: 8px; font-size: 12px; font-weight: 600; color: var(--danger-red);">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span>{{ __('No se pueden repetir los nombres de los grupos de audiencia.') }}</span>
                                        </div>
                                        <div id="groups-reserved-warning" style="display: none; align-items: center; gap: 8px; margin-top: 10px; padding: 10px 14px; background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.45); box-shadow: 0 0 12px rgba(239, 68, 68, 0.3), inset 0 0 8px rgba(239, 68, 68, 0.12); border-radius: 8px; font-size: 12.5px; font-weight: 600; color: #ef4444; line-height: 1.45;">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span>{!! __('No es necesario agregar <strong>AdExposed</strong> o <strong>Control</strong> como audiencia, ya que la plataforma las genera automáticamente por defecto.') !!}</span>
                                        </div>
                                    </div>

                                    <div class="form-group" style="border-bottom: 1px dashed rgba(176, 244, 103, 0.2);">
                                        <label for="bl-question-count">{{ __('¿Cuántas preguntas tendrá el Brandlift?') }} <span class="required">*</span></label>
                                        <select id="bl-question-count" class="form-select">
                                            @foreach(range(1, 4) as $n)
                                            <option value="{{ $n }}" {{ $qCount === $n ? 'selected' : '' }}>{{ trans_choice(':count pregunta|:count preguntas', $n) }}</option>
                                            @endforeach
                                        </select>
                                        <div id="q-count-warning" style="display:none; margin-top:12px; padding:12px; background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2); border-radius:6px; color:#b91c1c; font-size:13px; font-weight:600; gap:8px; align-items:flex-start;">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0; margin-top:2px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                            {{ __('Seleccionar más de 2 preguntas puede generar poca recordación y uso del creativo.') }}
                                        </div>
                                    </div>

                                </div>

                                <div class="step-nav">
                                    <button type="button" class="btn-back" id="btn-back-info">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                                        {{ __('Atrás') }}
                                    </button>
                                    <button type="button" class="btn-next" id="btn-next-info" disabled>
                                        <span class="ripple"></span>
                                        <span>{{ __('Siguiente') }}</span>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- ===== STEP 3: Preguntas ===== -->
                            <div class="wizard-step" id="step-3">
                                <div class="question-block">
                                    <!-- Aviso Ortografía (Gris Neón) -->
                                    <div class="spelling-notice">
                                        <span>{{ __('Revisa y valida la ortografía, signos de puntuación e idioma antes de subir la campaña.') }}</span>
                                    </div>

                                    <div id="questions-grid" class="questions-grid" style="display: grid; gap: 24px; grid-template-columns: 1fr;">

                                        @foreach([
                                            1 => __('Ej: ¿Recordás haber visto un anuncio de cápsulas La Virginia en el último tiempo?'),
                                            2 => __('Ej: ¿Cuál de las siguientes marcas de café conocés?'),
                                            3 => __('Ej: ¿Qué tan probable es que recomiendes nuestra marca?'),
                                            4 => __('Ej: ¿Dónde viste nuestro último anuncio?'),
                                        ] as $n => $placeholder)
                                        <div class="q-col" id="q-col-{{ $n }}" @if($n > 1) style="display:none;" @endif>
                                            <div style="font-weight: 600; margin-bottom: 12px; color: var(--text-primary);">{{ __('Pregunta :n', ['n' => $n]) }}</div>
                                            <div class="form-group">
                                                <label for="bl-question-{{ $n }}">{{ __('Texto de la pregunta') }} <span class="required">*</span></label>
                                                <textarea id="bl-question-{{ $n }}" class="form-textarea" placeholder="{{ $placeholder }}" rows="2" required>{{ $editStudy?->questions?->firstWhere('question_number', $n)?->question_text ?? '' }}</textarea>
                                                <div id="q-duplicate-warning-{{ $n }}" class="q-duplicate-warning" style="display: none; align-items: center; gap: 6px; margin-top: 6px; font-size: 12px; font-weight: 600; color: var(--danger-red);">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                                    <span>{{ __('Las preguntas no pueden ser iguales.') }}</span>
                                                </div>
                                            </div>
                                            <div class="form-group" style="margin-bottom: 0;">
                                                <label>{{ __('Opciones de respuesta') }} <span class="required">*</span></label>
                                                <div id="answers-container-{{ $n }}" class="answers-container"></div>
                                                <div style="margin-top: 10px;">
                                                    <button type="button" class="btn-add-answer" data-question="{{ $n }}" id="btn-add-answer-{{ $n }}">
                                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                                                        {{ __('Agregar respuesta') }}
                                                    </button>
                                                </div>
                                                <div id="answers-warning-{{ $n }}" class="answers-warning" style="display: none; align-items: center; gap: 6px; margin-top: 8px; font-size: 12px; font-weight: 600; color: var(--danger-red);">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                                    <span class="warning-text"></span>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>

                                    <!-- Color Selector placed below questions -->
                                    <div id="theme-selector-container" class="form-group disabled" style="margin-top: 24px; padding-top: 20px; border-top: 1px dashed rgba(176, 244, 103, 0.2); transition: all 0.3s ease;">
                                        <label>{{ __('Color del brandlift') }} <span class="required">*</span></label>
                                        <div style="display:flex; gap:4px; align-items:center; background:var(--bg-input); padding:4px; border-radius:20px; border:1px solid rgba(0,0,0,0.05); width: fit-content;">
                                            <button type="button" id="theme-dark" style="border:none; padding:6px 16px; border-radius:16px; font-size:13px; cursor:pointer; background:var(--wpp-navy); color:white; font-weight:600; transition:all 0.2s;">{{ __('Oscuro') }}</button>
                                            <button type="button" id="theme-light" style="border:none; padding:6px 16px; border-radius:16px; font-size:13px; cursor:pointer; background:transparent; color:var(--text-secondary); font-weight:600; transition:all 0.2s;">{{ __('Claro') }}</button>
                                        </div>
                                        <span id="theme-disabled-hint" style="font-size: 11.5px; color: var(--text-muted); display: block; margin-top: 6px;">{{ __('Completa las preguntas y respuestas para elegir el color') }}</span>
                                    </div>
                                </div>

                                <div class="step-nav">
                                    <button type="button" class="btn-back" id="btn-back-questions">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                                        {{ __('Atrás') }}
                                    </button>
                                    <button type="button" class="btn-next" id="btn-create" style="flex:2;" disabled>
                                        <span class="ripple"></span>
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                                        <span id="btn-create-text">{{ __('Crear & Cargar') }}</span>
                                    </button>
                                </div>

                                <!-- ===== DELIVERY RESULTS ===== -->
                                <div id="cm360-status" class="status-bar" style="margin-top: 18px;"></div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- ==================== RIGHT: PREVIEW ==================== -->
            <div class="preview-wrapper">
                <!-- Summary Widget -->
                <div class="card" id="summary-widget" style="margin-bottom: 18px; padding: 20px 22px;">
                    <div class="card-header" style="border-bottom: 1px solid rgba(0,0,80,0.06); padding-bottom: 10px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h2 style="font-size: 15px; font-weight: 700; color: var(--wpp-navy); margin: 0; line-height: 1.2;">{{ __('Resumen') }}</h2>
                        </div>
                        <span id="summary-stepper-badge" style="font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 12px; background: rgba(0,0,80,0.05); color: var(--wpp-navy); letter-spacing: 0.3px;">
                            {{ __('Paso :current de :total', ['current' => 1, 'total' => 3]) }}
                        </span>
                    </div>
                    <div id="summary-widget-content">
                        <!-- Generated dynamically by JS -->
                    </div>
                </div>

                <div class="card" style="margin-bottom: 24px;">
                    <div class="card-header">
                        <h2>{{ __('Vista previa') }} <small>{{ __('Previsualización de los creativos') }}</small></h2>
                    </div>

                    <div class="preview-tabs" id="preview-tabs" style="display:none;">
                        <button type="button" class="preview-tab active" data-preview="1">{{ __('Vista previa interactiva') }}</button>
                    </div>

                    <div id="preview-frame" class="preview-frame">
                        <div id="preview-placeholder" class="preview-placeholder">
                            <div class="icon"><span translate="no" class="material-symbols-outlined notranslate" style="font-size: 48px; color: var(--text-muted);">palette</span></div>
                            <p>{!! __('Digita las preguntas y respuestas<br>para ver la preview en tiempo real') !!}</p>
                        </div>
                        <div style="text-align: center; margin-bottom: 10px;">
                            <button type="button" class="btn btn-secondary btn-restart-preview" onclick="const f=document.querySelector('#preview-content-1 iframe'); if(f){const src=f.srcdoc; f.srcdoc=''; setTimeout(()=>f.srcdoc=src,10);} window.currentPreviewStep=0; document.getElementById('preview-nav-text').innerText=@js(__('Pág :n', ['n' => 1]));" style="display: none; font-size: 12px; padding: 6px 12px; align-items: center; gap: 6px; cursor: pointer; background: transparent; border: 1px solid var(--border-color); border-radius: var(--radius-sm); color: var(--text-secondary); margin: 0 auto;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                                {{ __('Reiniciar') }}
                            </button>
                        </div>
                        <div id="preview-content-1" class="preview-content"></div>
                        <div id="preview-nav-controls" style="display: none; align-items: center; justify-content: center; gap: 16px; margin-top: 24px;">
                            <button type="button" onclick="navigatePreview(-1)" style="border:1px solid var(--border-color); background:transparent; cursor:pointer; width:32px; height:32px; border-radius:16px; display:flex; align-items:center; justify-content:center; color:var(--text-secondary); transition:all 0.2s;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
                            </button>
                            <span id="preview-nav-text" style="font-size: 13px; font-weight: 600; color: var(--text-secondary); min-width: 60px; text-align: center;">{{ __('Pág :n', ['n' => 1]) }}</span>
                            <button type="button" onclick="navigatePreview(1)" style="border:1px solid var(--border-color); background:transparent; cursor:pointer; width:32px; height:32px; border-radius:16px; display:flex; align-items:center; justify-content:center; color:var(--text-secondary); transition:all 0.2s;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
                            </button>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

    <!-- AI Interactive Stepper Loading Overlay -->
    <div id="full-loading-overlay" class="ai-loading-overlay">
        <div class="ai-stepper-card">
            <!-- Header -->
            <div class="ai-stepper-header">
                <div class="ai-core-icon">
                    <div class="ai-core-ring-outer"></div>
                    <div class="ai-core-ring-inner"></div>
                    <div class="ai-core-glow"></div>
                </div>
                <div class="ai-header-content">
                    <h3 class="ai-header-title">{{ __('Creando y desplegando brandlift') }}</h3>
                    <p class="ai-header-subtitle">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #eab308; flex-shrink: 0;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        {{ __('Por favor no cierres ni recargues esta ventana para completar el proceso.') }}
                    </p>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="ai-progress-container">
                <div class="ai-progress-meta">
                    <span>{{ __('Progreso del proceso') }}</span>
                    <span id="ai-stepper-percent">0%</span>
                </div>
                <div class="ai-progress-track">
                    <div id="ai-stepper-bar-fill" class="ai-progress-fill"></div>
                </div>
            </div>

            <!-- Stepper Steps -->
            <div class="ai-stepper-list">
                @foreach([
                    1 => [__('Creación en plataforma'), __('Configuración y guardado en Google Sheets')],
                    2 => [__('Creativos & Backup'), __('Compilación HTML5 y captura de imagen de seguridad')],
                    3 => [__('Despliegue en CM360'), __('Campaña, Placements, Creativos y Anuncios')],
                    4 => [__('Tags'), __('Generación de tags y exportación de excel')],
                ] as $n => [$stepTitle, $stepDescription])
                <div class="ai-step-row pending" id="ai-step-{{ $n }}">
                    <div class="ai-step-icon"><span>{{ $n }}</span></div>
                    <div class="ai-step-info">
                        <div class="ai-step-title">{{ $n }}. <span class="ai-step-title-text">{{ $stepTitle }}</span></div>
                        <div class="ai-step-desc">{{ $stepDescription }}</div>
                    </div>
                    <span class="ai-step-status-badge pending">{{ __('Pendiente') }}</span>
                </div>
                @endforeach
            </div>

            <!-- Action Button on Finish (hidden while running) -->
            <div id="ai-modal-footer-actions" style="display: none; margin-top: 18px; gap: 10px; flex-direction: column; align-items: stretch; flex-wrap: wrap;">
                <!-- Download ZIP button (ZIP platform) -->
                <a id="ai-modal-download-zip-btn" href="#" style="display: none; background: var(--wpp-navy); color: var(--wpp-lime); border: none; padding: 11px 20px; border-radius: 12px; font-family: 'WPP', sans-serif !important; font-size: 13.5px; font-weight: 700; cursor: pointer; align-items: center; justify-content: center; gap: 8px; transition: all 0.2s ease; width: 100%; text-decoration: none; box-sizing: border-box;">
                    <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 18px; font-style: normal;">folder_zip</span>
                    {{ __('Descargar ZIP') }}
                </a>
                <!-- Download tags button -->
                <button type="button" id="ai-modal-download-tags-btn" onclick="downloadExcelTags(window.cm360TagsData, $('#bl-market-step1').value, $('#bl-client-step1').value, $('#bl-campaign-name-step1').value); showToast(@js(__('Descargando Excel de tags...')));" style="background: var(--wpp-navy); color: var(--wpp-lime); border: none; padding: 11px 20px; border-radius: 12px; font-family: 'WPP', sans-serif !important; font-size: 13.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.2s ease; width: 100%;">
                    <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 18px; font-style: normal;">download</span>
                    {{ __('Descargar tags Excel') }}
                </button>
                <!-- Send email button -->
                <button type="button" id="ai-modal-send-tags-btn" onclick="openFormSendTagsModal()" style="background: rgba(176, 244, 103, 0.15); color: var(--wpp-navy); border: 1px solid var(--wpp-lime); padding: 11px 20px; border-radius: 12px; font-family: 'WPP', sans-serif !important; font-size: 13.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.2s ease; width: 100%;">
                    <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 18px; font-style: normal;">send</span>
                    {{ __('Enviar tags por correo') }}
                </button>
                <!-- Close as plain link -->
                <a href="{{ route('dashboard') }}" id="ai-modal-close-btn" style="display: block; text-align: center; padding: 8px; color: var(--text-muted); font-family: 'WPP', sans-serif !important; font-size: 13px; font-weight: 600; text-decoration: none; transition: color 0.2s;">
                    {{ __('Finalizar e ir al dashboard') }} →
                </a>
            </div>
        </div>
    </div>

    <!-- Send Tags Email Modal in Form -->
    <div id="send-tags-modal" class="modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 80, 0.7); backdrop-filter: blur(4px); z-index: 99999; align-items: center; justify-content: center; padding: 16px;">
        <div class="modal-card" style="background: #ffffff; width: 100%; max-width: 560px; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.25); border: 1px solid rgba(0,0,80,0.1); overflow: hidden;">
            <div style="padding: 18px 24px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--wpp-navy); display: flex; align-items: center; gap: 8px;">
                    <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 20px; color: var(--wpp-navy);">send</span>
                    {{ __('Enviar tags por correo') }}
                </h3>
                <button type="button" onclick="closeFormSendTagsModal()" style="background: none; border: none; cursor: pointer; color: #64748b; display: flex; align-items: center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div style="padding: 24px;">
                <!-- View 1: Form View -->
                <div id="form-send-tags-form-view">
                    <div style="margin-bottom: 16px;">
                        <label style="font-size: 11px; font-weight: 700; color: var(--text-muted);">{{ __('Campaña') }}</label>
                        <div id="send-tags-campaign-title" style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin-top: 4px; word-break: break-all;"></div>
                    </div>

                    <!-- Google Sheet info block -->
                    <div id="form-send-tags-sheet-box" style="background: rgba(34, 197, 94, 0.08); border: 1px solid rgba(34, 197, 94, 0.25); border-radius: var(--radius-sm); padding: 12px 14px; margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 24px; color: #16a34a; flex-shrink: 0;">description</span>
                            <div style="font-size: 12.5px;">
                                <strong style="color: #166534; display: block; font-size: 13px;">{{ __('Hoja de respuestas (Google Sheets)') }}</strong>
                                <span style="color: #15803d; line-height: 1.4; display: block;" id="form-send-tags-sheet-desc">{{ __('El enlace directo a la hoja se enviará automáticamente en el correo.') }}</span>
                            </div>
                        </div>
                        <a id="form-send-tags-sheet-link" href="#" target="_blank" style="color: #16a34a; font-weight: 700; font-size: 12px; white-space: nowrap; text-decoration: none; padding: 4px 10px; background: rgba(34, 197, 94, 0.14); border-radius: 4px;">{{ __('Abrir hoja') }} &rarr;</a>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label for="send-tags-emails" style="display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">
                            {{ __('Destinatarios (uno o varios correos separados por comas o enter)') }} <span style="color: #ef4444;">*</span>
                        </label>
                        <textarea id="send-tags-emails" class="form-input" rows="3" placeholder="{{ __('ejemplo1@wppmedia.com, traffic@cliente.com') }}" style="width: 100%; border-radius: var(--radius-sm); font-size: 13px; padding: 10px; resize: vertical; box-sizing: border-box;"></textarea>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label for="send-tags-message" style="display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">
                            {{ __('Mensaje personalizado de indicaciones y recomendaciones') }}
                        </label>
                        <textarea id="send-tags-message" class="form-input" rows="4" style="width: 100%; border-radius: var(--radius-sm); font-size: 13px; padding: 10px; resize: vertical; box-sizing: border-box;">{{ __("Estimado equipo,\n\nAdjuntamos el archivo Excel con los tags de tráfico y especificaciones técnicas para la implementación de la campaña BrandLift, junto con el enlace a la hoja de Google Sheets donde se recibirán las respuestas.\n\nPor favor verificar la correcta implementación antes del inicio de la pauta.") }}</textarea>
                    </div>

                    <div style="background: #f1f5f9; border: 1px dashed #cbd5e1; border-radius: var(--radius-sm); padding: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                        <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 24px; color: #16a34a;">table_chart</span>
                        <div style="font-size: 12px;">
                            <strong style="color: var(--text-primary);">{{ __('Archivo adjunto automático:') }}</strong>
                            <div style="color: var(--text-muted);" id="send-tags-attachment-name">Tags_BrandLift.xls ({{ __('Formato Excel') }})</div>
                        </div>
                    </div>

                    <!-- Inline Error Alert in Modal -->
                    <div id="form-send-tags-error-alert" style="display: none; background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-sm); padding: 10px 14px; margin-bottom: 16px; color: #b91c1c; font-size: 12.5px;">
                        <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 18px; vertical-align: middle; margin-right: 4px;">error</span>
                        <span id="form-send-tags-error-text"></span>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 10px;">
                        <button type="button" id="btn-cancel-send-tags-form" onclick="closeFormSendTagsModal()" style="padding: 10px 18px; border-radius: var(--radius-sm); border: 1px solid var(--border-input); background: transparent; cursor: pointer; font-size: 13px; font-weight: 600;">{{ __('Cancelar') }}</button>
                        <button type="button" id="btn-submit-send-tags-form" onclick="submitFormSendTags()" style="padding: 10px 20px; border-radius: var(--radius-sm); border: none; background: var(--wpp-navy); color: var(--wpp-lime); cursor: pointer; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s ease;">
                            <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 16px;">send</span>
                            <span>{{ __('Enviar tags') }}</span>
                        </button>
                    </div>
                </div>

                <!-- View 2: Success Notification View inside same modal -->
                <div id="form-send-tags-success-view" style="display: none; text-align: center; padding: 16px 8px 8px;">
                    <div style="width: 56px; height: 56px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                        <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 32px;">check_circle</span>
                    </div>
                    <h3 style="font-size: 18px; font-weight: 700; color: var(--text-primary); margin: 0 0 8px 0;">{{ __('¡Tags y enlace enviados exitosamente!') }}</h3>
                    <p style="font-size: 13.5px; color: var(--text-secondary); margin: 0 0 16px 0; line-height: 1.5;">
                        {{ __('Se ha enviado el correo con los tags en Excel y el enlace a la hoja de Google Sheets a los siguientes destinatarios:') }}
                    </p>
                    <div id="form-send-tags-success-recipients" style="background: var(--bg-secondary); border: 1px solid var(--border-input); border-radius: var(--radius-sm); padding: 12px; margin-bottom: 24px; font-size: 12.5px; color: var(--text-primary); text-align: left; max-height: 120px; overflow-y: auto;">
                    </div>
                    <div style="display: flex; justify-content: center;">
                        <button type="button" onclick="closeFormSendTagsModal()" style="padding: 10px 28px; border-radius: var(--radius-sm); border: none; background: var(--wpp-navy); color: #ffffff; cursor: pointer; font-size: 13.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                            <span>{{ __('Cerrar modal') }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div id="toast" class="toast">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        <span id="toast-message"></span>
    </div>

    <script>window.EDIT_STUDY_DATA = @json($editStudy ?? null);</script>
    <x-script src="js/pages/brandlift-form.js" />
</x-layouts.app>
