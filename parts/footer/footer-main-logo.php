<div class="footer_logo_0">
    <?php $defaultLogo = get_template_directory_uri() . '/assets/images/main-logo.png' ?>
    <a href="<?php echo get_bloginfo('url'); ?>">
        <?php
        $footer_logo = get_theme_mod('npa_footer_setting_logo');
        $main_logo = get_theme_mod('npa_main_logo', $defaultLogo);
        if (!empty($footer_logo)) { ?>
            <img src="<?php echo $footer_logo;; ?>" alt="<?php echo bloginfo('name'); ?>" class="img-fluid">
        <?php } else { ?>
            <img src="<?php echo $main_logo; ?>" alt="<?php echo bloginfo('name'); ?>" class="img-fluid">
        <?php }
        ?>
    </a>
</div>