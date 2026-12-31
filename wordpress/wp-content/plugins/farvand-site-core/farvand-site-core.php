<?php
/**
 * Plugin Name: Farvand Site Core
 * Description: Farvand date catalogue, export inquiry form, structured product fields and SEO-ready content types.
 * Version: 0.1.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * Author: Farvand
 * Text Domain: farvand
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'FARVAND_CORE_VERSION', '0.1.0' );

function farvand_core_setting_defaults() {
    return array(
        'sales_email' => 'farvandfood@gmail.com',
        'public_email' => 'farvandfood@gmail.com',
        'phone' => '+98 913 871 0590',
        'whatsapp' => '',
        'linkedin' => '',
        'facebook' => '',
        'instagram' => '',
    );
}

function farvand_core_setting( $key ) {
    $settings = get_option( 'farvand_core_settings', array() );
    $settings = wp_parse_args( is_array( $settings ) ? $settings : array(), farvand_core_setting_defaults() );
    return isset( $settings[ $key ] ) && is_scalar( $settings[ $key ] ) ? (string) $settings[ $key ] : '';
}

function farvand_core_register_content_types() {
    $date_labels = array(
        'name' => __( 'Date varieties', 'farvand' ),
        'singular_name' => __( 'Date variety', 'farvand' ),
        'add_new_item' => __( 'Add date variety', 'farvand' ),
        'edit_item' => __( 'Edit date variety', 'farvand' ),
        'new_item' => __( 'New date variety', 'farvand' ),
        'view_item' => __( 'View date variety', 'farvand' ),
        'search_items' => __( 'Search date varieties', 'farvand' ),
        'not_found' => __( 'No date varieties found', 'farvand' ),
        'all_items' => __( 'All varieties', 'farvand' ),
        'menu_name' => __( 'Date catalogue', 'farvand' ),
    );
    register_post_type( 'farvand_date', array(
        'labels' => $date_labels,
        'public' => true,
        'show_in_rest' => true,
        'has_archive' => 'products',
        'rewrite' => array( 'slug' => 'products', 'with_front' => false ),
        'menu_icon' => 'dashicons-carrot',
        'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'map_meta_cap' => true,
    ) );

    $insight_labels = array(
        'name' => __( 'Export insights', 'farvand' ),
        'singular_name' => __( 'Export insight', 'farvand' ),
        'add_new_item' => __( 'Add an insight article', 'farvand' ),
        'edit_item' => __( 'Edit insight article', 'farvand' ),
        'new_item' => __( 'New insight article', 'farvand' ),
        'view_item' => __( 'View insight article', 'farvand' ),
        'search_items' => __( 'Search insight articles', 'farvand' ),
        'not_found' => __( 'No insight articles found', 'farvand' ),
        'all_items' => __( 'All insight articles', 'farvand' ),
        'menu_name' => __( 'Insights', 'farvand' ),
    );
    register_post_type( 'farvand_insight', array(
        'labels' => $insight_labels,
        'public' => true,
        'show_in_rest' => true,
        'has_archive' => 'insights',
        'rewrite' => array( 'slug' => 'insights', 'with_front' => false ),
        'menu_icon' => 'dashicons-welcome-write-blog',
        'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'author' ),
        'taxonomies' => array( 'farvand_topic' ),
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'map_meta_cap' => true,
    ) );

    register_taxonomy( 'farvand_topic', array( 'farvand_insight' ), array(
        'labels' => array(
            'name' => __( 'Insight topics', 'farvand' ),
            'singular_name' => __( 'Insight topic', 'farvand' ),
            'add_new_item' => __( 'Add insight topic', 'farvand' ),
        ),
        'public' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
        'rewrite' => array( 'slug' => 'insight-topic', 'with_front' => false ),
    ) );
}
add_action( 'init', 'farvand_core_register_content_types' );

function farvand_core_register_post_meta() {
    $keys = array( 'origin', 'type', 'colour', 'texture', 'taste', 'size_grade', 'moisture', 'harvest', 'packaging', 'storage', 'shelf_life' );
    foreach ( $keys as $key ) {
        register_post_meta( 'farvand_date', '_farvand_' . $key, array(
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => static function( $allowed, $meta_key, $post_id ) { return current_user_can( 'edit_post', $post_id ); },
        ) );
    }
}
add_action( 'init', 'farvand_core_register_post_meta' );

function farvand_core_meta_fields() {
    return array(
        'origin' => __( 'Listed origin / region', 'farvand' ),
        'type' => __( 'Date type', 'farvand' ),
        'colour' => __( 'Colour', 'farvand' ),
        'texture' => __( 'Texture', 'farvand' ),
        'taste' => __( 'Taste', 'farvand' ),
        'size_grade' => __( 'Size / grade', 'farvand' ),
        'moisture' => __( 'Moisture', 'farvand' ),
        'harvest' => __( 'Harvest period', 'farvand' ),
        'packaging' => __( 'Packaging options', 'farvand' ),
        'storage' => __( 'Storage conditions', 'farvand' ),
        'shelf_life' => __( 'Shelf life', 'farvand' ),
    );
}

function farvand_core_add_meta_boxes() {
    add_meta_box( 'farvand-date-specs', __( 'Catalogue specifications', 'farvand' ), 'farvand_core_render_date_meta_box', 'farvand_date', 'normal', 'high' );
    $seo_types = array( 'page', 'post', 'farvand_date', 'farvand_insight' );
    foreach ( $seo_types as $type ) {
        add_meta_box( 'farvand-seo', __( 'Search preview (optional)', 'farvand' ), 'farvand_core_render_seo_meta_box', $type, 'normal', 'default' );
    }
}
add_action( 'add_meta_boxes', 'farvand_core_add_meta_boxes' );

function farvand_core_render_date_meta_box( $post ) {
    wp_nonce_field( 'farvand_save_date_specs', 'farvand_date_specs_nonce' );
    echo '<p>' . esc_html__( 'Use the Farvand catalogue as the source. Leave any unconfirmed specification blank; confirm final terms in writing for each order and against any analysis documents supplied.', 'farvand' ) . '</p>'; 
    echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px">';
    foreach ( farvand_core_meta_fields() as $key => $label ) {
        $value = get_post_meta( $post->ID, '_farvand_' . $key, true );
        echo '<label style="display:block"><strong style="display:block;margin-bottom:5px">' . esc_html( $label ) . '</strong><input type="text" class="widefat" name="farvand_specs[' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '" maxlength="300"></label>';
    }
    echo '</div>';
}

function farvand_core_render_seo_meta_box( $post ) {
    wp_nonce_field( 'farvand_save_seo', 'farvand_seo_nonce' );
    $title = get_post_meta( $post->ID, '_farvand_seo_title', true );
    $description = get_post_meta( $post->ID, '_farvand_seo_description', true );
    echo '<p>' . esc_html__( 'If a supported SEO plugin is active, use its preview fields instead. These fields are a lightweight fallback and should be unique for each important page.', 'farvand' ) . '</p>';
    echo '<p><label for="farvand-seo-title"><strong>' . esc_html__( 'SEO title', 'farvand' ) . '</strong></label><input id="farvand-seo-title" class="widefat" type="text" name="farvand_seo_title" value="' . esc_attr( $title ) . '" maxlength="70"></p>';
    echo '<p><label for="farvand-seo-description"><strong>' . esc_html__( 'Meta description', 'farvand' ) . '</strong></label><textarea id="farvand-seo-description" class="widefat" name="farvand_seo_description" rows="3" maxlength="300">' . esc_textarea( $description ) . '</textarea></p>';
}

function farvand_core_save_meta( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
    if ( wp_is_post_revision( $post_id ) ) { return; }

    if ( 'farvand_date' === get_post_type( $post_id ) && isset( $_POST['farvand_date_specs_nonce'] ) && is_string( $_POST['farvand_date_specs_nonce'] ) ) {
        $nonce = sanitize_text_field( wp_unslash( $_POST['farvand_date_specs_nonce'] ) );
        if ( wp_verify_nonce( $nonce, 'farvand_save_date_specs' ) && current_user_can( 'edit_post', $post_id ) ) {
            $submitted = isset( $_POST['farvand_specs'] ) && is_array( $_POST['farvand_specs'] ) ? wp_unslash( $_POST['farvand_specs'] ) : array();
            foreach ( farvand_core_meta_fields() as $key => $label ) {
                $value = isset( $submitted[ $key ] ) && is_scalar( $submitted[ $key ] ) ? sanitize_text_field( (string) $submitted[ $key ] ) : '';
                if ( '' === $value ) {
                    delete_post_meta( $post_id, '_farvand_' . $key );
                } else {
                    update_post_meta( $post_id, '_farvand_' . $key, $value );
                }
            }
        }
    }

    if ( isset( $_POST['farvand_seo_nonce'] ) && is_string( $_POST['farvand_seo_nonce'] ) ) {
        $nonce = sanitize_text_field( wp_unslash( $_POST['farvand_seo_nonce'] ) );
        if ( wp_verify_nonce( $nonce, 'farvand_save_seo' ) && current_user_can( 'edit_post', $post_id ) ) {
            $raw_title = isset( $_POST['farvand_seo_title'] ) && is_string( $_POST['farvand_seo_title'] ) ? wp_unslash( $_POST['farvand_seo_title'] ) : '';
            $raw_description = isset( $_POST['farvand_seo_description'] ) && is_string( $_POST['farvand_seo_description'] ) ? wp_unslash( $_POST['farvand_seo_description'] ) : '';
            $title = sanitize_text_field( $raw_title );
            $description = sanitize_textarea_field( $raw_description );
            update_post_meta( $post_id, '_farvand_seo_title', wp_html_excerpt( $title, 70, '' ) );
            update_post_meta( $post_id, '_farvand_seo_description', wp_html_excerpt( $description, 300, '' ) );
        }
    }
}
add_action( 'save_post', 'farvand_core_save_meta' );

function farvand_core_register_polylang_post_types( $post_types, $is_settings ) {
    $post_types['farvand_date'] = 'farvand_date';
    $post_types['farvand_insight'] = 'farvand_insight';
    return $post_types;
}
add_filter( 'pll_get_post_types', 'farvand_core_register_polylang_post_types', 10, 2 );

function farvand_core_register_polylang_taxonomies( $taxonomies, $is_settings ) {
    $taxonomies['farvand_topic'] = 'farvand_topic';
    return $taxonomies;
}
add_filter( 'pll_get_taxonomies', 'farvand_core_register_polylang_taxonomies', 10, 2 );

function farvand_catalog_source() {
    return array(
        array(
            'slug' => 'mazafati-dates', 'name_en' => 'Mazafati', 'name_fa' => 'مضافتی',
            'origin_en' => 'Bam · Kerman', 'origin_fa' => 'بم · کرمان',
            'type_en' => 'Soft · semi-moist', 'type_fa' => 'نرم · نیمه‌مرطوب',
            'summary_en' => 'Soft, dark and naturally sweet; the flagship variety in the Farvand catalogue.', 'summary_fa' => 'نرم، تیره و با شیرینی طبیعی؛ رقم شاخص در کاتالوگ فروند.',
            'description_en' => 'Soft, dark and naturally sweet, grown in Bam, Kerman province.', 'description_fa' => 'رقمی نرم، تیره و با شیرینی طبیعی که در بمِ استان کرمان کشت می‌شود.',
            'fields_en' => array( 'origin' => 'Bam · Kerman Province', 'type' => 'Soft, semi-moist', 'colour' => 'Dark brown to near-black', 'texture' => 'Thin and glossy', 'taste' => 'Naturally sweet, caramel-like', 'size_grade' => '3–5.4 cm · graded', 'moisture' => '15–35%', 'harvest' => 'August–September', 'packaging' => '250 g–5 kg · bulk', 'storage' => '−5 to +5°C', 'shelf_life' => '12–24 months*' ),
            'fields_fa' => array( 'origin' => 'بم · استان کرمان', 'type' => 'نرم، نیمه‌مرطوب', 'colour' => 'قهوه‌ای تیره تا نزدیک به سیاه', 'texture' => 'پوست نازک و براق', 'taste' => 'شیرینی طبیعی با یادآور کارامل', 'size_grade' => '۳ تا ۵٫۴ سانتی‌متر · درجه‌بندی‌شده', 'moisture' => '۱۵ تا ۳۵٪', 'harvest' => 'مرداد تا شهریور', 'packaging' => '۲۵۰ گرم تا ۵ کیلوگرم · فله', 'storage' => '۵- تا ۵+ درجهٔ سانتی‌گراد', 'shelf_life' => '۱۲ تا ۲۴ ماه*' ),
        ),
        array(
            'slug' => 'piarom-dates', 'name_en' => 'Piarom', 'name_fa' => 'پیارم',
            'origin_en' => 'Hajiabad · Hormozgan', 'origin_fa' => 'حاجی‌آباد · هرمزگان',
            'type_en' => 'Semi-dry', 'type_fa' => 'نیمه‌خشک',
            'summary_en' => 'An elongated semi-dry date with a gentle sweetness.', 'summary_fa' => 'رقمی کشیده و نیمه‌خشک با شیرینی ملایم.',
            'description_en' => 'Semi-dry, dark brown to black, with an elongated shape and gentle sweetness.', 'description_fa' => 'نیمه‌خشک، قهوه‌ای تیره تا سیاه، کشیده و با شیرینی ملایم.',
            'fields_en' => array( 'origin' => 'Hajiabad · Hormozgan', 'type' => 'Semi-dry', 'colour' => 'Dark brown to black', 'texture' => 'Elongated', 'taste' => 'Gentle sweetness', 'harvest' => 'September–October', 'shelf_life' => '18–24 months' ),
            'fields_fa' => array( 'origin' => 'حاجی‌آباد · هرمزگان', 'type' => 'نیمه‌خشک', 'colour' => 'قهوه‌ای تیره تا سیاه', 'texture' => 'کشیده', 'taste' => 'شیرینی ملایم', 'harvest' => 'شهریور تا مهر', 'shelf_life' => '۱۸ تا ۲۴ ماه' ),
        ),
        array(
            'slug' => 'zahedi-dates', 'name_en' => 'Zahedi', 'name_fa' => 'زاهدی',
            'origin_en' => 'Fars · Bushehr · Khuzestan', 'origin_fa' => 'فارس · بوشهر · خوزستان',
            'type_en' => 'Semi-dry', 'type_fa' => 'نیمه‌خشک',
            'summary_en' => 'Golden-yellow fruit with a firm texture and mildly nutty taste.', 'summary_fa' => 'خرمایی طلایی با بافت سفت و طعمی کمی آجیلی.',
            'description_en' => 'Semi-dry and golden yellow, with a firm texture and mildly nutty taste.', 'description_fa' => 'نیمه‌خشک و طلایی‌رنگ، با بافتی سفت و طعمی کمی آجیلی.',
            'fields_en' => array( 'origin' => 'Fars · Bushehr · Khuzestan', 'type' => 'Semi-dry', 'colour' => 'Golden yellow', 'texture' => 'Firm', 'taste' => 'Mildly nutty', 'harvest' => 'September–October', 'shelf_life' => '18–24 months' ),
            'fields_fa' => array( 'origin' => 'فارس · بوشهر · خوزستان', 'type' => 'نیمه‌خشک', 'colour' => 'زرد طلایی', 'texture' => 'سفت', 'taste' => 'کمی آجیلی', 'harvest' => 'شهریور تا مهر', 'shelf_life' => '۱۸ تا ۲۴ ماه' ),
        ),
        array(
            'slug' => 'kabkab-dates', 'name_en' => 'Kabkab', 'name_fa' => 'کبکاب',
            'origin_en' => 'Bushehr · Fars · Khuzestan', 'origin_fa' => 'بوشهر · فارس · خوزستان',
            'type_en' => 'Soft · semi-dry', 'type_fa' => 'نرم · نیمه‌خشک',
            'summary_en' => 'A soft-to-semi-dry variety from southern Iran.', 'summary_fa' => 'رقمی نرم تا نیمه‌خشک از جنوب ایران.',
            'description_en' => 'A soft or semi-dry variety; storage details depend on the agreed format.', 'description_fa' => 'رقمی نرم یا نیمه‌خشک؛ جزئیات نگهداری به قالب توافق‌شده بستگی دارد.',
            'fields_en' => array( 'origin' => 'Bushehr · Fars · Khuzestan', 'type' => 'Soft / semi-dry', 'storage' => 'The catalogue notes six months in a cool, dry place; up to 18 months chilled.' ),
            'fields_fa' => array( 'origin' => 'بوشهر · فارس · خوزستان', 'type' => 'نرم / نیمه‌خشک', 'storage' => 'کاتالوگ نگهداری ۶ماهه در جای خنک و خشک و تا ۱۸ ماه در حالت سرد را ذکر می‌کند.' ),
        ),
        array(
            'slug' => 'rabbi-dates', 'name_en' => 'Rabbi', 'name_fa' => 'ربی',
            'origin_en' => 'Sistan & Baluchestan', 'origin_fa' => 'سیستان و بلوچستان',
            'type_en' => 'Semi-dry', 'type_fa' => 'نیمه‌خشک',
            'summary_en' => 'An elongated semi-dry date with a long, mild sweetness.', 'summary_fa' => 'رقمی نیمه‌خشک و کشیده با شیرینی ملایم و ماندگار.',
            'description_en' => 'Semi-dry fruit with an elongated form and long, mild sweetness.', 'description_fa' => 'خرمایی نیمه‌خشک و کشیده با شیرینی ملایم و ماندگار.',
            'fields_en' => array( 'origin' => 'Sistan & Baluchestan', 'type' => 'Semi-dry', 'taste' => 'Long, mild sweetness', 'shelf_life' => '12–18 months' ),
            'fields_fa' => array( 'origin' => 'سیستان و بلوچستان', 'type' => 'نیمه‌خشک', 'taste' => 'شیرینی ملایم و ماندگار', 'shelf_life' => '۱۲ تا ۱۸ ماه' ),
        ),
        array(
            'slug' => 'sayer-dates', 'name_en' => 'Sayer', 'name_fa' => 'سایر',
            'origin_en' => 'Khuzestan', 'origin_fa' => 'خوزستان',
            'type_en' => 'Semi-dry', 'type_fa' => 'نیمه‌خشک',
            'summary_en' => 'An oval semi-dry date that is easy to pit.', 'summary_fa' => 'رقمی بیضی‌شکل و نیمه‌خشک که هسته‌گیری آن آسان است.',
            'description_en' => 'A semi-dry, oval date described in the catalogue as easy to pit.', 'description_fa' => 'خرمایی نیمه‌خشک و بیضی‌شکل که در کاتالوگ، هسته‌گیری آن آسان توصیف شده است.',
            'fields_en' => array( 'origin' => 'Khuzestan', 'type' => 'Semi-dry', 'texture' => 'Oval, easy to pit', 'shelf_life' => '18–24 months' ),
            'fields_fa' => array( 'origin' => 'خوزستان', 'type' => 'نیمه‌خشک', 'texture' => 'بیضی‌شکل و آسان برای هسته‌گیری', 'shelf_life' => '۱۸ تا ۲۴ ماه' ),
        ),
        array(
            'slug' => 'shahani-dates', 'name_en' => 'Shahani', 'name_fa' => 'شاهانی',
            'origin_en' => 'Jahrom · Fars', 'origin_fa' => 'جهرم · فارس',
            'type_en' => 'Semi-dry', 'type_fa' => 'نیمه‌خشک',
            'summary_en' => 'An elongated, sweet variety with a yellow-to-light-brown colour.', 'summary_fa' => 'رقمی کشیده و شیرین با رنگ زرد تا قهوه‌ای روشن.',
            'description_en' => 'Semi-dry, elongated and sweet, with a yellow-to-light-brown colour.', 'description_fa' => 'نیمه‌خشک، کشیده و شیرین، با رنگ زرد تا قهوه‌ای روشن.',
            'fields_en' => array( 'origin' => 'Jahrom · Fars', 'type' => 'Semi-dry', 'colour' => 'Yellow to light brown', 'texture' => 'Elongated', 'taste' => 'Sweet', 'harvest' => 'September–October', 'shelf_life' => '12 months' ),
            'fields_fa' => array( 'origin' => 'جهرم · فارس', 'type' => 'نیمه‌خشک', 'colour' => 'زرد تا قهوه‌ای روشن', 'texture' => 'کشیده', 'taste' => 'شیرین', 'harvest' => 'شهریور تا مهر', 'shelf_life' => '۱۲ ماه' ),
        ),
    );
}

function farvand_core_seed_catalog_drafts() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'You do not have permission to run this action.', 'farvand' ), 403 );
    }
    check_admin_referer( 'farvand_import_catalog' );

    $created = 0;
    foreach ( farvand_catalog_source() as $item ) {
        if ( get_page_by_path( $item['slug'], OBJECT, 'farvand_date' ) ) {
            continue;
        }
        $post_id = wp_insert_post( array(
            'post_type' => 'farvand_date',
            'post_status' => 'draft',
            'post_name' => sanitize_title( $item['slug'] ),
            'post_title' => sanitize_text_field( $item['name_en'] ),
            'post_excerpt' => sanitize_text_field( $item['summary_en'] ),
            'post_content' => wp_kses_post( '<p>' . esc_html( $item['description_en'] ) . '</p><p>' . esc_html__( 'Contact Farvand for a quotation based on your required grade, pack format, quantity and destination.', 'farvand' ) . '</p>' ),
        ), true );
        if ( is_wp_error( $post_id ) ) {
            continue;
        }
        foreach ( $item['fields_en'] as $key => $value ) {
            update_post_meta( $post_id, '_farvand_' . sanitize_key( $key ), sanitize_text_field( $value ) );
        }
        update_post_meta( $post_id, '_farvand_import_source', 'farvand-catalog-edition-01' );
        $created++;
    }

    $redirect = add_query_arg( array( 'page' => 'farvand-core', 'catalog_imported' => $created ), admin_url( 'options-general.php' ) );
    wp_safe_redirect( $redirect );
    exit;
}
add_action( 'admin_post_farvand_import_catalog', 'farvand_core_seed_catalog_drafts' );

function farvand_core_register_settings() {
    register_setting( 'farvand_core_group', 'farvand_core_settings', array( 'sanitize_callback' => 'farvand_core_sanitize_settings' ) );
    add_settings_section( 'farvand-contact-section', __( 'Quotation routing & public contact', 'farvand' ), static function() {
        echo '<p>' . esc_html__( 'The defaults below come from the Farvand catalogue. Confirm them before launch. Social profile URLs remain blank until official links are supplied.', 'farvand' ) . '</p>';
    }, 'farvand-core' );

    $fields = array(
        'sales_email' => array( __( 'Inquiry notification email', 'farvand' ), 'email' ),
        'public_email' => array( __( 'Public contact email', 'farvand' ), 'email' ),
        'phone' => array( __( 'Phone / WhatsApp number', 'farvand' ), 'text' ),
        'whatsapp' => array( __( 'WhatsApp link (optional)', 'farvand' ), 'url' ),
        'linkedin' => array( __( 'LinkedIn profile URL', 'farvand' ), 'url' ),
        'facebook' => array( __( 'Facebook page URL', 'farvand' ), 'url' ),
        'instagram' => array( __( 'Instagram profile URL', 'farvand' ), 'url' ),
    );
    foreach ( $fields as $key => $field ) {
        add_settings_field( 'farvand-' . $key, $field[0], 'farvand_core_render_setting_field', 'farvand-core', 'farvand-contact-section', array( 'key' => $key, 'type' => $field[1] ) );
    }
}
add_action( 'admin_init', 'farvand_core_register_settings' );

function farvand_core_sanitize_settings( $input ) {
    $input = is_array( $input ) ? $input : array();
    $clean = farvand_core_setting_defaults();
    foreach ( array( 'sales_email', 'public_email' ) as $key ) {
        if ( isset( $input[ $key ] ) && is_string( $input[ $key ] ) ) {
            $email = sanitize_email( wp_unslash( $input[ $key ] ) );
            $clean[ $key ] = is_email( $email ) ? $email : '';
        }
    }
    if ( isset( $input['phone'] ) && is_string( $input['phone'] ) ) {
        $clean['phone'] = sanitize_text_field( wp_unslash( $input['phone'] ) );
    }
    foreach ( array( 'whatsapp', 'linkedin', 'facebook', 'instagram' ) as $key ) {
        if ( isset( $input[ $key ] ) && is_string( $input[ $key ] ) ) {
            $clean[ $key ] = esc_url_raw( wp_unslash( $input[ $key ] ), array( 'http', 'https' ) );
        }
    }
    return $clean;
}

function farvand_core_render_setting_field( $args ) {
    $key = sanitize_key( $args['key'] );
    $type = in_array( $args['type'], array( 'email', 'url', 'text' ), true ) ? $args['type'] : 'text';
    $settings = wp_parse_args( (array) get_option( 'farvand_core_settings', array() ), farvand_core_setting_defaults() );
    printf(
        '<input class="regular-text" type="%1$s" name="farvand_core_settings[%2$s]" value="%3$s" autocomplete="off">',
        esc_attr( $type ),
        esc_attr( $key ),
        esc_attr( $settings[ $key ] ?? '' )
    );
}

function farvand_core_add_settings_page() {
    add_options_page( __( 'Farvand site settings', 'farvand' ), __( 'Farvand', 'farvand' ), 'manage_options', 'farvand-core', 'farvand_core_render_settings_page' );
}
add_action( 'admin_menu', 'farvand_core_add_settings_page' );

function farvand_core_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) { return; }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Farvand site settings', 'farvand' ); ?></h1>
        <?php if ( isset( $_GET['catalog_imported'] ) ) : ?><div class="notice notice-success is-dismissible"><p><?php echo esc_html( sprintf( __( '%d catalogue draft(s) created. Review each one before publishing.', 'farvand' ), absint( $_GET['catalog_imported'] ) ) ); ?></p></div><?php endif; ?>
        <form action="options.php" method="post">
            <?php settings_fields( 'farvand_core_group' ); do_settings_sections( 'farvand-core' ); submit_button(); ?>
        </form>
        <hr>
        <h2><?php esc_html_e( 'Prepare product pages from the official catalogue', 'farvand' ); ?></h2>
        <p><?php esc_html_e( 'This creates missing English product entries as drafts only. It does not overwrite existing content, change the database destructively, or publish the entries.', 'farvand' ); ?></p>
        <p><?php esc_html_e( 'If Polylang is installed, create and link Persian translations after reviewing the English drafts. No prices, checkout, reviews or certifications are added.', 'farvand' ); ?></p>
        <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
            <input type="hidden" name="action" value="farvand_import_catalog">
            <?php wp_nonce_field( 'farvand_import_catalog' ); ?>
            <?php submit_button( __( 'Create seven product drafts', 'farvand' ), 'secondary' ); ?>
        </form>
    </div>
    <?php
}

function farvand_core_admin_notice() {
    if ( ! current_user_can( 'manage_options' ) || ! function_exists( 'get_current_screen' ) ) { return; }
    $screen = get_current_screen();
    if ( $screen && 'dashboard' === $screen->id && ! get_option( 'farvand_catalog_notice_dismissed' ) ) {
        echo '<div class="notice notice-info"><p>' . wp_kses_post( sprintf( __( 'Farvand is set up for a catalogue and quotation workflow. Review contact/social details and product drafts under <a href="%s">Settings → Farvand</a>.', 'farvand' ), esc_url( admin_url( 'options-general.php?page=farvand-core' ) ) ) ) . '</p></div>';
    }
}
add_action( 'admin_notices', 'farvand_core_admin_notice' );

function farvand_core_fallback_seo_description( $post_id = 0 ) {
    if ( $post_id ) {
        $custom = get_post_meta( $post_id, '_farvand_seo_description', true );
        if ( $custom ) { return wp_trim_words( wp_strip_all_tags( $custom ), 36, '' ); }
        $excerpt = get_the_excerpt( $post_id );
        if ( $excerpt ) { return wp_trim_words( wp_strip_all_tags( $excerpt ), 36, '' ); }
        $content = get_post_field( 'post_content', $post_id );
        if ( $content ) { return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $content ) ), 36, '' ); }
    }
    return get_bloginfo( 'description', 'display' );
}

function farvand_core_filter_document_title( $title ) {
    if ( function_exists( 'farvand_core_has_seo_plugin' ) && farvand_core_has_seo_plugin() ) {
        return $title;
    }
    if ( is_singular() ) {
        $post_id = get_queried_object_id();
        $custom_title = get_post_meta( $post_id, '_farvand_seo_title', true );
        if ( $custom_title ) { return sanitize_text_field( $custom_title ); }
    }
    return $title;
}
add_filter( 'pre_get_document_title', 'farvand_core_filter_document_title' );

function farvand_core_has_seo_plugin() {
    return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || class_exists( '\\The_SEO_Framework\\Load' );
}

function farvand_core_print_jsonld( $data ) {
    $flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
    $json = wp_json_encode( $data, $flags );
    if ( $json ) {
        echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
    }
}

function farvand_core_output_seo() {
    if ( farvand_core_has_seo_plugin() ) { return; }

    $post_id = is_singular() ? get_queried_object_id() : 0;
    $description = farvand_core_fallback_seo_description( $post_id );
    $title = wp_get_document_title();
    $canonical = $post_id ? get_permalink( $post_id ) : ( is_search() ? '' : get_pagenum_link( 1 ) );
    $image = $post_id ? get_the_post_thumbnail_url( $post_id, 'large' ) : '';
    $locale = function_exists( 'pll_current_language' ) ? pll_current_language( 'locale' ) : get_locale();

    if ( $description ) {
        echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    }
    // WordPress core emits rel=canonical for singular content; provide it for the homepage and archives.
    if ( ! $post_id && $canonical && ! is_search() ) {
        echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
    }

    $social = array(
        'og:site_name' => get_bloginfo( 'name' ),
        'og:type' => is_singular( 'farvand_insight' ) ? 'article' : 'website',
        'og:title' => $title,
        'og:locale' => str_replace( '-', '_', $locale ),
    );
    if ( $description ) { $social['og:description'] = $description; }
    if ( $canonical ) { $social['og:url'] = $canonical; }
    if ( $image ) { $social['og:image'] = $image; }
    foreach ( $social as $property => $content ) {
        if ( '' !== (string) $content ) {
            echo '<meta property="' . esc_attr( $property ) . '" content="' . esc_attr( $content ) . '">' . "\n";
        }
    }
    echo '<meta name="twitter:card" content="' . esc_attr( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
    if ( $description ) { echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n"; }
    if ( $image ) { echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n"; }

    if ( ! is_front_page() ) { return; }
    $settings = wp_parse_args( (array) get_option( 'farvand_core_settings', array() ), farvand_core_setting_defaults() );
    $same_as = array_values( array_filter( array( $settings['linkedin'], $settings['facebook'], $settings['instagram'] ), 'wp_http_validate_url' ) );
    $organization = array(
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Farvand',
        'url' => home_url( '/' ),
    );
    if ( is_email( $settings['public_email'] ) ) { $organization['email'] = $settings['public_email']; }
    if ( $settings['phone'] ) { $organization['telephone'] = $settings['phone']; }
    if ( $same_as ) { $organization['sameAs'] = $same_as; }
    $website = array(
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'Farvand',
        'url' => home_url( '/' ),
        'inLanguage' => $locale,
    );
    farvand_core_print_jsonld( $organization );
    farvand_core_print_jsonld( $website );
}
add_action( 'wp_head', 'farvand_core_output_seo', 2 );

function farvand_core_output_content_schema() {
    if ( farvand_core_has_seo_plugin() || ! is_singular( array( 'farvand_date', 'farvand_insight' ) ) ) {
        return;
    }
    $post_id = get_queried_object_id();
    $description = farvand_core_fallback_seo_description( $post_id );
    $image = get_the_post_thumbnail_url( $post_id, 'farvand-editorial' );
    if ( 'farvand_date' === get_post_type( $post_id ) ) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => get_the_title( $post_id ),
            'description' => $description,
            'url' => get_permalink( $post_id ),
            'category' => __( 'Dates', 'farvand' ),
        );
        if ( $image ) { $schema['image'] = array( $image ); }
    } else {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => get_the_title( $post_id ),
            'description' => $description,
            'datePublished' => get_the_date( DATE_W3C, $post_id ),
            'dateModified' => get_the_modified_date( DATE_W3C, $post_id ),
            'mainEntityOfPage' => get_permalink( $post_id ),
            'author' => array( '@type' => 'Organization', 'name' => 'Farvand' ),
            'publisher' => array( '@type' => 'Organization', 'name' => 'Farvand' ),
        );
        if ( $image ) { $schema['image'] = array( $image ); }
    }
    farvand_core_print_jsonld( $schema );
}
add_action( 'wp_head', 'farvand_core_output_content_schema', 3 );

function farvand_core_redirect_rfq( $status ) {
    $referer = wp_get_referer();
    $quote_page = get_page_by_path( 'request-a-quote' );
    $target = $referer ? $referer : ( $quote_page ? get_permalink( $quote_page ) : home_url( '/' ) );
    wp_safe_redirect( add_query_arg( 'rfq', sanitize_key( $status ), $target ) );
    exit;
}

function farvand_core_handle_rfq() {
    if ( 'POST' !== strtoupper( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
        farvand_core_redirect_rfq( 'error' );
    }
    $content_length = isset( $_SERVER['CONTENT_LENGTH'] ) ? absint( $_SERVER['CONTENT_LENGTH'] ) : 0;
    if ( $content_length > 20000 ) {
        farvand_core_redirect_rfq( 'error' );
    }
    $nonce = isset( $_POST['farvand_rfq_nonce'] ) && is_string( $_POST['farvand_rfq_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['farvand_rfq_nonce'] ) ) : '';
    if ( ! wp_verify_nonce( $nonce, 'farvand_submit_rfq' ) ) {
        farvand_core_redirect_rfq( 'error' );
    }
    if ( ! empty( $_POST['company_website'] ) ) {
        // Quietly accept the honeypot submission without emailing or storing it.
        farvand_core_redirect_rfq( 'sent' );
    }

    $remote_ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
    $rate_key = 'farvand_rfq_' . hash_hmac( 'sha256', $remote_ip, wp_salt( 'auth' ) );
    if ( get_transient( $rate_key ) ) {
        farvand_core_redirect_rfq( 'error' );
    }
    set_transient( $rate_key, '1', 45 );

    $field = static function( $key, $max, $textarea = false ) {
        if ( ! isset( $_POST[ $key ] ) || ! is_string( $_POST[ $key ] ) ) { return ''; }
        $raw = wp_unslash( $_POST[ $key ] );
        $value = $textarea ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
        if ( strlen( $value ) > $max ) { return ''; }
        return $value;
    };

    $name = $field( 'name', 360 );
    $company = $field( 'company', 480 );
    $email = sanitize_email( $field( 'email', 500 ) );
    $phone = $field( 'phone', 120 );
    $country = $field( 'country', 300 );
    $destination = $field( 'destination', 360 );
    $message = $field( 'message', 6000, true );
    if ( '' === $name || '' === $company || '' === $country || ! is_email( $email ) ) {
        farvand_core_redirect_rfq( 'error' );
    }

    $raw_items = isset( $_POST['quote_items'] ) && is_string( $_POST['quote_items'] ) ? wp_unslash( $_POST['quote_items'] ) : '[]';
    if ( strlen( $raw_items ) > 8000 ) { farvand_core_redirect_rfq( 'error' ); }
    $submitted_items = json_decode( $raw_items, true );
    if ( ! is_array( $submitted_items ) || count( $submitted_items ) > 12 ) { farvand_core_redirect_rfq( 'error' ); }

    $catalogue = array();
    foreach ( farvand_catalog_source() as $item ) { $catalogue[ $item['slug'] ] = $item; }
    $lines = array();
    foreach ( $submitted_items as $item ) {
        if ( ! is_array( $item ) ) { farvand_core_redirect_rfq( 'error' ); }
        $slug = isset( $item['slug'] ) && is_scalar( $item['slug'] ) ? sanitize_title( (string) $item['slug'] ) : '';
        $quantity_value = isset( $item['quantity'] ) && is_scalar( $item['quantity'] ) ? (string) $item['quantity'] : '';
        $quantity = is_numeric( $quantity_value ) ? (float) $quantity_value : 0;
        $unit = isset( $item['unit'] ) && is_scalar( $item['unit'] ) ? sanitize_key( (string) $item['unit'] ) : '';
        if ( ! isset( $catalogue[ $slug ] ) || ! is_finite( $quantity ) || $quantity <= 0 || $quantity > 1000000 || ! in_array( $unit, array( 'kg', 'cartons', 'metric_tons' ), true ) ) {
            farvand_core_redirect_rfq( 'error' );
        }
        $item_name = 'fa' === ( function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : 'en' ) ? $catalogue[ $slug ]['name_fa'] : $catalogue[ $slug ]['name_en'];
        $lines[] = sprintf( '%s — %s %s', $item_name, rtrim( rtrim( number_format( $quantity, 3, '.', '' ), '0' ), '.' ), $unit );
    }

    $settings = wp_parse_args( (array) get_option( 'farvand_core_settings', array() ), farvand_core_setting_defaults() );
    $recipient = is_email( $settings['sales_email'] ) ? $settings['sales_email'] : get_option( 'admin_email' );
    if ( ! is_email( $recipient ) ) { farvand_core_redirect_rfq( 'error' ); }
    $subject = sprintf( 'Farvand quotation inquiry — %s', $company );
    $body = array(
        'A new business quotation inquiry was submitted on the Farvand website.',
        '',
        'Name: ' . $name,
        'Company: ' . $company,
        'Email: ' . $email,
        'Phone / WhatsApp: ' . ( $phone ?: 'Not provided' ),
        'Country: ' . $country,
        'Destination / port: ' . ( $destination ?: 'Not provided' ),
        'Requested varieties:',
        $lines ? implode( "\n", $lines ) : 'General inquiry; no variety selected.',
        '',
        'Message:',
        $message ?: 'No message provided.',
    );
    $headers = array( 'Reply-To: ' . sanitize_text_field( $name ) . ' <' . $email . '>' );
    $sent = wp_mail( $recipient, $subject, implode( "\n", $body ), $headers );
    farvand_core_redirect_rfq( $sent ? 'sent' : 'error' );
}
add_action( 'admin_post_nopriv_farvand_submit_rfq', 'farvand_core_handle_rfq' );
add_action( 'admin_post_farvand_submit_rfq', 'farvand_core_handle_rfq' );

function farvand_core_add_plugin_action_links( $links ) {
    $links[] = '<a href="' . esc_url( admin_url( 'options-general.php?page=farvand-core' ) ) . '">' . esc_html__( 'Settings', 'farvand' ) . '</a>';
    return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'farvand_core_add_plugin_action_links' );

function farvand_core_activate() {
    farvand_core_register_content_types();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'farvand_core_activate' );

function farvand_core_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'farvand_core_deactivate' );
