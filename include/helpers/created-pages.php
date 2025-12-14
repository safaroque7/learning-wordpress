<?php 
function create_draft_pages_on_theme_activation() {
    // পেইজগুলোর শিরোনাম তালিকা
    $pages = array(
        'ই-পেপার',
        'আমাদের সম্পর্কে',
        'গোপনীয়তা নীতি',
        'ব্যবহারের শর্তাবলী',
        'যোগাযোগ'
    );

    foreach ($pages as $page_title) {
        // চেক করা হচ্ছে পেইজ আগে থেকে আছে কিনা
        $existing_page = get_page_by_title($page_title);
        if (!$existing_page) {
            // পেইজ ড্রাফট হিসেবে তৈরি করা
            wp_insert_post(array(
                'post_title'    => $page_title,
                'post_status'   => 'draft',
                'post_type'     => 'page',
            ));
        }
    }
}
// থিম অ্যাক্টিভেশনের সময় ফাংশন কল করা হবে
add_action('after_switch_theme', 'create_draft_pages_on_theme_activation');