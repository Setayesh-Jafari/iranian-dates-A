<?php
/**
 * Template Name: Request a Quote
 * Template Post Type: page
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$email = farvand_setting( 'email', 'farvandfood@gmail.com' );
$phone = farvand_setting( 'phone', '+98 913 871 0590' );
?>
<main id="main-content">
    <section class="page-hero">
        <div class="container">
            <p class="site-kicker"><?php echo esc_html( farvand_text( 'hero_eyebrow' ) ); ?></p>
            <h1 class="section-title"><?php echo esc_html( farvand_text( 'request_title' ) ); ?></h1>
            <p class="section-intro"><?php echo esc_html( farvand_text( 'request_copy' ) ); ?></p>
        </div>
    </section>
    <section class="section section--paper">
        <div class="container quote-layout">
            <div class="form-card">
                <div class="notice notice--success" data-rfq-notice hidden data-success-text="<?php echo esc_attr( farvand_text( 'inquiry_success' ) ); ?>" data-error-text="<?php echo esc_attr( farvand_text( 'inquiry_error' ) ); ?>" role="status" aria-live="polite"></div>
                <h2 class="section-title" style="font-size:clamp(1.8rem,3vw,2.5rem)"><?php echo esc_html( farvand_text( 'request_title' ) ); ?></h2>
                <p class="section-intro"><?php echo esc_html( farvand_text( 'request_copy' ) ); ?></p>
                <form class="farvand-rfq-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                    <input type="hidden" name="action" value="farvand_submit_rfq">
                    <?php wp_nonce_field( 'farvand_submit_rfq', 'farvand_rfq_nonce' ); ?>
                    <div class="form-field" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden" aria-hidden="true">
                        <label for="farvand-company-website">Company website</label>
                        <input id="farvand-company-website" type="text" name="company_website" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="form-grid" style="margin-top:1.6rem">
                        <div class="form-field"><label for="farvand-name"><?php echo esc_html( farvand_text( 'field_name' ) ); ?> *</label><input id="farvand-name" name="name" type="text" autocomplete="name" maxlength="120" required></div>
                        <div class="form-field"><label for="farvand-company"><?php echo esc_html( farvand_text( 'field_company' ) ); ?> *</label><input id="farvand-company" name="company" type="text" autocomplete="organization" maxlength="160" required></div>
                        <div class="form-field"><label for="farvand-email"><?php echo esc_html( farvand_text( 'field_email' ) ); ?> *</label><input id="farvand-email" name="email" type="email" autocomplete="email" maxlength="190" required></div>
                        <div class="form-field"><label for="farvand-phone"><?php echo esc_html( farvand_text( 'field_phone' ) ); ?></label><input id="farvand-phone" name="phone" type="tel" autocomplete="tel" maxlength="40"></div>
                        <div class="form-field"><label for="farvand-country"><?php echo esc_html( farvand_text( 'field_country' ) ); ?> *</label><input id="farvand-country" name="country" type="text" autocomplete="country-name" maxlength="100" required></div>
                        <div class="form-field"><label for="farvand-destination"><?php echo esc_html( farvand_text( 'field_destination' ) ); ?></label><input id="farvand-destination" name="destination" type="text" maxlength="120"></div>
                        <div class="form-field form-field--wide">
                            <label for="farvand-quote-items"><?php echo esc_html( farvand_text( 'nav_products' ) ); ?></label>
                            <?php farvand_quote_list_items_markup(); ?>
                            <p class="form-note"><?php echo esc_html( farvand_text( 'inquiry_empty' ) ); ?></p>
                        </div>
                        <div class="form-field form-field--wide"><label for="farvand-message"><?php echo esc_html( farvand_text( 'field_message' ) ); ?></label><textarea id="farvand-message" name="message" maxlength="3000" rows="5"></textarea></div>
                        <div class="form-field form-field--wide">
                            <p class="form-note">
                                <?php echo esc_html( farvand_text( 'privacy_note' ) ); ?>
                                <?php $privacy_url = get_privacy_policy_url(); if ( $privacy_url ) : ?>
                                    <a href="<?php echo esc_url( $privacy_url ); ?>"><?php echo esc_html( farvand_text( 'privacy_policy' ) ); ?></a>
                                <?php endif; ?>
                            </p>
                            <button class="button" type="submit"><?php echo esc_html( farvand_text( 'send_request' ) ); ?> <span aria-hidden="true">→</span></button>
                        </div>
                    </div>
                </form>
            </div>
            <aside class="quote-summary">
                <p class="site-kicker"><?php echo esc_html( farvand_text( 'nav_contact' ) ); ?></p>
                <h2 class="section-title" style="font-size:1.8rem"><?php echo esc_html( farvand_text( 'cta_title' ) ); ?></h2>
                <p class="section-intro"><?php echo esc_html( farvand_text( 'cta_copy' ) ); ?></p>
                <div class="quote-summary__contact">
                    <?php if ( $email ) : ?><div><strong><?php echo esc_html( farvand_text( 'contact_email' ) ); ?></strong><br><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( $email ); ?></a></div><?php endif; ?>
                    <?php if ( $phone ) : ?><div><strong><?php echo esc_html( farvand_text( 'contact_phone' ) ); ?></strong><br><a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></div><?php endif; ?>
                    <div><strong><?php echo esc_html( farvand_text( 'footer_location' ) ); ?></strong></div>
                    <?php foreach ( farvand_social_links() as $social ) : ?><a href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $social['label'] ); ?> ↗</a><?php endforeach; ?>
                </div>
            </aside>
        </div>
    </section>
</main>
<?php get_footer(); ?>
