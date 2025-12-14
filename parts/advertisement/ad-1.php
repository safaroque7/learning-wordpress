<?php
$ad_number = 1;

$npa_ad_id = get_theme_mod('npa_ad_id');
if ($npa_ad_id == $ad_number) { ?>
    <span class="badge badge-danger"><?php echo esc_html($ad_number); ?> No. advertisement</span>
<?php }

$npa_advertisement_no_google_adSense = get_theme_mod('npa_advertisement_no_' . $ad_number . '_google_adSense');
$npa_advertisement_no_upload = get_theme_mod('npa_advertisement_no_' . $ad_number . '_upload');
$npa_advertisement_no_link = get_theme_mod('npa_advertisement_no_' . $ad_number . '_link');

if (!empty($npa_advertisement_no_google_adSense)) {
    echo wp_kses_post($npa_advertisement_no_google_adSense);
} elseif (!empty($npa_advertisement_no_upload)) { ?>
    <a href="<?php echo esc_url($npa_advertisement_no_link); ?>" target="_blank">
        <img src="<?php echo esc_url($npa_advertisement_no_upload); ?>"
            alt="<?php echo esc_attr($npa_advertisement_no_link ?: 'Advertisement'); ?>" class="img-fluid">
    </a>
<?php } else { ?>
    <img class="img-fluid d-none d-md-block"
        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/space-for-advertisment-728x90px.png'); ?>"
        alt="Advertisement Placeholder">
<?php }
