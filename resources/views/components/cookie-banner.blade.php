<div id="cookie-banner"
     class="fixed inset-x-0 bottom-0 z-50 p-4 bg-bg-dark border-t border-border-dark shadow-lg"
     style="display:none">
    <div class="max-w-5xl mx-auto flex flex-col sm:flex-row items-start sm:items-center gap-4">
        <p class="text-sm text-gray-200 flex-1">
            🍪
            @if(app()->getLocale() === 'es')
                Este sitio utiliza únicamente cookies técnicas necesarias para recordar tu preferencia de idioma. No se almacena ningún dato personal ni se comparte información con terceros.
                <a href="{{ route('privacy', app()->getLocale()) }}" class="text-accent hover:underline ml-1">Más información</a>
            @else
                This site uses only technical cookies to remember your language preference. No personal data is stored or shared with third parties.
                <a href="{{ route('privacy', app()->getLocale()) }}" class="text-accent hover:underline ml-1">Learn more</a>
            @endif
        </p>
        <button id="cookie-accept"
                class="btn-primary shrink-0 text-sm px-5 py-2">
            {{ app()->getLocale() === 'es' ? 'Entendido' : 'Got it' }}
        </button>
    </div>
</div>

<script>
(function () {
    var COOKIE = 'cookie_consent';
    var DAYS   = 30;

    function getCookie(name) {
        return document.cookie.split('; ').some(function(c){ return c.startsWith(name + '='); });
    }

    function setCookie(name, value, days) {
        var expires = new Date(Date.now() + days * 864e5).toUTCString();
        document.cookie = name + '=' + value + '; expires=' + expires + '; path=/; SameSite=Lax';
    }

    if (!getCookie(COOKIE)) {
        document.getElementById('cookie-banner').style.display = '';
    }

    document.getElementById('cookie-accept').addEventListener('click', function () {
        setCookie(COOKIE, '1', DAYS);
        document.getElementById('cookie-banner').style.display = 'none';
    });
})();
</script>
