# PhotoStyle Studio
Free browser-based photo editor delivered as an installable WordPress plugin.

**Version:** 0.1.0 · **Repository:** snath294/photostyle-studio · **License:** GPL-2.0-or-later

## MVP features
- Shortcode: [photostyle_studio]
- Responsive editor UI; JPG, PNG and WebP upload (15 MB maximum)
- 12 visual presets; brightness, contrast, saturation and warmth
- Rotate, horizontal flip, hold-to-compare and PNG download
- Browser-local image processing; no upload to this website by this editor

## Install
1. Upload the ZIP through WordPress → Plugins → Add New Plugin → Upload Plugin.
2. Activate PhotoStyle Studio.
3. Add [photostyle_studio] to a page using a Shortcode block.

## Requirements
WordPress 6.2+, PHP 7.4+, modern browser with Canvas/File API. No Composer, npm, external JS, API key or paid service.

## Limitations
This MVP does not include AI image transformation, background removal, face preservation, cloud storage, accounts, layers, masks, text, stickers, crop tool or undo/redo. PNG export uses a canvas capped at 3000 px per dimension.

See docs/PRD.md, docs/ARCHITECTURE.md, docs/ROADMAP.md and docs/TESTING.md.
