<?php
function newsportal_css_js()
{
    // css
    wp_enqueue_style('font-awesome', get_template_directory_uri() . '/assets/css/font-awesome.min.css', array(), '4.4.0', 'all');
    wp_enqueue_style('animate', get_template_directory_uri() . '/assets/css/animate.css', array(), null, 'screen');
    wp_enqueue_style('bootstrapmin', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), null, 'screen');
    wp_enqueue_style('jquery-bxslider', get_template_directory_uri() . '/assets/css/jquery.bxslider.css', array(), null, 'all');
    wp_enqueue_style(
        'theme-new-york-css',
        get_stylesheet_directory_uri() . '/assets/css/style.css',
        array(),
        null,
        'all'
    );
    wp_enqueue_style('responsive', get_template_directory_uri() . '/assets/css/responsive.css', array(), null, 'all');

    // javascript
    wp_enqueue_script('jquery-slim', get_template_directory_uri() . '/assets/js/jquery-slim.min.js', array('jquery'), '2017', true);
    wp_enqueue_script('popper', get_template_directory_uri() . '/assets/js/popper.min.js', array('jquery'), '2017', true);
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), '4.0.0', true);
    wp_enqueue_script('wow-js', get_template_directory_uri() . '/assets/js/wow.min.js', array('jquery'), '1.3.0', 'true');
    wp_enqueue_script('jQueryv1-10-2', get_template_directory_uri() . '/assets/js/jQueryv1.10.2.min.js', array('jquery'), 'v1.10.2', true);
    wp_enqueue_script('jquery-bxslider', get_template_directory_uri() . '/assets/js/jquery.bxslider.min.js', array('jquery'), '4.1.2', true);
    wp_enqueue_script('my-js', get_template_directory_uri() . '/assets/js/my.js', array('jquery'), '1.0', true);
}

add_action('wp_enqueue_scripts', 'newsportal_css_js');
