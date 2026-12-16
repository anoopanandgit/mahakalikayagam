# Mahakalikayagam — Integrated Malayalam Website

This package combines the original `Mahakalikayagam_malayalam1` website with five animated experiences placed vertically in the main page:

1. Divine blessing — glowing goddess aura and blessing particles
2. Gold rain — flowing, shining gold coins
3. Pitru moksha — animated river, leaves and temple flag
4. Loka samadhanam — floating leaves and sage scene
5. Punarjanmam — revolving solar system

## Run locally
Extract the ZIP and open `index.html` in Chrome, Edge or Firefox. For best results, run it from a local web server or upload the entire folder to your hosting account. Keep the directory structure unchanged.

## Upload to cPanel
Upload the contents of this folder into your website's document root (often `public_html`). Make sure `index.html`, `style.css`, `script.js`, `integration.js`, `assets/`, and `sections/` are all uploaded.

## Structure
- `index.html` — main website and the five vertically stacked animation sections
- `style.css` — original main-site styles plus integration panel styles
- `script.js` — original main-site interactions
- `integration.js` — responsive iframe height communication
- `assets/` — original main-site images and video
- `sections/divine/` — divine blessing animation and its assets
- `sections/gold/` — gold coin animation and its assets
- `sections/foreground/` — river, leaves and temple flag animation and its assets
- `sections/loka/` — world peace animation and its assets
- `sections/solar/` — solar system animation and planet images

## Integration method
Each animation remains in an isolated same-origin frame within the main page. This prevents CSS selectors, JavaScript variables, canvas elements and duplicate element IDs from one animation interfering with the others. The parent page automatically receives each section's content height, including after responsive layout changes. All five experiences appear one below another as part of the same website and use the bundled local assets.

## Content note
The original main website content and each supplied animation's text have been retained as provided in their source packages. The dates or wording across the supplied materials may differ; they have not been silently reconciled. Please review event dates and Malayalam copy before publishing.
\n\n## Latest requested updates\n- Corrected the Malayalam hero title to “മഹാകാളികാ യാഗം”.\n- The bundled MP4 now plays as a full-bleed hero background, with the hero text layered above it.\n- Replaced the former section 06 brochure image gallery with the complete “ദൃശ്യാനുഭവങ്ങൾ / ഭക്തിയുടെ ദിവ്യദൃശ്യങ്ങൾ” animation section. Remaining sections retain their original order and content.\n- Replaced the decorative map artwork with an embedded Google Map for Pournamikavu Sri Bala Tripura Sundari Devi Temple.\n

## Latest integration update
- Integrated the supplied self-contained realistic planet animation into section 05, “പുണർജന്മം — സൂര്യനെ ചുറ്റി സഞ്ചരിക്കുന്ന ഗ്രഹങ്ങൾ”, replacing the previous solar animation page. The surrounding section title and description are unchanged.
- Redesigned section 07 location panel with a professional temple header, framed live Google Map, address strip, and prominent directions link. Existing address and Google Maps destination are retained.
