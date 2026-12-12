// In-page audit, run via the browser's JS tool on each sweep page. Returns a compact
// object: horizontal overflow, contrast pairs below AAA, and BS4-only class/attribute
// usage still present in the DOM (ours or injected by another plugin).
(() => {
    // color-mix() computes to "color(srgb r g b)" with channels 0-1, not rgb()'s 0-255.
    const parse = c => { const m = c.match(/[\d.]+/g); if (!m) return null; const v = m.map(Number);
        return c.startsWith('color(srgb') ? v.map((x, i) => i < 3 ? x * 255 : x) : v; };
    const lum = rgb => { const f = v => { v /= 255; return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); };
        return 0.2126 * f(rgb[0]) + 0.7152 * f(rgb[1]) + 0.0722 * f(rgb[2]); };
    const bgOf = el => { for (let e = el; e; e = e.parentElement) { const s = getComputedStyle(e);
        if (s.backgroundImage !== 'none' && !s.backgroundImage.startsWith('linear')) return null;
        const c = parse(s.backgroundColor); if (c && (c.length < 4 || c[3] > 0.5)) return c; } return [255, 255, 255]; };
    const visible = el => { const r = el.getBoundingClientRect(); const s = getComputedStyle(el);
        return r.width > 0 && r.height > 0 && s.visibility !== 'hidden' && s.opacity !== '0'; };
    const fails = new Map();
    for (const el of document.querySelectorAll('body *')) {
        if (!visible(el) || el.closest('.visually-hidden, .modal:not(.show), .dropdown-menu:not(.show), .carousel-item:not(.active)')) continue;
        const txt = [...el.childNodes].filter(n => n.nodeType === 3).map(n => n.textContent.trim()).join(' ').trim();
        if (!txt) continue;
        const s = getComputedStyle(el); const fg = parse(s.color); const bg = bgOf(el); if (!fg || !bg) continue;
        const L1 = lum(fg), L2 = lum(bg); const ratio = (Math.max(L1, L2) + 0.05) / (Math.min(L1, L2) + 0.05);
        const large = parseFloat(s.fontSize) >= 24 || (parseFloat(s.fontSize) >= 18.66 && +s.fontWeight >= 700);
        const need = large ? 4.5 : 7;
        if (ratio < need) {
            const key = s.color + ' on rgb(' + bg.slice(0, 3).join(', ') + ')';
            const id = el.tagName.toLowerCase() + (el.id ? '#' + el.id : '') + (el.classList.length ? '.' + [...el.classList].slice(0, 3).join('.') : '');
            if (!fails.has(key)) fails.set(key, { ratio: +ratio.toFixed(2), need, n: 0, sample: txt.slice(0, 40), el: id });
            fails.get(key).n++;
        }
    }
    // Icon-only controls (no text node anywhere, an <i>/<svg> glyph) are skipped above, which
    // let a white magnifier sit on the gold extra-button background (1.9:1) unnoticed. The
    // glyph is graphics, so it is held to 4.5:1, the AAA large-text level, against what
    // the control itself paints behind it.
    for (const el of document.querySelectorAll('a, button')) {
        if (!visible(el) || el.innerText.trim() || el.closest('.modal:not(.show), .dropdown-menu:not(.show), .carousel-item:not(.active)')) continue;
        const glyph = el.querySelector('i, svg');
        if (!glyph || !visible(glyph)) continue;
        // Measured behind the glyph, not the control: a link can wrap a painted span.btn.
        const fg = parse(getComputedStyle(glyph).color); const bg = bgOf(glyph); if (!fg || !bg) continue;
        const L1 = lum(fg), L2 = lum(bg); const ratio = (Math.max(L1, L2) + 0.05) / (Math.min(L1, L2) + 0.05);
        if (ratio < 4.5) {
            const key = 'icon ' + getComputedStyle(glyph).color + ' on rgb(' + bg.slice(0, 3).join(', ') + ')';
            const id = el.tagName.toLowerCase() + (el.id ? '#' + el.id : '') + (el.classList.length ? '.' + [...el.classList].slice(0, 3).join('.') : '');
            if (!fails.has(key)) fails.set(key, { ratio: +ratio.toFixed(2), need: 4.5, n: 0, sample: el.getAttribute('aria-label') || '(icon)', el: id });
            fails.get(key).n++;
        }
    }
    const bs4 = ['form-group', 'form-row', 'form-inline', 'input-group-append', 'input-group-prepend', 'custom-select',
        'custom-control', 'custom-control-input', 'custom-control-label', 'custom-checkbox', 'custom-radio', 'sr-only',
        'btn-block', 'badge-pill', 'no-gutters', 'media', 'media-body', 'close', 'float-left', 'float-right',
        'text-left', 'text-right', 'ml-auto', 'mr-auto', 'font-weight-bold', 'jumbotron'];
    const bs4found = {};
    for (const c of bs4) { const n = document.getElementsByClassName(c).length; if (n) bs4found[c] = n; }
    for (const a of ['toggle', 'target', 'dismiss', 'ride', 'slide', 'slide-to', 'parent']) {
        const n = document.querySelectorAll('[data-' + a + ']').length; if (n) bs4found['data-' + a] = n;
    }
    // Structure, as Siteimprove reports it: the first heading is the <h1>, no heading level
    // is skipped, and all visible text sits inside a landmark.
    const heads = [...document.querySelectorAll('h1, h2, h3, h4, h5, h6')].filter(visible).map(h => +h.tagName[1]);
    const skips = heads.filter((lvl, i) => i > 0 && lvl - heads[i - 1] > 1).length;
    const landmarks = 'header, nav, main, footer, aside, [role=banner], [role=navigation], [role=main], [role=contentinfo], [role=complementary], [role=search], [role=region], [role=dialog]';
    // "Content missing after heading": a heading with no visible text, image or control
    // before the next heading (a price or a "Please Choose:" prompt marked up as <h2>).
    const headEls = [...document.querySelectorAll('h1, h2, h3, h4, h5, h6')].filter(visible);
    const emptyHeadings = headEls.filter((h, i) => {
        const next = headEls[i + 1];
        const tw = document.createTreeWalker(document.body, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT);
        let last = h; while (last.lastChild) last = last.lastChild;
        tw.currentNode = last;
        for (let n; (n = tw.nextNode());) {
            if (next && (n === next || next.contains(n))) return true;
            if (n.nodeType === 3 ? (n.textContent.trim() && visible(n.parentElement) && !n.parentElement.closest('script, style, .visually-hidden'))
                                 : (n.matches('img, input, select, textarea, button') && visible(n))) return false;
        }
        return true;
    }).map(h => h.tagName.toLowerCase() + ' "' + h.innerText.trim().slice(0, 30) + '"');
    // A skip link (.visually-hidden-focusable) is clipped to 1px until it has focus, and is
    // shown at full size over the page when it does: skip it while it is hidden.
    const hiddenSkip = e => !!e.closest('.visually-hidden-focusable:not(:focus):not(:focus-within)');
    let outside = 0;
    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
    for (let n; (n = walker.nextNode());) {
        const p = n.parentElement;
        if (n.textContent.trim() && p && !p.closest('script, style, noscript, template') && visible(p) && !hiddenSkip(p) && !p.closest(landmarks)) outside++;
    }
    // Target size, WCAG 2.5.5 (AAA): stand-alone controls at least 44 x 44. Links inside
    // running text are exempt; 43.5 allows for sub-pixel borders when zoomed.
    const inText = e => getComputedStyle(e).display === 'inline' && [...e.parentElement.childNodes].some(c => c.nodeType === 3 && c.textContent.trim());
    const small = [...document.querySelectorAll('a[href], button, input:not([type=hidden]), select, textarea, [role=button]')]
        .filter(e => visible(e) && !hiddenSkip(e) && !e.closest('.visually-hidden, .modal:not(.show), .carousel-item:not(.active)') && !inText(e))
        // A checkbox or radio's target is its .form-check row: the label spans the row
        // (stylesheet_bs5t_targets.css), so a click anywhere on it toggles the box.
        .map(e => (e.matches('.form-check-input') && e.closest('.form-check')?.querySelector('label.form-check-label')) ? e.closest('.form-check') : e)
        .filter(e => { const r = e.getBoundingClientRect(); return r.width < 43.5 || r.height < 43.5; })
        .map(e => { const r = e.getBoundingClientRect(); return Math.round(r.width) + 'x' + Math.round(r.height) + ' ' + e.tagName.toLowerCase() + ' "' + (e.innerText || e.getAttribute('aria-label') || '').trim().slice(0, 25) + '"'; });
    return {
        w: innerWidth,
        overflowX: document.documentElement.scrollWidth > innerWidth ? document.documentElement.scrollWidth : 0,
        contrast: [...fails.entries()].sort((a, b) => a[1].ratio - b[1].ratio).slice(0, 12).map(([k, v]) => ({ pair: k, ...v })),
        bs4: bs4found,
        firstHeading: heads.length ? 'h' + heads[0] : null,
        headingSkips: skips,
        emptyHeadings,
        textOutsideLandmarks: outside,
        smallTargets: small.slice(0, 15),
    };
})()
