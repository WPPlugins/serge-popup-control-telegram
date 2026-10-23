(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('popup-control-editor-form');

        if (!form || typeof wp === 'undefined' || !wp.apiFetch) {
            return;
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            var pagesRaw = form.elements.pages ? form.elements.pages.value : '';
            var pages = pagesRaw
                .split(',')
                .map(function (page) { return page.trim(); })
                .filter(function (page) { return page.length > 0; });

            var payload = {
                name: form.elements.name.value,
                title: form.elements.title.value,
                status: form.elements.status.value,
                content: {
                    body: form.elements.body.value,
                    button_text: form.elements.button_text.value,
                    button_url: form.elements.button_url.value
                },
                display_rules: {
                    pages: pages,
                    delay_seconds: parseInt(form.elements.delay_seconds.value || '0', 10),
                    exit_intent: form.elements.exit_intent.checked
                }
            };

            var notice = document.getElementById('popup-control-notice');
            var submitButton = form.querySelector('button[type="submit"]');

            if (submitButton) {
                submitButton.disabled = true;
            }

            wp.apiFetch({
                path: '/popup-control/v1/popups',
                method: 'POST',
                data: payload
            }).then(function (response) {
                if (notice) {
                    notice.textContent = 'Popup gespeichert (ID ' + response.id + ').';
                    notice.className = 'notice notice-success';
                    notice.hidden = false;
                }
                form.reset();
            }).catch(function (error) {
                if (notice) {
                    notice.textContent = (error && error.message) ? error.message : 'Fehler beim Speichern.';
                    notice.className = 'notice notice-error';
                    notice.hidden = false;
                }
            }).finally(function () {
                if (submitButton) {
                    submitButton.disabled = false;
                }
            });
        });
    });
})();
