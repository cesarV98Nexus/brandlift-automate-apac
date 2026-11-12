<select onchange="switchLocale(this.value)" aria-label="{{ __('Idioma') }}" title="{{ __('Idioma') }}" style="font-size: 11.5px; padding: 3px 8px; border-radius: 6px; border: 1px solid var(--border-input); background: var(--bg-secondary); color: var(--text-primary); cursor: pointer; font-weight: 500; outline: none;">
    @foreach (config('app.available_locales') as $code => $label)
        <option value="{{ $code }}" @selected(app()->getLocale() === $code)>{{ strtoupper($code) }} · {{ $label }}</option>
    @endforeach
</select>
@once
<script>
    function switchLocale(locale) {
        fetch('{{ route('user.switch-locale') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ locale: locale })
        }).then(function (res) {
            if (res.ok) {
                window.location.reload();
            }
        });
    }
</script>
@endonce
