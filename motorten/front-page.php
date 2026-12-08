<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
get_header();
$shop_url      = motorten_shop_url();
$rare_parts_url = motorten_rare_parts_url();
$category_terms = get_terms(
    array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'number'     => 12,
        'parent'     => 0,
        'orderby'    => 'name',
        'order'      => 'ASC',
    )
);
?>
<main id="main-content">
  <section class="container home-intro" aria-labelledby="home-main-title">
    <div class="home-intro-copy">
      <span class="section-kicker">MOTORCYCLE PARTS • SALES &amp; SERVICE</span>
      <h1 id="home-main-title">فروش تخصصی قطعات موتورسیکلت</h1>
      <p>جست‌وجوی قطعه، بررسی مشخصات و پیگیری تأمین قطعات کمیاب در موتورتن.</p>
    </div>
    <a class="home-intro-cta" href="<?php echo esc_url( $rare_parts_url ); ?>">درخواست قطعه کمیاب <span aria-hidden="true">←</span></a>
  </section>
  <section class="hero-section container" aria-label="معرفی خدمات و فروشگاه موتورتن">
    <div class="hero-slider" id="motortenHeroSlider" role="region" aria-roledescription="carousel" aria-label="بنرهای فروشگاه">
      <div class="hero-slide is-active" data-motorten-slide role="group" aria-roledescription="اسلاید" aria-hidden="false" aria-label="بنر ۱ از ۴">
        <a class="hero-slide-link" href="<?php echo esc_url( $shop_url ); ?>" aria-label="ورود به فروشگاه قطعات موتورسیکلت موتورتن">
          <img src="<?php echo esc_url( MOTORTEN_URI . '/assets/img/hero-motorcycle.webp' ); ?>" alt="" width="1942" height="809" loading="eager" fetchpriority="high" decoding="async">
        </a>
      </div>
      <div class="hero-slide" data-motorten-slide role="group" aria-roledescription="اسلاید" aria-hidden="true" inert aria-label="بنر ۲ از ۴">
        <a class="hero-slide-link" href="<?php echo esc_url( $shop_url ); ?>" aria-label="مشاهده اکسسوری و تجهیزات موتورسواری">
          <img src="<?php echo esc_url( MOTORTEN_URI . '/assets/img/hero-accessories.webp' ); ?>" alt="" width="2048" height="853" loading="lazy" decoding="async">
        </a>
      </div>
      <div class="hero-slide" data-motorten-slide role="group" aria-roledescription="اسلاید" aria-hidden="true" inert aria-label="بنر ۳ از ۴">
        <a class="hero-slide-link" href="<?php echo esc_url( $shop_url ); ?>" aria-label="مشاهده قطعات فنی و مصرفی موتورسیکلت">
          <img src="<?php echo esc_url( MOTORTEN_URI . '/assets/img/hero-parts.webp' ); ?>" alt="" width="2048" height="851" loading="lazy" decoding="async">
        </a>
      </div>
      <div class="hero-slide hero-slide-rare" data-motorten-slide role="group" aria-roledescription="اسلاید" aria-hidden="true" inert aria-label="بنر ۴ از ۴">
        <a class="hero-slide-link" href="<?php echo esc_url( $rare_parts_url ); ?>" aria-label="ثبت درخواست برای تأمین قطعات کمیاب موتورسیکلت">
          <picture>
            <source srcset="<?php echo esc_url( MOTORTEN_URI . '/assets/img/hero-rare-parts.webp' ); ?>" type="image/webp">
            <img src="<?php echo esc_url( MOTORTEN_URI . '/assets/img/hero-rare-parts.gif' ); ?>" alt="" width="1280" height="533" loading="lazy" decoding="async">
          </picture>
        </a>
      </div>
      <button class="slider-arrow prev" type="button" data-motorten-prev aria-label="بنر قبلی">›</button>
      <button class="slider-arrow next" type="button" data-motorten-next aria-label="بنر بعدی">‹</button>
      <div class="slider-dots" role="group" aria-label="انتخاب بنر">
        <button class="dot active" type="button" data-motorten-dot="0" aria-label="نمایش بنر اول" aria-pressed="true"></button>
        <button class="dot" type="button" data-motorten-dot="1" aria-label="نمایش بنر دوم" aria-pressed="false"></button>
        <button class="dot" type="button" data-motorten-dot="2" aria-label="نمایش بنر سوم" aria-pressed="false"></button>
        <button class="dot" type="button" data-motorten-dot="3" aria-label="نمایش بنر تأمین قطعات کمیاب" aria-pressed="false"></button>
      </div>
      <button class="slider-toggle" type="button" data-motorten-toggle aria-pressed="false" aria-label="توقف نمایش خودکار بنرها"><span aria-hidden="true">Ⅱ</span></button>
    </div>
  </section>

  <section class="container quick-finder" aria-labelledby="quick-finder-title">
    <div class="finder-heading">
      <div class="finder-icon" aria-hidden="true">⌕</div>
      <div><h2 id="quick-finder-title">قطعه مناسب موتورت رو راحت‌تر پیدا کن</h2><p>نام قطعه یا کد کالا (SKU) را جست‌وجو کن؛ سازگاری فنی پیش از خرید باید تأیید شود.</p></div>
    </div>
    <form class="finder-fields" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
      <label class="part-search-field" for="motortenQuickSearch"><span>نام قطعه یا کد کالا</span><input id="motortenQuickSearch" name="s" type="search" dir="auto" placeholder="مثلاً لنت ترمز یا MT-125-322…" autocomplete="on"></label>
      <input type="hidden" name="post_type" value="product">
      <button class="btn btn-red" type="submit">جست‌وجوی قطعه <span aria-hidden="true">←</span></button>
    </form>
    <p class="finder-note">جست‌وجو بر اساس نام محصول و شناسه SKU انجام می‌شود. تطبیق قطعه با مدل موتورسیکلت فقط پس از بررسی اطلاعات فنی اعلام خواهد شد.</p>
  </section>

  <section class="container trust-strip" aria-label="مزیت‌های خدمات موتورتن">
    <div class="trust-item"><span class="trust-icon" aria-hidden="true">♧</span><div><b>ارسال از تهران</b><small>قابلیت ارسال به سراسر ایران</small></div></div>
    <div class="trust-item"><span class="trust-icon" aria-hidden="true">⚙</span><div><b>تخصص در قطعات موتور</b><small>تمرکز بر نیاز موتورسوارها</small></div></div>
    <div class="trust-item"><span class="trust-icon" aria-hidden="true">⌕</span><div><b>جست‌وجوی قطعه</b><small>بر اساس نام و کد کالا</small></div></div>
    <div class="trust-item"><span class="trust-icon" aria-hidden="true">↗</span><div><b>تأمین قطعه کمیاب</b><small>ثبت درخواست برای قطعه‌های خاص</small></div></div>
  </section>

  <section class="container section-block" id="categories" aria-labelledby="categories-title">
    <div class="section-heading"><div><span class="section-kicker">MOTORTEN CATALOG / 01</span><h2 id="categories-title">دسته‌بندی تخصصی قطعات</h2><p>مستقیم به گروه قطعه موردنظرت برو.</p></div><a href="<?php echo esc_url( $shop_url ); ?>" class="text-link">مشاهده همه کالاها ←</a></div>
    <div class="motorten-category-grid">
      <?php if ( ! is_wp_error( $category_terms ) && $category_terms ) : ?>
        <?php foreach ( $category_terms as $term ) : $term_url = get_term_link( $term ); if ( is_wp_error( $term_url ) ) { continue; } ?>
          <a class="motorten-category-card" href="<?php echo esc_url( $term_url ); ?>">
            <span class="motorten-category-icon"><?php echo motorten_category_icon_svg( $term ); // Static SVG generated by the theme. ?></span>
            <b><?php echo esc_html( $term->name ); ?></b>
            <span class="motorten-category-meta"><small><?php echo esc_html( motorten_price_digits( $term->count ) ); ?> کالا</small><i aria-hidden="true">←</i></span>
          </a>
        <?php endforeach; ?>
      <?php else : ?>
        <div class="empty-results">پس از ایجاد دسته‌بندی محصولات در ووکامرس، دسته‌ها در این قسمت نمایش داده می‌شوند.</div>
      <?php endif; ?>
    </div>
  </section>

  <section class="container promo-banners" aria-label="دسته‌های منتخب فروشگاه">
    <a href="<?php echo esc_url( $shop_url ); ?>" class="promo-card promo-gear"><img src="<?php echo esc_url( MOTORTEN_URI . '/assets/img/hero-accessories.webp' ); ?>" alt="" width="2048" height="853" loading="lazy" decoding="async"><div class="promo-shade" aria-hidden="true"></div><div class="promo-content"><span>RIDER GEAR</span><h3>اکسسوری و تجهیزات<br>موتورسواری</h3><b>مشاهده دسته‌ها <i aria-hidden="true">←</i></b></div></a>
    <a href="<?php echo esc_url( $shop_url ); ?>" class="promo-card promo-parts"><img src="<?php echo esc_url( MOTORTEN_URI . '/assets/img/hero-parts.webp' ); ?>" alt="" width="2048" height="851" loading="lazy" decoding="async"><div class="promo-shade" aria-hidden="true"></div><div class="promo-content"><span>PARTS &amp; ENGINEERING</span><h3>قطعات فنی و<br>مصرفی موتورسیکلت</h3><b>ورود به فروشگاه <i aria-hidden="true">←</i></b></div></a>
  </section>

  <section class="container section-block products-section" id="products" aria-labelledby="products-title">
    <div class="section-heading product-heading"><div><span class="section-kicker">LIVE WOOCOMMERCE CATALOG / 02</span><h2 id="products-title">محصولات فروشگاه</h2><p>محصولات منتشرشده و قابل نمایش در کاتالوگ ووکامرس در این قسمت قرار می‌گیرند.</p></div><a class="text-link" href="<?php echo esc_url( $shop_url ); ?>">رفتن به فروشگاه ←</a></div>
    <?php if ( class_exists( 'WooCommerce' ) ) :
        $product_query_args = array(
            'post_type'           => 'product',
            'post_status'         => 'publish',
            'posts_per_page'      => 8,
            'orderby'             => 'date',
            'order'               => 'DESC',
            'no_found_rows'       => true,
            'ignore_sticky_posts' => true,
        );
        if ( function_exists( 'wc_get_product_visibility_term_ids' ) ) {
            $visibility_terms = wc_get_product_visibility_term_ids();
            if ( ! empty( $visibility_terms['exclude-from-catalog'] ) ) {
                $product_query_args['tax_query'] = array(
                    array(
                        'taxonomy' => 'product_visibility',
                        'field'    => 'term_id',
                        'terms'    => array( absint( $visibility_terms['exclude-from-catalog'] ) ),
                        'operator' => 'NOT IN',
                    ),
                );
            }
        }
        $products_query = new WP_Query( $product_query_args );
    ?>
      <?php if ( $products_query->have_posts() ) : ?>
        <div class="products-grid">
          <?php while ( $products_query->have_posts() ) : $products_query->the_post(); motorten_product_card( wc_get_product( get_the_ID() ) ); endwhile; ?>
        </div>
        <?php wp_reset_postdata(); ?>
      <?php else : ?>
        <div class="catalog-notice"><span aria-hidden="true">i</span><div><b>هنوز محصول قابل نمایش وجود ندارد</b><p>محصولات پس از بررسی نام، قیمت یا برچسب استعلام، موجودی، شناسه کالا، تصویر و اطلاعات فنی باید در ووکامرس منتشر شوند.</p><a class="text-link" href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>">مدیریت محصولات در پیشخوان ←</a></div></div>
      <?php endif; ?>
    <?php else : ?>
      <div class="catalog-notice"><span aria-hidden="true">i</span><div><b>برای نمایش محصولات، ووکامرس باید فعال باشد.</b><p>پس از فعال‌سازی افزونه WooCommerce، محصولات منتشرشده در این قسمت ظاهر می‌شوند.</p></div></div>
    <?php endif; ?>
  </section>

  <section class="rare-section" id="rare-parts" aria-labelledby="rare-title">
    <div class="container rare-layout">
      <div class="rare-copy"><span class="section-kicker">RARE PARTS SOURCING / 03</span><div class="rare-badge">خدمات اختصاصی موتورتن</div><h2 id="rare-title">قطعه‌ای رو پیدا نمی‌کنی؟<br><strong>ما دنبالش می‌گردیم.</strong></h2><p>درخواستت را ثبت کن؛ تیم موتورتن آن را بررسی می‌کند، از تأمین‌کنندگان پیگیری می‌کند و نتیجه را به تو اطلاع می‌دهد.</p><a class="rare-request-cta" href="#rare-request-form">ثبت درخواست قطعه کمیاب <span aria-hidden="true">←</span></a><div class="rare-assurance"><span aria-hidden="true">✓</span> امکان تأمین و مشخصات قطعه پیش از پرداخت بررسی می‌شود.</div></div>
      <div class="rare-process-card" aria-label="مراحل تأمین قطعه کمیاب در موتورتن"><div class="rare-process-card-head"><span>فرآیند تأمین</span><b>از درخواست تا تحویل</b></div><div class="rare-process-media"><picture><source srcset="<?php echo esc_url( MOTORTEN_URI . '/assets/img/rare-parts-process.webp' ); ?>" type="image/webp"><img src="<?php echo esc_url( MOTORTEN_URI . '/assets/img/rare-parts-process.gif' ); ?>" alt="نمایش چهار مرحله ثبت درخواست، ارسال به تأمین‌کننده، جست‌وجو و بررسی، و ارسال قطعه" width="832" height="466" loading="lazy" decoding="async"></picture></div><div class="rare-process-tags"><span><b>۱</b> ثبت درخواست</span><span><b>۲</b> ارسال به تأمین‌کننده</span><span><b>۳</b> جست‌وجو و بررسی</span><span><b>۴</b> ارسال برای مشتری</span></div></div>
      <div class="sourcing-form-wrap" id="rare-request-form">
        <?php if ( shortcode_exists( 'motorten_sourcing_form' ) ) { echo do_shortcode( '[motorten_sourcing_form]' ); } else { ?>
          <div class="sourcing-form"><div class="form-title"><div><span>درخواست تأمین قطعه</span><small>برای فعال‌شدن فرم، افزونه MOTORTEN Core را نصب کنید.</small></div><span class="form-icon" aria-hidden="true">✚</span></div><p>فرم ثبت درخواست پس از نصب افزونه MOTORTEN Core فعال می‌شود.</p><a class="btn btn-red" href="<?php echo esc_url( $rare_parts_url ); ?>">ثبت درخواست تأمین <span aria-hidden="true">←</span></a></div>
        <?php } ?>
      </div>
    </div>
  </section>

  <section class="container section-block service-section" id="services" aria-labelledby="services-title">
    <div class="section-heading"><div><span class="section-kicker">WHY MOTORTEN / 04</span><h2 id="services-title">خرید مطمئن، مسیر شفاف</h2><p>جزئیات فنی و وضعیت کالا باید قبل از نهایی‌شدن سفارش روشن باشد.</p></div></div>
    <div class="service-grid">
      <div class="service-card"><span>01</span><div class="service-icon" aria-hidden="true">⌕</div><h3>راهنمای انتخاب قطعه</h3><p>برای شناسایی دقیق‌تر، نام موتور، سال ساخت و کد فنی را کنار هم بررسی کن.</p></div>
      <div class="service-card"><span>02</span><div class="service-icon" aria-hidden="true">⚙</div><h3>تطبیق فنی پیش از خرید</h3><p>سازگاری قطعه با مدل موتورسیکلت باید بر اساس اطلاعات تأییدشده اعلام شود.</p></div>
      <div class="service-card"><span>03</span><div class="service-icon" aria-hidden="true">↗</div><h3>پیگیری قطعات کمیاب</h3><p>برای قطعه‌هایی که در کاتالوگ نیستند، درخواست تأمین ثبت کن.</p></div>
      <div class="service-card"><span>04</span><div class="service-icon" aria-hidden="true">▣</div><h3>اطلاعات روشن کالا</h3><p>قیمت، وضعیت موجودی، شناسه کالا و تصاویر محصول باید تکمیل باشند.</p></div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
