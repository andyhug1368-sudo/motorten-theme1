<?php
/**
 * MOTORTEN theme bootstrap and storefront helpers.
 *
 * @package MOTORTEN
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'MOTORTEN_VERSION' ) ) {
    define( 'MOTORTEN_VERSION', '1.3.1' );
}
if ( ! defined( 'MOTORTEN_DIR' ) ) {
    define( 'MOTORTEN_DIR', get_template_directory() );
}
if ( ! defined( 'MOTORTEN_URI' ) ) {
    define( 'MOTORTEN_URI', get_template_directory_uri() );
}

/** Theme setup. */
function motorten_theme_setup() {
    load_theme_textdomain( 'motorten', MOTORTEN_DIR . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 120,
            'width'       => 240,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );
    add_theme_support(
        'html5',
        array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
    );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    register_nav_menus(
        array(
            'primary' => __( 'منوی اصلی', 'motorten' ),
        )
    );
}
add_action( 'after_setup_theme', 'motorten_theme_setup' );

/** Enqueue versioned theme assets. */
function motorten_enqueue_assets() {
    $assets = array(
        'main'       => MOTORTEN_DIR . '/assets/css/main.css',
        'wordpress'  => MOTORTEN_DIR . '/assets/css/wordpress.css',
        'quality'    => MOTORTEN_DIR . '/assets/css/quality.css',
        'woocommerce'=> MOTORTEN_DIR . '/assets/css/woocommerce.css',
        'script'     => MOTORTEN_DIR . '/assets/js/theme.js',
    );

    $main_version      = file_exists( $assets['main'] ) ? (string) filemtime( $assets['main'] ) : MOTORTEN_VERSION;
    $wordpress_version = file_exists( $assets['wordpress'] ) ? (string) filemtime( $assets['wordpress'] ) : MOTORTEN_VERSION;
    $quality_version   = file_exists( $assets['quality'] ) ? (string) filemtime( $assets['quality'] ) : MOTORTEN_VERSION;
    $wc_version        = file_exists( $assets['woocommerce'] ) ? (string) filemtime( $assets['woocommerce'] ) : MOTORTEN_VERSION;
    $script_version    = file_exists( $assets['script'] ) ? (string) filemtime( $assets['script'] ) : MOTORTEN_VERSION;

    wp_enqueue_style( 'motorten-main', MOTORTEN_URI . '/assets/css/main.css', array(), $main_version );
    wp_enqueue_style( 'motorten-wordpress', MOTORTEN_URI . '/assets/css/wordpress.css', array( 'motorten-main' ), $wordpress_version );
    wp_enqueue_style( 'motorten-quality', MOTORTEN_URI . '/assets/css/quality.css', array( 'motorten-wordpress' ), $quality_version );
    wp_enqueue_script( 'motorten-theme', MOTORTEN_URI . '/assets/js/theme.js', array(), $script_version, true );

    if ( class_exists( 'WooCommerce' ) ) {
        $has_ajax_product_cards = is_front_page()
            || is_shop()
            || is_product_taxonomy()
            || is_product()
            || ( is_search() && 'product' === get_query_var( 'post_type' ) );

        if ( $has_ajax_product_cards ) {
            wp_enqueue_script( 'wc-add-to-cart' );
            // The custom header cart counter is refreshed after AJAX add-to-cart on catalog pages.
            wp_enqueue_script( 'wc-cart-fragments' );
        }

        if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
            wp_enqueue_style( 'motorten-woocommerce', MOTORTEN_URI . '/assets/css/woocommerce.css', array( 'motorten-quality' ), $wc_version );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'motorten_enqueue_assets', 20 );

/** Preload the first static hero image so it can become the homepage LCP candidate. */
function motorten_preload_home_hero() {
    if ( ! is_front_page() ) {
        return;
    }
    printf(
        "<link rel=\"preload\" as=\"image\" href=\"%s\" fetchpriority=\"high\">\n",
        esc_url( MOTORTEN_URI . '/assets/img/hero-motorcycle.webp' )
    );
}
add_action( 'wp_head', 'motorten_preload_home_hero', 2 );

/** Return the selected logo or the bundled MOTORTEN logo. */
function motorten_logo_url() {
    $custom = get_theme_mod( 'custom_logo' );
    if ( $custom ) {
        $image = wp_get_attachment_image_url( $custom, 'full' );
        if ( $image ) {
            return $image;
        }
    }
    return MOTORTEN_URI . '/assets/img/logo-original.jpg';
}

/** WooCommerce shop URL with a safe fallback. */
function motorten_shop_url() {
    if ( function_exists( 'wc_get_page_permalink' ) ) {
        $shop_url = wc_get_page_permalink( 'shop' );
        if ( $shop_url ) {
            return $shop_url;
        }
    }
    return home_url( '/shop/' );
}

/** Resolve cart and account URLs even when WooCommerce pages are not configured. */
function motorten_cart_url() {
    if ( function_exists( 'wc_get_cart_url' ) ) {
        $url = wc_get_cart_url();
        if ( $url ) {
            return $url;
        }
    }
    return home_url( '/cart/' );
}

function motorten_account_url() {
    if ( function_exists( 'wc_get_page_permalink' ) ) {
        $url = wc_get_page_permalink( 'myaccount' );
        if ( $url ) {
            return $url;
        }
    }
    return wp_login_url();
}

/** Normalize Persian/Arabic numerals for clickable telephone links. */
function motorten_tel_href( $phone ) {
    $phone = strtr(
        (string) $phone,
        array(
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        )
    );
    return preg_replace( '/[^0-9+]/', '', $phone );
}

/** Resolve the rare-parts request page or fall back to the homepage form anchor. */
function motorten_rare_parts_url() {
    $page = get_page_by_path( 'rare-parts' );
    if ( $page instanceof WP_Post && 'publish' === get_post_status( $page ) ) {
        return get_permalink( $page );
    }
    return home_url( '/#rare-request-form' );
}

/** Convert Latin digits to Persian digits. */
function motorten_price_digits( $value ) {
    $value = (string) $value;
    return strtr(
        $value,
        array(
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
        )
    );
}

/** Normalize Persian/Arabic letter variants for category keyword matching. */
function motorten_normalize_fa_text( $value ) {
    $value = (string) $value;
    $value = str_replace( array( 'ي', 'ى', 'ك', "\u{200c}", "\u{200f}", "\u{200e}" ), array( 'ی', 'ی', 'ک', '', '', '' ), $value );
    return function_exists( 'mb_strtolower' ) ? mb_strtolower( $value, 'UTF-8' ) : strtolower( $value );
}

/** Choose a consistent outline icon for a WooCommerce product category. */
function motorten_category_icon_svg( $term ) {
    $label = '';
    if ( $term && ! is_wp_error( $term ) ) {
        $label = motorten_normalize_fa_text( $term->name . ' ' . $term->slug );
    }

    $groups = array(
        'rare' => array( 'کمیاب', 'نایاب', 'قطعه خاص', 'سفارشی', 'rare', 'special order' ),
        'brakes' => array( 'ترمز', 'لنت', 'دیسک', 'کفشک', 'brake', 'pad' ),
        'electrical' => array( 'برق', 'شمع', 'دینام', 'کویل', 'استارت', 'چراغ', 'باتری', 'سیم کشی', 'الکترونیک', 'elect', 'spark', 'coil', 'light' ),
        'fuel' => array( 'سوخت', 'بنزین', 'کاربراتور', 'انژکتور', 'باک', 'پمپ بنزین', 'fuel', 'carburetor' ),
        'consumables' => array( 'روغن', 'فیلتر', 'مواد مصرفی', 'گریس', 'lubricant', 'oil', 'filter' ),
        'tools' => array( 'ابزار', 'آچار', 'تعمیرگاه', 'tool', 'wrench' ),
        'transmission' => array( 'کلاچ', 'زنجیر', 'دنده', 'گیربکس', 'انتقال قدرت', 'کیت کلاچ', 'clutch', 'chain', 'gear' ),
        'suspension' => array( 'کمک', 'فنر', 'دوشاخ', 'جلوبندی', 'تعلیق', 'suspension', 'shock' ),
        'wheels' => array( 'چرخ', 'رینگ', 'لاستیک', 'تایر', 'توپی', 'wheel', 'tire', 'tyre' ),
        'body' => array( 'بدنه', 'فلاپ', 'گلگیر', 'قاب', 'طلق', 'آینه', 'زین', 'body', 'fairing', 'mirror' ),
        'cables' => array( 'کابل', 'سیم گاز', 'سیم ترمز', 'سیم کلاچ', 'کیلومتر', 'cable', 'wire' ),
        'accessories' => array( 'اکسسوری', 'جانبی', 'کلاه', 'دستکش', 'لباس', 'کیف', 'محافظ', 'تجهیزات', 'accessor', 'helmet', 'glove' ),
        'engine' => array( 'سیلندر', 'سرسیلندر', 'پیستون', 'سوپاپ', 'میل لنگ', 'میل‌لنگ', 'شاتون', 'اگزوز', 'موتور', 'engine', 'cylinder', 'piston' ),
    );

    $icon_key = 'parts';
    foreach ( $groups as $key => $keywords ) {
        foreach ( $keywords as $keyword ) {
            $keyword = motorten_normalize_fa_text( $keyword );
            $matched = function_exists( 'mb_stripos' )
                ? ( false !== mb_stripos( $label, $keyword, 0, 'UTF-8' ) )
                : ( false !== stripos( $label, $keyword ) );
            if ( $matched ) {
                $icon_key = $key;
                break 2;
            }
        }
    }

    $icons = array(
        'parts' => '<circle cx="32" cy="32" r="21"/><circle cx="32" cy="32" r="7"/><path d="M32 5v8M32 51v8M5 32h8M51 32h8M13 13l6 6M45 45l6 6M51 13l-6 6M19 45l-6 6"/>',
        'rare' => '<circle cx="27" cy="27" r="16"/><path d="m39 39 15 15M20 27h14M27 20v14"/><circle cx="27" cy="27" r="5"/>',
        'consumables' => '<path d="M32 6C25 18 15 29 15 40a17 17 0 0 0 34 0C49 29 39 18 32 6Z"/><path d="M24 42c1 5 4 7 8 8"/>',
        'tools' => '<path d="M39 9a15 15 0 0 0-17 19L8 42a7 7 0 0 0 10 10l14-14A15 15 0 0 0 51 21l-9 9-9-9 6-12Z"/><circle cx="15" cy="49" r="2"/>',
        'engine' => '<path d="M14 22h8l5-7h14l5 7h4a5 5 0 0 1 5 5v15a6 6 0 0 1-6 6H16a6 6 0 0 1-6-6V28a6 6 0 0 1 4-6Z"/><path d="M23 22v-7M41 22v-7M23 31h18v10H23zM17 49v5M47 49v5"/>',
        'brakes' => '<circle cx="32" cy="32" r="22"/><circle cx="32" cy="32" r="8"/><circle cx="32" cy="15" r="2"/><circle cx="47" cy="25" r="2"/><circle cx="42" cy="45" r="2"/><circle cx="22" cy="45" r="2"/><circle cx="17" cy="25" r="2"/><path d="M32 10v7M52 32h-7M32 54v-7M12 32h7"/>',
        'electrical' => '<path d="M35 5 15 34h15l-2 25 22-34H34z"/>',
        'fuel' => '<path d="M17 55V12a5 5 0 0 1 5-5h18a5 5 0 0 1 5 5v43M13 55h36M23 17h16v13H23zM45 20h5l5 7v17a4 4 0 0 1-8 0V34"/>',
        'transmission' => '<circle cx="32" cy="32" r="18"/><circle cx="32" cy="32" r="6"/><path d="M32 5v9M32 50v9M5 32h9M50 32h9M13 13l7 7M44 44l7 7M51 13l-7 7M20 44l-7 7"/><path d="M21 21l22 22M43 21 21 43"/>',
        'suspension' => '<path d="M23 7v50M41 7v50M18 14h10M36 14h10M18 50h10M36 50h10"/><path d="m23 18 18 6-18 6 18 6-18 6"/><circle cx="32" cy="32" r="3"/>',
        'wheels' => '<circle cx="32" cy="32" r="24"/><circle cx="32" cy="32" r="8"/><path d="M32 8v16M32 40v16M8 32h16M40 32h16M15 15l12 12M37 37l12 12M49 15 37 27M27 37 15 49"/>',
        'body' => '<path d="M11 39 17 20l15-8 15 8 6 19-9 12H20z"/><path d="m17 20 15 8 15-8M20 51l4-13h16l4 13M26 30h12"/>',
        'cables' => '<path d="M13 12c18 0 18 40 38 40M13 52c18 0 18-40 38-40"/><circle cx="13" cy="12" r="4"/><circle cx="51" cy="52" r="4"/><circle cx="13" cy="52" r="4"/><circle cx="51" cy="12" r="4"/>',
        'accessories' => '<path d="M10 36a22 22 0 0 1 44 0v7H10z"/><path d="M10 36h27a8 8 0 0 1 8 8v3H18a8 8 0 0 1-8-8zM23 22a12 12 0 0 1 18 0"/>',
    );

    return '<svg class="motorten-category-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $icon_key ] . '</svg>';
}

/** Menu fallback that avoids pointing customers to pages that do not exist. */
function motorten_menu_fallback() {
    $links = array(
        array( 'خانه', home_url( '/' ) ),
        array( 'دسته‌بندی قطعات', home_url( '/#categories' ) ),
        array( 'فروشگاه', motorten_shop_url() ),
        array( 'درخواست تأمین قطعه', motorten_rare_parts_url() ),
    );
    $about_page = get_page_by_path( 'about-us' );
    if ( $about_page instanceof WP_Post && 'publish' === get_post_status( $about_page ) ) {
        $links[] = array( 'درباره ما', get_permalink( $about_page ) );
    }

    echo '<ul class="menu">';
    foreach ( $links as $link ) {
        echo '<li><a href="' . esc_url( $link[1] ) . '">' . esc_html( $link[0] ) . '</a></li>';
    }
    echo '</ul>';
}

/** Render the product card used on the homepage and product search results. */
function motorten_product_card( $product ) {
    if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
        return;
    }

    $product_id    = $product->get_id();
    $image_id      = $product->get_image_id();
    $sku           = $product->get_sku();
    $stock_status  = $product->get_stock_status();
    $raw_price     = $product->get_price();
    $contact_label = sanitize_text_field( (string) $product->get_meta( '_motorten_price_label', true ) );
    $price_html    = $product->get_price_html();
    $categories    = wc_get_product_category_list( $product_id, '، ' );

    if ( '' === (string) $raw_price ) {
        $price_html = '<span class="motorten-contact-price">' . esc_html( $contact_label ? $contact_label : 'تماس بگیرید' ) . '</span>';
    } elseif ( '' === $price_html ) {
        $price_html = '<span class="motorten-contact-price">تماس بگیرید</span>';
    }

    if ( 'instock' === $stock_status ) {
        $stock_label = 'موجود';
        $stock_class = 'in-stock';
    } elseif ( 'onbackorder' === $stock_status ) {
        $stock_label = 'قابل سفارش با تأمین';
        $stock_class = 'on-backorder';
    } else {
        $stock_label = 'ناموجود';
        $stock_class = 'out-of-stock';
    }
    ?>
    <article class="product-card">
      <div class="product-meta">
        <span class="sku"><?php echo esc_html( $sku ? $sku : 'کد کالا ثبت نشده' ); ?></span>
        <span class="product-stock-chip <?php echo esc_attr( $stock_class ); ?>"><?php echo esc_html( $stock_label ); ?></span>
      </div>
      <a class="product-visual" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" aria-label="مشاهده <?php echo esc_attr( $product->get_name() ); ?>">
        <?php if ( $image_id ) : ?>
            <?php echo wp_get_attachment_image( $image_id, 'woocommerce_thumbnail', false, array( 'alt' => esc_attr( $product->get_name() ) ) ); ?>
        <?php else : ?>
            <span class="part-symbol" aria-hidden="true"><?php echo motorten_category_icon_svg( null ); // Static, theme-owned SVG. ?></span>
            <span class="photo-placeholder"><?php esc_html_e( 'تصویر محصول ثبت نشده', 'motorten' ); ?></span>
        <?php endif; ?>
      </a>
      <?php if ( $categories ) : ?><div class="product-category"><?php echo wp_kses_post( $categories ); ?></div><?php endif; ?>
      <a class="product-name" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
      <div class="product-stock"><span class="stock-dot <?php echo esc_attr( $stock_class ); ?>" aria-hidden="true"></span><span><?php echo esc_html( $stock_label ); ?></span></div>
      <div class="product-price-row"><div class="product-price"><?php echo wp_kses_post( $price_html ); ?></div></div>
      <div class="product-actions">
        <a class="mini-btn" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">جزئیات</a>
        <?php if ( '' === (string) $raw_price ) : ?>
          <a class="mini-btn primary" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">استعلام قیمت</a>
        <?php elseif ( 'outofstock' === $stock_status ) : ?>
          <a class="mini-btn primary" href="<?php echo esc_url( motorten_rare_parts_url() ); ?>">درخواست تأمین</a>
        <?php elseif ( ! $product->is_purchasable() ) : ?>
          <a class="mini-btn primary" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">مشاهده شرایط</a>
        <?php elseif ( $product->is_type( 'simple' ) ) : ?>
          <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $product_id ); ?>" data-product_sku="<?php echo esc_attr( $sku ); ?>" class="mini-btn primary add_to_cart_button ajax_add_to_cart" rel="nofollow" aria-label="افزودن <?php echo esc_attr( $product->get_name() ); ?> به سبد خرید"><?php esc_html_e( 'افزودن به سبد', 'motorten' ); ?></a>
        <?php else : ?>
          <a class="mini-btn primary" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"><?php echo esc_html( $product->is_type( 'variable' ) ? 'انتخاب گزینه‌ها' : 'مشاهده محصول' ); ?></a>
        <?php endif; ?>
      </div>
    </article>
    <?php
}

