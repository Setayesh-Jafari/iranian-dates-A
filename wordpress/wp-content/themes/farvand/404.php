<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="main-content"><section class="section section--paper"><div class="container--narrow"><p class="site-kicker">404</p><h1 class="section-title"><?php echo esc_html( farvand_text( 'not_found' ) ); ?></h1><div class="button-row"><a class="button" href="<?php echo esc_url( farvand_url() ); ?>"><?php echo esc_html( farvand_text( 'back_home' ) ); ?></a><a class="button button--outline" href="<?php echo esc_url( farvand_url( 'products' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_products' ) ); ?></a></div></div></section></main>
<?php get_footer(); ?>
