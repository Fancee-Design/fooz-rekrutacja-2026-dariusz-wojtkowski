<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Fooz_Ajax {
    public static function init() {
        add_action( 'wp_ajax_fooz_get_books', array( __CLASS__, 'get_books' ) );
        add_action( 'wp_ajax_nopriv_fooz_get_books', array( __CLASS__, 'get_books' ) );
    }

    public static function get_books() {
        // Verify nonce
        if ( ! isset( $_GET['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( $_GET['nonce'] ), 'fooz_ajax_nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Security check failed' ) );
        }

        // Sanitize current_id
        $current_id = isset( $_GET['current_id'] ) ? absint( $_GET['current_id'] ) : 0;

        $query_args = array(
            'post_type'      => 'books',
            'posts_per_page' => 20,
            'post__not_in'   => $current_id ? array( $current_id ) : array(),
            'post_status'    => 'publish',
        );

        $query = new WP_Query( $query_args );
        $items = array();

        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                $genres = get_the_terms( get_the_ID(), 'book-genre' ) ?: array();
                $genres_names = wp_list_pluck( $genres, 'name' );

                $items[] = array(
                    'id'      => get_the_ID(),
                    'title'   => get_the_title(),
                    'date'    => get_the_date(),
                    'genres'  => $genres_names,
                    'excerpt' => wp_trim_words( get_the_excerpt(), 25 ),
                    'link'    => get_permalink(),
                );
            }
            wp_reset_postdata();
        }

        wp_send_json_success( array( 'items' => $items ) );
    }
}