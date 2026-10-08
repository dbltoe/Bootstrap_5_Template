Thread: NOT CREATED YET. Suggested title "Bootstrap 5 Plugin Template [Support Thread]", in the forum's Addon Templates section. John creates it; then put the opening post's permalink (`/threads/N?page=1#post-M`) into manifest.php (`$bs5tForumUrl`), readme.html's support section and README.md, rebuild the package, and re-run tests/run_all.ps1.

---

**Bootstrap 5 Plugin Template for Zen Cart 3.0.0**

A responsive storefront template built on **Bootstrap 5.3** and **Font Awesome 7**, as an encapsulated template: one folder under `zc_plugins/`, installed, upgraded and removed from Plugin Manager, and it never writes a file outside that folder.

- Every storefront page, the account pages and the three-page checkout rebuilt on Bootstrap 5's grid and components; checkout in two columns on large screens, one on phones.
- A new default palette, **Harbor**, in which every text and background pairing reaches **WCAG AAA** contrast, at rest and on hover. All 129 colors are editable under Tools > Bootstrap 5 Colors, with CSV export and import, and Bootstrap's own components follow them.
- An optional **AJAX product search**, rewritten without jQuery: results as you type, arrow keys between the field and the results, a status line for screen readers, and Enter still runs the full search page.
- Templates for **One-Page Checkout** (tested with 2.7.0), and a small compatibility layer so plugins that still send Bootstrap 4 markup keep working.
- Installs **beside the ZCA Bootstrap template**, so you can switch between them in Template Selection without either affecting the other.
- **Child templates** for your own changes, so an upgrade never overwrites them.

Zen Cart 3.0.0 on PHP 8.3, 8.4 or 8.5. Bootstrap, Font Awesome and jQuery load from public CDNs, pinned to exact versions with integrity hashes.

This template is a fork of the ZCA Bootstrap template by rbarbour, lat9 and drbyte, and of lat9's encapsulated version of it for 3.0.0. My thanks to all three; the years of work in that template are what this one is built on.

Download: (GitHub release link, once published). The readme in the download covers installing, every setting, the colors tool, child templates and troubleshooting. Questions and reports are welcome here.
