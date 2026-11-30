<x-layouts.app :title="__('Dashboard — historial de brandlifts')" :description="__('Dashboard de historial de Brandlifts creados para Campaign Manager 360')" header="Dashboard" active="dashboard">
    <x-slot:head>
    <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>
    <script>window.BRANDLIFT_SUBMIT_URL = @js(route('brandlift.submit'));</script>
    <x-script src="js/shared/escape.js" />
    <x-script src="js/shared/toast.js" />
    <x-script src="js/shared/creative-template.js" />
    <x-stylesheet href="css/pages/dashboard.css" />
    </x-slot:head>

        <!-- KPI Cards -->
        <div class="kpi-grid">
            <div class="kpi-card animate-in">
                <div class="kpi-header">
                    <span class="kpi-label">{{ __('Total de brandlifts') }}</span>
                    <div class="kpi-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg></div>
                </div>
                <div class="kpi-value" id="kpi-total">—</div>
                <div class="kpi-sub">{{ __('Estudios creados') }}</div>
            </div>


            <div class="kpi-card animate-in">
                <div class="kpi-header">
                    <span class="kpi-label">{{ __('Este mes') }}</span>
                    <div class="kpi-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
                </div>
                <div class="kpi-value" id="kpi-month">—</div>
                <div class="kpi-sub" id="kpi-month-label">—</div>
            </div>

            <div class="kpi-card animate-in">
                <div class="kpi-header">
                    <span class="kpi-label">{{ __('Brandlifts activos') }}</span>
                    <div class="kpi-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="kpi-value" id="kpi-active">—</div>
                <div class="kpi-sub">{{ __('En vigencia') }}</div>
            </div>

        </div>

        <!-- History Table Card -->
        <div class="card animate-in">
            <div class="card-header-row">
                <h2>
                    {{ __('Historial de brandlifts') }}
                </h2>
            </div>

            <!-- Filters -->
            <div class="filters-bar">
                <input type="text" id="filter-search" class="filter-input" placeholder="{{ __('Buscar por nombre de campaña o cliente...') }}">
                @php
                    $dashUser = auth()->user();
                    $assignedMarkets = $dashUser?->assigned_markets ?? [];
                    $allMarketDefs = collect(config('brandlift.markets'))
                        ->map(fn ($market, $code) => "{$market['name']} ({$code})")
                        ->all();
                    $showMarketFilter = !$dashUser || $dashUser->hasGlobalAccess() || count($assignedMarkets) > 1;
                    if ($dashUser && !$dashUser->hasGlobalAccess() && !empty($assignedMarkets)) {
                        $filterMarketOptions = array_intersect_key($allMarketDefs, array_flip($assignedMarkets));
                    } else {
                        $filterMarketOptions = $allMarketDefs;
                    }
                @endphp
                @if($showMarketFilter)
                <select id="filter-market" class="filter-select">
                    <option value="">{{ count($assignedMarkets) > 1 ? __('Todos mis mercados') : __('Todos los mercados') }}</option>
                    @foreach($filterMarketOptions as $code => $name)
                        <option value="{{ $code }}" {{ session('active_market') === $code ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @endif
                <select id="filter-status" class="filter-select">
                    <option value="">{{ __('Todos los estados') }}</option>
                    <option value="created">{{ __('Creado') }}</option>
                    <option value="cm360_pushed">{{ __('Subido') }}</option>
                    <option value="ready">{{ __('Listo') }}</option>
                    <option value="error">Error</option>
                </select>
                <div class="filter-date-group" style="position: relative; min-width: 160px;">
                    <input type="text" id="filter-date-visual" class="filter-input" placeholder="{{ __('Hasta (dd/mm/aaaa)') }}" readonly style="cursor: pointer; width: 100%; padding-right: 36px;">
                    <input type="date" id="filter-date-to" class="filter-input" style="position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;" onchange="
                        const visual = document.getElementById('filter-date-visual');
                        if(this.value) {
                            const [y, m, d] = this.value.split('-');
                            visual.value = `${d}/${m}/${y}`;
                        } else {
                            visual.value = '';
                        }
                    ">
                    <span translate="no" class="material-symbols-outlined notranslate" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 18px; color: var(--text-muted); pointer-events: none;">calendar_today</span>
                </div>
                <button type="button" id="btn-clear-filters" class="btn-filter-clear">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    {{ __('Limpiar') }}
                </button>
            </div>

            <!-- Table -->
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('Campaña') }}</th>
                            <th>{{ __('Finaliza') }}</th>
                            <th>{{ __('Estado') }}</th>
                            <th>{{ __('Respuestas') }}</th>
                            <th>{{ __('Plataforma') }}</th>
                            <th>{{ __('Acciones') }}</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <!-- Dynamic content -->
                    </tbody>
                </table>
            </div>

            <!-- Empty state -->
            <div id="empty-state" class="empty-state" style="display:none;">
                <div class="icon"><span translate="no" class="material-symbols-outlined notranslate" style="font-size: 48px; color: var(--text-muted);">inbox</span></div>
                <h3>{{ __('No hay brandlift creados.') }}</h3>
                <a href="/brandlift" class="btn-cta">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                    {{ __('Crear brandlift') }}
                </a>
            </div>

            <!-- Pagination -->
            <div class="pagination-bar" id="pagination-bar" style="display:none;">
                <span class="pagination-info" id="pagination-info"></span>
                <div class="pagination-buttons" id="pagination-buttons"></div>
            </div>
        </div>
    </div>

    <!-- Send Tags Email Modal -->
    <div id="send-tags-modal" class="modal-overlay">
        <div class="modal" style="max-width: 560px;">
            <div class="modal-header">
                <h3>
                    <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 20px; color: var(--wpp-navy); font-style: normal;">send</span>
                    {{ __('Enviar tags por correo') }}
                </h3>
                <button class="modal-close" onclick="closeSendTagsModal()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <input type="hidden" id="send-tags-study-id">

                <!-- View 1: Form View -->
                <div id="send-tags-form-view">
                    <div style="margin-bottom: 16px;">
                        <label style="font-size: 11px; font-weight: 700; color: var(--text-muted);">{{ __('Campaña') }}</label>
                        <div id="send-tags-campaign-title" style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin-top: 4px; word-break: break-all;"></div>
                    </div>

                    <!-- Google Sheet info block -->
                    <div id="send-tags-sheet-box" style="background: rgba(34, 197, 94, 0.08); border: 1px solid rgba(34, 197, 94, 0.25); border-radius: var(--radius-sm); padding: 12px 14px; margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 24px; color: #16a34a; flex-shrink: 0;">description</span>
                            <div style="font-size: 12.5px;">
                                <strong style="color: #166534; display: block; font-size: 13px;">{{ __('Hoja de respuestas (Google Sheets)') }}</strong>
                                <span style="color: #15803d; line-height: 1.4; display: block;" id="send-tags-sheet-desc">{{ __('El enlace directo a la hoja se enviará automáticamente en el correo.') }}</span>
                            </div>
                        </div>
                        <a id="send-tags-sheet-link" href="#" target="_blank" style="color: #16a34a; font-weight: 700; font-size: 12px; white-space: nowrap; text-decoration: none; padding: 4px 10px; background: rgba(34, 197, 94, 0.14); border-radius: 4px;">{{ __('Abrir hoja') }} &rarr;</a>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="send-tags-emails" style="display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">
                            {{ __('Destinatarios (uno o varios correos separados por comas o enter)') }} <span style="color: #ef4444;">*</span>
                        </label>
                        <textarea id="send-tags-emails" class="filter-input" rows="3" placeholder="{{ __('ejemplo1@wppmedia.com, traffic@cliente.com') }}" style="width: 100%; border-radius: var(--radius-sm); font-size: 13px; padding: 10px; resize: vertical; box-sizing: border-box;"></textarea>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="send-tags-message" style="display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">
                            {{ __('Mensaje personalizado de indicaciones y recomendaciones') }}
                        </label>
                        <textarea id="send-tags-message" class="filter-input" rows="4" style="width: 100%; border-radius: var(--radius-sm); font-size: 13px; padding: 10px; resize: vertical; box-sizing: border-box;">{{ __("Estimado equipo,\n\nAdjuntamos el archivo Excel con los tags de tráfico y especificaciones técnicas para la implementación de la campaña BrandLift, junto con el enlace a la hoja de Google Sheets donde se recibirán las respuestas.\n\nPor favor verificar la correcta implementación antes del inicio de la pauta.") }}</textarea>
                    </div>

                    <div style="background: var(--bg-secondary); border: 1px dashed var(--border-input); border-radius: var(--radius-sm); padding: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                        <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 24px; color: #16a34a;">table_chart</span>
                        <div style="font-size: 12px;">
                            <strong style="color: var(--text-primary);">{{ __('Archivo adjunto automático:') }}</strong>
                            <div style="color: var(--text-muted);" id="send-tags-attachment-name">Tags_BrandLift.xls ({{ __('Formato Excel') }})</div>
                        </div>
                    </div>

                    <!-- Inline Error Alert in Modal -->
                    <div id="send-tags-error-alert" style="display: none; background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-sm); padding: 10px 14px; margin-bottom: 16px; color: #b91c1c; font-size: 12.5px;">
                        <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 18px; vertical-align: middle; margin-right: 4px;">error</span>
                        <span id="send-tags-error-text"></span>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 10px;">
                        <button type="button" id="btn-cancel-send-tags" class="btn-cancel" onclick="closeSendTagsModal()" style="padding: 10px 18px; border-radius: var(--radius-sm); border: 1px solid var(--border-input); background: transparent; cursor: pointer; font-size: 13px; font-weight: 600;">{{ __('Cancelar') }}</button>
                        <button type="button" id="btn-submit-send-tags" onclick="submitSendTags()" style="padding: 10px 20px; border-radius: var(--radius-sm); border: none; background: var(--wpp-navy); color: var(--wpp-lime); cursor: pointer; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s ease;">
                            <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 16px; font-style: normal;">send</span>
                            <span>{{ __('Enviar tags') }}</span>
                        </button>
                    </div>
                </div>

                <!-- View 2: Success Notification View inside same modal -->
                <div id="send-tags-success-view" style="display: none; text-align: center; padding: 16px 8px 8px;">
                    <div style="width: 56px; height: 56px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                        <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 32px;">check_circle</span>
                    </div>
                    <h3 style="font-size: 18px; font-weight: 700; color: var(--text-primary); margin: 0 0 8px 0;">{{ __('¡Tags y enlace enviados exitosamente!') }}</h3>
                    <p style="font-size: 13.5px; color: var(--text-secondary); margin: 0 0 16px 0; line-height: 1.5;">
                        {{ __('Se ha enviado el correo con los tags en Excel y el enlace a la hoja de Google Sheets a los siguientes destinatarios:') }}
                    </p>
                    <div id="send-tags-success-recipients" style="background: var(--bg-secondary); border: 1px solid var(--border-input); border-radius: var(--radius-sm); padding: 12px; margin-bottom: 24px; font-size: 12.5px; color: var(--text-primary); text-align: left; max-height: 120px; overflow-y: auto;">
                    </div>
                    <div style="display: flex; justify-content: center;">
                        <button type="button" onclick="closeSendTagsModal()" style="padding: 10px 28px; border-radius: var(--radius-sm); border: none; background: var(--wpp-navy); color: #ffffff; cursor: pointer; font-size: 13.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                            <span>{{ __('Cerrar') }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div class="modal-overlay" id="detail-modal">
        <div class="modal">
            <div class="modal-header">
                <h3>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                    {{ __('Detalle del brandlift') }}
                </h3>
                <button class="modal-close" id="modal-close-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <!-- Dynamic content -->
            </div>
        </div>
    </div>

    <!-- Resolution / Problem Correction Modal -->
    <div class="modal-overlay" id="resolution-modal">
        <div class="modal" style="max-width: 640px;">
            <div class="modal-header">
                <h3 style="display: flex; align-items: center; gap: 8px;">
                    <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 22px; color: #d97706;">build_circle</span>
                    <span>{{ __('Diagnóstico y resolución') }}</span>
                </h3>
                <button class="modal-close" onclick="closeResolutionModal()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body" id="resolution-modal-body" style="padding: 24px;">
                <!-- Dynamic content -->
            </div>
        </div>
    </div>

    <!-- Assign Users / OOO Follow-up Modal -->
    <div class="modal-overlay" id="assign-users-modal">
        <div class="modal" style="max-width: 560px;">
            <div class="modal-header">
                <h3 style="display: flex; align-items: center; gap: 8px;">
                    <span translate="no" class="material-symbols-outlined notranslate" style="font-size: 21px; color: var(--wpp-navy);">person_add</span>
                    <span>{{ __('Seguimiento de campaña') }}</span>
                </h3>
                <button class="modal-close" onclick="closeAssignModal()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body" id="assign-users-modal-body" style="padding: 22px 24px;">
                <!-- Dynamic content -->
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div id="toast" class="toast">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        <span id="toast-message"></span>
    </div>

    <!-- Global Floating Tooltip -->
    <div id="floating-tooltip" style="display:none;"></div>

    <script>window.BRANDLIFT_MARKET_NAMES = @js(array_map(fn ($market) => $market['name'], config('brandlift.markets')));</script>
    <x-script src="js/pages/dashboard.js" />

    <x-slot:scripts>
