# Diaper Shower (Child Theme)

This repository contains the **Diaper Shower** WordPress child theme.

## What this demonstrates
- Child theme structure and overrides (templates, WooCommerce email templates)
- ACF-driven front-end behavior (where ACF is present)
- Lightweight JS enhancements and custom CSS
- Example patterns for WooCommerce + crowdfunding plugins (e.g. IgnitionDeck) used by the site

## Requirements
- WordPress 6.x
- **Parent theme:** `happy-baby` (not included in this repo)
- Plugins used by this theme on the original site may include:
  - Advanced Custom Fields (ACF)
  - WooCommerce
  - IgnitionDeck (or equivalent crowdfunding plugin)

## Notes for public use
- Any email recipients in `wp_mail()` have been replaced with `get_option('admin_email')` for safety.
- Any external webhook endpoints have been replaced with `https://example.com/...` placeholders.
  - If you adapt this theme, move endpoints/keys into environment variables or wp-config constants.

## Install
1. Upload this folder to `wp-content/themes/`
2. Ensure the parent theme `happy-baby` is installed
3. Activate **Diaper Shower** as the current theme

## License
Theme code is intended to be released under **GPL-2.0-or-later** (same as WordPress).
