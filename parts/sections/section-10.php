<section class="section10">
    <div class="container">
        <div class="row mb-md-4 mb-3">







            <!-- 25_category -->
            <div class="col-md-3">
                <?php
                $catNo = 25; // Changeable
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

                <div id="pachmishaly" class="carousel slide mb-md-0 mb-3 overflow-hidden" data-ride="carousel" data-interval="5000">
                    <div class="carousel-inner wow zoomIn">
                        <?php
                        $active = 0;
                        while (have_posts()) : the_post();
                            $active++;
                        ?>
                            <div class="carousel-item <?php echo ($active == 1) ? 'active' : ''; ?>">
                                <div class="imageBox position-relative">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php
                                        $videolink = get_field('embed_code');
                                        $fbVideo = get_field('fbVideo');
                                        if (!empty($videolink)) {
                                            get_template_part('parts/alter-images/for_253x290px');
                                        } else {
                                            $lead_image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), '253x290px');
                                            if (!empty($lead_image)) {
                                                echo '<img class="img-fluid w-100" src="' . esc_url($lead_image[0]) . '" alt="' . esc_attr(get_the_title()) . '">';
                                            } else {
                                                echo '<img class="img-fluid w-100" src="' . get_template_directory_uri() . '/assets/images/253x290px.jpg" alt="' . esc_attr(get_the_title()) . '">';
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

                    <!-- Carousel controls -->
                    <a class="carousel-control-prev" href="#pachmishaly" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#pachmishaly" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>























            <div class="col-md-4 mb-3 mb-md-0">
                <div class="overflow-hidden">
                    <?php echo get_template_part('parts/advertisement/ad-14'); ?>
                </div>
            </div>




            <!-- 26_category -->
            <div class="col-md-5">
                <?php
                $catNo = 26;
                $catId = get_theme_mod("rjs_category_dropdown_{$catNo}");
                if (empty($catId)) {
                    $catId = 1;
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

                <div id="photogallery" class="carousel slide mb-md-0 overflow-hidden" data-ride="carousel" data-interval="5500">
                    <div class="carousel-inner wow zoomIn">
                        <?php
                        $active = 0;
                        while (have_posts()) : the_post();
                            $active++;
                        ?>
                            <div class="carousel-item <?php echo ($active == 1) ? 'active' : ''; ?>">
                                <div class="imageBox position-relative">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php
                                        $videolink = get_field('embed_code');
                                        $fbVideo = get_field('fbVideo');
                                        if (!empty($videolink)) {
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

                    <!-- Carousel controls: placed outside loop -->
                    <a class="carousel-control-prev" href="#photogallery" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#photogallery" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
</section>