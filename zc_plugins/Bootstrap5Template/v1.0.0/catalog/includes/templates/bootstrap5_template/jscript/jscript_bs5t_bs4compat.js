// -----
// Bootstrap 5 Plugin Template -- Bootstrap 4 compatibility layer (behavior).
//
// The template's own markup is native Bootstrap 5. Storefront plugins written for the
// Bootstrap 4 ZCA template (One-Page Checkout, payment modules ...) still emit
// data-toggle / data-target / data-dismiss, which Bootstrap 5 ignores, and some call the
// jQuery API the Bootstrap 4 way. This file bridges both:
//
//   1. copies each Bootstrap 4 data-* attribute to its data-bs-* name, on load and for
//      markup added later (OPC replaces checkout blocks over AJAX), with a click-time
//      fallback for anything the observer has not reached yet;
//   2. restores Bootstrap 4's "a bare .modal() / .modal({...}) shows the modal". In
//      Bootstrap 5's jQuery bridge that call only creates the instance, so a plugin's
//      modal silently never opens.
//
(function () {
    'use strict';

    var names = ['toggle', 'target', 'dismiss', 'parent', 'ride', 'slide', 'slide-to', 'interval',
        'placement', 'content', 'trigger', 'backdrop', 'keyboard', 'offset', 'spy', 'html',
        'container', 'delay', 'boundary', 'pause', 'wrap'];
    var selector = names.map(function (n) { return '[data-' + n + ']'; }).join(',');

    function upgrade(el) {
        names.forEach(function (n) {
            var v = el.getAttribute('data-' + n);
            if (v !== null && !el.hasAttribute('data-bs-' + n)) {
                el.setAttribute('data-bs-' + n, v);
            }
        });
    }
    function upgradeTree(root) {
        if (root.nodeType !== 1) {
            return;
        }
        if (root.matches(selector)) {
            upgrade(root);
        }
        root.querySelectorAll(selector).forEach(upgrade);
    }

    // Capture phase: runs before Bootstrap's own (bubbling) delegated click handlers.
    document.addEventListener('click', function (e) {
        var el = e.target.closest && e.target.closest(selector);
        if (el) {
            upgrade(el);
        }
    }, true);

    document.addEventListener('DOMContentLoaded', function () {
        upgradeTree(document.documentElement);
        new MutationObserver(function (mutations) {
            mutations.forEach(function (m) {
                m.addedNodes.forEach(upgradeTree);
            });
        }).observe(document.documentElement, { childList: true, subtree: true });

        // Bootstrap registers its jQuery plugins in its own DOMContentLoaded handler,
        // which was attached first (its bundle loads before this file), so $.fn.modal
        // exists by now.
        var $ = window.jQuery;
        if (!$ || !$.fn.modal || $.fn.modal.bs5tWrapped) {
            return;
        }
        var original = $.fn.modal;
        var wrapped = function (config) {
            var result = original.apply(this, arguments);
            if (config === undefined || (typeof config === 'object' && config !== null && config.show !== false)) {
                this.each(function () {
                    window.bootstrap.Modal.getOrCreateInstance(this).show();
                });
            }
            return result;
        };
        Object.assign(wrapped, original, { bs5tWrapped: true });
        $.fn.modal = wrapped;
    });
})();
