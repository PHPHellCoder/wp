<?php
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'refinans-style',
        get_template_directory_uri() . '/assets/css/style.min.css'
    );

    wp_enqueue_script(
        'refinans-vendors',
        get_template_directory_uri() . '/assets/js/vendors.min.js',
        [],
        null,
        true
    );

    wp_enqueue_script(
        'refinans-app',
        get_template_directory_uri() . '/assets/js/app.min.js',
        ['refinans-vendors'],
        null,
        true
    );
});
add_action('init', function () {

    register_post_type('partners', [
        'labels' => [
            'name' => 'Партнёры',
            'singular_name' => 'Партнёр',
            'add_new' => 'Добавить партнёра',
            'add_new_item' => 'Добавить нового партнёра',
            'edit_item' => 'Редактировать партнёра',
        ],
        'public' => true,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-groups',
        'supports' => ['title', 'thumbnail', 'page-attributes'],
        'has_archive' => false,
        'show_in_rest' => true,
    ]);

});

add_theme_support('post-thumbnails');
//add_filter('show_admin_bar', '__return_false');
add_filter('use_block_editor_for_post_type', function ($use, $post_type) {
    if ($post_type === 'page') {
        return false;
    }
    return $use;
}, 10, 2);