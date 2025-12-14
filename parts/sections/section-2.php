<section class="section1">
    <div class="container">
        <div class="row mb-md-4 mb-3">
            <!-- slider part -->
            <div class="col-md-6">
                <!-- category no on off start -->

                <?php
                $catNo = 2; //changeable
                $catId = get_theme_mod("rjs_category_dropdown_{$catNo}"); // unique id of the framework
                if (empty($catId)) {
                    $catId = 1; //changeable
                }
                query_posts(array(
                    'cat'               =>  $catId, //changeable
                    'posts_per_page'    =>  5,
                    'order'             =>  'DESC'
                )); ?>

                <!-- category no on off start -->
                <?php
                if (is_user_logged_in()) {
                    $categoryOnOff = get_theme_mod('npa_category_switcher_id');
                    if ('0' != $categoryOnOff) { ?>
                        <span class="text-denger"> <?php echo $catNo . ' No. Category' ?> </span>
                <?php }
                }
                ?>
                <!-- category no on off end -->


                <div id="mainSlider" class="carousel slide mb-md-0 mb-3 overflow-hidden	" data-ride="carousel"
                    data-interval="5000">
                    <?php
                    $active = 0;
                    while (have_posts()) : the_post();
                        $active++ ?>
                        <?php if ($active == 1) : ?>
                            <div class="carousel-item active">
                            <?php else : ?>
                                <div class="carousel-item">
                                <?php endif; ?>

                                <div class="carousel-inner wow zoomIn">
                                    <div class="imageBox position-relative">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php
                                            $videolink = get_field('embed_code');
                                            $fbVideo = get_field('fbVideo');
                                            if (!empty($videolink)  or !empty($fbVideo)) {
                                                get_template_part('parts/alter-images/for-542x348px');
                                            } else {
                                                $lead_image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), '542x348px'); ?>
                                                <?php if (!empty($lead_image)) { ?>
                                                    <img class="img-fluid" src="<?php echo $lead_image[0] ?>"
                                                        alt="<?php the_title(); ?>">
                                                <?php } else { ?>
                                                    <img src="<?php echo get_template_directory_uri() . '/assets/images/542x348px.jpg' ?>"
                                                        alt="<?php the_title(); ?>">
                                                <?php } ?>
                                                <h5
                                                    class="position-absolute bottom-0 bg-tf text-white text-center p-2 w-100 mb-0">
                                                    <?php the_title(); ?> </h5>

                                            <?php } ?>
                                        </a>
                                    </div>
                                </div>
                                </div>
                            <?php endwhile;
                        wp_reset_postdata(); ?>
                            </div>

                            <a class="carousel-control-prev" href="#mainSlider" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#mainSlider" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>

                </div>

                <!-- top most last start -->
                <div class="col-md-3 pl-md-0 mb-md-0 mb-3">
                    <?php get_template_part('parts/top-most-latest'); ?>
                </div>
                <!-- top most last end -->

                <!-- two news start -->
                <div class="col-md-3 pl-md-0">
                    <div class="editorAdvisorEditor">
                        <div class="container">
                            <div class="row d-flex d-flex-row">
                                <div class="col-12 mb-3 px-0">
                                    <?php
                                    $catNo = 4; //changeable
                                    $catId = get_theme_mod("rjs_category_dropdown_{$catNo}"); // unique id of the framework
                                    if (empty($catId)) {
                                        $catId = 1; //changeable
                                    }

                                    query_posts(array(
                                        'cat'               =>  $catId, //changeable
                                        'posts_per_page'    =>  1,
                                        'order'             =>  'DESC'
                                    )); ?>
                                    <div class="row d-flex justify-content-center align-items-center">
                                        <div class="col-12">
                                            <div class="bg-cat<?php echo $catNo; ?> mb-2">
                                                <h2>
                                                    <a href="<?php echo get_category_link($catId); ?>">
                                                        <!-- category no on off start -->
                                                        <?php echo get_cat_name($catId);
                                                        if (is_user_logged_in()) {
                                                            $categoryOnOff = get_theme_mod('npa_category_switcher_id');
                                                            if ('0' != $categoryOnOff) { ?>
                                                                <span class="text-denger"> <?php echo $catNo; ?>
                                                                </span>
                                                        <?php }
                                                        }
                                                        ?>
                                                        <!-- category no on off end -->
                                                    </a>
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row d-flex justify-content-center align-items-center">
                                        <?php while (have_posts()) : the_post(); ?>
                                            <?php get_template_part('parts/loop-3'); ?>
                                        <?php endwhile;
                                        wp_reset_postdata(); ?>
                                    </div>
                                </div>
                                <div class="col-12 px-0">
                                    <?php
                                    $catNo = 5; //changeable
                                    $catId = get_theme_mod("rjs_category_dropdown_{$catNo}"); // unique id of the framework
                                    if (empty($catId)) {
                                        $catId = 1; //changeable
                                    }
                                    query_posts(array(
                                        'cat'               =>  $catId, //changeable
                                        'posts_per_page'    =>  1,
                                        'order'             =>  'DESC'
                                    )); ?>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="bg-cat<?php echo $catNo; ?> mb-2">
                                                <h2>
                                                    <a href="<?php echo get_category_link($catId); ?>">
                                                        <!-- category no on off start -->
                                                        <?php echo get_cat_name($catId);
                                                        if (is_user_logged_in()) {
                                                            $categoryOnOff = get_theme_mod('npa_category_switcher_id');
                                                            if ('0' != $categoryOnOff) { ?>
                                                                <span class="text-denger"> <?php echo $catNo; ?>
                                                                </span>
                                                        <?php }
                                                        }
                                                        ?>
                                                        <!-- category no on off end -->
                                                    </a>
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-2 mb-md-0 d-flex justify-content-center align-items-center">
                                        <?php while (have_posts()) : the_post(); ?>
                                            <?php get_template_part('parts/loop-3'); ?>
                                        <?php endwhile;
                                        wp_reset_postdata(); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- two news end -->
            </div>
        </div>
</section>