<div class="container">
    <div class="row mb-4">

        <!-- 22 no category start -->
        <div class="col-md-3 mb-3 mb-md-0">
            <?php
            $catNo = 22; //changeable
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

            <div class="row pb-2">
                <div class="col-12">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('parts/query/loop-1'); ?>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </div>
            </div>

            <div class="row">
                <?php
                query_posts(array(
                    'cat'               =>  $catId, //changeable
                    'offset'            => 1,
                    'posts_per_page'    =>  4,
                    'order'             =>  'DESC'
                )); ?>

                <div class="col-12">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('parts/query/loop-2'); ?>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </div>

            </div>
        </div>
        <!-- 22 no category end -->

        <!-- 23 no category start -->
        <div class="col-md-3 mb-3 mb-md-0">
            <?php
            $catNo = 23; //changeable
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

            <div class="row pb-2">
                <div class="col-12">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('parts/query/loop-1'); ?>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </div>
            </div>

            <div class="row">
                <?php
                query_posts(array(
                    'cat'               =>  $catId, //changeable
                    'offset'            => 1,
                    'posts_per_page'    =>  4,
                    'order'             =>  'DESC'
                )); ?>

                <div class="col-12">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('parts/query/loop-2'); ?>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </div>

            </div>
        </div>
        <!-- 23 no category end -->

        <!-- 24 no category start -->
        <div class="col-md-3 mb-3 mb-md-0">
            <?php
            $catNo = 24; //changeable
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

            <div class="row pb-2">
                <div class="col-12">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('parts/query/loop-1'); ?>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </div>
            </div>

            <div class="row">
                <?php
                query_posts(array(
                    'cat'               =>  $catId, //changeable
                    'offset'            => 1,
                    'posts_per_page'    =>  4,
                    'order'             =>  'DESC'
                )); ?>

                <div class="col-12">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('parts/query/loop-2'); ?>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                </div>

            </div>
        </div>
        <!-- 24 no category end -->

        <!-- calendar -->
        <div class="col-md-3">
            <?php
            if (is_active_sidebar('calendar_sidebar')) {
                dynamic_sidebar('calendar_sidebar');
            } elseif (current_user_can('edit_theme_options')) {
                echo '<p class="text-muted">Please add a calendar widget in Appearance → Widgets.</p>';
            }
            // সাধারণ ভিজিটরদের জন্য কিছুই দেখাবে না
            ?>
            
            <br>
            <div class="overflow-hidden">
                <?php echo get_template_part('parts/advertisement/ad-13'); ?>
            </div>
        </div>

    </div>
</div>