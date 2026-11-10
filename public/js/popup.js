// Frontend trigger logic for popups rendered by PopupRenderer.php.
// PopupControlPopups (localized via wp_localize_script) is an array of
// { id, delaySeconds, exitIntent } describing each popup currently in the
// DOM (hidden by default via the `hidden` attribute).
(function () {
    'use strict';

    if (typeof window.PopupControlPopups === 'undefined') {
        return;
    }

    var STORAGE_PREFIX = 'popup_control_dismissed_';

    function wasDismissed(id) {
        try {
            return sessionStorage.getItem(STORAGE_PREFIX + id) === '1';
        } catch (e) {
            return false;
        }
    }

    function markDismissed(id) {
        try {
            sessionStorage.setItem(STORAGE_PREFIX + id, '1');
        } catch (e) {
            // Ignore (e.g. private browsing storage restrictions).
        }
    }

    function showPopup(el) {
        el.hidden = false;
    }

    function hidePopup(el, id) {
        el.hidden = true;
        markDismissed(id);
    }

    function init() {
        window.PopupControlPopups.forEach(function (popup) {
            var el = document.getElementById('popup-control-popup-' + popup.id);

            if (!el || wasDismissed(popup.id)) {
                return;
            }

            var closeBtn = el.querySelector('.popup-control-close');
            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    hidePopup(el, popup.id);
                });
            }

            el.addEventListener('click', function (event) {
                if (event.target === el) {
                    hidePopup(el, popup.id);
                }
            });

            var shown = false;
            var reveal = function () {
                if (shown || wasDismissed(popup.id)) {
                    return;
                }
                shown = true;
                showPopup(el);
            };

            if (popup.exitIntent) {
                document.addEventListener('mouseout', function (event) {
                    if (!event.relatedTarget && event.clientY <= 0) {
                        reveal();
                    }
                });
            }

            var delayMs = Math.max(0, (popup.delaySeconds || 0) * 1000);
            if (!popup.exitIntent || delayMs > 0) {
                setTimeout(reveal, delayMs);
            }
        });
    }

    // Optimizers (Hummingbird, WP Rocket, ...) may defer/delay this script until
    // after DOMContentLoaded, so run immediately if the DOM is already parsed.
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

