<section class="section7">
    <div class="container">
        <div class="row">
            <!-- 15_category -->
            <div class="col-md-3">
                <?php
                $catNo = 15; //changeable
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

                <div class="row mb-2">
                    <?php while (have_posts()) : the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="wow zoomIn">

                            <?php
                            $videolink = get_field('embed_code');
                            $fbVideo = get_field('fbVideo');
                            if (!empty($videolink)  or !empty($fbVideo)) {
                                get_template_part('parts/alter-images/for-256x147px');
                            } else { ?>

                                <div class="col-12">

                                    <div class="mb-2 position-relative overflow-hidden">
                                        <?php
                                        $lead_image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), '256x147px');
                                        if (!empty($lead_image)) { ?>
                                            <img class="fluid-img" src="<?php echo $lead_image[0] ?>" alt="<?php the_title(); ?>">
                                        <?php } else { ?>
                                            <img src="<?php echo get_template_directory_uri() . '/assets/images/256x147px.jpg' ?>" alt="<?php the_title(); ?>">
                                        <?php } ?>
                                        <h6 class="position-absolute bottom-0 bg-tf text-white text-center p-2 w-100 mb-0"> <?php the_title(); ?> </h6>

                                    </div>
                                </div>

                            <?php } ?>

                        </a>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </div>

                <!-- 16_category -->
                <?php
                $catNo = 16; //changeable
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
                    <?php while (have_posts()) : the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="wow zoomIn">
                            <?php
                            $videolink = get_field('embed_code');
                            $fbVideo = get_field('fbVideo');
                            if (!empty($videolink)  or !empty($fbVideo)) {
                                get_template_part('parts/alter-images/for-256x147px');
                            } else { ?>



                                <div class="col-12">

                                    <div class="mb-2 position-relative overflow-hidden">
                                        <?php
                                        $lead_image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), '256x147px');
                                        if (!empty($lead_image)) { ?>
                                            <img class="fluid-img" src="<?php echo $lead_image[0] ?>" alt="<?php the_title(); ?>">
                                        <?php } else { ?>
                                            <img src="<?php echo get_template_directory_uri() . '/assets/images/256x147px.jpg' ?>" alt="<?php the_title(); ?>">
                                        <?php } ?>
                                        <h6 class="position-absolute bottom-0 bg-tf text-white text-center p-2 w-100 mb-0"> <?php the_title(); ?> </h6>

                                    </div>
                                </div>



                            <?php } ?>
                        </a>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </div>
            </div>

            <!-- 17_category -->
            <div class="col-md-6">
                <?php
                $catNo = 17; // changeable
                $catId = get_theme_mod("rjs_category_dropdown_{$catNo}");
                if (empty($catId)) {
                    $catId = 1; // fallback category
                }

                query_posts(array(
                    'cat' => $catId,
                    'posts_per_page' => 5,
                    'order' => 'DESC'
                ));
                ?>
                <div class="row">
                    <div class="col-12">
                        <div class="bg-cat<?php echo $catNo; ?> mb-2">
                            <h2>
                                <a href="<?php echo get_category_link($catId); ?>">
                                    <?php
                                    echo get_cat_name($catId);
                                    if (is_user_logged_in()) {
                                        $categoryOnOff = get_theme_mod('npa_category_switcher_id');
                                        if ('0' != $categoryOnOff) {
                                            echo '<span class="text-denger"> ' . $catNo . ' </span>';
                                        }
                                    }
                                    ?>
                                </a>
                            </h2>
                        </div>
                    </div>
                </div>

                <div id="photoGallery" class="carousel slide mb-3 overflow-hidden" data-ride="carousel" data-interval="5000">
                    <div class="carousel-inner wow zoomIn">
                        <?php
                        $active = 0;
                        while (have_posts()) : the_post();
                            $active++;
                        ?>
                            <div class="carousel-item <?php echo ($active == 1) ? 'active' : ''; ?>">
                                <div class="imageBox">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php
                                        $videolink = get_field('embed_code');
                                        $fbVideo = get_field('fbVideo');

                                        if (!empty($videolink) || !empty($fbVideo)) {
                                            get_template_part('parts/alter-images/for-542x348px');
                                        } else {
                                            $lead_image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), '542x348px');

                                            if (!empty($lead_image)) {
                                                echo '<img class="img-fluid" src="' . esc_url($lead_image[0]) . '" alt="' . esc_attr(get_the_title()) . '">';
                                            } else {
                                                echo '<img class="img-fluid" src="' . get_template_directory_uri() . '/assets/images/542x348px.jpg" alt="' . esc_attr(get_the_title()) . '">';
                                            }
                                        ?>
                                            <h5 class="position-absolute bottom-0 bg-tf text-white text-center p-2 w-100 mb-0">
                                                <?php the_title(); ?>
                                            </h5>
                                        <?php } ?>
                                    </a>
                                </div>
                            </div>
                        <?php endwhile;
                        wp_reset_postdata(); ?>
                    </div>

                    <!-- Carousel controls (now correctly placed outside the loop) -->
                    <a class="carousel-control-prev" href="#photoGallery" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#photoGallery" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>

            <div class="col-md-3 mb-3 mb-md-0 text-center wow zoomIn">
                <?php get_template_part('parts/facebook'); ?>
            </div>
        </div>
    </div>
</section>