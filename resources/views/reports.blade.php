<x-layouts.app :title="__('Reportes & Analítica') . ' — WPP Media'" :description="__('Reportes consolidados y analítica de estudios de Brandlift para WPP Media LATAM')" :header="__('Reportes & Métricas')" active="reports">
    <x-slot:head>
    <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>
    <x-stylesheet href="css/pages/reports.css" />
    </x-slot:head>

                <!-- KPI Cards -->
                <div class="kpi-grid">
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <span class="kpi-label">{{ __('Estudios Creados') }}</span>
                            <div class="kpi-icon" style="background: rgba(0,0,80,0.06); color: var(--wpp-navy);"><span translate="no" class="material-symbols-outlined notranslate" style="font-size: 20px;">bar_chart</span></div>
                        </div>
                        <div>
                            <div class="kpi-value">{{ $totalStudies }}</div>
                            <p class="kpi-subtext">{{ __('Total histórico registrado') }}</p>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-header">
                            <span class="kpi-label">{{ __('Desplegados en CM360') }}</span>
                            <div class="kpi-icon" style="background: rgba(176,244,103,0.2); color: var(--wpp-navy);"><span translate="no" class="material-symbols-outlined notranslate" style="font-size: 20px;">rocket_launch</span></div>
                        </div>
                        <div>
                            <div class="kpi-value" style="color: #10b981;">{{ $totalPushed }}</div>
                            <p class="kpi-subtext">{{ __(':percent% tasa de éxito', ['percent' => $totalStudies > 0 ? round(($totalPushed / $totalStudies) * 100) : 0]) }}</p>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-header">
                            <span class="kpi-label">{{ __('Preguntas Registradas') }}</span>
                            <div class="kpi-icon" style="background: rgba(147,223,227,0.2); color: var(--wpp-navy);"><span translate="no" class="material-symbols-outlined notranslate" style="font-size: 20px;">quiz</span></div>
                        </div>
                        <div>
                            <div class="kpi-value">{{ $totalQuestions }}</div>
                            <p class="kpi-subtext">{{ __('Encuestas estructuradas') }}</p>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-header">
                            <span class="kpi-label">{{ __('Creativos & Variantes') }}</span>
                            <div class="kpi-icon" style="background: rgba(0,0,80,0.06); color: var(--wpp-navy);"><span translate="no" class="material-symbols-outlined notranslate" style="font-size: 20px;">palette</span></div>
                        </div>
                        <div>
                            <div class="kpi-value">{{ $totalCreatives }}</div>
                            <p class="kpi-subtext">{{ __('HTML5 interactivos generados') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Filters Bar -->
                <form method="GET" action="{{ route('reports') }}" class="filter-bar">
                    <div class="filter-input-group">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Buscar por cliente o campaña...') }}">
                    </div>

                    @if(count($availableMarkets) > 1)
                        <div class="filter-input-group" style="max-width: 200px;">
                            <select name="market">
                                <option value="">{{ __('Todos los mercados') }}</option>
                                @foreach($availableMarkets as $code => $name)
                                    <option value="{{ $code }}" {{ request('market') === $code ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="filter-input-group" style="max-width: 170px;">
                        <select name="platform">
                            <option value="">{{ __('Todas las plataformas') }}</option>
                            @foreach($platforms as $platform)
                                <option value="{{ $platform->value }}" {{ request('platform') === $platform->value ? 'selected' : '' }}>{{ $platform->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-input-group" style="max-width: 170px;">
                        <select name="status">
                            <option value="">{{ __('Todos los estados') }}</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('Activa') }}</option>
                            <option value="finished" {{ request('status') === 'finished' ? 'selected' : '' }}>{{ __('Finalizada') }}</option>
                            <option value="created" {{ request('status') === 'created' ? 'selected' : '' }}>{{ __('Pendiente') }}</option>
                            <option value="error" {{ request('status') === 'error' ? 'selected' : '' }}>{{ __('Con Error') }}</option>
                        </select>
                    </div>

                    <div class="filter-input-group" style="max-width: 170px; position: relative;">
                        <input type="text" id="report-date-visual" value="{{ !empty(request('date_to')) ? date('d/m/Y', strtotime(request('date_to'))) : '' }}" placeholder="{{ __('Hasta (dd/mm/aaaa)') }}" readonly style="cursor: pointer; padding-right: 36px;">
                        <input type="date" id="report-date-to" name="date_to" value="{{ request('date_to') }}" style="position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;" onchange="
                            const visual = document.getElementById('report-date-visual');
                            if(this.value) {
                                const [y, m, d] = this.value.split('-');
                                visual.value = `${d}/${m}/${y}`;
                            } else {
                                visual.value = '';
                            }
                        ">
                        <span translate="no" class="material-symbols-outlined notranslate" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 18px; color: var(--text-muted); pointer-events: none;">calendar_today</span>
                    </div>

                    <button type="submit" class="btn-filter">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                        {{ __('Filtrar') }}
                    </button>

                    @if(request()->hasAny(['search', 'market', 'platform', 'status', 'date_to']))
                        <a href="{{ route('reports') }}" style="font-size: 13px; color: var(--text-muted); text-decoration: none;">{{ __('Limpiar') }}</a>
                    @endif

                <button type="button" onclick="exportReportsTableToExcel()" class="btn-export-excel">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    {{ __('Exportar Excel') }}
                </button>
            </form>

            <!-- Detailed Table Card -->
            <div class="card" style="padding: 24px;">
                <div class="card-header" style="margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid rgba(0,0,80,0.06); display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <h2 style="font-size: 17px; font-weight: 700; color: var(--wpp-navy); margin: 0;">{{ __('Campañas') }}</h2>
                        <span style="font-size: 13px; color: var(--text-muted);">{{ __(':count registros filtrados', ['count' => $allStudies->count()]) }}</span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table" id="reports-table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid rgba(0,0,80,0.08); text-align: left;">
                                <th style="padding: 12px 14px; font-size: 12px; font-weight: 600; color: var(--text-secondary);">{{ __('Mercado') }}</th>
                                <th style="padding: 12px 14px; font-size: 12px; font-weight: 600; color: var(--text-secondary);">{{ __('Cliente') }}</th>
                                <th style="padding: 12px 14px; font-size: 12px; font-weight: 600; color: var(--text-secondary);">{{ __('Campaña') }}</th>
                                <th style="padding: 12px 14px; font-size: 12px; font-weight: 600; color: var(--text-secondary);">{{ __('Plataforma') }}</th>
                                <th style="padding: 12px 14px; font-size: 12px; font-weight: 600; color: var(--text-secondary);">{{ __('Preguntas') }}</th>
                                <th style="padding: 12px 14px; font-size: 12px; font-weight: 600; color: var(--text-secondary);">DSPs</th>
                                <th style="padding: 12px 14px; font-size: 12px; font-weight: 600; color: var(--text-secondary);">{{ __('Finaliza') }}</th>
                                <th style="padding: 12px 14px; font-size: 12px; font-weight: 600; color: var(--text-secondary);">{{ __('Estado') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allStudies as $study)
                                <tr style="border-bottom: 1px solid rgba(0,0,80,0.04);">
                                    <td style="padding: 14px; font-size: 13px; font-weight: 700; color: var(--wpp-navy);">
                                        {{ $study->market_name }} ({{ $study->market }})
                                    </td>
                                    <td style="padding: 14px; font-size: 13.5px; color: var(--text-primary);">
                                        {{ $study->client_name ?: '—' }}
                                    </td>
                                    <td style="padding: 14px; font-size: 13.5px; font-weight: 600; color: var(--wpp-navy);">
                                        {{ $study->campaign_name }}
                                    </td>
                                    <td style="padding: 14px; font-size: 12px;">
                                        <span class="platform-badge platform-badge--{{ $study->platform->value }}">{{ $study->platform->label() }}</span>
                                    </td>
                                    <td style="padding: 14px; font-size: 13px; color: var(--text-secondary);">
                                        {{ trans_choice(':count pregunta|:count preguntas', $study->question_count) }}
                                    </td>
                                    <td style="padding: 14px; font-size: 12px;">
                                        @php
                                            $dps = (array) ($study->dps_tags ?? []);
                                        @endphp
                                        @foreach($dps as $tag)
                                            <span style="display:inline-block; padding: 2px 6px; border-radius: 6px; background: rgba(0,0,80,0.05); font-weight: 600; color: var(--wpp-navy); margin-right: 4px;">{{ $tag }}</span>
                                        @endforeach
                                    </td>
                                    <td style="padding: 14px; font-size: 13px; font-weight: 500; color: var(--text-secondary);">
                                        {{ $study->end_date ? \Carbon\Carbon::parse($study->end_date)->translatedFormat('d M, Y') : '—' }}
                                    </td>
                                    <td style="padding: 14px;">
                                        @php
                                            $isPushed = $study->isCompleted();
                                            $isFinished = $study->end_date && \Carbon\Carbon::parse($study->end_date)->startOfDay()->lt(now()->startOfDay());
                                        @endphp

                                        @if($study->status === 'inactive')
                                            <span style="display:inline-flex; align-items:center; gap:6px; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: rgba(100, 116, 139, 0.12); color: #64748b;">
                                                <span style="width:6px; height:6px; border-radius:50%; background:#64748b;"></span>
                                                {{ __('Desactivada') }}
                                            </span>
                                        @elseif($study->status === 'error')
                                            <span style="display:inline-flex; align-items:center; gap:6px; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: rgba(239, 68, 68, 0.12); color: #dc2626;">
                                                <span style="width:6px; height:6px; border-radius:50%; background:#dc2626;"></span>
                                                Error
                                            </span>
                                        @elseif($isPushed)
                                            @if($isFinished)
                                                <span style="display:inline-flex; align-items:center; gap:6px; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: rgba(100, 116, 139, 0.12); color: #64748b;">
                                                    <span style="width:6px; height:6px; border-radius:50%; background:#64748b;"></span>
                                                    {{ __('Finalizada') }}
                                                </span>
                                            @else
                                                <span style="display:inline-flex; align-items:center; gap:6px; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: rgba(16, 185, 129, 0.12); color: #059669;">
                                                    <span style="width:6px; height:6px; border-radius:50%; background:#10b981;"></span>
                                                    {{ __('Activa') }}
                                                </span>
                                            @endif
                                        @else
                                            <span style="display:inline-flex; align-items:center; gap:6px; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: rgba(245, 158, 11, 0.12); color: #d97706;">
                                                <span style="width:6px; height:6px; border-radius:50%; background:#d97706;"></span>
                                                {{ __('Pendiente') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="padding: 32px; text-align: center; color: var(--text-muted); font-size: 14px;">
                                        {{ __('No se encontraron campañas registradas con los filtros seleccionados.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

    <x-slot:scripts>
    <!-- Excel Export Script -->
    <x-script src="js/pages/reports.js" />
    </x-slot:scripts>
</x-layouts.app>
