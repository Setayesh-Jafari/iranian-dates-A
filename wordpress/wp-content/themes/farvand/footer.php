<?php
/** Site footer. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$email = farvand_setting( 'email', 'farvandfood@gmail.com' );
$phone = farvand_setting( 'phone', '+98 913 871 0590' );
$socials = farvand_social_links();
?>
<footer class="site-footer">
    <div class="container footer-main">
        <div>
            <?php echo farvand_brand_lockup( true ); ?>
            <p class="footer-about"><?php echo esc_html( farvand_text( 'footer_line' ) ); ?></p>
            <p class="footer-about"><?php echo esc_html( farvand_text( 'footer_location' ) ); ?></p>
            <?php if ( $socials ) : ?>
                <nav class="footer-social social-links" aria-label="<?php esc_attr_e( 'Social media', 'farvand' ); ?>">
                    <?php foreach ( $socials as $social ) : ?>
                        <a href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer"><span><?php echo esc_html( $social['label'] ); ?></span><span aria-hidden="true">↗</span></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </div>
        <div class="footer-col">
            <h2><?php echo esc_html( farvand_text( 'nav_products' ) ); ?></h2>
            <ul>
                <li><a href="<?php echo esc_url( farvand_url( 'products' ) ); ?>"><?php echo esc_html( farvand_text( 'view_range' ) ); ?></a></li>
                <li><a href="<?php echo esc_url( farvand_url( 'packaging-export' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_packaging' ) ); ?></a></li>
                <li><a href="<?php echo esc_url( farvand_url( 'insights' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_insights' ) ); ?></a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h2><?php echo esc_html( farvand_text( 'nav_contact' ) ); ?></h2>
            <ul>
                <?php if ( $email ) : ?><li><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( $email ); ?></a></li><?php endif; ?>
                <?php if ( $phone ) : ?><li><a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li><?php endif; ?>
                <li><a href="<?php echo esc_url( farvand_url( 'request-a-quote' ) ); ?>"><?php echo esc_html( farvand_text( 'nav_quote' ) ); ?></a></li>
            </ul>
        </div>
    </div>
    <div class="container footer-bottom">
        <span><?php echo esc_html( sprintf( '© %s Farvand', gmdate( 'Y' ) ) ); ?></span>
        <span><?php echo esc_html( farvand_text( 'footer_location' ) ); ?></span>
        <?php $privacy_url = get_privacy_policy_url(); if ( $privacy_url ) : ?><a href="<?php echo esc_url( $privacy_url ); ?>"><?php echo esc_html( farvand_text( 'privacy_policy' ) ); ?></a><?php endif; ?>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
