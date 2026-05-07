# Project Changes Summary

Date: 2026-04-03

This document summarizes the changes implemented in this project during the recent edit session.

Important: The current homepage at `/` should remain intact. Any new homepage should be added on a separate route such as `/new-home` rather than replacing `/`.

## 1) Removed `/home-preview` page completely

- Removed route from `routes/web.php`
  - Deleted: `Route::get('/home-preview', [PageController::class, 'homePreview'])->name('homePreview');`
- Removed controller method from `app/Http/Controllers/website/PageController.php`
  - Deleted: `homePreview()`
- Deleted view file
  - Deleted: `resources/views/website/home_preview.blade.php`

## 2) Homepage (`resources/views/website/home.blade.php`)

- Updated hero title line breaks to force cleaner two-line heading on desktop.
- Added dark overlay above Vanta background for readability, then tuned it lighter.
  - Final overlay: `bg-black/45`
- Added spacing above the "De-Risk Modernization" section border line.
  - Final section spacing uses top margin.
- Container alignment updated to use shared site container class where applicable.

## 2a) Pre-existing Vanta/Three script updates (merged)

These changes were made before this session and are now included in the consolidated summary:

- Vanta/Three scripts are loaded from relative paths and self-hosted under `public/js/`.
  - `public/js/three.min.js`
  - `public/js/vanta.net.min.js`
  - `public/js/vanta.rings.min.js`
- Script tags are placed in the document `<head>` via `@section('head-js')` so they load earlier without breaking page init.
- Preload hints are used for Vanta/Three assets to reduce initial render delay.

Note: `resources/views/website/home_preview.blade.php` was removed as part of the `/home-preview` page removal. Any earlier edits to that file are now moot because the page no longer exists.

## 3) Global layout/header/breadcrumb alignment

- Header container aligned with page content container.
  - Updated: `resources/views/website/layouts/includes/header.blade.php`
  - Header now uses: `site-container`
- Breadcrumb bar aligned with same container system.
  - Updated: `resources/views/website/layouts/includes/breadcrumbs.blade.php`
  - Breadcrumb wrapper now uses: `site-container`
- Pro Services hero aligned with global container system.
  - Updated: `resources/views/website/pro_services.blade.php`
  - Hero wrapper now uses: `site-container`

## 4) Header top-line issue fix

- Removed default margin/padding effects and width constraints at root level.
  - Updated: `resources/views/website/layouts/includes/headcss.blade.php`
- Removed `glass-card` from header and gave header explicit styling.
  - Updated: `resources/views/website/layouts/includes/header.blade.php`
  - Added dedicated `.header-nav` styles in `headcss.blade.php`
- Removed Home-specific `bg-lightBlue` class from `<body>` in main layout.
  - Updated: `resources/views/website/layouts/main.blade.php`
- Removed UTF-8 BOM from include files that were outputting hidden characters above layout sections.
  - Updated encoding for:
    - `resources/views/website/layouts/includes/header.blade.php`
    - `resources/views/website/layouts/includes/footer.blade.php`
- Cleared compiled Blade views.
  - Command run: `php artisan view:clear`

## 5) Footer social icon hover behavior

- Reworked footer social icons to properly show platform brand colors on hover.
  - Updated: `resources/views/website/layouts/includes/footer.blade.php`
- Replaced image-based icons with inline SVG using `currentColor` so hover color works reliably:
  - LinkedIn hover: `#0A66C2`
  - YouTube hover: `#FF0000`

## 6) Partners page logo asset updates

- Replaced GFT logo references with new PNG asset path.
  - Updated: `resources/views/website/partners.blade.php`
  - New asset path used: `website/assets/partners/GFT-Technologies_Logo_rgb_1.png`
- Moved provided GFT logo file into organized assets folder.
  - Added: `public/website/assets/partners/GFT-Technologies_Logo_rgb_1.png`

## 7) Partners page broken-logo handling and logo sizing

- Added fail-safe image error handling for active partner carousel cards:
  - If a logo fails to load, its entire card is hidden.
  - Implemented with `onerror` handler on image tags in the active logo strip.
- Increased specific logo sizes:
  - GFT increased in active strip.
  - AWS increased in active strip using explicit transform scale.
- Current AWS active-strip implementation:
  - `style="transform: scale(5); transform-origin: center;"`
- Important note:
  - Tailwind classes like `scale-500` / `scale-1000` are not valid default utilities, so explicit inline transform was used for guaranteed effect.

## 8) Known missing partner assets discovered

The following partner asset paths are referenced but not present in `public/website/assets`:

- `infosys.webp`
- `kyndril.webp`
- `TCS_NewLogo_Final_CMYK.webp`
- `version_1.webp`
- `videos/partners_hero_bg.mp4`

Because of missing files, cards using those assets are now hidden by the fail-safe logic in the active carousel.
