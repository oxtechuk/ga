@if($siteKey = config('services.recaptcha.site_key'))
    <div class="store-recaptcha-wrap" style="margin: 16px 0;">
        <div class="g-recaptcha" data-sitekey="{{ $siteKey }}"></div>
        @error('g-recaptcha-response')
            <span style="display: block; margin-top: 6px; color: #EE1E26; font-size: 13px; font-weight: 700;">{{ $message }}</span>
        @enderror
    </div>
    @once
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endonce
@endif
