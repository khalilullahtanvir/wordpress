<?php
/**
 * Colo Shop Theme Functions
 */
function coloshop_enqueue_scripts() {
    // Enqueue styles
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/styles/bootstrap4/bootstrap.min.css', array(), '4.0.0');
    wp_enqueue_style('font-awesome', get_template_directory_uri() . '/plugins/font-awesome-4.7.0/css/font-awesome.min.css', array(), '4.7.0');
    wp_enqueue_style('owl-carousel', get_template_directory_uri() . '/plugins/OwlCarousel2-2.2.1/owl.carousel.css', array(), '2.2.1');
    wp_enqueue_style('owl-theme', get_template_directory_uri() . '/plugins/OwlCarousel2-2.2.1/owl.theme.default.css', array(), '2.2.1');
    wp_enqueue_style('owl-animate', get_template_directory_uri() . '/plugins/OwlCarousel2-2.2.1/animate.css', array(), '2.2.1');
    wp_enqueue_style('main-styles', get_template_directory_uri() . '/styles/main_styles.css', array(), '1.0');
    wp_enqueue_style('responsive', get_template_directory_uri() . '/styles/responsive.css', array(), '1.0');
    wp_enqueue_style( 'main_style', get_template_directory_uri() . '/style.css','all' );
    // Enqueue scripts
    wp_enqueue_script('jquery', get_template_directory_uri() . '/js/jquery-3.2.1.min.js', array(), '3.2.1', true);
    wp_enqueue_script('popper', get_template_directory_uri() . '/styles/bootstrap4/popper.js', array('jquery'), '1.0', true);
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/styles/bootstrap4/bootstrap.min.js', array('jquery', 'popper'), '4.0.0', true);
    wp_enqueue_script('isotope', get_template_directory_uri() . '/plugins/Isotope/isotope.pkgd.min.js', array('jquery'), '3.0.6', true);
    wp_enqueue_script('owl-carousel', get_template_directory_uri() . '/plugins/OwlCarousel2-2.2.1/owl.carousel.js', array('jquery'), '2.2.1', true);
    wp_enqueue_script('easing', get_template_directory_uri() . '/plugins/easing/easing.js', array('jquery'), '1.0', true);
    wp_enqueue_script('custom-js', get_template_directory_uri() . '/js/custom.js', array('jquery', 'isotope', 'owl-carousel'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'coloshop_enqueue_scripts');

// Add WooCommerce support
function coloshop_woocommerce_support() {
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'coloshop_woocommerce_support');
add_action( 'after_setup_theme', 'yourtheme_add_woocommerce_support' );
function yourtheme_add_woocommerce_support() {
    add_theme_support( 'woocommerce' );
}
function register_custom_widget_area() {
    register_sidebar(
                array(
                'id' => 'new-widget-area',
                'name' => esc_html__( 'Footer Social Area', 'theme-domain' ),
                'description' => esc_html__( 'Footer Social Area', 'theme-domain' ),
                'before_widget' => '<div id="%1$s" class="widget %2$s">',
                'after_widget' => '</div>',
                'before_title' => '<div class="widget-title-holder"><h3 class="widget-title">',
                'after_title' => '</h3></div>'
                ));
}
add_action( 'widgets_init', 'register_custom_widget_area' );

function register_service_widget_area() {
    register_sidebar(
                array(
                'id' => 'service-widget-area',
                'name' => esc_html__( 'Services', 'theme-domain' ),
                'description' => esc_html__( 'Services Area', 'theme-domain' ),
                'before_widget' => '<div id="%1$s" class="widget %2$s">',
                'after_widget' => '</div>',
                'before_title' => '<div class="widget-title-holder"><h3 class="widget-title">',
                'after_title' => '</h3></div>'
                ));
}

// Register navigation menus
function coloshop_register_menus() {
    register_nav_menus(array(
        'main-menu' => __('Main Menu', 'coloshop')
    ));
}
add_action('init', 'coloshop_register_menus');
?>