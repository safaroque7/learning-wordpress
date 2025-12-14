<?php
//for css and js
if (file_exists(get_template_directory() . '/include/helpers/newsportal-css-js.php')) {
    include_once('include/helpers/newsportal-css-js.php');
}

//for counter viewer
if (file_exists(get_template_directory() . '/include/helpers/viewer-counter.php')) {
    include_once('include/helpers/viewer-counter.php');
}

//for class-tgm-plugin-activation
if (file_exists(get_template_directory() . '/include/helpers/class-tgm-plugin-activation.php')) {
    include_once('include/helpers/class-tgm-plugin-activation.php');
}

//for tgm
if (file_exists(get_template_directory() . '/include/helpers/tgm.php')) {
    include_once('include/helpers/tgm.php');
}

//time ago 
if (file_exists(get_template_directory() . '/include/helpers/time-ago.php')) {
    include_once('include/helpers/time-ago.php');
}

//short_title
if (file_exists(get_template_directory() . '/include/helpers/short-title.php')) {
    include_once('include/helpers/short-title.php');
}

//customizer
if (file_exists(get_template_directory() . '/include/customizer/npa-customizer.php')) {
    include_once('include/customizer/npa-customizer.php');
}

//all category names, background and color
if (file_exists(get_template_directory() . '/include/customizer/npa-all-categories_bg_color/npa-all-categories_bg_color.php')) {
    include_once('include/customizer/npa-all-categories_bg_color/npa-all-categories_bg_color.php');
}

//for excerpt
if (file_exists(get_template_directory() . '/include/excerpt.php')) {
    include_once('include/excerpt.php');
}

//for images size
if (file_exists(get_template_directory() . '/include/helpers/default.php')) {
    include_once('include/helpers/default.php');
}

//for bangla
if (file_exists(get_template_directory() . '/include/helpers/bangla-date.php')) {
    include_once('include/helpers/bangla-date.php');
}

//for title name
if (file_exists(get_template_directory() . '/include/helpers/title-name.php')) {
    include_once('include/helpers/title-name.php');
}

//for calender widget
if (file_exists(get_template_directory() . '/include/helpers/calendar-widget.php')) {
    include_once('include/helpers/calendar-widget.php');
}

//for menu
if (file_exists(get_template_directory() . '/include/helpers/menu.php')) {
    include_once('include/helpers/menu.php');
}

//for parts/content-below-tag
if (file_exists(get_template_directory() . '/include/parts/content-below-tag.php')) {
    include_once('include/parts/content-below-tag.php');
}

//for parts/content-below-tag
if (file_exists(get_template_directory() . '/include/post-type/e-paper-post-type.php')) {
    include_once('include/post-type/e-paper-post-type.php');
}

//for parts/content-below-tag
if (file_exists(get_template_directory() . '/include/helpers/add-classes-on-menu.php')) {
    include_once('include/helpers/add-classes-on-menu.php');
}

//for parts/content-below-tag
if (file_exists(get_template_directory() . '/include/helpers/fallback-policy-menu.php')) {
    include_once('include/helpers/fallback-policy-menu.php');
}

//for parts/content-below-tag
if (file_exists(get_template_directory() . '/include/helpers/class-wp-bootstrap-navwalker.php')) {
    include_once('include/helpers/class-wp-bootstrap-navwalker.php');
}

//for created-pages.php
if (file_exists(get_template_directory() . '/include/helpers/created-pages.php')) {
    include_once('include/helpers/created-pages.php');
}

//for add-code-on-header.php
if (file_exists(get_template_directory() . '/include/helpers/add-code-on-header.php')) {
    include_once('include/helpers/add-code-on-header.php');
}

// Load ACF JSON Sync Helper
require_once get_template_directory() . '/include/helpers/acf-json-sync.php';


function custom_admin_js()
{
    $url = get_bloginfo('template_directory') . '/js/wp-admin.js';
    echo '"<script type="text/javascript" src="' . $url . '"></script>"';
}
add_action('admin_footer', 'custom_admin_js');











// ✅ Client Info Meta Box
function faroque_add_client_meta_box() {
    add_meta_box('client_info_box', 'Client Info', 'faroque_client_info_callback', 'client');
}
add_action('add_meta_boxes', 'faroque_add_client_meta_box');

function faroque_client_info_callback($post) {
    $email = get_post_meta($post->ID, 'email', true);
    $phone = get_post_meta($post->ID, 'phone', true);
    $service = get_post_meta($post->ID, 'service', true);
    $status = get_post_meta($post->ID, 'status', true);
    ?>
<p><label>Email:</label><br>
    <input type="email" name="email" value="<?php echo esc_attr($email); ?>" style="width:100%">
</p>
<p><label>Phone:</label><br>
    <input type="text" name="phone" value="<?php echo esc_attr($phone); ?>" style="width:100%">
</p>
<p><label>Service Type:</label><br>
    <select name="service" style="width:100%">
        <option value="">Select</option>
        <option value="domain" <?php selected($service, 'domain'); ?>>Domain</option>
        <option value="hosting" <?php selected($service, 'hosting'); ?>>Hosting</option>
        <option value="website" <?php selected($service, 'website'); ?>>Website</option>
    </select>
</p>
<p><label>Status:</label><br>
    <select name="status" style="width:100%">
        <option value="active" <?php selected($status, 'active'); ?>>Active</option>
        <option value="inactive" <?php selected($status, 'inactive'); ?>>Inactive</option>
    </select>
</p>
<?php
}

function faroque_save_client_info($post_id) {
    if (array_key_exists('email', $_POST)) update_post_meta($post_id, 'email', sanitize_email($_POST['email']));
    if (array_key_exists('phone', $_POST)) update_post_meta($post_id, 'phone', sanitize_text_field($_POST['phone']));
    if (array_key_exists('service', $_POST)) update_post_meta($post_id, 'service', sanitize_text_field($_POST['service']));
    if (array_key_exists('status', $_POST)) update_post_meta($post_id, 'status', sanitize_text_field($_POST['status']));
}
add_action('save_post', 'faroque_save_client_info');



//learning hook

function footer_hook_learning_2(){
    echo '<p class="text-center my-2"> Adding Something on footer. Priority Number is 2  </p>';
}
add_action('wp_footer', 'footer_hook_learning_2');

function footer_hook_learning(){
    echo '<p class="text-center my-2"> Adding Something on footer. Priority Number is 3  </p>';
}
add_action('wp_footer', 'footer_hook_learning');