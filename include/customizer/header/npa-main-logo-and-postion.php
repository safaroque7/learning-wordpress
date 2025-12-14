<?php
$wp_customize->add_section('npa_header_area', array(
    'title'         =>  __('Main Logo, position and Background Color', 'npa'),
    'description'   => 'If you want to update main logo, you can do it here.',
    'panel'         => 'npa_header_panel',
));

/**
 * ==========================
 * Main Logo upload 
 * ==========================
 */
$wp_customize->add_setting('npa_main_logo', array(
    'default' => get_bloginfo('template_directory') . '/assets/images/main-logo.png',
    'transport' => 'refresh', // বা refresh
));
$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'npa_main_logo', array(
    'label'        => __('Logo Upload', 'npa'),
    'settings'     => 'npa_main_logo',
    'section'      => 'npa_header_area',
)));


/**
 * ==========================
 * Main Logo size 
 * ==========================
 */
$wp_customize->add_setting('npa_main_logo_size', array(
    'default'               => 348,
    'sanitize_callback'     => 'absint' //Ensure the value is an integer
));
$wp_customize->add_control('npa_main_logo_size', array(
    'label'         =>  __('Logo Size Width', 'npa'),
    'settings'      =>  'npa_main_logo_size',
    'section'       =>  'npa_header_area',
    'type'          =>  'range', // 'range' type for slider
    'input_attrs'   =>  array(
        'min'   => 100, // Minimum Value
        'max'   => 1104, // Maximum   
        'step'  => 1
    ),
    'description'   =>  '<span id="logo-size-display"> 348px </span>'
));


// Add JavaScript for live preview
function npa_customize_live_preview()
{
?>
    <script type="text/javascript">
        (function($) {
            // When the slider value changes, update the text
            wp.customize('npa_main_logo_size', function(value) {
                value.bind(function(newval) {
                    $('#logo-size-display').text(newval + 'px'); // Update the text next to the slider
                });
            });
        })(jQuery);
    </script>
<?php
}
add_action('customize_controls_print_footer_scripts', 'npa_customize_live_preview');

// Add CSS for styling (optional)
function npa_customize_logo_size_css()
{
?>
    <style type="text/css">
        #logo-size-display {
            font-weight: bold;
            margin-left: 10px;
            font-size: 16px;
        }
    </style>
<?php
}
add_action('wp_head', 'npa_customize_logo_size_css');


/**
 * ============================
 * Main logo Postion code start
 * ============================
 */
// $wp_customize->add_setting('npa_main_logo_position', array(
//     'default' => 'npa_left_logo',
// ));
// $wp_customize->add_control('npa_main_logo_position', array(
//     'label'         => __('Main Menu Position'),
//     'settings'      => 'npa_main_logo_position',
//     'section'       => 'npa_header_area',
//     'type'          => 'radio',
//     'choices'       => array(
//         'npa_left_logo'     => 'Left Menu',
//         'npa_right_logo'    => 'Right Menu',
//     ),

// ));
