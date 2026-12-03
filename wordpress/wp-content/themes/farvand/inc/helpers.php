<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function farvand_url( $path = '' ) {
    $path = trim( (string) $path, '/' );
    if ( '' === $path ) {
        return function_exists( 'pll_home_url' ) ? pll_home_url( farvand_language() ) : home_url( '/' );
    }

    // Resolve ordinary pages to their localized permalink when a translation exists.
    $page = get_page_by_path( $path, OBJECT, 'page' );
    if ( $page ) {
        if ( function_exists( 'pll_get_post' ) ) {
            $translated_id = pll_get_post( $page->ID, farvand_language() );
            if ( $translated_id ) {
                return get_permalink( $translated_id );
            }
        }
        return get_permalink( $page->ID );
    }

    if ( function_exists( 'pll_home_url' ) ) {
        return trailingslashit( pll_home_url( farvand_language() ) ) . $path . '/';
    }
    return home_url( '/' . $path . '/' );
}

function farvand_setting( $key, $fallback = '' ) {
    if ( function_exists( 'farvand_core_setting' ) ) {
        $core_key = 'email' === $key ? 'public_email' : $key;
        return farvand_core_setting( $core_key );
    }
    return $fallback;
}

function farvand_social_links() {
    $items = array(
        'linkedin' => array( 'label' => 'LinkedIn', 'url' => farvand_setting( 'linkedin' ) ),
        'facebook' => array( 'label' => 'Facebook', 'url' => farvand_setting( 'facebook' ) ),
        'instagram' => array( 'label' => 'Instagram', 'url' => farvand_setting( 'instagram' ) ),
    );
    return array_filter( $items, static function( $item ) {
        return ! empty( $item['url'] ) && wp_http_validate_url( $item['url'] );
    } );
}

function farvand_brand_lockup( $light = false ) {
    $class = $light ? 'brand-lockup brand-lockup--light' : 'brand-lockup';
    if ( has_custom_logo() ) {
        return '<div class="' . esc_attr( $class ) . '">' . get_custom_logo() . '</div>';
    }
    $description = get_bloginfo( 'description', 'display' );
    $html  = '<a class="' . esc_attr( $class ) . '" href="' . esc_url( farvand_url() ) . '" rel="home">';
    $html .= '<span class="brand-lockup__mark" aria-hidden="true"><svg viewBox="0 0 48 48" focusable="false"><path d="M24 39C11 33 10 19 12 9c10 2 19 8 19 19 0 5-3 9-7 11Z"/><path d="M17 15c4 6 8 11 14 16M25 39c3-8 7-13 13-17"/></svg></span>';
    $html .= '<span class="brand-lockup__words"><span class="brand-lockup__name">FARVAND</span>';
    $html .= '<span class="brand-lockup__descriptor">' . esc_html( $description ?: farvand_text( 'footer_line' ) ) . '</span></span></a>';
    return $html;
}

function farvand_product_meta( $post_id, $key ) {
    $value = get_post_meta( $post_id, '_farvand_' . sanitize_key( $key ), true );
    return is_scalar( $value ) ? trim( (string) $value ) : '';
}

function farvand_product_card( $post_id ) {
    $post_id = absint( $post_id );
    if ( ! $post_id ) {
        return;
    }
    $name = get_the_title( $post_id );
    $origin = farvand_product_meta( $post_id, 'origin' );
    $kind = farvand_product_meta( $post_id, 'type' );
    $summary = get_the_excerpt( $post_id );
    ?>
    <article class="product-card">
        <a class="product-card__link" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
            <div class="product-card__visual">
                <?php if ( has_post_thumbnail( $post_id ) ) : ?>
                    <?php echo get_the_post_thumbnail( $post_id, 'farvand-product-card', array( 'class' => 'product-card__image', 'loading' => 'lazy' ) ); ?>
                <?php else : ?>
                    <span class="product-card__glyph" aria-hidden="true"><?php echo esc_html( mb_substr( $name, 0, 1 ) ); ?></span>
                    <span class="product-card__visual-note"><?php echo esc_html( farvand_text( 'origin_label' ) ); ?></span>
                <?php endif; ?>
                <span class="product-card__arrow" aria-hidden="true">↗</span>
            </div>
            <div class="product-card__content">
                <?php if ( $origin ) : ?><p class="product-card__origin"><?php echo esc_html( $origin ); ?></p><?php endif; ?>
                <h3><?php echo esc_html( $name ); ?></h3>
                <?php if ( $kind ) : ?><p class="product-card__type"><?php echo esc_html( $kind ); ?></p><?php endif; ?>
                <?php if ( $summary ) : ?><p class="product-card__summary"><?php echo esc_html( $summary ); ?></p><?php endif; ?>
                <span class="text-link"><?php echo esc_html( farvand_text( 'product_details' ) ); ?> <span aria-hidden="true">→</span></span>
            </div>
        </a>
    </article>
    <?php
}

function farvand_quote_list_items_markup() {
    ?>
    <div class="quote-list" data-farvand-quote-list data-label-quantity="<?php echo esc_attr( farvand_text( 'field_quantity' ) ); ?>" data-label-unit="<?php echo esc_attr( farvand_text( 'field_unit' ) ); ?>" data-label-remove="<?php echo esc_attr( farvand_text( 'remove_label' ) ); ?>" data-unit-kg="<?php echo esc_attr( farvand_text( 'unit_kg' ) ); ?>" data-unit-cartons="<?php echo esc_attr( farvand_text( 'unit_cartons' ) ); ?>" data-unit-metric-tons="<?php echo esc_attr( farvand_text( 'unit_metric_tons' ) ); ?>">
        <p class="quote-list__empty" data-farvand-quote-empty><?php echo esc_html( farvand_text( 'inquiry_empty' ) ); ?></p>
        <div class="quote-list__items" data-farvand-quote-items></div>
        <input type="hidden" name="quote_items" value="[]" data-farvand-quote-json>
    </div>
    <?php
}
