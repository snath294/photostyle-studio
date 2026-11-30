# Testing and QA
## Static checks
Run PHP lint: find . -name '*.php' -print0 | xargs -0 -n1 php -l
Run project checks: python3 tests/static_check.py
## Manual WordPress matrix
1. Install on clean WordPress 6.2+ / PHP 7.4+ test site; activate and check logs.
2. Add shortcode page; verify frontend assets absent on pages without shortcode.
3. Test JPG, PNG, WebP; reject PDF/SVG/GIF and >15 MB.
4. Reject >24 MP images.
5. Test all presets/sliders, rotate, flip, compare, reset and PNG export.
6. Test mobile/desktop and two shortcode instances.
7. Check caching/minification and common block themes.
## Gap
Automated WordPress/browser integration testing is not included yet; add a local WP harness and Playwright next.
