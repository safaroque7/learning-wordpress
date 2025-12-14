<?php

// Customizer Section: ই-পেপার সেটিংস
$wp_customize->add_section('npa_epaper', array(
  'title'       => __('ই-পেপার সেটিংস', 'npa'),
  'priority'    => 40,
  'description' => __('এখান থেকে ই-পেপার চালু বা বন্ধ করতে পারেন।', 'npa'),
));


/**
 * ১. ই-পেপার চালু/বন্ধ করার রেডিও বাটন (Yes / No)
 */
$wp_customize->add_setting('npa_epaper_toggle', array(
  'default'   => 'no',
  'transport' => 'refresh',
));

$wp_customize->add_control('npa_epaper_toggle', array(
  'label'       => __('ই-পেপার চালু করবেন কি?', 'npa'),
  'description' => __('"হ্যাঁ" নির্বাচন করলে হোমপেজে ই-পেপার দেখানো হবে।', 'npa'),
  'section'     => 'npa_epaper',
  'settings'    => 'npa_epaper_toggle',
  'type'        => 'radio',
  'choices'     => array(
    'yes' => __('হ্যাঁ', 'npa'),
    'no'  => __('না', 'npa'),
  ),
));


/**
 * ২. ই-পেপার লিংক সেটিং
 */
$wp_customize->add_setting('npa_epaper_link', array(
  'default'   => ' ',
  'transport' => 'refresh',
  'sanitize_callback' => 'esc_url', // লিংক স্যানিটাইজ
));

$wp_customize->add_control('npa_epaper_link', array(
  'label'       => __('ই-পেপার লিংক দিন', 'npa'),
  'description' => __('ই-পেপারের URL দিন, যেমন: https://example.com/epaper', 'npa'),
  'section'     => 'npa_epaper',
  'settings'    => 'npa_epaper_link',
  'type'        => 'url', // text দিলেও হবে, তবে url টাইপ ভালো
));


/**
 * ৩. ব্যাকগ্রাউন্ড কালার সেট করার জন্য কালার পিকার
 */
$wp_customize->add_setting('npa_epaper_bg_color', array(
  'default'   => '#d5d5d5',
  'transport' => 'refresh',
));

$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'npa_epaper_bg_color', array(
  'label'    => __('ই-পেপার হেডিংয়ের ব্যাকগ্রাউন্ড রঙ নির্বাচন করুন', 'npa'),
  'section'  => 'npa_epaper',
  'settings' => 'npa_epaper_bg_color',
)));


/**
 * ৪. লেখার কালার সেট করার জন্য কালার পিকার
 */
$wp_customize->add_setting('npa_epaper_text_color', array(
  'default'   => '#000000',
  'transport' => 'refresh',
));

$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'npa_epaper_text_color', array(
  'label'    => __('ই-পেপার হেডিংয়ের ব্যাকগ্রাউন্ড রঙ নির্বাচন করুন', 'npa'),
  'section'  => 'npa_epaper',
  'settings' => 'npa_epaper_text_color',
)));


/**
 * 
 * ৫. ই-পেপার পেজ নির্বাচন ড্রপডাউন (সকল পেইজ থেকে)
 * 
 */


// সব published পেইজগুলো নিয়ে আসা
$pages = get_pages();
$page_choices = array('none' => __('ই-পেপার পেইজটি নির্বাচন করুন', 'npa'));

foreach ($pages as $page) {
  $page_choices[$page->ID] = $page->post_title;
}

$wp_customize->add_setting('npa_epaper_select', array(
  'default'   => 'none',
  'transport' => 'refresh',
));

$wp_customize->add_control('npa_epaper_select', array(
  'label'       => __('ই-পেপার পেইজ নির্বাচন করুন', 'npa'),
  'description' => __('এখান থেকে আপনি কোন পেইজটিকে ই-পেপার হিসেবে দেখাতে চান তা নির্বাচন করুন।', 'npa'),
  'section'     => 'npa_epaper',
  'settings'    => 'npa_epaper_select',
  'type'        => 'select',
  'choices'     => $page_choices,
));
