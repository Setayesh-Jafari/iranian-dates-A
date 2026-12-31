<?php
/** Archive of export date varieties. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="main-content">
    <section class="page-hero">
        <div class="container">
            <p class="site-kicker"><?php echo esc_html( farvand_text( 'range_eyebrow' ) ); ?></p>
            <h1 class="section-title"><?php echo esc_html( farvand_text( 'range_title' ) ); ?></h1>
            <p class="section-intro"><?php echo esc_html( farvand_text( 'range_copy' ) ); ?></p>
            <div class="button-row"><a class="button button--light" href="<?php echo esc_url( farvand_url( 'request-a-quote' ) ); ?>"><?php echo esc_html( farvand_text( 'hero_secondary' ) ); ?></a></div>
        </div>
    </section>
    <section class="section section--paper">
        <div class="container">
            <div class="archive-toolbar">
                <span><?php echo esc_html( 'fa' === farvand_language() ? 'ارقام خرما در کاتالوگ Farvand' : 'Date varieties in the Farvand catalogue' ); ?></span>
                <form role="search" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'farvand_date' ) ); ?>">
                    <label class="screen-reader-text" for="farvand-product-search"><?php esc_html_e( 'Search date varieties', 'farvand' ); ?></label>
                    <input id="farvand-product-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( farvand_text( 'nav_products' ) ); ?>">
                    <button class="button button--small" type="submit"><?php esc_html_e( 'Search', 'farvand' ); ?></button>
                </form>
            </div>
            <?php if ( have_posts() ) : ?>
                <div class="product-grid">
                    <?php while ( have_posts() ) : the_post(); farvand_product_card( get_the_ID() ); endwhile; ?>
                </div>
                <nav class="pagination" aria-label="<?php esc_attr_e( 'Pagination', 'farvand' ); ?>">
                    <?php echo wp_kses_post( paginate_links( array( 'prev_text' => '←', 'next_text' => '→' ) ) ); ?>
                </nav>
            <?php elseif ( function_exists( 'farvand_catalog_source' ) ) : ?>
                <div class="product-grid">
                    <?php foreach ( farvand_catalog_source() as $item ) : ?>
                        <?php $name = 'fa' === farvand_language() ? $item['name_fa'] : $item['name_en']; ?>
                        <?php $origin = 'fa' === farvand_language() ? $item['origin_fa'] : $item['origin_en']; ?>
                        <?php $kind = 'fa' === farvand_language() ? $item['type_fa'] : $item['type_en']; ?>
                        <?php $summary = 'fa' === farvand_language() ? $item['summary_fa'] : $item['summary_en']; ?>
                        <article class="product-card">
                            <div class="product-card__visual"><span class="product-card__glyph" aria-hidden="true"><?php echo esc_html( wp_html_excerpt( $name, 1, '' ) ); ?></span><span class="product-card__visual-note"><?php echo esc_html( farvand_text( 'origin_label' ) ); ?></span></div>
                            <div class="product-card__content">
                                <p class="product-card__origin"><?php echo esc_html( $origin ); ?></p>
                                <h2><?php echo esc_html( $name ); ?></h2>
                                <p class="product-card__type"><?php echo esc_html( $kind ); ?></p>
                                <p class="product-card__summary"><?php echo esc_html( $summary ); ?></p>
                                <button type="button" class="button button--small" data-farvand-add-quote data-slug="<?php echo esc_attr( $item['slug'] ); ?>" data-name="<?php echo esc_attr( $name ); ?>" data-label-add="<?php echo esc_attr( farvand_text( 'add_quote' ) ); ?>" data-label-added="<?php echo esc_attr( farvand_text( 'added_quote' ) ); ?>"><span data-button-label><?php echo esc_html( farvand_text( 'add_quote' ) ); ?></span></button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <p class="section-intro"><?php echo esc_html( farvand_text( 'no_products' ) ); ?></p>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
