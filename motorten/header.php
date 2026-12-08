<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#111318">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">پرش به محتوای اصلی</a>
<div class="topbar"><div class="container topbar-inner">
  <div class="topbar-left"><span class="topbar-dot" aria-hidden="true"></span><span><?php echo esc_html( get_theme_mod( 'motorten_topbar_message', 'ارسال از تهران به سراسر ایران' ) ); ?></span><i aria-hidden="true"></i><span>فروش تخصصی قطعات و اکسسوری موتورسیکلت</span></div>
  <div class="topbar-right"><span class="bolt" aria-hidden="true">ϟ</span> قطعه‌ات رو پیدا نمی‌کنی؟ ما پیداش می‌کنیم.</div>
</div></div>
<header class="site-header">
  <div class="container header-main">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand" aria-label="صفحه اصلی موتورتن">
      <?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?><img src="<?php echo esc_url( motorten_logo_url() ); ?>" alt="MOTORTEN Sales and Service" width="1400" height="1280" decoding="async"><?php } ?>
    </a>
    <button class="mobile-menu-btn icon-btn" id="motortenMobileMenu" type="button" aria-label="باز کردن منو" aria-controls="motortenNavRow" aria-expanded="false"><span class="hamburger" aria-hidden="true">☰</span></button>
    <form class="search-wrap" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
      <label class="sr-only" for="motortenSearch">جست‌وجوی کالا، نام قطعه یا کد کالا</label><span class="search-icon" aria-hidden="true">⌕</span>
      <input id="motortenSearch" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" dir="auto" placeholder="جست‌وجوی قطعه، کد کالا یا نام موتور…" autocomplete="on">
      <input type="hidden" name="post_type" value="product"><button class="search-submit" type="submit">جست‌وجو</button>
    </form>
    <div class="header-actions">
      <a class="account-btn" href="<?php echo esc_url( motorten_account_url() ); ?>"><span class="user-icon" aria-hidden="true">♙</span><span><b>حساب کاربری</b><small>ورود / عضویت</small></span></a>
      <a class="cart-btn" href="<?php echo esc_url( motorten_cart_url() ); ?>" aria-label="مشاهده سبد خرید"><span class="cart-symbol" aria-hidden="true">🛒</span><span class="cart-copy"><b>سبد خرید</b><small class="motorten-cart-subtotal"><?php echo function_exists( 'WC' ) && WC()->cart ? wp_kses_post( WC()->cart->get_cart_subtotal() ) : '۰ تومان'; ?></small></span><em class="motorten-cart-count" aria-label="تعداد اقلام سبد خرید"><?php echo function_exists( 'WC' ) && WC()->cart ? esc_html( motorten_price_digits( WC()->cart->get_cart_contents_count() ) ) : '۰'; ?></em></a>
    </div>
  </div>
  <div class="nav-row" id="motortenNavRow"><div class="container nav-inner">
    <a class="all-categories" href="<?php echo esc_url( home_url( '/#categories' ) ); ?>"><span aria-hidden="true">☷</span> دسته‌بندی کالاها <b aria-hidden="true">⌄</b></a>
    <nav class="main-nav" aria-label="منوی اصلی">
      <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>', 'fallback_cb' => 'motorten_menu_fallback' ) ); ?>
    </nav>
  </div></div>
</header>
