<?php
function newsportal_menu()
{
    register_nav_menus(array(
        'topMenu'       => __('Primary Menu'),
        'sticky'        => __('sticky Menu'),
        'policy-menu'   => __('Policy Menu Menu'),
    ));
}
add_action('init', 'newsportal_menu');