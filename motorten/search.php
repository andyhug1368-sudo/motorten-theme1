<?php
if ( ! defined( 'ABSPATH' ) ) { exit; } get_header(); ?>
<main id="main-content" class="container section-block motorten-search-results">
  <div class="section-heading"><div><span class="section-kicker">MOTORTEN SEARCH</span><h1>نتایج جست‌وجو برای: <?php echo esc_html( get_search_query() ); ?></h1></div></div>
  <?php if ( class_exists( 'WooCommerce' ) && 'product' === get_query_var( 'post_type' ) ) : ?>
    <?php if ( have_posts() ) : ?><div class="products-grid"><?php while ( have_posts() ) : the_post(); $p = wc_get_product( get_the_ID() ); if ( $p ) { motorten_product_card( $p ); } endwhile; ?></div><?php the_posts_pagination(); else : ?><div class="empty-results">محصولی با این عبارت پیدا نشد.</div><?php endif; ?>
  <?php else : ?><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?><article><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article><?php endwhile; else : ?><p>نتیجه‌ای پیدا نشد.</p><?php endif; ?><?php endif; ?>
</main>
<?php get_footer(); ?>
