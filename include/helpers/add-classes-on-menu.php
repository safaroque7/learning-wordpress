<?php

/**
 * 
 * for add_classes_on_policy_menu_ul_li
 * 
 */

function add_classes_on_policy_menu_ul_li($classes, $item, $args, $depth)
{
    if ($args->theme_location === 'policy-menu') {
        $classes[] = 'pl-md-2 pl-0 mb-md-0 mb-2';
    }
    return $classes;
};
add_filter('nav_menu_css_class', 'add_classes_on_policy_menu_ul_li', 10, 4);

/**
 * 
 * for add_classes_on_policy_menu_ul_li_a
 * 
 */

function add_classes_on_policy_menu_ul_li_a($atts, $item, $args)
{
    if ($args->theme_location === 'policy-menu') {
        $atts['class'] = 'text-decoration-none text-white px-3 py-2 border rounded d-block footer-text-color border-color-npa';
    }
    return $atts;
};
add_filter('nav_menu_link_attributes', 'add_classes_on_policy_menu_ul_li_a', 10, 3);