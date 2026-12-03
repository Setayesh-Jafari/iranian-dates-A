<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<div class="cta-panel">
    <div class="cta-panel__inner">
        <div>
            <p class="site-kicker"><?php echo esc_html( farvand_text( 'process_eyebrow' ) ); ?></p>
            <h2><?php echo esc_html( farvand_text( 'cta_title' ) ); ?></h2>
            <p><?php echo esc_html( farvand_text( 'cta_copy' ) ); ?></p>
        </div>
        <div class="cta-panel__actions">
            <a class="button button--light" href="<?php echo esc_url( farvand_url( 'request-a-quote' ) ); ?>"><?php echo esc_html( farvand_text( 'quote' ) ); ?> <span aria-hidden="true">→</span></a>
        </div>
    </div>
</div>
