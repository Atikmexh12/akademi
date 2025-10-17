<?php
// Theme setup
function akademi_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    
    // Register navigation menu
    register_nav_menus(array(
        'primary' => 'Primary Menu'
    ));
}
add_action('after_setup_theme', 'akademi_setup');

// Enqueue styles and scripts
function akademi_scripts() {
    // Main CSS
    wp_enqueue_style('main-css', get_template_directory_uri() . '/assets/css/main.css');
    
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
    
    // Main JS
    wp_enqueue_script('main-js', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'akademi_scripts'); 

function mytheme_register_sidebars() {
    register_sidebar( array(
        'name'          => __( 'Sidebar Blog', 'mytheme' ),
        'id'            => 'sidebar-blog',
        'description'   => __( 'Sidebar për faqen e blogut', 'mytheme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'mytheme_register_sidebars' );
