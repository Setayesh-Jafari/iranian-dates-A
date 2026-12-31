<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="main-content">
    <?php while ( have_posts() ) : the_post(); ?>
        <section class="page-hero"><div class="container"><p class="site-kicker"><?php echo esc_html( farvand_text( 'hero_eyebrow' ) ); ?></p><h1 class="section-title"><?php echo esc_html( get_the_title() ); ?></h1><?php if ( has_excerpt() ) : ?><p class="section-intro"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?></div></section>
        <article class="section section--paper"><div class="article-content"><?php the_content(); ?></div></article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
