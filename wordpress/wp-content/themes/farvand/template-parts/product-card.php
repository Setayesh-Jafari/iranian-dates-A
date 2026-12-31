<?php
/** Reusable B2B product card. Expects $product_id. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$product_id = isset( $product_id ) ? absint( $product_id ) : get_the_ID();
if ( $product_id ) { farvand_product_card( $product_id ); }
