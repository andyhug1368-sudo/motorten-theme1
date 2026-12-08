<footer class="site-footer" id="footer">
  <div class="container footer-top">
    <div class="footer-brand">
      <img src="<?php echo esc_url( motorten_logo_url() ); ?>" alt="MOTORTEN" width="1400" height="1280" loading="lazy" decoding="async">
      <p>فروش تخصصی قطعات و اکسسوری موتورسیکلت؛ از انتخاب قطعه تا پیگیری تأمین کالای کمیاب.</p>
      <span class="footer-tagline">SALES &amp; SERVICE</span>
    </div>
    <div>
      <h3>دسترسی سریع</h3>
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">صفحه اصلی</a>
      <a href="<?php echo esc_url( motorten_shop_url() ); ?>">فروشگاه</a>
      <a href="<?php echo esc_url( motorten_rare_parts_url() ); ?>">درخواست تأمین قطعه</a>
      <?php $about_page = get_page_by_path( 'about-us' ); if ( $about_page instanceof WP_Post && 'publish' === get_post_status( $about_page ) ) : ?>
        <a href="<?php echo esc_url( get_permalink( $about_page ) ); ?>">درباره ما</a>
      <?php endif; ?>
    </div>
    <div>
      <h3>راهنمای مشتریان</h3>
      <?php
      $footer_pages = array(
          'purchase-guide' => 'راهنمای انتخاب قطعه',
          'shipping-returns' => 'شرایط ارسال و مرجوعی',
          'faq' => 'پرسش‌های متداول',
      );
      foreach ( $footer_pages as $slug => $label ) :
          $footer_page = get_page_by_path( $slug );
          if ( $footer_page instanceof WP_Post && 'publish' === get_post_status( $footer_page ) ) :
      ?>
        <a href="<?php echo esc_url( get_permalink( $footer_page ) ); ?>"><?php echo esc_html( $label ); ?></a>
      <?php endif; endforeach; ?>
    </div>
    <div class="footer-contact">
      <h3>تماس با موتورتن</h3>
      <p>برای پیگیری سفارش، راهنمایی انتخاب قطعه و درخواست تأمین با ما در ارتباط باش.</p>
      <?php $address = get_theme_mod( 'motorten_store_address', '' ); if ( $address ) : ?>
        <p class="footer-address"><strong>آدرس:</strong> <?php echo esc_html( $address ); ?></p>
      <?php endif; ?>
      <?php $phone = get_theme_mod( 'motorten_support_phone', '' ); if ( $phone ) : ?>
        <a href="tel:<?php echo esc_attr( motorten_tel_href( $phone ) ); ?>" dir="ltr" class="footer-phone"><?php echo esc_html( $phone ); ?></a>
      <?php endif; ?>
      <?php $hours = get_theme_mod( 'motorten_store_hours', '' ); if ( $hours ) : ?>
        <p class="footer-hours"><strong>ساعات پاسخ‌گویی:</strong> <?php echo esc_html( $hours ); ?></p>
      <?php endif; ?>
      <?php $map_url = get_theme_mod( 'motorten_store_map_url', '' ); if ( $map_url ) : ?>
        <a href="<?php echo esc_url( $map_url ); ?>" target="_blank" rel="noopener noreferrer" class="footer-map">مشاهده موقعیت روی نقشه ←</a>
      <?php endif; ?>
      <a class="footer-cta" href="<?php echo esc_url( motorten_rare_parts_url() ); ?>">قطعه‌ات رو پیدا نمی‌کنی؟ ثبت درخواست ←</a>
    </div>
  </div>
  <div class="container footer-bottom"><span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> MOTORTEN</span><span>فروشگاه تخصصی قطعات و اکسسوری موتورسیکلت</span></div>
</footer>
<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
  <nav class="mobile-bottom-bar" aria-label="دسترسی سریع موبایل">
    <a href="<?php echo esc_url( motorten_shop_url() ); ?>"><span aria-hidden="true">☷</span>فروشگاه</a>
    <a href="#motortenSearch"><span aria-hidden="true">⌕</span>جست‌وجو</a>
    <a href="<?php echo esc_url( motorten_cart_url() ); ?>"><span aria-hidden="true">🛒</span>سبد خرید <em class="motorten-cart-count" aria-label="تعداد اقلام سبد خرید"><?php echo esc_html( motorten_price_digits( function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ) ); ?></em></a>
  </nav>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
