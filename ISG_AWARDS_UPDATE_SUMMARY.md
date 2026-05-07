# ISG Awards Page Updates Summary

## Scope
This document summarizes the changes applied to the ISG Awards landing page and lists all affected files plus any referenced assets (images, libraries) used by those changes.

## What Changed (High Level)
- Updated page labeling to "ISG Research" and refined hero/section spacing.
- Reworked the Analyst Perspective section copy and layout, including centering the video and removing the right-side image.
- Replaced the report illustration with the ISG Provider Lens Rising Star graphic and adjusted section spacing.
- Reorganized the report highlights area to span the full width under the two-column layout.
- Adjusted button placement/alignments per feedback and added a mobile-only top gap above the report buttons.
- Reduced spacing and removed border/shadow in the ISG Analyst Recognition section.
- Updated CTA buttons to link to Home and Contact, removed the footnote line, and removed the CTA container border/shadow.
- Documented the CloudFrame footer logo usage and included the footer file and logo asset in the package.

## Affected Files (Edited)
1. `resources/views/website/isg_awards.blade.php`
   - Updated text content, layout structure, spacing, and CTA links.

## Footer Logo (Included for Reference)
The global website footer includes the CloudFrame logo. The file and asset are included in the package for completeness:
1. `resources/views/website/layouts/includes/footer.blade.php`
   - References the logo asset below.
2. `public/website/assets/logo-new.png`
   - CloudFrame footer logo image.

## Referenced Assets (Images)
These assets are referenced by the updated template and are included in the deliverable:
1. `public/website/assets/computer-4795762_1280.webp`
   - Hero background image.
2. `public/website/assets/d1b95180216122cf507ddb8da057af11.webp`
   - ISG Provider Lens Rising Star graphic and modal image.

## JavaScript / Libraries
- No external JS libraries were added or modified.
- Modal behavior is implemented via inline script within `resources/views/website/isg_awards.blade.php` (existing page behavior).

## Deliverable Contents
The accompanying ZIP includes:
- This summary document.
- The edited Blade template.
- The website footer include file.
- All referenced image assets listed above, including the footer logo.
