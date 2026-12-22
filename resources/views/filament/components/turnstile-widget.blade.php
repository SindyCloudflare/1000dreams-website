@if (config('turnstile.enabled') && config('turnstile.site_key'))
    <div class="turnstile-wrapper flex flex-col gap-4">
        <div id="turnstile-widget"></div>
    </div>
@endif
