<?php
/** Farvand knowledge hub archive. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="main-content">
    <section class="page-hero">
        <div class="container">
            <p class="site-kicker"><?php echo esc_html( farvand_text( 'journal_eyebrow' ) ); ?></p>
            <h1 class="section-title"><?php echo esc_html( farvand_text( 'insights_heading' ) ); ?></h1>
            <p class="section-intro"><?php echo esc_html( farvand_text( 'journal_copy' ) ); ?></p>
        </div>
    </section>
    <section class="section section--paper">
        <div class="container">
            <?php if ( have_posts() ) : ?>
                <div class="article-grid">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <article class="article-card">
                            <a class="article-card__image" href="<?php the_permalink(); ?>">
                                <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'farvand-editorial', array( 'loading' => 'lazy' ) ); } ?>
                            </a>
                            <div class="article-card__body">
                                <p class="article-card__meta"><?php echo esc_html( get_the_date() ); ?></p>
                                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <p><?php echo esc_html( get_the_excerpt() ); ?></p>
                                <a class="text-link" href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( farvand_text( 'read_article' ) ); ?> <span aria-hidden="true">→</span></a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <nav class="pagination" aria-label="<?php esc_attr_e( 'Pagination', 'farvand' ); ?>"><?php echo wp_kses_post( paginate_links( array( 'prev_text' => '←', 'next_text' => '→' ) ) ); ?></nav>
            <?php else : ?>
                <div class="container--narrow"><p class="section-intro"><?php echo esc_html( farvand_text( 'journal_copy' ) ); ?></p><p><?php echo esc_html( 'fa' === farvand_language() ? 'مقاله‌ها به‌تدریج بر اساس نیاز خریداران و اطلاعات تأییدشدهٔ تیم Farvand منتشر خواهند شد.' : 'Articles will be added as the team develops verified, buyer-focused export information.' ); ?></p></div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
