<?php
/** Editorial article detail. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="main-content">
    <?php while ( have_posts() ) : the_post(); ?>
        <section class="page-hero">
            <div class="container--narrow">
                <nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumbs', 'farvand' ); ?>"><a href="<?php echo esc_url( farvand_url( 'insights' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_insights' ) ); ?></a><span aria-hidden="true">/</span><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></nav>
                <p class="site-kicker"><?php echo esc_html( farvand_text( 'journal_eyebrow' ) ); ?></p>
                <h1 class="section-title"><?php echo esc_html( get_the_title() ); ?></h1>
                <?php if ( has_excerpt() ) : ?><p class="section-intro"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
            </div>
        </section>
        <article class="section section--paper">
            <div class="container--narrow">
                <?php if ( has_post_thumbnail() ) : ?><figure class="article-featured-image"><?php the_post_thumbnail( 'farvand-editorial', array( 'loading' => 'eager' ) ); ?></figure><?php endif; ?>
                <div class="article-content"><?php the_content(); ?></div>
                <p style="margin-top:2.5rem"><a class="text-link" href="<?php echo esc_url( farvand_url( 'insights' ) ); ?>">← <?php echo esc_html( farvand_text( 'back_to_insights' ) ); ?></a></p>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
