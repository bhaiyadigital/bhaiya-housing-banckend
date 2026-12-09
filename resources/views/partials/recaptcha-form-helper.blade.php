{{--
    reCAPTCHA v3 for normal (page-reload) forms such as the Customer and Landowner contact forms.
    The reCAPTCHA script and window.__recaptchaSiteKey come from partials/floating.blade.php (included on every page).

    getFormRecaptchaToken('some_action') resolves with a fresh token, or null if reCAPTCHA is not
    configured / could not load. The server decides what to do when the token is missing.
--}}
<script>
    window.getFormRecaptchaToken = function (action) {
        if (!window.loadRecaptcha) { return Promise.resolve(null); }
        return window.loadRecaptcha().then(function (loaded) {
            if (!loaded) { return null; }
            return window.grecaptcha.execute(window.__recaptchaSiteKey, { action: action })
                .then(function (token) { return token; }, function () { return null; });
        });
    };
</script>
