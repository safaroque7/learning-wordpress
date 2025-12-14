<?php

add_action('customize_register', 'rjs_customize_register');

function rjs_customize_register($wp_customize)
{
  //Get an array with the category list
  $rjs_categories_full_list = get_categories(array('orderby' => 'name',));

  //Create an empty array
  $rjs_choices_list = [];

  //Loop through the array and add the correct values every time
  foreach ($rjs_categories_full_list as $rjs_single_cat) {
    $rjs_choices_list[$rjs_single_cat->term_id] = esc_html__($rjs_single_cat->name, 'npa');
  }

  $wp_customize->add_section('npa_acd', array(
    'title' => __('All Category names, Background and Color', 'npa'),
    'priority'  => 10,
  ));

  require get_template_directory() . '/include/customizer/npa_all_categories_bg_color/npa-cat-serial_no.php';



// for loop has been started here for generating code for wp customizer category
for( $npaCat = 1; $npaCat < 27; $npaCat++ ){

  /**
   * 
   * ======================================================================
   * 3 no category
   * ======================================================================
   * 
   * */


  //Get an array with the category list
  $rjs_categories_full_list = get_categories(array(
    'orderby'     => 'name',
    'hide_empty'  =>  false //পোস্ট না থাকলে ক্যাটাগরি দেখাবে ================
  ));

  //Create an empty array
  $rjs_choices_list = [];

  //Loop through the array and add the correct values every time
  foreach ($rjs_categories_full_list as $rjs_single_cat) {
    $rjs_choices_list[$rjs_single_cat->term_id] = esc_html__($rjs_single_cat->name, 'npa');
  }

  //Register the setting
  $wp_customize->add_setting('rjs_category_dropdown_' . $npaCat, array(
    'type'        => 'theme_mod',
    'capability'  => 'edit_theme_options',
    'default'     => 1,
  ));

  //Register the control
  $wp_customize->add_control('rjs_category_dropdown_' . $npaCat, array(
    'type'        => 'select',
    'section'     => 'npa_acd',
    'label'       => __($npaCat . ' No. Category'),
    'choices'     => $rjs_choices_list, //Add the list with options
  ));

  // for background color
  $wp_customize->add_setting('npa_category_bg_id_' . $npaCat, array(
    'title'   => esc_html__('Category { $npaCat} Background Color'),
    'default' => '#d5d5d5'
  ));

  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'npa_category_bg_id_' . $npaCat, array(
    'section' =>  'npa_acd',
    'settings'  => 'npa_category_bg_id_' . $npaCat,
    'label' => esc_html__('Choose Background color'),
  )));

  // for background color
  $wp_customize->add_setting('npa_category_text_id_' . $npaCat, array(
    'title'   => esc_html__('Category { $npaCat} Background Color'),
    'default' => '#000000'
  ));

  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'npa_category_text_id_' . $npaCat, array(
    'section' =>  'npa_acd',
    'settings'  => 'npa_category_text_id_' . $npaCat,
    'label' => esc_html__('Choose Text color'),
  )));
}
}