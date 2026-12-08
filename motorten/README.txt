MOTORTEN WordPress Theme 1.3.1
================================

Overview
- Persian RTL motorcycle parts and accessories storefront.
- WooCommerce shop, product, catalog, cart and checkout styling.
- Homepage product search supports product names and WooCommerce SKU values.
- Compact category cards use consistent, category-specific inline SVG icons, not repeated stock photos.
- The homepage has one visible H1 and a clear rare-parts request entry point.
- Rare-parts request section continues to use the [motorten_sourcing_form] shortcode supplied by MOTORTEN Core.
- Product compatibility is not inferred by the theme; it must come from verified product data or a dedicated fitment integration.

Requirements
- WordPress 6.2+
- PHP 7.4+
- WooCommerce (recommended; required for live catalog/cart/checkout)

Install / Update
1. Back up the database and current theme files.
2. Test the theme on a staging copy before switching the live theme.
3. In wp-admin, go to Appearance > Themes > Add New > Upload Theme.
4. Upload Motorten_Theme_1.3.1_Three_Pass_Audit.zip.
5. If WordPress asks whether to replace the current theme, confirm only after checking that the backup is complete.
6. Assign the main navigation menu to the theme location “منوی اصلی”.
7. Clear WordPress, hosting and CDN caches after activation.

Version 1.3.1 three-pass audit changes
- Fixed duplicate `dir` attribute in the document root.
- Added a keyboard skip link, explicit navigation relationships and accessible carousel controls.
- Added pause/resume behavior, reduced-motion handling, visibility pause and touch pause to the hero carousel.
- Made all hero slides clickable and added explicit image dimensions to reduce layout shift.
- Added animated WebP versions for the two rare-parts GIFs with GIF fallbacks; original GIFs remain in the package.
- Replaced repeated large category fallback images with compact category-specific inline SVG icon cards.
- Added front-end WooCommerce SKU search support with the password-visibility SQL predicate kept outside the SKU OR group.
- Added a global WooCommerce price-HTML fallback so no-price products show the configured “تماس بگیرید” label on standard catalog/product templates as well as custom cards.
- Improved carousel slide semantics and made hidden slides inert for keyboard navigation; corrected explicit pause/resume behavior.
- Restricted homepage product cards to catalog-visible products.
- Corrected actions for variable/grouped products so they open the product page instead of the rare-parts request form.
- Corrected stock labels for backorders and out-of-stock products.
- Added a contact-price fallback for products without numeric prices and support for the `_motorten_price_label` meta used by MOTORTEN Commerce Workflow.
- No-price product cards send customers to that product’s detail page for price enquiry; out-of-stock priced products route to sourcing.
- Added safe cart/account URL fallbacks and normalized Persian/Arabic numerals in footer telephone links.
- Added reliable rare-parts links that fall back to the homepage form anchor if a dedicated page is absent.
- Added optional store address, opening hours and map URL controls in Appearance > Customize > اطلاعات موتورتن.
- Improved WooCommerce archive, product detail, cart, checkout and account styles; larger type and touch targets; focus indicators; and mobile safe-area spacing.
- Added per-file cache-busting versions based on file modification times.

Important integration notes
- MOTORTEN Commerce Workflow handles admin approval, contact-price metadata and the payment restriction. Test these separately after a theme update.
- MOTORTEN Core supplies the rare-parts form shortcode. The theme displays a clear fallback if that plugin is inactive.
- Product/bike compatibility filtering is intentionally not claimed by the theme unless verified compatibility data and its integration are installed.
- Payment gateway, Telegram notifications, shipping, tax and email delivery are handled by their respective plugins/services.

Validation performed in the build environment
- PHP syntax checks on every PHP template and functions.php.
- JavaScript syntax check.
- CSS parser validation (nested rules and declaration blocks).
- SKU-search SQL grouping test with a mock WordPress query/database adapter.
- Asset dimensions, animated WebP frame count and GIF fallback files checked.
- Static scan for dangerous dynamic execution patterns and remaining Basalam code.

Not verified in this build environment
- A live WordPress + WooCommerce installation with the site's exact active plugin versions.
- Real gateway payments, admin approval workflow, Telegram delivery, email delivery, shipping rates and theme/plugin conflicts.
- Field Web Vitals (LCP/INP/CLS) on motorten.com. These must be measured after deployment using PageSpeed Insights/Search Console or equivalent.
- Live payment, inventory, order approval, rare-parts form, Telegram alert and customer account flows.
