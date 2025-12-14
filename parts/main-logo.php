<div class="main-logo-0 d-flex justify-content-md-start justify-content-center">
    <?php $defaultLogo = get_template_directory_uri() . '/assets/images/main-logo.png' ?>
    <a href="<?php echo get_bloginfo('url'); ?>">
        <img src="<?php echo get_theme_mod('npa_main_logo', $defaultLogo); ?>" alt="<?php echo bloginfo('name'); ?>" class="img-fluid">
    </a>
</div>