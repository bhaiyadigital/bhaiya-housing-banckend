{{--
    reCAPTCHA v3 for normal (page-reload) forms such as the Customer and Landowner contact forms.
    The reCAPTCHA script and window.__recaptchaSiteKey come from partials/floating.blade.php (included on every page).

    getFormRecaptchaToken('some_action') resolves with a fresh token, or null if reCAPTCHA is not
    configured / could not load. The server decides what to do when the token is missing.
--}}
<script>
    window.getFormRecaptchaToken = function (action) {
        return new Promise(function (resolve) {
            if (!window.grecaptcha || !window.__recaptchaSiteKey) { resolve(null); return; }
            grecaptcha.ready(function () {
                grecaptcha.execute(window.__recaptchaSiteKey, { action: action })
                    .then(resolve)
                    .catch(function () { resolve(null); });
            });
        });
    };
</script>
