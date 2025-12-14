<section class="section4">
    <div class="container">
        <div class="row mb-md-4 mb-3">

            <div class="col-md-9">
                <?php
                $catNo = 8; //changeable
                $catId = get_theme_mod("rjs_category_dropdown_{$catNo}"); // unique id of the framework
                if (empty($catId)) {
                    $catId = 1; //changeable
                }
                query_posts(
                    array(
                        'cat' => $catId,
                        //changeable
                        'posts_per_page' => 5,
                        'order' => 'DESC'
                    )
                ); ?>
                <div class="row">
                    <div class="col-12">
                        <div class="bg-cat<?php echo $catNo; ?> mb-2">
                            <h2>
                                <a href="<?php echo get_category_link($catId); ?>">
                                    <?php echo get_cat_name($catId);
                                    //category no on off start
                                    if (is_user_logged_in()) {
                                        $categoryOnOff = get_theme_mod('npa_category_switcher_id');
                                        if ('0' != $categoryOnOff) { ?>
                                            <span class="text-denger"> <?php echo $catNo; ?> </span>
                                    <?php }
                                    }
                                    ?>
                                    <!-- category no on off end -->
                                </a>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="row mb-3 mb-md-0">
                    <div class="col-md-8">
                        <?php get_template_part('parts/desgin-entertainment'); ?>
                    </div>
                    <div class="col-md-4 pl-md-0">
                        <?php
                        query_posts(
                            array(
                                'cat' => $catId,
                                //changeable
                                'posts_per_page' => 5,
                                'offset' => 1,
                                'order' => 'DESC'
                            )
                        ); ?>

                        <?php while (have_posts()):
                            the_post(); ?>
                            <div class="col-md px-0 py-2 mr-3 border-bottom wow zoomIn">
                                <div class="row">
                                    <a href="<?php the_permalink(); ?>"
                                        class="d-flex justify-content-center align-items-center">
                                        <div class="col-4 pr-0">
                                            <div class="overflow-hidden">
                                                <?php
                                                $lead_image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), '400x250px');
                                                if (!empty($lead_image)) { ?>
                                                    <img class="fluid-img" src="<?php echo $lead_image[0] ?>"
                                                        alt="<?php the_title(); ?>">
                                                <?php } else { ?>
                                                    <img src="<?php echo get_template_directory_uri() . '/assets/images/400x250px.jpg' ?>"
                                                        alt="<?php the_title(); ?>">
                                                <?php } ?>
                                            </div>
                                        </div>

                                        <div class="col-8">
                                            <h6 class="text-dark mb-0">
                                                <?php echo short_title(6, '...'); ?>
                                            </h6>
                                            <!-- <small class="text-muted"> (<?php //the_time('l, d F Y');
                                                                                ?>) </small> -->
                                        </div>
                                    </a>
                                </div>
                            </div>
                        <?php endwhile;
                        wp_reset_postdata(); ?>

                    </div>
                </div>
            </div>

            <div class="col-md-3 pl-md-0">
                <?php
                $catNo = 9; //changeable
                $catId = get_theme_mod("rjs_category_dropdown_{$catNo}"); // unique id of the framework
                if (empty($catId)) {
                    $catId = 1; //changeable
                }

                query_posts(
                    array(
                        'cat' => $catId,
                        //changeable
                        'posts_per_page' => 2,
                        'order' => 'DESC'
                    )
                ); ?>
                <div class="row">
                    <div class="col-12">
                        <div class="bg-cat<?php echo $catNo; ?> mb-2">
                            <h2>
                                <a href="<?php echo get_category_link($catId); ?>">
                                    <?php echo get_cat_name($catId);
                                    //category no on off start
                                    if (is_user_logged_in()) {
                                        $categoryOnOff = get_theme_mod('npa_category_switcher_id');
                                        if ('0' != $categoryOnOff) { ?>
                                            <span class="text-denger"> <?php echo $catNo; ?> </span>
                                    <?php }
                                    }
                                    ?>
                                    <!-- category no on off end -->
                                </a>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <?php while (have_posts()):
                        the_post(); ?>

                        <div class="col-12 mb-2 last_child_margin_bottom_zero wow zoomIn">
                            <a href="<?php the_permalink(); ?>">
                                <?php
                                $videolink = get_field('embed_code');
                                $fbVideo = get_field('fbVideo');
                                if (!empty($videolink) or !empty($fbVideo)) {
                                    get_template_part('parts/alter-images/for-400x250px-6');
                                } else { ?>
                                    <div class="overflow-hidden">
                                        <div class="imageBox position-relative">
                                            <?php
                                            $lead_image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), '272x170px');
                                            if (!empty($lead_image)) { ?>
                                                <img class="fluid-img w-100" src="<?php echo $lead_image[0] ?>"
                                                    alt="<?php the_title(); ?>">
                                            <?php } else { ?>
                                                <img src="<?php echo get_template_directory_uri() . '/assets/images/400x250px.jpg' ?>"
                                                    alt="<?php the_title(); ?>">
                                            <?php } ?>
                                            <h6 class="position-absolute bottom-0 bg-tf text-white text-center p-2 w-100 mb-0">
                                                <?php the_title(); ?> </h6>
                                        </div>
                                    </div>

                                <?php } ?>
                            </a>

                        </div>

                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </div>

            </div>
        </div>
    </div>
</section>