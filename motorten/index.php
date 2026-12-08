<?php
if ( ! defined( 'ABSPATH' ) ) { exit; } get_header(); ?>
<main id="main-content" class="container motorten-page-content section-block">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?><article <?php post_class( 'motorten-post-card' ); ?>><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><div><?php the_excerpt(); ?></div></article><?php endwhile; the_posts_pagination(); else : ?><p>محتوایی پیدا نشد.</p><?php endif; ?>
</main>
<?php get_footer(); ?>
