<?php
/** Template Name: Packaging & Export Information */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$image = farvand_image_url( 'packing-equipment.webp' );
?>
<main id="main-content">
    <section class="page-hero"><div class="container"><p class="site-kicker"><?php echo esc_html( farvand_text( 'nav_packaging' ) ); ?></p><h1 class="section-title"><?php echo esc_html( farvand_text( 'packaging_title' ) ); ?></h1><p class="section-intro"><?php echo esc_html( farvand_text( 'packaging_copy' ) ); ?></p></div></section>
    <section class="section section--paper"><div class="container story-grid">
        <figure class="story-media"><?php if ( $image ) : ?><img src="<?php echo esc_url( $image ); ?>" width="1400" height="1867" loading="lazy" alt="<?php echo esc_attr( farvand_text( 'trust_image_three' ) ); ?>"><?php endif; ?></figure>
        <div class="story-copy"><p class="site-kicker"><?php echo esc_html( farvand_text( 'packaging_eyebrow' ) ); ?></p><h2 class="section-title"><?php echo esc_html( farvand_text( 'packaging_heading' ) ); ?></h2><p><?php echo esc_html( farvand_text( 'packaging_copy' ) ); ?></p>
            <dl class="product-specs">
                <div class="product-spec"><dt><?php echo esc_html( farvand_text( 'pack_options' ) ); ?></dt><dd><?php echo esc_html( farvand_text( 'pack_options_copy' ) ); ?></dd></div>
                <div class="product-spec"><dt><?php echo esc_html( farvand_text( 'labelling' ) ); ?></dt><dd><?php echo esc_html( farvand_text( 'labelling_copy' ) ); ?></dd></div>
                <div class="product-spec"><dt><?php echo esc_html( farvand_text( 'documentation' ) ); ?></dt><dd><?php echo esc_html( farvand_text( 'documentation_copy' ) ); ?></dd></div>
                <div class="product-spec"><dt><?php echo esc_html( farvand_text( 'logistics' ) ); ?></dt><dd><?php echo esc_html( farvand_text( 'logistics_copy' ) ); ?></dd></div>
            </dl>
            <p class="spec-note"><?php echo esc_html( farvand_text( 'packaging_note' ) ); ?></p>
            <div class="button-row"><a class="button" href="<?php echo esc_url( farvand_url( 'request-a-quote' ) ); ?>"><?php echo esc_html( farvand_text( 'hero_secondary' ) ); ?></a></div>
        </div>
    </div></section>
</main>
<?php get_footer(); ?>
