// -----
// As-you-type product search for the Bootstrap 5 Plugin Template (no jQuery).
//
// The modal (modalboxes/tpl_ajax_search.php) holds a real GET form to the search-results
// page: Enter submits it natively, so this script only adds the live results. Based on
// lat9's AJAX search for the ZCA Bootstrap template.
//
// - Requests are debounced, and each new one aborts the previous, so a slow response for
//   an old keyword can never overwrite the results for the current one.
// - A polite live region announces the count (or "no matches"), not the whole list.
// - ArrowDown from the field moves into the results; ArrowUp/ArrowDown move between them,
//   and ArrowUp from the first result returns to the field.
//
(function () {
    'use strict';

    const DEBOUNCE_MS = 300;

    function init() {
        const modal = document.getElementById('search-wrapper');
        const input = document.getElementById('search-input');
        const form = document.getElementById('search-form');
        const content = document.getElementById('search-content');
        const status = document.getElementById('search-status');
        const spinner = document.getElementById('search-spinner');
        if (!modal || !input || !form || !content || !status) {
            return;
        }

        const minLength = parseInt(input.dataset.minLength, 10) || 3;
        const maxLength = parseInt(input.dataset.maxLength, 10) || 64;
        const text = modal.dataset;
        let timer = null;
        let controller = null;
        let lastKeyword = '';

        // Safari's "smart quotes" become plain quotes before matching.
        function keyword() {
            return input.value.replace(/[“”]/g, '"').replace(/[‘’]/g, "'").trim();
        }

        function setBusy(busy) {
            spinner?.classList.toggle('d-none', !busy);
            content.setAttribute('aria-busy', busy ? 'true' : 'false');
        }

        function show(html, message) {
            content.innerHTML = html;
            status.textContent = message;
        }

        function cancelPending() {
            clearTimeout(timer);
            if (controller) {
                controller.abort();
                controller = null;
            }
            setBusy(false);
        }

        async function search() {
            const kw = keyword();
            if (kw.length < minLength || kw.length > maxLength) {
                cancelPending();
                lastKeyword = '';
                show('', kw.length < minLength ? text.textMin : '');
                return;
            }
            if (kw === lastKeyword) {
                return;
            }
            lastKeyword = kw;

            if (controller) {
                controller.abort();
            }
            controller = new AbortController();
            const mine = controller;
            setBusy(true);
            status.textContent = text.textSearching;

            try {
                const response = await fetch('ajax.php?act=ajaxBs5tSearch&method=searchProducts', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    },
                    body: new URLSearchParams({ keywords: kw, securityToken: input.dataset.token || '' }),
                    credentials: 'same-origin',
                    cache: 'no-store',
                    signal: mine.signal,
                });
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                const data = await response.json();
                if (mine !== controller) {
                    return;     // superseded while the body was being read
                }
                if (data.count > 0) {
                    show(data.searchHtml, text.textResults.replace('%u', data.count));
                } else if (data.count === 0) {
                    show('', text.textNone);
                } else {
                    show('', '');
                }
            } catch (err) {
                if (err.name === 'AbortError') {
                    return;
                }
                lastKeyword = '';   // let the same keyword be retried
                show('', text.textError);
            } finally {
                if (mine === controller) {
                    controller = null;
                    setBusy(false);
                }
            }
        }

        function results() {
            return Array.from(content.querySelectorAll('a.sugg-item'));
        }

        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(search, DEBOUNCE_MS);
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown') {
                const first = results()[0];
                if (first) {
                    e.preventDefault();
                    first.focus();
                }
            }
        });

        content.addEventListener('keydown', function (e) {
            if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') {
                return;
            }
            const items = results();
            const i = items.indexOf(document.activeElement);
            if (i === -1) {
                return;
            }
            e.preventDefault();
            if (e.key === 'ArrowDown') {
                items[Math.min(i + 1, items.length - 1)].focus();
            } else if (i === 0) {
                input.focus();
            } else {
                items[i - 1].focus();
            }
        });

        // Enter submits the real form; drop any live search still in flight.
        form.addEventListener('submit', cancelPending);

        modal.addEventListener('shown.bs.modal', function () {
            input.focus();
            input.select();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
