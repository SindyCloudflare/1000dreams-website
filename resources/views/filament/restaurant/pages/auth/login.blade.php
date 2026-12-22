<x-filament-panels::page.simple>
    <div class="fi-login-container">
        {{ $this->content }}

        @if (config('turnstile.enabled') && config('turnstile.site_key'))
            <script>
                function setTurnstileToken(token) {
                    const input = document.getElementById('form.turnstile_response')
                        ?? document.querySelector('[wire\\:model="data.turnstile_response"]');

                    if (! input) {
                        return;
                    }

                    input.value = token;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }

                window.onTurnstileLoad = function () {
                    const container = document.getElementById('turnstile-widget');

                    if (! container || ! window.turnstile) {
                        return;
                    }

                    window.turnstile.render(container, {
                        sitekey: @js(config('turnstile.site_key')),
                        callback: function (token) {
                            setTurnstileToken(token);
                        },
                        'expired-callback': function () {
                            setTurnstileToken('');
                        },
                        'error-callback': function () {
                            setTurnstileToken('');
                        },
                    });
                };
            </script>
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=onTurnstileLoad" async defer></script>
        @endif
    </div>
</x-filament-panels::page.simple>
