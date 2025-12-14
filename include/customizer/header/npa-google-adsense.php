<?php
$wp_customize->add_section('google_adSense', array(
  'title'   => __('Google AdSense', 'npa'),
  'panel'   => 'npa_header_panel'
));


$wp_customize->add_setting('google_adSense_setting', array(
  'default'   => '',
  'transport' => 'refresh',
  // 'sanitize_callback' => 'theme_slug_sanitize_js_code', //encode for DB insert
  // 'sanitize_js_callback' => 'theme_slug_escape_js_output' //ecape script for the textarea
));

$wp_customize->add_control('google_adSense_setting', array(
  'label'         => esc_html__('Google AdSense', 'npa'),
  'description'   => esc_html__('Google AdSense code paste here'),
  'settings'      => 'google_adSense_setting',
  'section'       => 'google_adSense',
  'type'          => 'textarea'
));
