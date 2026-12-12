@php
    $preferences = $theme->getThemePreferences();
    $rootAttributes = new \Illuminate\View\ComponentAttributeBag;
    foreach ($preferences as $name => $value) {
        $rootAttributes = $rootAttributes->merge(['data-'.$name => $value, 'x-bind:data-'.$name => 'preferences.'.$name]);
    }
@endphp
<span hidden class="saasify-root" {{ $rootAttributes }} x-data="{ preferences: @js($preferences) }" x-on:saasify-theme-updated.window="if ($event.detail.panel === @js(filament()->getId())) { preferences = $event.detail.preferences; window.__saasifyToastPrefs = $event.detail.preferences }" x-init="window.__saasifyToastPrefs = preferences"></span>
<style>
/* Progress bar: JS-driven (.saasify-progress-bar). Suppress any CSS ::after bars to avoid duplicates. */
.fi-no-notification { position: relative !important; overflow: hidden !important; }
.fi-no-notification::after { display: none !important; content: none !important; animation: none !important; }
.saasify-progress-bar {
    position: absolute !important;
    left: 0 !important;
    bottom: 0 !important;
    height: 3px !important;
    width: 100% !important;
    background: var(--saasify-toast-tone, var(--saasify-accent, var(--primary-500, #14b8a6))) !important;
    transform-origin: left !important;
    z-index: 9999 !important;
    box-shadow: 0 -1px 2px rgba(0,0,0,.2) !important;
    pointer-events: none !important;
    transform: scaleX(1);
}
.saasify-progress-bar.saasify-type-bar { height: 5px !important; opacity: .9 !important; }
.saasify-progress-bar.saasify-type-pill { height: 4px !important; left: 10px !important; right: 10px !important; width: auto !important; bottom: 6px !important; border-radius: 999px !important; }
</style>

{{-- Keep portaled dropdown panels inside the viewport --}}
<script>
(function () {
    var TOAST_DURATIONS = { '3s': 3000, '5s': 5000, '8s': 8000, '12s': 12000 };

    function readToastPrefs() {
        var prefs = window.__saasifyToastPrefs;
        if (prefs && typeof prefs === 'object') {
            return prefs;
        }
        var root = document.querySelector('.saasify-root');
        if (! root || ! root.dataset) {
            return {};
        }
        return {
            toast_duration: root.dataset.toastDuration,
            toast_progress: root.dataset.toastProgress,
            toast_progress_type: root.dataset.toastProgressType,
            toast_style: root.dataset.toastStyle,
        };
    }

    function getConfig() {
        var prefs = readToastPrefs();
        var duration = prefs.toast_duration || '5s';
        var progress = prefs.toast_progress || 'show';
        var type = prefs.toast_progress_type || 'line';
        var style = prefs.toast_style || 'minimal';
        var show = progress === 'show' && duration !== 'persistent';
        var ms = TOAST_DURATIONS[duration] || 5000;
        return { show: show, ms: ms, type: type, style: style };
    }

    function removeBar(toast) {
        var bar = toast.querySelector('.saasify-progress-bar');
        if (bar) {
            if (bar._rafId) cancelAnimationFrame(bar._rafId);
            bar.remove();
        }
        delete toast._saasifyBarKey;
    }

    function applyBarStyle(bar, config) {
        bar.classList.remove('saasify-type-bar', 'saasify-type-pill');
        if (config.type === 'bar') bar.classList.add('saasify-type-bar');
        if (config.type === 'pill') bar.classList.add('saasify-type-pill');

        // Filled toast style needs a light bar for contrast
        if (config.style === 'filled') {
            bar.style.background = 'rgba(255,255,255,0.85)';
        } else {
            bar.style.background = '';
        }
    }

    function createOrUpdateBar(toast, config) {
        var key = config.ms + '|' + config.type + '|' + config.style;
        var bar = toast.querySelector('.saasify-progress-bar');

        // If config changed, recreate to restart animation correctly
        if (bar && toast._saasifyBarKey !== key) {
            removeBar(toast);
            bar = null;
        }

        if (bar) return;

        bar = document.createElement('div');
        bar.className = 'saasify-progress-bar';
        applyBarStyle(bar, config);
        bar.style.transform = 'scaleX(1)';
        toast.appendChild(bar);
        toast._saasifyBarKey = key;

        var start = performance.now();
        function animate(now) {
            // Stop if bar was removed/replaced
            if (! bar.isConnected) return;
            var elapsed = now - start;
            var progress = Math.max(0, 1 - (elapsed / config.ms));
            bar.style.transform = 'scaleX(' + progress + ')';
            if (progress > 0) {
                bar._rafId = requestAnimationFrame(animate);
            } else {
                bar.style.transform = 'scaleX(0)';
            }
        }
        bar._rafId = requestAnimationFrame(animate);
    }

    function syncToasts() {
        var config = getConfig();
        document.querySelectorAll('.fi-no-notification').forEach(function (toast) {
            if (! config.show) {
                removeBar(toast);
            } else {
                createOrUpdateBar(toast, config);
            }
        });
    }

    var toastObserver = new MutationObserver(function () { syncToasts(); });
    toastObserver.observe(document.body || document.documentElement, { childList: true, subtree: true });

    // When prefs update (save/preview/test), resync: remove/add bars as needed
    window.addEventListener('saasify-theme-updated', function () {
        window.requestAnimationFrame(function () {
            // Force re-evaluation for existing toasts (config may have changed)
            document.querySelectorAll('.fi-no-notification').forEach(function (toast) {
                delete toast._saasifyBarKey;
            });
            syncToasts();
        });
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', syncToasts);
    } else {
        syncToasts();
    }

    function clampPanel(panel) {
        if (!panel || typeof panel.getBoundingClientRect !== 'function') return;
        var rect = panel.getBoundingClientRect();
        var vw = window.innerWidth;
        if (rect.right > vw - 8) {
            var newLeft = Math.max(8, vw - rect.width - 8);
            panel.style.left = newLeft + 'px';
        }
        if (rect.left < 8) {
            panel.style.left = '8px';
        }
    }

    document.addEventListener('dropdown-opened', function (event) {
        var panel = event.target;
        setTimeout(function () { clampPanel(panel); }, 0);
    }, true);

    var observer2 = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
            if (mutation.type !== 'attributes' || mutation.attributeName !== 'style') return;
            var target = mutation.target;
            if (target && target.classList && target.classList.contains('fi-dropdown-panel') && target.style.display === 'block') {
                clampPanel(target);
            }
        });
    });

    observer2.observe(document.body, { attributes: true, subtree: true, attributeFilter: ['style'] });
})();
</script>
