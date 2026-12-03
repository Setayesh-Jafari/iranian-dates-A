<?php
/** Site header. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$menu_open_label  = farvand_text( 'menu_open' );
$menu_close_label = farvand_text( 'menu_close' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php echo esc_html( farvand_text( 'skip' ) ); ?></a>
<header class="site-header">
    <div class="container header-inner">
        <?php echo farvand_brand_lockup(); ?>
        <nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'farvand' ); ?>">
            <a href="<?php echo esc_url( farvand_url( 'products' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_products' ) ); ?></a>
            <a href="<?php echo esc_url( farvand_url( 'about-farvand' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_story' ) ); ?></a>
            <a href="<?php echo esc_url( farvand_url( 'packaging-export' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_packaging' ) ); ?></a>
            <a href="<?php echo esc_url( farvand_url( 'insights' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_insights' ) ); ?></a>
            <a href="<?php echo esc_url( farvand_url( 'contact' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_contact' ) ); ?></a>
        </nav>
        <div class="header-actions">
            <?php farvand_print_language_switcher(); ?>
            <a class="button button--small header-quote" href="<?php echo esc_url( farvand_url( 'request-a-quote' ) ); ?>">
                <?php echo esc_html( farvand_text( 'nav_quote' ) ); ?>
                <span data-farvand-quote-count hidden aria-label="<?php esc_attr_e( 'Items in quote list', 'farvand' ); ?>">0</span>
            </a>
            <button class="menu-toggle" type="button" data-menu-toggle data-open-label="<?php echo esc_attr( $menu_open_label ); ?>" data-close-label="<?php echo esc_attr( $menu_close_label ); ?>" aria-expanded="false" aria-controls="farvand-mobile-menu" aria-label="<?php echo esc_attr( $menu_open_label ); ?>">
                <span aria-hidden="true">☰</span>
            </button>
        </div>
    </div>
    <div class="mobile-menu" id="farvand-mobile-menu" data-mobile-menu hidden>
        <nav class="container" aria-label="<?php esc_attr_e( 'Mobile navigation', 'farvand' ); ?>">
            <a href="<?php echo esc_url( farvand_url( 'products' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_products' ) ); ?></a>
            <a href="<?php echo esc_url( farvand_url( 'about-farvand' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_story' ) ); ?></a>
            <a href="<?php echo esc_url( farvand_url( 'packaging-export' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_packaging' ) ); ?></a>
            <a href="<?php echo esc_url( farvand_url( 'insights' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_insights' ) ); ?></a>
            <a href="<?php echo esc_url( farvand_url( 'contact' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_contact' ) ); ?></a>
            <a class="button button--small" href="<?php echo esc_url( farvand_url( 'request-a-quote' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_quote' ) ); ?></a>
            <?php farvand_print_language_switcher(); ?>
        </nav>
    </div>
</header>
