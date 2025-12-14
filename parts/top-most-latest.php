<ul class="nav nav-tabs bg-cat3" id="myTab" role="tablist">
    <li class="nav-item">
        <a class="nav-link px-2 py-1 active text-white" id="contact-tab" data-toggle="tab" href="#contact" role="tab"
            aria-controls="contact" aria-selected="false">সর্বশেষ </a>
    </li>
    <li class="nav-item most-read">
        <a class="nav-link px-2 py-1 " id="profile-tab" data-toggle="tab" href="#profile" role="tab"
            aria-controls="profile" aria-selected="false">সর্বাধিক পঠিত </a>
    </li>
    <li class="nav-item">
        <?php
        $catNo = 3; //changeable
        $catId = get_theme_mod("rjs_category_dropdown_{$catNo}"); // unique id of the framework
        if (empty($catId)) {
            $catId = 1; //changeable
        }

        query_posts(array(
            'cat'               =>  $catId, //changeable
            'posts_per_page'    =>  10,
            'order'             =>  'DESC'
        )); ?>



        <a class="bg-cat<?php echo $catNo; ?> nav-link px-2 py-1 " id="home-tab" data-toggle="tab" href="#home" role="tab"
            aria-controls="home" aria-selected="false">
            <?php echo get_cat_name($catId);
            //category no on off start
            if (is_user_logged_in()) {
                $categoryOnOff = get_theme_mod('npa_category_switcher_id');
                if ('0' != $categoryOnOff) { ?>
                    <span class=" text-denger"> <?php echo $catNo; ?> </span>
            <?php }
            }
            ?>
        </a>

        <!-- category no on off end -->

    </li>
</ul>

<div class="tab-content" id="myTabContent">

    <!-- last news -->
    <div class="tab-pane fade show active" id="contact" role="tabpanel" aria-labelledby="contact-tab">
        <?php
        query_posts(array(
            'posts_per_page'    =>  10,
            'order'             =>  'DESC'
        )); ?>
        <div id="contact1">
            <?php while (have_posts()) : the_post(); ?>
                <div class="col-md py-2 px-0 mr-3 border-bottom">
                    <div class="row">
                        <a href="<?php the_permalink(); ?>"
                            class="d-flex justify-content-center align-items-center wow zoomIn">

                            <?php get_template_part('parts/alter-images/image_for_three') ?>

                            <div class="col-8">
                                <h6 class="text-dark mb-0">
                                    <?php echo short_title(6, '...'); ?>
                                </h6>
                                <span class="text-muted small"> <?php echo convert_to_bangla(time_ago()); ?> </span>
                            </div>
                        </a>
                    </div>

                </div>
            <?php endwhile;
            wp_reset_postdata(); ?>

        </div>
        <span class="text-center color-dark d-block bg-cat3 text-white"> . </span>
    </div>

    <!-- sersho sangbad -->
    <div class="tab-pane fade" id="home" role="tabpanel" aria-labelledby="home-tab">
        <div id="home1">
            <?php while (have_posts()) : the_post(); ?>
                <div class="col-md py-2 px-0 mr-3 border-bottom">
                    <div class="row">
                        <a href="<?php the_permalink(); ?>"
                            class="d-flex justify-content-center align-items-center wow zoomIn">
                            <?php get_template_part('parts/alter-images/image_for_three') ?>
                            <div class="col-8">
                                <h6 class="text-dark mb-0">
                                    <?php echo short_title(6, '...'); ?>
                                </h6>
                                <small class="text-muted"> <?php the_time('l, d F Y');
                                                            ?> </small>
                            </div>

                        </a>
                    </div>
                </div>
            <?php endwhile;
            wp_reset_postdata(); ?>
        </div>
        <a class="text-center d-block bg-cat3 text-white" href="<?php echo get_category_link($catId); ?>"> আরও </a>
    </div>

    <!-- most read  -->
    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
        <?php
        $most_news = new WP_Query(array(
            'posts_per_page' => 10,
            'meta_key' => 'post_views_count',
            'orderby' => 'meta_value_num',
            'order' => 'DESC',
        ));
        ?>
        <div id="profile1">
            <?php while ($most_news->have_posts()) : $most_news->the_post(); ?>
                <div class="col-md py-2 px-0 mr-3 border-bottom">
                    <div class="row">

                        <a href="<?php the_permalink(); ?>"
                            class="d-flex justify-content-center align-items-center wow zoomIn">
                            <?php get_template_part('parts/alter-images/image_for_three') ?>

                            <div class="col-8">
                                <h6 class="text-dark mb-0">
                                    <?php echo short_title(6, '...'); ?>
                                </h6>
                                <small class="text-muted"> <?php echo convert_to_bangla(getPostViews(get_the_ID())); ?> </small>
                            </div>

                        </a>
                    </div>
                </div>
            <?php endwhile;
            wp_reset_postdata(); ?>
        </div>
        <p class="text-center color-dark d-block bg-cat3 text-white"> . </p>
    </div>


</div>