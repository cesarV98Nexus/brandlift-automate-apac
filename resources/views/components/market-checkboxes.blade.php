@props(['selected' => []])
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 10px;">
    @foreach(config('brandlift.markets') as $code => $market)
    <label style="display: flex; align-items: center; gap: 8px; background: var(--bg-secondary); border: 1px solid var(--border-input); padding: 10px 12px; border-radius: var(--radius-sm); cursor: pointer; font-size: 13px; font-weight: 500; color: var(--text-primary); margin: 0;">
        <input type="checkbox" name="markets[]" value="{{ $code }}" {{ in_array($code, $selected) ? 'checked' : '' }} style="width: auto; margin: 0;">
        <span class="top-header-user-flag">{!! \App\Models\User::flagSvgForMarket($code) !!}</span>
        <span>{{ $code }}</span>
    </label>
    @endforeach
</div>
