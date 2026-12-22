@if (config('turnstile.enabled') && config('turnstile.site_key'))
    <div class="turnstile-wrapper flex flex-col gap-4">
        <div id="turnstile-widget"></div>

        @if ($errors->has('data.turnstile_response'))
            <p class="text-sm text-danger-600 dark:text-danger-400">
                {{ $errors->first('data.turnstile_response') }}
            </p>
        @endif
    </div>
@endif
