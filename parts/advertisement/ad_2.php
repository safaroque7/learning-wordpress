<div class="col-md-6">
    <?php if (function_exists('get_option_tree')):
        if (get_option_tree('2_no_home_page_ad_google_adsense')):
    ?>
            <?php get_option_tree('2_no_home_page_ad_google_adsense', '', true); ?>
        <?php else: ?>
            <?php if (function_exists('get_option_tree')):
                if (get_option_tree('2_no_home_page_ad')):
            ?>
                    <a href="<?php get_option_tree('2_no_home_page_ad_link', '', true); ?>"
                        target="_blank">
                        <img class="img-fluid mb-2 mb-md-2" src="<?php get_option_tree('2_no_home_page_ad', '', true); ?>"
                            alt="">
                    </a>
                <?php else: ?>
                    <img class="img-fluid d-none d-md-block" src="<?php echo get_template_directory_uri(); ?>/assets/images/350x120px.jpg"
                        alt="">
            <?php endif;
            endif ?>
    <?php endif;
    endif ?>
</div>