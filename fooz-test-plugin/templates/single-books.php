<?php
get_header();
?>

<main id="primary" class="site-main fooz-single-book">
    <article <?php post_class(); ?>>

        <header class="entry-header">
            <h1 class="entry-title"><?php the_title(); ?></h1>

            <div class="fooz-book-meta">
                <span class="fooz-book-date">
                    <?php echo esc_html( get_the_date() ); ?>
                </span>

                <span class="fooz-book-genres">
                    <?php
                    $genres_list = get_the_term_list( get_the_ID(), 'book-genre', '', ', ' );
                    if ( $genres_list ) {
                        echo wp_kses_post( $genres_list );
                    }
                    ?>
                </span>
            </div>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="fooz-book-thumbnail">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>
        </header>

        <div class="entry-content">
            <?php the_content(); ?>
        </div>

        <section class="fooz-related-books-section">
            <h2><?php esc_html_e( 'Other books', 'fooz-test-plugin' ); ?></h2>

            <div
                id="fooz-related-books"
                data-current-id="<?php echo esc_attr( get_the_ID() ); ?>"
            >
                <p><?php esc_html_e( 'Loading other books...', 'fooz-test-plugin' ); ?></p>
            </div>
        </section>

    </article>
</main>

<?php
get_footer();
?>