// In-page audit, run via the browser's JS tool on each sweep page. Returns a compact
// object: horizontal overflow, contrast pairs below AAA, and BS4-only class/attribute
// usage still present in the DOM (ours or injected by another plugin).
(() => {
    const parse = c => { const m = c.match(/[\d.]+/g); return m ? m.map(Number) : null; };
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
        const fg = parse(getComputedStyle(glyph).color); const bg = bgOf(el); if (!fg || !bg) continue;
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
    return {
        w: innerWidth,
        overflowX: document.documentElement.scrollWidth > innerWidth ? document.documentElement.scrollWidth : 0,
        contrast: [...fails.entries()].sort((a, b) => a[1].ratio - b[1].ratio).slice(0, 12).map(([k, v]) => ({ pair: k, ...v })),
        bs4: bs4found,
    };
})()
