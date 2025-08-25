
<?php

// >>>>>>>>>>>>>>>>>>>>> Added Excerpt to Default WP Post
function add_excerpt_to_default_post()
{
    add_post_type_support('post', 'excerpt');
}
add_action('init', 'add_excerpt_to_default_post');


// >>>>>>>>>>>>>>>>>>>>> Embed the SVG type media in the backend
function cc_mime_types($mimes)
{
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');


// >>>>>>>>>>>>>>>>>>>>> Register Menus
function notandas_register_menus()
{
    register_nav_menu('primary', 'Primary Menu');
}
add_action('after_setup_theme', 'notandas_register_menus');


// >>>>>>>>>>>>>>>>>>>>> Disable Default Custom Styling of CF7
add_filter('wpcf7_load_css', '__return_false');

// >>>>>>>>>>>>>>>>>>>>> Disable Default Custom Styling of CF7
add_filter('wpcf7_form_elements', function ($content) {
    // remove extra <span> wrappers
    $content = preg_replace('/<span class="wpcf7-form-control-wrap[^"]*">(.*?)<\/span>/', '$1', $content);
    return $content;
});


// >>>>>>>>>>>>>>>>>>>>> Enable support for featured images
add_theme_support('post-thumbnails');





// >>>>>>>>>>>>>>>>> Register Case Studies Custom Post Type
function register_case_studies_custom_post_type()
{
    $labels = [
        'name'                  => 'Case Studies',
        'singular_name'         => 'Case Study',
        'menu_name'             => 'Case Studies',
        'name_admin_bar'        => 'Case Study',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Case Study',
        'new_item'              => 'New Case Study',
        'edit_item'             => 'Edit Case Study',
        'view_item'             => 'View Case Study',
        'all_items'             => 'All Case Studies',
        'search_items'          => 'Search Case Studies',
        'not_found'             => 'No Case Studies found!',
        'not_found_in_trash'    => 'No Case Studies found in Trash.',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => 'all-case-studies', // ✅ Archive uses a non-conflicting slug
        'rewrite'            => ['slug' => 'case-studies'], // ✅ Single post URL is /case-studies/post-name
        'show_in_rest'       => true,
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-book',
        // 'taxonomies'      => ['category'], // Uncomment if needed
    ];

    register_post_type('case_studies', $args);
}
add_action('init', 'register_case_studies_custom_post_type');





// >>>>>>>>>>>>>>>>> Register What We Do Custom Post Type
function register_what_we_do_custom_post_type()
{
    $labels = [
        'name'                  => 'What We Do',
        'singular_name'         => 'What We Do',
        'menu_name'             => 'What We Do',
        'name_admin_bar'        => 'What We Do',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Post',
        'new_item'              => 'New Post',
        'edit_item'             => 'Edit Post',
        'view_item'             => 'View Post',
        'all_items'             => 'All Posts',
        'search_items'          => 'Search Posts',
        'not_found'             => 'No Post found!',
        'not_found_in_trash'    => 'No Post found in Trash.',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => 'all-what-we-do', // ✅ Archive uses a non-conflicting slug
        'rewrite'            => ['slug' => 'what-we-do'], // ✅ Single post URL is /case-studies/post-name
        'show_in_rest'       => true,
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-admin-multisite',
        // 'taxonomies'      => ['category'], // Uncomment if needed
    ];

    register_post_type('what_we_do', $args);
}
add_action('init', 'register_what_we_do_custom_post_type');





// >>>>>>>>>>>>>>>>> Register Who We Serve Custom Post Type
function register_who_we_serve_custom_post_type()
{
    $labels = [
        'name'                  => 'Who We Serve',
        'singular_name'         => 'Who We Serve',
        'menu_name'             => 'Who We Serve',
        'name_admin_bar'        => 'Who We Serve',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Post',
        'new_item'              => 'New Post',
        'edit_item'             => 'Edit Post',
        'view_item'             => 'View Post',
        'all_items'             => 'All Posts',
        'search_items'          => 'Search Posts',
        'not_found'             => 'No Post found!',
        'not_found_in_trash'    => 'No Post found in Trash.',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => 'all-who-we-serve', // ✅ Archive uses a non-conflicting slug
        'rewrite'            => ['slug' => 'who-we-serve'], // ✅ Single post URL is /case-studies/post-name
        'show_in_rest'       => true,
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-portfolio',
        // 'taxonomies'      => ['category'], // Uncomment if needed
    ];

    register_post_type('who_we_serve', $args);
}
add_action('init', 'register_who_we_serve_custom_post_type');




// >>>>>>>>>>>>>>>>> Register Products and Platforms Custom Post Type
function register_products_and_platforms_custom_post_type() {
    $labels = [
        'name'               => 'Products & Platforms',
        'singular_name'      => 'Product / Platform',
        'menu_name'          => 'Products & Platforms',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Product/Platform',
        'edit_item'          => 'Edit Product/Platform',
        'new_item'           => 'New Product/Platform',
        'view_item'          => 'View Product/Platform',
        'all_items'          => 'All Products & Platforms',
        'search_items'       => 'Search',
        'not_found'          => 'No items found',
        'not_found_in_trash' => 'No items found in Trash',
    ];

    $args = [
        'labels'        => $labels,
        'public'        => true,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'show_in_rest'  => true,
        'has_archive'   => 'all-products-and-platforms', // unique
        'rewrite'       => ['slug' => 'products-and-platforms'], // avoid "products" root
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_icon'     => 'dashicons-store',
        'menu_position' => 5,
        'capability_type' => 'post',
    ];

    // Use a unique post type key
    register_post_type('products_platforms', $args);
}
add_action('init', 'register_products_and_platforms_custom_post_type');










// >>>>>>>>>>>>>>>>>>> Showing All Post Types

// add_action('init', function () {
//     $post_types = get_post_types([], 'objects');
//     echo '<pre>';
//     print_r(array_keys($post_types));
//     echo '</pre>';
//     exit;
// });



?>


