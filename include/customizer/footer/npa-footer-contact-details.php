<?php
// ========================
//  Customizer Section Setup
// ========================
$wp_customize->add_section('npa_address_title_phone_email', array(
  'title'   => esc_html__('Contact Details', 'npa'),
  'panel'   => 'npa_footer_panel'
));

// ========================
//  Address Count Selector
// ========================
$wp_customize->add_setting('npa_address_count', array(
  'default'           => 1,
  'sanitize_callback' => 'absint',
  'transport'         => 'refresh'
));
$wp_customize->add_control('npa_address_count', array(
  'label'       => esc_html__('Number of Address Blocks', 'npa'),
  'description' => esc_html__('Select how many address blocks you want (1–4).', 'npa'),
  'section'     => 'npa_address_title_phone_email',
  'settings'    => 'npa_address_count',
  'type'        => 'select',
  'choices'     => array(
    1 => '1',
    2 => '2',
    3 => '3',
    4 => '4',
  ),
));


// ========================
//  Address Blocks
// ========================
for ($i = 1; $i <= 4; $i++) {

  // Fake heading for JS accordion toggle
  $wp_customize->add_setting("npa_address_group_heading_$i", array(
    'sanitize_callback' => 'sanitize_text_field'
  ));
  $wp_customize->add_control(new WP_Customize_Control(
    $wp_customize,
    "npa_address_group_heading_$i",
    array(
      'label'       => sprintf(__('📍 Address Block #%d', 'npa'), $i),
      'section'     => 'npa_address_title_phone_email',
      'settings'    => "npa_address_group_heading_$i",
      'type'        => 'hidden',
      'description' => '<div class="address-accordion-heading" data-block="' . $i . '" style="cursor:pointer; background:#f6f7f7; padding:8px 12px; border:1px solid #ddd; border-radius:4px; margin:10px 0; font-weight:bold; color:#2271b1;">📍 Address Block #' . $i . ' <span style="float:right;">▼</span></div>'
    )
  ));

  // Contact title
  $wp_customize->add_setting("npa_contact_title_$i", array(
    'default'           => 'যোগাযোগ',
    'sanitize_callback' => 'sanitize_text_field',
    'transport'         => 'refresh'
  ));
  $wp_customize->add_control("npa_contact_title_$i", array(
    'label'       => esc_html__("Contact Title #$i", 'npa'),
    'description' => esc_html__('যেমন: সম্পাদকীয় কার্যালয় / বিজ্ঞাপন অফিস ইত্যাদি', 'npa'),
    'settings'    => "npa_contact_title_$i",
    'section'     => 'npa_address_title_phone_email',
    'type'        => 'text'
  ));

  // Address
  $wp_customize->add_setting("npa_address_$i", array(
    'default'           => '',
    'sanitize_callback' => 'wp_filter_nohtml_kses',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control("npa_address_$i", array(
    'label'       => esc_html__("Address #$i", 'npa'),
    'settings'    => "npa_address_$i",
    'section'     => 'npa_address_title_phone_email',
    'type'        => 'textarea'
  ));

  // Phone
  $wp_customize->add_setting("npa_phone_number_$i", array(
    'default'           => '',
    'sanitize_callback' => 'sanitize_text_field',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control("npa_phone_number_$i", array(
    'label'       => esc_html__("Phone Number #$i", 'npa'),
    'settings'    => "npa_phone_number_$i",
    'section'     => 'npa_address_title_phone_email',
    'type'        => 'text'
  ));

  // Email
  $wp_customize->add_setting("npa_email_address_$i", array(
    'default'           => '',
    'sanitize_callback' => 'sanitize_email',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control("npa_email_address_$i", array(
    'label'       => esc_html__("Email Address #$i", 'npa'),
    'settings'    => "npa_email_address_$i",
    'section'     => 'npa_address_title_phone_email',
    'type'        => 'text'
  ));
}


// ========================
//  Customizer Script: Accordion + Visibility
// ========================
add_action('customize_controls_print_footer_scripts', function () {
?>
<script>
(function ($) {

  // Function: Show/Hide blocks based on count
  function toggleAddressFields(count) {
    for (let i = 1; i <= 4; i++) {
      const ids = [
        'npa_address_group_heading_' + i,
        'npa_contact_title_' + i,
        'npa_address_' + i,
        'npa_phone_number_' + i,
        'npa_email_address_' + i
      ];

      ids.forEach(id => {
        const control = wp.customize.control(id);
        if (control) {
          if (i <= count) control.container.show();
          else control.container.hide();
        }
      });
    }
  }

  // Accordion: Expand/Collapse
  $(document).on('click', '.address-accordion-heading', function () {
    const blockNum = $(this).data('block');
    const selector = [
      '#customize-control-npa_contact_title_' + blockNum,
      '#customize-control-npa_address_' + blockNum,
      '#customize-control-npa_phone_number_' + blockNum,
      '#customize-control-npa_email_address_' + blockNum
    ].join(',');

    const blockControls = $(selector);
    const isVisible = blockControls.is(':visible');
    blockControls.slideToggle(150);
    $(this).find('span').text(isVisible ? '▼' : '▲');
  });

  // Initialize
  wp.customize.bind('ready', function () {
    const count = wp.customize('npa_address_count').get();
    toggleAddressFields(count);

    // Initially collapse all except first
    for (let i = 2; i <= 4; i++) {
      [
        '#customize-control-npa_contact_title_' + i,
        '#customize-control-npa_address_' + i,
        '#customize-control-npa_phone_number_' + i,
        '#customize-control-npa_email_address_' + i
      ].forEach(sel => $(sel).hide());
    }
  });

  // When dropdown changes
  wp.customize('npa_address_count', function (setting) {
    setting.bind(function (newval) {
      toggleAddressFields(newval);
    });
  });

})(jQuery);
</script>
<?php
});
