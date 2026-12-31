<?php
/** Template Name: About Farvand */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="main-content">
    <section class="page-hero"><div class="container"><p class="site-kicker"><?php echo esc_html( farvand_text( 'story_eyebrow' ) ); ?></p><h1 class="section-title"><?php echo esc_html( farvand_text( 'story_title' ) ); ?></h1><p class="section-intro"><?php echo esc_html( farvand_text( 'story_copy' ) ); ?></p></div></section>
    <section class="section section--paper"><div class="container story-grid">
        <figure class="story-media"><?php $image = farvand_image_url( 'sorted-date-trays.webp' ); if ( $image ) : ?><img src="<?php echo esc_url( $image ); ?>" width="1400" height="1867" loading="lazy" alt="<?php echo esc_attr( farvand_text( 'trust_image_two' ) ); ?>"><?php endif; ?></figure>
        <div class="story-copy"><p class="site-kicker"><?php echo esc_html( farvand_text( 'hero_eyebrow' ) ); ?></p><h2 class="section-title"><?php echo esc_html( farvand_text( 'story_title' ) ); ?></h2><p><?php echo esc_html( farvand_text( 'story_copy' ) ); ?></p><blockquote class="story-quote"><?php echo esc_html( 'fa' === farvand_language() ? 'سه نفر که نان و نمکشان را با هم قسمت کردند.' : 'Three people who shared bread and salt.' ); ?></blockquote><p><?php echo esc_html( farvand_text( 'trust_copy' ) ); ?></p><div class="button-row"><a class="button" href="<?php echo esc_url( farvand_url( 'products' ) ); ?>"><?php echo esc_html( farvand_text( 'view_range' ) ); ?></a></div></div>
    </div></section>
    <section class="section section--forest"><div class="container"><p class="site-kicker"><?php echo esc_html( farvand_text( 'process_eyebrow' ) ); ?></p><h2 class="section-title"><?php echo esc_html( farvand_text( 'process_title' ) ); ?></h2><div class="process-grid">
        <?php foreach ( array( 'one', 'two', 'three', 'four' ) as $index => $step ) : ?><article class="process-card"><span class="process-card__number"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><h3><?php echo esc_html( farvand_text( 'step_' . $step ) ); ?></h3><p><?php echo esc_html( farvand_text( 'step_' . $step . '_copy' ) ); ?></p></article><?php endforeach; ?>
    </div></div></section>
</main>
<?php get_footer(); ?>
