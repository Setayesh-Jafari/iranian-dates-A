<?php
/** Front page: B2B catalogue and RFQ, not a consumer storefront. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$products = get_posts( array(
    'post_type'      => 'farvand_date',
    'post_status'    => 'publish',
    'posts_per_page' => 7,
    'orderby'        => 'menu_order title',
    'order'          => 'ASC',
) );
$first_photo = farvand_image_url( 'dates-in-crate.webp' );
$second_photo = farvand_image_url( 'sorted-date-trays.webp' );
$third_photo = farvand_image_url( 'packing-equipment.webp' );
?>
<main id="main-content">
    <section class="hero">
        <div class="container hero__inner">
            <div class="hero__copy">
                <p class="site-kicker"><?php echo esc_html( farvand_text( 'hero_eyebrow' ) ); ?></p>
                <h1 class="hero__title"><?php echo esc_html( farvand_text( 'hero_title' ) ); ?></h1>
                <p><?php echo esc_html( farvand_text( 'hero_copy' ) ); ?></p>
                <div class="button-row">
                    <a class="button button--light" href="<?php echo esc_url( farvand_url( 'products' ) ); ?>"><?php echo esc_html( farvand_text( 'hero_primary' ) ); ?> <span aria-hidden="true">→</span></a>
                    <a class="button button--outline-light" href="<?php echo esc_url( farvand_url( 'request-a-quote' ) ); ?>"><?php echo esc_html( farvand_text( 'hero_secondary' ) ); ?></a>
                </div>
                <span class="hero__note"><?php echo esc_html( farvand_text( 'hero_note' ) ); ?></span>
            </div>
            <div class="hero__media">
                <div class="hero__image-frame">
                    <?php if ( $first_photo ) : ?><img src="<?php echo esc_url( $first_photo ); ?>" alt="<?php echo esc_attr( farvand_text( 'trust_image_one' ) ); ?>" width="1500" height="1125" fetchpriority="high"><?php endif; ?>
                </div>
                <span class="hero__ornament" aria-hidden="true"></span>
                <div class="hero__caption"><small><?php echo esc_html( farvand_text( 'hero_eyebrow' ) ); ?></small><strong><?php echo esc_html( farvand_text( 'footer_location' ) ); ?></strong></div>
            </div>
        </div>
    </section>

    <section class="trust-band" aria-label="<?php esc_attr_e( 'Farvand catalogue highlights', 'farvand' ); ?>">
        <div class="container trust-band__inner">
            <div class="trust-point"><span class="trust-point__mark" aria-hidden="true">07</span><span><?php echo esc_html( farvand_text( 'range_title' ) ); ?></span></div>
            <div class="trust-point"><span class="trust-point__mark" aria-hidden="true">⌖</span><span><?php echo esc_html( farvand_text( 'footer_location' ) ); ?></span></div>
            <div class="trust-point"><span class="trust-point__mark" aria-hidden="true">↗</span><span><?php echo esc_html( farvand_text( 'hero_note' ) ); ?></span></div>
        </div>
    </section>

    <section class="section section--paper" id="varieties">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="site-kicker"><?php echo esc_html( farvand_text( 'range_eyebrow' ) ); ?></p>
                    <h2 class="section-title"><?php echo esc_html( farvand_text( 'range_title' ) ); ?></h2>
                    <p class="section-intro"><?php echo esc_html( farvand_text( 'range_copy' ) ); ?></p>
                </div>
                <a class="text-link" href="<?php echo esc_url( farvand_url( 'products' ) ); ?>"><?php echo esc_html( farvand_text( 'view_range' ) ); ?> <span aria-hidden="true">→</span></a>
            </div>
            <?php if ( $products ) : ?>
                <div class="product-grid">
                    <?php foreach ( $products as $product ) { farvand_product_card( $product->ID ); } ?>
                </div>
            <?php elseif ( function_exists( 'farvand_catalog_source' ) ) : ?>
                <div class="product-grid">
                    <?php foreach ( farvand_catalog_source() as $item ) : ?>
                        <?php $display_name = 'fa' === farvand_language() ? $item['name_fa'] : $item['name_en']; ?>
                        <?php $origin = 'fa' === farvand_language() ? $item['origin_fa'] : $item['origin_en']; ?>
                        <?php $kind = 'fa' === farvand_language() ? $item['type_fa'] : $item['type_en']; ?>
                        <?php $summary = 'fa' === farvand_language() ? $item['summary_fa'] : $item['summary_en']; ?>
                        <article class="product-card">
                            <div class="product-card__visual"><span class="product-card__glyph" aria-hidden="true"><?php echo esc_html( wp_html_excerpt( $display_name, 1, '' ) ); ?></span><span class="product-card__visual-note"><?php echo esc_html( farvand_text( 'origin_label' ) ); ?></span></div>
                            <div class="product-card__content">
                                <p class="product-card__origin"><?php echo esc_html( $origin ); ?></p>
                                <h3><?php echo esc_html( $display_name ); ?></h3>
                                <p class="product-card__type"><?php echo esc_html( $kind ); ?></p>
                                <p class="product-card__summary"><?php echo esc_html( $summary ); ?></p>
                                <button type="button" class="button button--small" data-farvand-add-quote data-slug="<?php echo esc_attr( $item['slug'] ); ?>" data-name="<?php echo esc_attr( $display_name ); ?>" data-label-add="<?php echo esc_attr( farvand_text( 'add_quote' ) ); ?>" data-label-added="<?php echo esc_attr( farvand_text( 'added_quote' ) ); ?>"><span data-button-label><?php echo esc_html( farvand_text( 'add_quote' ) ); ?></span></button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <p class="section-intro"><?php echo esc_html( farvand_text( 'no_products' ) ); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="section section--cream" id="story">
        <div class="container story-grid">
            <figure class="story-media">
                <?php if ( $second_photo ) : ?><img src="<?php echo esc_url( $second_photo ); ?>" alt="<?php echo esc_attr( farvand_text( 'trust_image_two' ) ); ?>" width="1400" height="1867" loading="lazy"><?php endif; ?>
            </figure>
            <div class="story-copy">
                <p class="site-kicker"><?php echo esc_html( farvand_text( 'story_eyebrow' ) ); ?></p>
                <h2 class="section-title"><?php echo esc_html( farvand_text( 'story_title' ) ); ?></h2>
                <p><?php echo esc_html( farvand_text( 'story_copy' ) ); ?></p>
                <blockquote class="story-quote"><?php echo esc_html( 'fa' === farvand_language() ? 'سه نفر که نان و نمکشان را با هم قسمت کردند.' : 'Three people who shared bread and salt.' ); ?></blockquote>
                <div class="button-row"><a class="text-link" href="<?php echo esc_url( farvand_url( 'about-farvand' ) ); ?>"><?php echo esc_html( farvand_text( 'story_link' ) ); ?> <span aria-hidden="true">→</span></a></div>
            </div>
        </div>
    </section>

    <section class="section section--forest">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="site-kicker"><?php echo esc_html( farvand_text( 'process_eyebrow' ) ); ?></p>
                    <h2 class="section-title"><?php echo esc_html( farvand_text( 'process_title' ) ); ?></h2>
                </div>
                <p class="section-intro"><?php echo esc_html( farvand_text( 'cta_copy' ) ); ?></p>
            </div>
            <div class="process-grid">
                <?php for ( $step = 1; $step <= 4; $step++ ) : ?>
                    <article class="process-card">
                        <span class="process-card__number"><?php echo esc_html( sprintf( '%02d', $step ) ); ?></span>
                        <h3><?php echo esc_html( farvand_text( 'step_' . array( 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four' )[ $step ] ) ); ?></h3>
                        <p><?php echo esc_html( farvand_text( 'step_' . array( 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four' )[ $step ] . '_copy' ) ); ?></p>
                    </article>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <section class="section section--paper">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="site-kicker"><?php echo esc_html( farvand_text( 'trust_eyebrow' ) ); ?></p>
                    <h2 class="section-title"><?php echo esc_html( farvand_text( 'trust_title' ) ); ?></h2>
                    <p class="section-intro"><?php echo esc_html( farvand_text( 'trust_copy' ) ); ?></p>
                </div>
            </div>
            <div class="documentary-grid">
                <figure class="documentary-card documentary-card--portrait">
                    <?php if ( $third_photo ) : ?><img src="<?php echo esc_url( $third_photo ); ?>" alt="<?php echo esc_attr( farvand_text( 'trust_image_three' ) ); ?>" width="1400" height="1867" loading="lazy"><?php endif; ?>
                    <figcaption><?php echo esc_html( farvand_text( 'trust_image_three' ) ); ?></figcaption>
                </figure>
                <div class="documentary-grid__right">
                    <figure class="documentary-card">
                        <?php if ( $first_photo ) : ?><img src="<?php echo esc_url( $first_photo ); ?>" alt="<?php echo esc_attr( farvand_text( 'trust_image_one' ) ); ?>" width="1500" height="1125" loading="lazy"><?php endif; ?>
                        <figcaption><?php echo esc_html( farvand_text( 'trust_image_one' ) ); ?></figcaption>
                    </figure>
                    <figure class="documentary-card">
                        <?php if ( $second_photo ) : ?><img src="<?php echo esc_url( $second_photo ); ?>" alt="<?php echo esc_attr( farvand_text( 'trust_image_two' ) ); ?>" width="1400" height="1867" loading="lazy"><?php endif; ?>
                        <figcaption><?php echo esc_html( farvand_text( 'trust_image_two' ) ); ?></figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <?php
    $articles = get_posts( array(
        'post_type'      => 'farvand_insight',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ) );
    if ( $articles ) :
    ?>
    <section class="section section--cream">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="site-kicker"><?php echo esc_html( farvand_text( 'journal_eyebrow' ) ); ?></p>
                    <h2 class="section-title"><?php echo esc_html( farvand_text( 'journal_title' ) ); ?></h2>
                    <p class="section-intro"><?php echo esc_html( farvand_text( 'journal_copy' ) ); ?></p>
                </div>
                <a class="text-link" href="<?php echo esc_url( farvand_url( 'insights' ) ); ?>"><?php echo esc_html( farvand_text( 'journal_link' ) ); ?> <span aria-hidden="true">→</span></a>
            </div>
            <div class="article-grid">
                <?php foreach ( $articles as $article ) : ?>
                    <article class="article-card">
                        <a class="article-card__image" href="<?php echo esc_url( get_permalink( $article ) ); ?>">
                            <?php if ( has_post_thumbnail( $article ) ) { echo get_the_post_thumbnail( $article, 'farvand-editorial', array( 'loading' => 'lazy' ) ); } ?>
                        </a>
                        <div class="article-card__body">
                            <p class="article-card__meta"><?php echo esc_html( get_the_date( '', $article ) ); ?></p>
                            <h3><a href="<?php echo esc_url( get_permalink( $article ) ); ?>"><?php echo esc_html( get_the_title( $article ) ); ?></a></h3>
                            <p><?php echo esc_html( get_the_excerpt( $article ) ); ?></p>
                            <a class="text-link" href="<?php echo esc_url( get_permalink( $article ) ); ?>"><?php echo esc_html( farvand_text( 'read_article' ) ); ?> <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="section section--cream section--small">
        <div class="container">
            <div class="cta-panel">
                <div class="cta-panel__inner">
                    <div>
                        <p class="site-kicker"><?php echo esc_html( farvand_text( 'process_eyebrow' ) ); ?></p>
                        <h2><?php echo esc_html( farvand_text( 'cta_title' ) ); ?></h2>
                        <p><?php echo esc_html( farvand_text( 'cta_copy' ) ); ?></p>
                    </div>
                    <div class="cta-panel__actions">
                        <a class="button button--light" href="<?php echo esc_url( farvand_url( 'request-a-quote' ) ); ?>"><?php echo esc_html( farvand_text( 'quote' ) ); ?> <span aria-hidden="true">→</span></a>
                        <?php if ( farvand_setting( 'email', 'farvandfood@gmail.com' ) ) : ?><a class="button button--outline-light" href="mailto:<?php echo esc_attr( antispambot( farvand_setting( 'email', 'farvandfood@gmail.com' ) ) ); ?>"><?php echo esc_html( farvand_text( 'contact_email' ) ); ?></a><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
