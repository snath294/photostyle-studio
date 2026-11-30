# Architecture
WordPress shortcode renders PHP markup, scoped CSS and vanilla JavaScript.
Files: photostyle-studio.php (bootstrap), includes/class-photostyle-studio.php (hooks/shortcode), public/css/editor.css, public/js/editor.js.
## Data flow
Browser File API selects local file → MIME/size/pixel checks → object URL image decode → Canvas 2D renders effects → canvas PNG export downloads locally. No upload endpoint, REST route, AJAX, database or remote API exists.
## Security
PHP direct-access guards; escaped dynamic HTML attributes; static shortcode output; client MIME/size checks; browser decoder; no server upload surface; no third-party JS. Client checks are usability protections, not server-side security controls.
## Performance
Maximum 15 MB file, 24 MP source and 3000 px canvas dimension. Consider worker/tiled rendering before raising limits.
## Future server-side features
Require nonce, capability checks, server MIME validation, randomized filenames, upload limits, retention/deletion policies and privacy documentation.
