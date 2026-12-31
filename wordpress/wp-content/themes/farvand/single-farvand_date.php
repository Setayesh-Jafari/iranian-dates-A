<?php
/** Single variety page. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="main-content">
    <?php while ( have_posts() ) : the_post(); ?>
        <?php
        $fields = array(
            'origin' => array( 'en' => 'Origin', 'fa' => 'مبدأ' ),
            'type' => array( 'en' => 'Type', 'fa' => 'نوع' ),
            'colour' => array( 'en' => 'Colour', 'fa' => 'رنگ' ),
            'texture' => array( 'en' => 'Texture', 'fa' => 'بافت' ),
            'taste' => array( 'en' => 'Taste', 'fa' => 'طعم' ),
            'size_grade' => array( 'en' => 'Size / grade', 'fa' => 'اندازه / درجه' ),
            'moisture' => array( 'en' => 'Moisture', 'fa' => 'رطوبت' ),
            'harvest' => array( 'en' => 'Harvest', 'fa' => 'فصل برداشت' ),
            'packaging' => array( 'en' => 'Packaging', 'fa' => 'بسته‌بندی' ),
            'storage' => array( 'en' => 'Storage', 'fa' => 'نگهداری' ),
            'shelf_life' => array( 'en' => 'Shelf life', 'fa' => 'ماندگاری' ),
        );
        $slug = get_post_field( 'post_name', get_the_ID() );
        ?>
        <section class="page-hero">
            <div class="container">
                <nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumbs', 'farvand' ); ?>"><a href="<?php echo esc_url( farvand_url() ); ?>"><?php esc_html_e( 'Home', 'farvand' ); ?></a><span aria-hidden="true">/</span><a href="<?php echo esc_url( farvand_url( 'products' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_products' ) ); ?></a><span aria-hidden="true">/</span><span><?php the_title(); ?></span></nav>
                <p class="site-kicker"><?php echo esc_html( farvand_text( 'range_eyebrow' ) ); ?></p>
                <h1 class="section-title"><?php echo esc_html( get_the_title() ); ?></h1>
                <?php if ( has_excerpt() ) : ?><p class="section-intro"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
            </div>
        </section>
        <section class="section section--paper">
            <div class="container product-detail">
                <div class="product-detail__media">
                    <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'farvand-editorial', array( 'loading' => 'eager' ) ); } else { ?><span class="product-detail__placeholder" aria-hidden="true"><?php echo esc_html( wp_html_excerpt( get_the_title(), 1, '' ) ); ?></span><?php } ?>
                </div>
                <div>
                    <p class="site-kicker"><?php echo esc_html( farvand_product_meta( get_the_ID(), 'origin' ) ); ?></p>
                    <div class="article-content"><?php the_content(); ?></div>
                    <h2 class="section-title" style="font-size:clamp(1.7rem,3vw,2.5rem);margin-top:2rem"><?php echo esc_html( farvand_text( 'product_details' ) ); ?></h2>
                    <dl class="product-specs">
                        <?php foreach ( $fields as $key => $labels ) : ?>
                            <?php $value = farvand_product_meta( get_the_ID(), $key ); ?>
                            <?php if ( '' !== $value ) : ?>
                                <div class="product-spec"><dt><?php echo esc_html( $labels[ farvand_language() ] ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </dl>
                    <p class="spec-note"><?php echo esc_html( farvand_text( 'specification_note' ) ); ?></p>
                    <div class="button-row">
                        <button type="button" class="button" data-farvand-add-quote data-slug="<?php echo esc_attr( $slug ); ?>" data-name="<?php echo esc_attr( get_the_title() ); ?>" data-label-add="<?php echo esc_attr( farvand_text( 'add_quote' ) ); ?>" data-label-added="<?php echo esc_attr( farvand_text( 'added_quote' ) ); ?>"><span data-button-label><?php echo esc_html( farvand_text( 'add_quote' ) ); ?></span></button>
                        <a class="button button--outline" href="<?php echo esc_url( farvand_url( 'request-a-quote' ) ); ?>"><?php echo esc_html( farvand_text( 'hero_secondary' ) ); ?></a>
                    </div>
                </div>
            </div>
        </section>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
