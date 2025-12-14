<?php
// =========================
// ই-পেপার সেকশন শুরু
// =========================

$epaper_status = get_theme_mod('npa_epaper_toggle', 'no');

if ($epaper_status === 'yes'):

    // Customizer থেকে রঙ ও লিংক নেওয়া
    $epaper_link   = get_theme_mod('npa_epaper_link', '#');
    $bg_color      = get_theme_mod('npa_epaper_bg_color', '#d5d5d5');
    $text_color    = get_theme_mod('npa_epaper_text_color', '#000000');
    $categoryOnOff = get_theme_mod('npa_category_switcher_id');
?>

    <!-- e-paper section start -->
    <div class="row e-paper" style="background-color: <?php echo esc_attr($bg_color); ?>; color: <?php echo esc_attr($text_color); ?>;">
        <div class="col-12">
            <div class="mb-0">
                <h2 class="pt-2 mb-0" style="color: <?php echo esc_attr($text_color); ?>;">
                    <?php if (!empty($epaper_link)) : ?>
                        <a href="<?php echo esc_url($epaper_link); ?>" target="_blank" style="color: <?php echo esc_attr($text_color); ?>;">
                            ই-পেপার
                            <?php if (is_user_logged_in() && '0' != $categoryOnOff): ?>
                                <span class="text-danger"> (Admin View) </span>
                            <?php endif; ?>
                        </a>
                    <?php else: ?>
                        <a href="#" title="ই-পেপার লিংক সেট করা হয়নি" aria-label="ই-পেপার লিংক সেট করা হয়নি" style="color: <?php echo esc_attr($text_color); ?>;">
                            ই-পেপার
                            <?php if (is_user_logged_in() && '0' != $categoryOnOff): ?>
                                <span class="text-danger"> ই-পেপার </span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                </h2>
            </div>
        </div>

        <!-- সর্বশেষ ১টি ই-পেপার পোস্ট দেখানো -->
        <div class="col-12">
            <?php
            $e_paper_query = new WP_Query(array(
                'post_type'      => 'e_paper',
                'posts_per_page' => 1,
                'orderby'        => 'date',
                'order'          => 'DESC',
            ));

            if ($e_paper_query->have_posts()):
                while ($e_paper_query->have_posts()): $e_paper_query->the_post(); ?>
                    <div class="p-md-2 p-1">
                        <div class="overflow-hidden">
                            <a href="<?php echo !empty($epaper_link) ? esc_url($epaper_link) : '#'; ?>" target="_blank" rel="noopener">
                                <?php if (has_post_thumbnail()): ?>
                                    <?php the_post_thumbnail('full', array('class' => 'img-fluid')); ?>
                                <?php else: ?>
                                    <img src="https://picsum.photos/271/386" alt="E-paper image" class="img-fluid">
                                <?php endif; ?>
                            </a>
                        </div>
                    </div>
                <?php endwhile;
                wp_reset_postdata();
            else: ?>
                <p class="text-muted text-center py-3">কোনো ই-পেপার পোস্ট পাওয়া যায়নি।</p>
            <?php endif; ?>
        </div>
    </div>
    <!-- e-paper section end -->

<?php
// =========================
// বিজ্ঞাপন দেখানোর অংশ (যদি ই-পেপার বন্ধ থাকে)
// =========================
else:
?>
    <div class="d-none d-md-block">
        <?php
        $ad_number = 12;
        $npa_ad_id = get_theme_mod('npa_ad_id');

        if ($npa_ad_id == $ad_number): ?>
            <span class="badge badge-danger"> <?php echo esc_html($ad_number); ?> No. advertisement</span>
        <?php endif;

        $npa_advertisement_no_google_adSense = get_theme_mod('npa_advertisement_no_' . $ad_number . '_google_adSense');
        $npa_advertisement_no_upload = get_theme_mod('npa_advertisement_no_' . $ad_number . '_upload');
        $npa_advertisement_no_link = get_theme_mod('npa_advertisement_no_' . $ad_number . '_link');

        if (!empty($npa_advertisement_no_google_adSense)):
            echo $npa_advertisement_no_google_adSense;
        elseif (!empty($npa_advertisement_no_upload)): ?>
            <a href="<?php echo esc_url($npa_advertisement_no_link); ?>" target="_blank" rel="noopener">
                <img src="<?php echo esc_url($npa_advertisement_no_upload); ?>" alt="Advertisement" class="img-fluid">
            </a>
        <?php else: ?>
            <img class="img-fluid d-none d-md-block" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/271x386px.jpg'); ?>" alt="Advertisement">
        <?php endif; ?>
    </div>
<?php endif; ?>