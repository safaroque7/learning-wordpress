<?php

$wp_customize->add_section('npa_footer_section', array(
  'title'     => esc_html__('Footer main logo'),
  'panel'     => 'npa_footer_panel'
));

/**
 * ============================
 * Footer logo upload
 * ============================
 */


$wp_customize->add_setting('npa_footer_setting_logo', array(
  'default' => get_bloginfo('template_directory') . '/assets/images/main-logo.png',
));

$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'npa_footer_setting_logo', array(
  'label'        => __('Footer Logo Upload', 'npa'),
  'settings'     => 'npa_footer_setting_logo',
  'section'      => 'npa_footer_section',
)));


/**
 * ============================
 * Footer logo size
 * ============================
 */

$wp_customize->add_setting('npa_footer_setting_logo', array(
  'default'           => 163,
  'sanitize_callback' => 'absint' // Ensure the value is an iteger
));

$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'npa_footer_setting_logo_position', array(
  'label'       => esc_html('Select Logo'),
  'section'     => 'npa_footer_section',
  'settings'    =>  'npa_footer_setting_logo',
  'type'        => 'range', //'range' type for slider
  'input_attrs' => array(
    'min'   =>  100, //Minimum Value
    'max'   => 300, //Maximum Value
    'step'  => 1 //Increase per step
  ),
  'description' =>  '<span id="bottom-logo-size-display"> </span>'
)));

// Add JavaScript for live preview
function bottom_logo_live_preview()
{
?>
  <script type="text/javascript">
    (function($) {
      // When the slider value changes, update the text
      wp.customize('bottom-logo-size-display', function(value) {
        value.bind(function(newval) {
          $('#bottom-logo-size-display').text(newval + 'px'); // Update the text next to the slider
        });
      });
    })(jQuery);
  </script>
<?php
}
add_action('customize_controls_print_footer_scripts', 'bottom_logo_live_preview');

// Add CSS for styling (optional)
function bottom_logo_size_css()
{
?>
  <style type="text/css">
    #bottom-logo-size-display {
      font-weight: bold;
      margin-left: 10px;
      font-size: 16px;
    }
  </style>
<?php
}
add_action('wp_head', 'bottom_logo_size_css');
