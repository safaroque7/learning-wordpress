<section class="section3">
    <div class="container">
        <div class="row mb-md-4">

            <?php
            $catNo = 6; //changeable
            $catId = get_theme_mod("rjs_category_dropdown_{$catNo}"); // unique id of the framework
            if (empty($catId)) {
                $catId = 1; //changeable
            }
            query_posts(
                array(
                    'cat' => $catId,
                    //changeable
                    'posts_per_page' => 9,
                    'order' => 'DESC'
                )
            ); ?>
            <div class="col-md-9 mb-md-0 mb-3">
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
                        <div class="col-md-4 mb-3 col-6 last_3_mb_none wow zoomIn">
                            <a href="<?php the_permalink(); ?>" class="d-flex flex-column">
                                <?php
                                $videolink = get_field('embed_code');
                                $fbVideo = get_field('fbVideo');
                                if (!empty($videolink) or !empty($fbVideo)) {
                                    get_template_part('parts/alter-images/for-400x250px-2');
                                } else { ?>

                                    <span class="mb-2 overflow-hidden">
                                        <?php
                                        $lead_image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), '400x250px');
                                        if (!empty($lead_image)) { ?>
                                            <img class="fluid-img" src="<?php echo $lead_image[0] ?>" alt="<?php the_title(); ?>">
                                        <?php } else { ?>
                                            <img src="<?php echo get_template_directory_uri() . '/assets/images/400x250px.jpg' ?>"
                                                alt="<?php the_title(); ?>">
                                        <?php } ?>
                                    </span>

                                <?php } ?>

                                <h6 class="text-dark mb-0">
                                    <?php the_title(); ?>
                                </h6>
                                <small class="text-muted">
                                    <?php the_time('l, d F Y'); ?>
                                </small>
                            </a>
                        </div>
                    <?php endwhile;
                    wp_reset_postdata(); ?>

                </div>
            </div>


            <div class="col-md-3 pl-md-0">

                <?php
                $catNo = 7; //changeable
                $catId = get_theme_mod("rjs_category_dropdown_{$catNo}"); // unique id of the framework
                if (empty($catId)) {
                    $catId = 1; //changeable
                }

                query_posts(
                    array(
                        'cat' => $catId,
                        //changeable
                        'posts_per_page' => 7,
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


                <?php while (have_posts()):
                    the_post(); ?>
                    <div
                        class="row pb-2 mb-2 last_child_margin_bottom_zero d-flex justify-content-center align-items-center wow zoomIn">
                        <div class="col-4 pr-0">
                            <?php
                            $videolink = get_field('embed_code');
                            $fbVideo = get_field('fbVideo');
                            if (!empty($videolink) or !empty($fbVideo)) { ?>
                                <div class="overflow-hidden">
                                    <?php get_template_part('parts/alter-images/for-111x120px-3'); ?>
                                </div>
                            <?php } else { ?>

                                <div class="overflow-hidden">
                                    <?php
                                    $lead_image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), '111x120px');
                                    if (empty($lead_image)) { ?>
                                        <img src="<?php echo get_template_directory_uri() . '/assets/images/111x120px.jpg' ?>"
                                            alt="<?php the_title(); ?>">
                                    <?php } else { ?>
                                        <img class="fluid-img" src="<?php echo $lead_image[0] ?>" alt="<?php the_title(); ?>">

                                    <?php } ?>
                                </div>

                            <?php } ?>
                        </div>
                        <div class="col-8">
                            <div class="text-dark mb-0 mitulTitle">
                                <h6> <a class="text-dark font-weight-bold" href="<?php the_permalink() ?>">
                                        <?php echo short_title(11, '...'); ?> </a> </h6>
                            </div>

                            <small class="text-muted">
                                <?php the_time('l, d F Y'); ?>
                            </small>

                            <!-- <div class="text-dark mb-0">
												<?php //echo excerpt('6'); 
                                                ?>
											</div> -->
                        </div>
                    </div>
                <?php endwhile;
                wp_reset_postdata(); ?>

            </div>
            <!-- temporary segment end	-->
        </div>
    </div>
    </div>
    </div>
</section>