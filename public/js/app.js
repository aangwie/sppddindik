(function () {
    'use strict';

    function escapeSelector(value) {
        if (window.CSS && typeof window.CSS.escape === 'function') {
            return window.CSS.escape(value);
        }
        return String(value).replace(/["\\]/g, '\\$&');
    }

    function renumberRows(container) {
        Array.prototype.forEach.call(container.children, function (row, index) {
            var number = row.querySelector('[data-row-number]');
            if (number) {
                number.textContent = (index + 1) + '.';
            }
        });
    }

    // Konfirmasi form berbasis atribut data-confirm (pengganti onsubmit inline).
    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        var message = form.getAttribute('data-confirm');
        if (message && !window.confirm(message)) {
            event.preventDefault();
            event.stopImmediatePropagation();
        }
    }, true);

    document.addEventListener('change', function (event) {
        var target = event.target;
        if (!(target instanceof HTMLElement)) {
            return;
        }

        if (target.matches('[data-auto-submit]')) {
            var form = target.closest('form');
            if (form) {
                form.requestSubmit ? form.requestSubmit() : form.submit();
            }
        }

        if (target.matches('[data-year-redirect]')) {
            var base = target.getAttribute('data-redirect-base');
            if (base) {
                window.location.href = base + '?tahun=' + encodeURIComponent(target.value);
            }
        }

        if (target.matches('[data-image-preview]') && target.files && target.files[0]) {
            var previewSelector = target.getAttribute('data-image-preview');
            var preview = document.querySelector(previewSelector);
            if (preview) {
                var file = target.files[0];
                var reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');

                    var placeholderSelector = target.getAttribute('data-preview-placeholder');
                    if (placeholderSelector) {
                        var placeholder = document.querySelector(placeholderSelector);
                        if (placeholder) {
                            placeholder.classList.add('hidden');
                        }
                    }
                };
                reader.readAsDataURL(file);
            }
        }
    });

    document.addEventListener('click', function (event) {
        var target = event.target instanceof Element ? event.target.closest('button, a') : null;
        if (!target) {
            return;
        }

        if (target.matches('[data-copy-value-from][data-copy-value-to]')) {
            var source = document.querySelector(target.getAttribute('data-copy-value-from'));
            var destination = document.querySelector(target.getAttribute('data-copy-value-to'));
            if (source && destination) {
                destination.value = source.value;
            }
        }

        if (target.matches('[data-row-remove]')) {
            var row = target.closest('[data-row-item]') || target.parentElement;
            var container = row ? row.parentElement : null;
            if (row && container && container.querySelectorAll('[data-row-item]').length > 1) {
                row.remove();
                renumberRows(container);
            }
        }

        if (target.matches('[data-row-add]')) {
            var template = document.querySelector(target.getAttribute('data-row-add'));
            var list = document.querySelector(target.getAttribute('data-row-container'));
            if (template && list) {
                var fragment = template.content.cloneNode(true);
                list.appendChild(fragment);
                renumberRows(list);

                var newRow = list.lastElementChild;
                var input = newRow ? newRow.querySelector('input[type="text"]') : null;
                if (input) {
                    input.focus();
                }
            }
        }
    });
})();
