<?php
// Theme Setup
function seotools_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('custom-logo');
    
    // Register Menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'seo-tools-pro'),
        'footer' => __('Footer Menu', 'seo-tools-pro'),
    ));
    
    // Image Size
    add_image_size('tool-thumb', 400, 250, true);
}
add_action('after_setup_theme', 'seotools_theme_setup');

// Enqueue Styles
function seotools_enqueue_scripts() {
    wp_enqueue_style('seotools-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'seotools_enqueue_scripts');

// Register Custom Post Type for Tools
function seotools_register_tools_post_type() {
    $labels = array(
        'name' => 'Tools',
        'singular_name' => 'Tool',
        'menu_name' => 'Tools',
        'add_new' => 'Add New Tool',
        'add_new_item' => 'Add New Tool',
        'edit_item' => 'Edit Tool',
        'new_item' => 'New Tool',
        'view_item' => 'View Tool',
        'search_items' => 'Search Tools',
        'not_found' => 'No tools found',
    );
    
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'tools'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-admin-tools',
        'show_in_rest' => true,
    );
    
    register_post_type('tool', $args);
}
add_action('init', 'seotools_register_tools_post_type');

// Register Tool Categories
function seotools_register_taxonomies() {
    $labels = array(
        'name' => 'Tool Categories',
        'singular_name' => 'Tool Category',
        'search_items' => 'Search Categories',
        'all_items' => 'All Categories',
        'parent_item' => 'Parent Category',
        'edit_item' => 'Edit Category',
        'update_item' => 'Update Category',
        'add_new_item' => 'Add New Category',
    );
    
    $args = array(
        'labels' => $labels,
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'tool-category'),
    );
    
    register_taxonomy('tool_category', array('tool'), $args);
    
    // Add default categories
    $default_categories = array(
        'Finance Tools',
        'Health Tools', 
        'SEO Tools',
        'Text Tools',
        'Conversion Tools',
        'AI Tools'
    );
    
    foreach ($default_categories as $category) {
        if (!term_exists($category, 'tool_category')) {
            wp_insert_term($category, 'tool_category');
        }
    }
}
add_action('init', 'seotools_register_taxonomies');

// Add SEO Meta
function seotools_add_seo_meta() {
    if (is_single()) {
        echo '<meta name="description" content="' . wp_trim_words(get_the_excerpt(), 20) . '">';
    }
}
add_action('wp_head', 'seotools_add_seo_meta');
?>