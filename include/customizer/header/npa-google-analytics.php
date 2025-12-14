<?php

// google_analytics_setting
$wp_customize->add_section('google_analytics', array(
  'title'   => __('Google Analytics', 'npa'),
  'panel'   => 'npa_header_panel'
));



$wp_customize->add_setting('google_analytics_setting', array(
  'default'   => '',
  'transport' => 'refresh',
  // 'sanitize_callback' => 'theme_slug_sanitize_js_code', //encode for DB insert
  // 'sanitize_js_callback' => 'theme_slug_escape_js_output' //ecape script for the textarea
));

$wp_customize->add_control('google_analytics_setting', array(
  'label'         => esc_html__('Google Analytics', 'npa'),
  'description'   => esc_html__('Google Analytics code paste here'),
  'settings'      => 'google_analytics_setting',
  'section'       => 'google_analytics',
  'type'          => 'textarea'
));
