<x-layouts.base :title="'BrandLift Builder by Creative Services LATAM: ' . $study->campaign_name">
    <x-slot:head>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,600;1,6..72,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <x-stylesheet href="css/pages/public-preview.css" />
    </x-slot:head>


    <!-- ===== TOOLBAR ===== -->
    <header class="preview-toolbar">
        <div class="toolbar-brand">
            <div class="toolbar-brand-title">
                <span class="brand-main">BrandLift Builder</span>
                <span class="brand-sub">by Creative Services LATAM</span>
            </div>
            <div class="toolbar-divider"></div>
            <div class="toolbar-title-group">
                <div class="toolbar-campaign">{{ $study->campaign_name }}</div>
                <div class="toolbar-meta">
                    <span>{{ $study->client_name ?? 'Anunciante' }}</span>
                    <span>•</span>
                    <span>{{ $study->market_name }} ({{ $study->market }})</span>
                    <span>•</span>
                    <span>{{ $study->creative_width ?? 300 }}x{{ $study->creative_height ?? 250 }}</span>
                </div>
            </div>
        </div>

        <!-- Device switcher -->
        <div class="device-selector">
            <button type="button" class="device-btn active" data-width="1240" data-mode="desktop" onclick="setDeviceMode('desktop', 1240)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                <span>Desktop</span>
            </button>
            <button type="button" class="device-btn" data-width="768" data-mode="tablet" onclick="setDeviceMode('tablet', 768)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                <span>Tablet</span>
            </button>
            <button type="button" class="device-btn" data-width="375" data-mode="mobile" onclick="setDeviceMode('mobile', 375)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                <span>Mobile</span>
            </button>
            <button type="button" class="device-btn" data-width="100%" data-mode="responsive" onclick="setDeviceMode('responsive', '100%')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 3 21 3 21 9"></polyline><polyline points="9 21 3 21 3 15"></polyline><line x1="21" y1="3" x2="14" y2="10"></line><line x1="3" y1="21" x2="10" y2="14"></line></svg>
                <span>Full</span>
            </button>
        </div>

        <!-- Actions -->
        <div class="toolbar-actions">
            @if($study->creatives->count() > 1)
                <select id="variant-switcher" class="variant-select" onchange="switchVariant(this.value)">
                    @foreach($study->creatives as $cr)
                        <option value="{{ $cr->id }}">Variante: {{ $cr->variant_key }}</option>
                    @endforeach
                </select>
            @endif

            <button type="button" class="btn-tb btn-tb-secondary" onclick="reloadAdFrame()" title="Reiniciar creativo interactivo">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                Reiniciar
            </button>

            <button type="button" class="btn-tb btn-tb-primary" onclick="copyShareLink()">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                Compartir Preview
            </button>
        </div>
    </header>

    <!-- ===== STAGE ===== -->
    <main class="preview-stage">
        <div id="simulated-viewport" class="simulated-viewport">

            <!-- Mock Site Navigation -->
            <header class="mock-site-header">
                <div class="mock-top-strip">
                    <div>Lorem Ipsum • {{ now()->translatedFormat('d F Y') }}</div>
                    <div class="strip-links">
                        <span>Lorem</span>
                        <span>Ipsum</span>
                        <span>Dolor</span>
                    </div>
                </div>
                <div class="mock-nav-main">
                    <div class="mock-logo">
                        Creative <span>Services</span>
                    </div>
                    <ul class="mock-nav-links">
                        <li class="active"><a href="#lorem">Lorem</a></li>
                        <li><a href="#ipsum">Ipsum</a></li>
                        <li><a href="#dolor">Dolor</a></li>
                        <li><a href="#sit">Sit Amet</a></li>
                        <li><a href="#consectetur">Consectetur</a></li>
                        <li><a href="#adipiscing">Adipiscing</a></li>
                    </ul>
                </div>
                <div class="mock-sub-nav">
                    <span class="trending-tag">Lorem</span>
                    <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit</span>
                    <span>•</span>
                    <span>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</span>
                    <span>•</span>
                    <span>Ut enim ad minim veniam quis nostrud</span>
                </div>
            </header>

            <!-- Top Leaderboard / Billboard Ad Placeholder -->
            <div class="mock-ad-top-wrapper">
                <div class="ad-placeholder ad-top-slot">
                    <div class="ad-placeholder-body">
                        <span class="ad-placeholder-title">Creative Services LATAM</span>
                        <span class="ad-placeholder-specs desktop-only-text">970×250 / 970×90 / 728×90</span>
                        <span class="ad-placeholder-specs mobile-only-text">320×100 / 320×50</span>
                    </div>
                </div>
            </div>

            <!-- Mock Article & Ad Container -->
            <div class="mock-content-grid">

                <!-- Article Column -->
                <article class="article-body">
                    <span class="article-category">Lorem Ipsum Dolor</span>
                    <h1 class="article-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt</h1>
                    <p class="article-lead">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>

                    <div class="article-meta">
                        <div class="author-avatar">LI</div>
                        <div class="author-info">
                            <span class="author-name">Lorem Ipsum</span>
                            <span class="article-date">Lorem ipsum dolor • 4 min</span>
                        </div>
                    </div>

                    <p class="article-paragraph">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                    </p>

                    <!-- Mobile / Tablet In-Article Ad Slot -->
                    <div class="mobile-ad-placeholder">
                        <div class="ad-card-wrapper" style="max-width: 330px;">
                            <div class="ad-iframe-frame" style="width: {{ $study->creative_width ?? 300 }}px; height: {{ $study->creative_height ?? 250 }}px;">
                                <iframe id="mobile-ad-iframe" src="{{ route('brandlift.public-creative-html', ['study' => $study->liquid_id]) }}" width="{{ $study->creative_width ?? 300 }}" height="{{ $study->creative_height ?? 250 }}" scrolling="no" loading="eager" allow="autoplay; fullscreen"></iframe>
                            </div>
                        </div>
                    </div>

                    <p class="article-paragraph">
                        Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.
                    </p>

                    <!-- In-Article Ad Space Placeholder -->
                    <div class="in-article-ad-slot">
                        <div class="ad-placeholder ad-in-article-slot">
                            <div class="ad-placeholder-body">
                                <span class="ad-placeholder-title">Creative Services LATAM</span>
                                <span class="ad-placeholder-specs">728×90 / 300×250</span>
                            </div>
                        </div>
                    </div>

                    <div class="article-quote">
                        "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam."
                    </div>

                    <h2 class="article-heading">Lorem ipsum dolor sit amet</h2>
                    <p class="article-paragraph">
                        Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.
                    </p>
                    <p class="article-paragraph">
                        Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur.
                    </p>
                </article>

                <!-- Desktop Sidebar Ad Slot -->
                <aside class="ad-sidebar-slot">
                    <div class="ad-card-wrapper">
                        <div class="ad-iframe-frame" style="width: {{ $study->creative_width ?? 300 }}px; height: {{ $study->creative_height ?? 250 }}px;">
                            <iframe id="desktop-ad-iframe" src="{{ route('brandlift.public-creative-html', ['study' => $study->liquid_id]) }}" width="{{ $study->creative_width ?? 300 }}" height="{{ $study->creative_height ?? 250 }}" scrolling="no" loading="eager" allow="autoplay; fullscreen"></iframe>
                        </div>
                    </div>

                    <!-- Secondary Sidebar Ad Space Placeholder -->
                    <div class="ad-placeholder ad-sidebar-secondary-slot">
                        <div class="ad-placeholder-body">
                            <span class="ad-placeholder-title">Creative Services LATAM</span>
                            <span class="ad-placeholder-specs">300×250 / 300×600</span>
                        </div>
                    </div>
                </aside>

            </div>

            <!-- Bottom Ad Banner Placeholder -->
            <div class="mock-ad-bottom-wrapper">
                <div class="ad-placeholder ad-bottom-slot">
                    <div class="ad-placeholder-body">
                        <span class="ad-placeholder-title">Creative Services LATAM</span>
                        <span class="ad-placeholder-specs desktop-only-text">970×90 / 728×90</span>
                        <span class="ad-placeholder-specs mobile-only-text">320×50</span>
                    </div>
                </div>
            </div>

            <!-- Mock Site Footer -->
            <footer class="mock-site-footer">
                <div class="mock-footer-inner">
                    <div class="mock-footer-brand">Creative <span>Services</span></div>
                    <div style="font-size:11px;color:#94a3b8;">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</div>
                    <div class="mock-footer-links">
                        <span>Lorem</span>
                        <span>•</span>
                        <span>Ipsum</span>
                        <span>•</span>
                        <span>Dolor</span>
                    </div>
                </div>
            </footer>

        </div>
    </main>

    <!-- Toast -->
    <div id="toast" class="toast-notification">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--wpp-lime)" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
        <span id="toast-message">Enlace de preview copiado al portapapeles</span>
    </div>

    <script>
        let currentCreativeId = null;

        function setDeviceMode(mode, width) {
            document.querySelectorAll('.device-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.mode === mode);
            });

            const viewport = document.getElementById('simulated-viewport');
            viewport.classList.remove('is-mobile', 'is-tablet', 'is-desktop');

            if (mode === 'mobile') {
                viewport.classList.add('is-mobile');
                viewport.style.maxWidth = '375px';
            } else if (mode === 'tablet') {
                viewport.classList.add('is-tablet');
                viewport.style.maxWidth = '768px';
            } else if (mode === 'desktop') {
                viewport.classList.add('is-desktop');
                viewport.style.maxWidth = '1240px';
            } else {
                viewport.style.maxWidth = '100%';
            }
        }

        function reloadAdFrame() {
            const baseSrc = currentCreativeId
                ? `/preview/{{ $study->liquid_id }}/creative/${currentCreativeId}`
                : `/preview/{{ $study->liquid_id }}/creative`;

            const cacheBust = '?t=' + new Date().getTime();

            const desktopIframe = document.getElementById('desktop-ad-iframe');
            if (desktopIframe) desktopIframe.src = baseSrc + cacheBust;

            const mobileIframe = document.getElementById('mobile-ad-iframe');
            if (mobileIframe) mobileIframe.src = baseSrc + cacheBust;
        }

        function switchVariant(creativeId) {
            currentCreativeId = creativeId;
            reloadAdFrame();
        }

        function copyShareLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                showToast("¡Enlace de preview copiado al portapapeles!");
            }).catch(() => {
                showToast("Copia este enlace: " + window.location.href);
            });
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-message').innerText = msg;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3500);
        }
    </script>
</x-layouts.base>