<!-- Edit Questions Modal -->
<!-- History Modal -->
<div class="modal-overlay" id="history-modal">
    <div class="modal" style="max-width: 600px; display: flex; flex-direction: column;">
        <div class="modal-header">
            <h3 class="modal-title">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
                {{ __('Historial de Edición') }}
            </h3>
            <button class="modal-close" onclick="closeHistoryModal()">×</button>
        </div>
        <div class="modal-body" id="history-modal-body" style="max-height: 400px; overflow-y: auto;">
            <div style="text-align:center;padding:40px;"><p style="color:var(--text-muted)">{{ __('Cargando...') }}</p></div>
        </div>
    </div>
</div>

<div id="edit-questions-modal" class="modal-overlay hidden" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,80,0.5); backdrop-filter: blur(8px); z-index: 9999; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: opacity 0.3s ease;">
    <div style="background: var(--bg-card); width: 950px; max-width: 95%; max-height: 90vh; border-radius: var(--radius-xl); border: none; box-shadow: var(--shadow-modal); padding: 32px; position: relative; display: flex; gap: 30px;">
        <button onclick="closeEditQuestionsModal()" style="position: absolute; top: 20px; right: 20px; background: rgba(0,0,80,0.05); border: none; border-radius: 50%; width: 32px; height: 32px; color: var(--text-secondary); cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; transition: all 0.2s;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg></button>

        <!-- Left: Form -->
        <div style="flex: 1; overflow-y: auto; padding-right: 15px;">
            <h3 style="color: var(--wpp-navy); font-size: 18px; font-weight: 700; margin-top: 0; margin-bottom: 20px;">{{ __('Editar Preguntas') }}</h3>

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: var(--text-secondary); font-size: 13px; font-weight: 600; margin-bottom: 8px;">{{ __('Tema de Color') }}</label>
                <div style="display: flex; gap: 10px;">
                    <label style="cursor: pointer; display: flex; align-items: center; gap: 5px; color: var(--text-primary);">
                        <input type="radio" name="edit-theme" value="dark" onchange="updateModalPreview()" checked> {{ __('Oscuro') }}
                    </label>
                    <label style="cursor: pointer; display: flex; align-items: center; gap: 5px; color: var(--text-primary);">
                        <input type="radio" name="edit-theme" value="light" onchange="updateModalPreview()"> {{ __('Claro') }}
                    </label>
                </div>
            </div>

            <div id="edit-questions-container" style="display: flex; flex-direction: column; gap: 20px;"></div>

            <!-- Actions moved to the right column -->
        </div>

        <!-- Right: Preview -->
        <div style="width: 330px; display: flex; flex-direction: column; align-items: center; border-left: 1px solid var(--border-card); padding-left: 20px;">


            <label style="color: var(--text-secondary); font-size: 13px; font-weight: 600; margin-bottom: 10px; align-self: flex-start;">{{ __('Vista previa') }}</label>
            <div style="text-align: center; margin-bottom: 10px; width: 100%;">
                <button type="button" class="btn btn-secondary" onclick="updateModalPreview()" style="font-size: 12px; padding: 6px 12px; cursor: pointer; background: transparent; border: 1px solid var(--border-card); border-radius: var(--radius-sm); color: var(--text-secondary);">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                    {{ __('Reiniciar') }}
                </button>
            </div>
            <div style="border-radius: 4px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                <iframe id="edit-modal-preview-iframe" width="300" height="250" frameborder="0" style="display: block;"></iframe>
            </div>

            <div style="width: 100%; margin-top: 25px;">
                <label style="color: var(--text-secondary); font-size: 13px; font-weight: 600; margin-bottom: 10px; display: block;">{{ __('Acciones') }}</label>
                <div style="display: flex; gap: 10px; width: 100%;">
                    <button type="button" class="btn btn-secondary" onclick="addQuestionToEditModal()" style="font-size: 12px; flex: 1; padding: 8px 5px; justify-content: center; display: flex; align-items: center;">
                        + {{ __('Agregar Pregunta') }}
                    </button>
                    <button type="button" class="btn btn-primary" onclick="saveEditedQuestions()" style="font-size: 12px; flex: 1; padding: 8px 5px; justify-content: center; display: flex; align-items: center; gap: 5px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        {{ __('Actualizar') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<x-script src="js/pages/dashboard-edit-questions.js" />
    </x-slot:scripts>
</x-layouts.app>
