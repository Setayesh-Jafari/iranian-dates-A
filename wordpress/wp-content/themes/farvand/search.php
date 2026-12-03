<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$search_title = 'fa' === farvand_language()
    ? sprintf( 'نتایج جستجو برای «%s»', get_search_query() )
    : sprintf( 'Search results for “%s”', get_search_query() );
?>
<main id="main-content">
    <section class="page-hero">
        <div class="container">
            <p class="site-kicker"><?php echo esc_html( farvand_text( 'nav_products' ) ); ?></p>
            <h1 class="section-title"><?php echo esc_html( $search_title ); ?></h1>
        </div>
    </section>
    <section class="section section--paper">
        <div class="container">
            <?php if ( have_posts() ) : ?>
                <div class="article-grid">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php $type_object = get_post_type_object( get_post_type() ); ?>
                        <article class="article-card">
                            <div class="article-card__body">
                                <p class="article-card__meta"><?php echo esc_html( $type_object ? $type_object->labels->singular_name : '' ); ?></p>
                                <h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h2>
                                <p><?php echo esc_html( get_the_excerpt() ); ?></p>
                                <a class="text-link" href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( farvand_text( 'read_article' ) ); ?> <span aria-hidden="true">→</span></a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <nav class="pagination" aria-label="<?php esc_attr_e( 'Pagination', 'farvand' ); ?>"><?php echo wp_kses_post( paginate_links() ); ?></nav>
            <?php else : ?>
                <p class="section-intro"><?php echo esc_html( farvand_text( 'no_products' ) ); ?></p>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
