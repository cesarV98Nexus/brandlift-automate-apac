function showToast(message, isError = false) {
    const toast = document.getElementById('toast');
    document.getElementById('toast-message').textContent = message;
    toast.style.background = isError ? 'rgba(239,68,68,0.15)' : 'rgba(16,185,129,0.15)';
    toast.style.borderColor = isError ? 'rgba(239,68,68,0.3)' : 'rgba(16,185,129,0.3)';
    toast.style.color = isError ? '#fca5a5' : '#6ee7b7';
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}
