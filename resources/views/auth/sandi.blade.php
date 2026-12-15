<div>
    <label for="{{ $id }}">{{ $label }}</label>
    @if ($daftar && $id === 'password')
        <small class="float-end">Minimal 8 karakter</small>
    @endif
    <div class="rc-sandi">
        <input class="form-control" id="{{ $id }}" name="{{ $id }}" type="password"
            autocomplete="{{ $daftar ? 'new-password' : 'current-password' }}"
            @if ($daftar) minlength="8" @endif required>
        <button type="button" data-sandi="{{ $id }}" aria-controls="{{ $id }}"
            aria-label="Tampilkan {{ strtolower($label) }}" aria-pressed="false" hidden>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                <path d="M1 12Q12 -4 23 12Q12 28 1 12Z"/>
                <circle cx="12" cy="12" r="3"/>
                <path class="rc-garis" d="M3 3L21 21"/>
            </svg>
        </button>
    </div>
</div>