/** Register editable store contact details in the WordPress Customizer. */
function motorten_customizer( $wp_customize ) {
    $wp_customize->add_section(
        'motorten_contact',
        array(
            'title'    => __( 'اطلاعات موتورتن', 'motorten' ),
            'priority' => 35,
        )
    );

    $settings = array(
        'motorten_support_phone' => array(
            'label'   => 'تلفن پشتیبانی',
            'default' => '',
            'type'    => 'text',
        ),
        'motorten_store_address' => array(
            'label'   => 'آدرس فروشگاه',
            'default' => '',
            'type'    => 'textarea',
        ),
        'motorten_store_hours' => array(
            'label'   => 'ساعات پاسخ‌گویی',
            'default' => '',
            'type'    => 'text',
        ),
        'motorten_store_map_url' => array(
            'label'   => 'لینک نقشه فروشگاه',
            'default' => '',
            'type'    => 'url',
        ),
        'motorten_topbar_message' => array(
            'label'   => 'متن نوار بالای سایت',
            'default' => 'ارسال از تهران به سراسر ایران',
            'type'    => 'text',
        ),
    );

    foreach ( $settings as $setting_id => $config ) {
        $sanitize = 'url' === $config['type'] ? 'esc_url_raw' : ( 'textarea' === $config['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' );
        $wp_customize->add_setting(
            $setting_id,
            array(
                'default'           => $config['default'],
                'sanitize_callback' => $sanitize,
            )
        );
        $wp_customize->add_control(
            $setting_id,
            array(
                'label'   => $config['label'],
                'section' => 'motorten_contact',
                'type'    => $config['type'],
            )
        );
    }
}
add_action( 'customize_register', 'motorten_customizer' );

/** Add a theme marker to the body class list. */
function motorten_body_classes( $classes ) {
    $classes[] = 'motorten-site';
    if ( class_exists( 'WooCommerce' ) ) {
        $classes[] = 'motorten-woocommerce-active';
    }
    return $classes;
}
add_filter( 'body_class', 'motorten_body_classes' );

/** Keep excerpt length predictable without changing admin/editor excerpts. */
function motorten_excerpt_length( $length ) {
    return is_admin() ? $length : 24;
}
add_filter( 'excerpt_length', 'motorten_excerpt_length', 99 );

/** Add SKU matches to front-end product searches without changing regular site search. */
function motorten_search_products_by_sku( $search, $query ) {
    global $wpdb;

    if ( is_admin() || ! $query instanceof WP_Query || ! $query->is_main_query() || ! $query->is_search() ) {
        return $search;
    }

    $post_type = $query->get( 'post_type' );
    $is_product_search = 'product' === $post_type || ( is_array( $post_type ) && in_array( 'product', $post_type, true ) );
    if ( ! $is_product_search ) {
        return $search;
    }

    $search_term = trim( sanitize_text_field( (string) $query->get( 's' ) ) );
    if ( '' === $search_term ) {
        return $search;
    }

    $sku_condition = $wpdb->prepare(
        "EXISTS (SELECT 1 FROM {$wpdb->postmeta} AS motorten_sku_meta WHERE motorten_sku_meta.post_id = {$wpdb->posts}.ID AND motorten_sku_meta.meta_key = '_sku' AND motorten_sku_meta.meta_value LIKE %s)",
        '%' . $wpdb->esc_like( $search_term ) . '%'
    );

    // WordPress may append a password-visibility predicate to the search SQL.
    // Keep that predicate outside the OR group so SKU matches never expose protected products.
    if ( '' === trim( $search ) ) {
        return $search;
    }

    $password_fragment = " AND ({$wpdb->posts}.post_password = '')";
    $password_sql      = '';
    if ( substr( $search, -strlen( $password_fragment ) ) === $password_fragment ) {
        $search       = substr( $search, 0, -strlen( $password_fragment ) );
        $password_sql = $password_fragment;
    }

    $search = preg_replace( '/^\s*AND\s*/', '', trim( $search ), 1 );
    if ( '' === $search ) {
        return $search;
    }

    return ' AND ((' . $search . ') OR ' . $sku_condition . ')' . $password_sql;
}
add_filter( 'posts_search', 'motorten_search_products_by_sku', 10, 2 );

/** Show the contact label on standard WooCommerce templates for products without a numeric price. */
function motorten_contact_price_html( $price_html, $product ) {
    if ( ! $product || ! is_a( $product, 'WC_Product' ) || '' !== (string) $product->get_price() ) {
        return $price_html;
    }

    // Preserve a more specific label supplied by the workflow plugin or another extension.
    if ( '' !== trim( wp_strip_all_tags( (string) $price_html ) ) ) {
        return $price_html;
    }

    $label = sanitize_text_field( (string) $product->get_meta( '_motorten_price_label', true ) );
    return '<span class="motorten-contact-price">' . esc_html( $label ? $label : 'تماس بگیرید' ) . '</span>';
}
add_filter( 'woocommerce_get_price_html', 'motorten_contact_price_html', 20, 2 );

/** Keep the cart count/subtotal current after AJAX add-to-cart requests. */
function motorten_cart_fragments( $fragments ) {
    if ( function_exists( 'WC' ) && WC()->cart ) {
        $count = motorten_price_digits( WC()->cart->get_cart_contents_count() );
        $fragments['em.motorten-cart-count'] = '<em class="motorten-cart-count" aria-label="تعداد اقلام سبد خرید">' . esc_html( $count ) . '</em>';
        $fragments['small.motorten-cart-subtotal'] = '<small class="motorten-cart-subtotal">' . wp_kses_post( WC()->cart->get_cart_subtotal() ) . '</small>';
    }
    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'motorten_cart_fragments' );
