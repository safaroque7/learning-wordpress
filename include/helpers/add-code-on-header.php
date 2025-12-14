<?php 

function addGoogleCodesToHead() {
    $googleAdSenseCode = get_theme_mod('google_adSense_setting', '');
    $googleAnalyticsCode = get_theme_mod('google_analytics_setting', '');

    if (!empty($googleAdSenseCode)) {
        echo $googleAdSenseCode;
    }

    if (!empty($googleAnalyticsCode)) {
        echo $googleAnalyticsCode;
    }
}
add_action('wp_head', 'addGoogleCodesToHead');
