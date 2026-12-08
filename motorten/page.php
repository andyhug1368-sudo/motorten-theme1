<?php
if ( ! defined( 'ABSPATH' ) ) { exit; } get_header(); ?>
<main id="main-content" class="container motorten-page-content section-block">
<?php while ( have_posts() ) : the_post(); ?><article <?php post_class(); ?>><header class="section-heading"><h1><?php the_title(); ?></h1></header><div class="entry-content"><?php the_content(); ?></div></article><?php endwhile; ?>
</main>
<?php get_footer(); ?>
