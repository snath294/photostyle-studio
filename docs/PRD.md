# Product Requirements — PhotoStyle Studio
## Goal
A free, approachable photo editor as an installable WordPress plugin. Visitors can edit without account, payment or remote photo processing.
## Target users
WordPress visitors needing quick visual treatments; beginners; site owners embedding a lightweight editor.
## MVP journey
Open shortcode page → select JPG/PNG/WebP (15 MB max) → browser decodes image → choose preset → adjust brightness/contrast/saturation/warmth → rotate/flip/compare/reset → download PNG.
## Acceptance criteria
- Plugin activates without PHP fatal errors on supported versions.
- Shortcode renders isolated editor; assets enqueue on shortcode pages.
- Reject unsupported types, files >15 MB and images >24 megapixels.
- Presets and controls work; PNG download contains current canvas output.
- Responsive desktop/mobile interface.
- No remote processing, external scripts, API keys, accounts or payments.
## Non-goals
AI generation, face preservation, background removal, cloud storage, layers, masks, text/stickers, crop selection.
## Principles
Core remains free, no forced account, local processing by default, clear limitations.
