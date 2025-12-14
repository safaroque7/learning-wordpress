<?php
// ==============================
// 1️⃣ Register Sidebar (আপনার আগে করা না থাকলে)
// ==============================
function npa_widgets_init() {
    register_sidebar(array(
        'name'          => 'Calendar Sidebar',
        'id'            => 'calendar_sidebar',
        'description'   => esc_html__('ক্যালেন্ডার ডিজাইন', 'npa'),
        'before_widget' => '<div class="border-calendar-color border-outline">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="bg-calendar py-2 px-3 mb-3">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'npa_widgets_init');