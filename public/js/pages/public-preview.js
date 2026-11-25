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
        ? `/preview/${window.BRANDLIFT_STUDY_ID}/creative/${currentCreativeId}`
        : `/preview/${window.BRANDLIFT_STUDY_ID}/creative`;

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
        showToast(t("¡Enlace de preview copiado al portapapeles!"));
    }).catch(() => {
        showToast(t("Copia este enlace: :url", { url: window.location.href }));
    });
}

function showToast(msg) {
    const toast = document.getElementById('toast');
    document.getElementById('toast-message').innerText = msg;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3500);
}
