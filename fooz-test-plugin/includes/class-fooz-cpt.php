<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Fooz_CPT {
    public static function init() {
        add_action( 'init', array( __CLASS__, 'register_books_cpt' ) );
        add_action( 'init', array( __CLASS__, 'register_genre_taxonomy' ) );
        add_action( 'pre_get_posts', array( __CLASS__, 'limit_genre_posts' ) );
        add_filter( 'single_template', array( __CLASS__, 'load_single_books_template' ) );
        add_filter( 'taxonomy_template', array( __CLASS__, 'load_taxonomy_book_genre_template' ) );
    }

    public static function register_books_cpt() {
        $labels = array(
            'name'                  => __( 'Books', 'fooz-test-plugin' ),
            'singular_name'         => __( 'Book', 'fooz-test-plugin' ),
            'menu_name'             => __( 'Books', 'fooz-test-plugin' ),
            'name_admin_bar'        => __( 'Book', 'fooz-test-plugin' ),
            'add_new'               => __( 'Add New', 'fooz-test-plugin' ),
            'add_new_item'          => __( 'Add New Book', 'fooz-test-plugin' ),
            'edit_item'             => __( 'Edit Book', 'fooz-test-plugin' ),
            'new_item'              => __( 'New Book', 'fooz-test-plugin' ),
            'view_item'             => __( 'View Book', 'fooz-test-plugin' ),
            'search_items'          => __( 'Search Books', 'fooz-test-plugin' ),
            'not_found'             => __( 'No books found.', 'fooz-test-plugin' ),
            'not_found_in_trash'    => __( 'No books found in Trash.', 'fooz-test-plugin' ),
        );

        register_post_type( 'books', array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'library' ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 5,
            'menu_icon'          => 'dashicons-book',
            'show_in_rest'       => true,
            'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        ) );
    }

    public static function register_genre_taxonomy() {
        $labels = array(
            'name'              => __( 'Genres', 'fooz-test-plugin' ),
            'singular_name'     => __( 'Genre', 'fooz-test-plugin' ),
            'search_items'      => __( 'Search Genres', 'fooz-test-plugin' ),
            'all_items'         => __( 'All Genres', 'fooz-test-plugin' ),
            'parent_item'       => __( 'Parent Genre', 'fooz-test-plugin' ),
            'parent_item_colon' => __( 'Parent Genre:', 'fooz-test-plugin' ),
            'edit_item'         => __( 'Edit Genre', 'fooz-test-plugin' ),
            'update_item'       => __( 'Update Genre', 'fooz-test-plugin' ),
            'add_new_item'      => __( 'Add New Genre', 'fooz-test-plugin' ),
            'new_item_name'     => __( 'New Genre Name', 'fooz-test-plugin' ),
            'menu_name'         => __( 'Genres', 'fooz-test-plugin' ),
        );

        register_taxonomy( 'book-genre', array( 'books' ), array(
            'labels'            => $labels,
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => array( 'slug' => 'book-genre' ),
        ) );
    }

    public static function limit_genre_posts( $query ) {
        if ( ! $query->is_main_query() || is_admin() ) {
            return;
        }

        if ( $query->is_tax( 'book-genre' ) ) {
            $query->set( 'posts_per_page', 5 );
        }
    }

    public static function load_single_books_template( $template ) {
        if ( is_singular( 'books' ) ) {
            $custom_template = FOOZ_PLUGIN_DIR . 'templates/single-books.php';
            return file_exists( $custom_template ) ? $custom_template : $template;
        }
        return $template;
    }

    public static function load_taxonomy_book_genre_template( $template ) {
        if ( is_tax( 'book-genre' ) ) {
            $custom_template = FOOZ_PLUGIN_DIR . 'templates/taxonomy-book-genre.php';
            return file_exists( $custom_template ) ? $custom_template : $template;
        }
        return $template;
    }
}