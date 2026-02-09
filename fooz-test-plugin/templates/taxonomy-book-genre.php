<?php get_header(); ?>

<?php $term = get_queried_object(); ?>

<main id="primary" class="site-main fooz-genre-archive">
    <header class="archive-header">
        <h1 class="archive-title">
            <?php echo esc_html( $term->name ); ?>
        </h1>

        <?php if ( ! empty( $term->description ) ) : ?>
            <div class="archive-description">
                <?php echo wp_kses_post( wpautop( $term->description ) ); ?>
            </div>
        <?php endif; ?>
    </header>

    <?php if ( have_posts() ) : ?>
        <div class="fooz-genre-books-list">
            <?php
            while ( have_posts() ) :
                the_post();
                ?>
                <article <?php post_class( 'fooz-genre-book' ); ?>>
                    <h2 class="fooz-genre-book__title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>

                    <div class="fooz-genre-book__meta">
                        <span class="fooz-genre-book__date">
                            <?php echo esc_html( get_the_date() ); ?>
                        </span>
                    </div>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="fooz-genre-book__thumb">
                            <?php the_post_thumbnail( 'medium' ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="fooz-genre-book__excerpt">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
                <?php
            endwhile;
            ?>
        </div>

        <?php the_posts_pagination( array(
            'mid_size'           => 2,
            'prev_text'          => __( 'Previous', 'fooz-test-plugin' ),
            'next_text'          => __( 'Next', 'fooz-test-plugin' ),
        ) ); ?>

    <?php else : ?>
        <p><?php esc_html_e( 'No books found in this genre.', 'fooz-test-plugin' ); ?></p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
