<?php
/** Template Name: Contact Farvand */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$email = farvand_setting( 'email', 'farvandfood@gmail.com' );
$phone = farvand_setting( 'phone', '+98 913 871 0590' );
?>
<main id="main-content">
    <section class="page-hero"><div class="container"><p class="site-kicker"><?php echo esc_html( farvand_text( 'nav_contact' ) ); ?></p><h1 class="section-title"><?php echo esc_html( farvand_text( 'contact_title' ) ); ?></h1><p class="section-intro"><?php echo esc_html( farvand_text( 'contact_copy' ) ); ?></p></div></section>
    <section class="section section--paper"><div class="container quote-layout">
        <div class="form-card"><p class="site-kicker"><?php echo esc_html( farvand_text( 'nav_contact' ) ); ?></p><h2 class="section-title" style="font-size:clamp(1.8rem,3vw,2.5rem)"><?php echo esc_html( farvand_text( 'contact_title' ) ); ?></h2><p class="section-intro"><?php echo esc_html( farvand_text( 'contact_copy' ) ); ?></p><p><a class="button" href="<?php echo esc_url( farvand_url( 'request-a-quote' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_quote' ) ); ?></a></p></div>
        <aside class="quote-summary"><h2 class="section-title" style="font-size:1.8rem"><?php echo esc_html( farvand_text( 'footer_location' ) ); ?></h2><p class="section-intro"><?php echo esc_html( farvand_text( 'footer_location' ) ); ?></p><div class="quote-summary__contact"><?php if ( $email ) : ?><div><strong><?php echo esc_html( farvand_text( 'contact_email' ) ); ?></strong><br><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( $email ); ?></a></div><?php endif; ?><?php if ( $phone ) : ?><div><strong><?php echo esc_html( farvand_text( 'contact_phone' ) ); ?></strong><br><a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></div><?php endif; ?><?php foreach ( farvand_social_links() as $social ) : ?><a href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $social['label'] ); ?> ↗</a><?php endforeach; ?></div></aside>
    </div></section>
</main>
<?php get_footer(); ?>
