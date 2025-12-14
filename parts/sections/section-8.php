<div class="container">
    <div class="row mb-4">

        <!-- 18 no category start -->
        <div class="col-md-3 mb-3 mb-md-0">
            <?php
            $catNo = 18; //changeable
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
        <!-- 18 no category end -->

        <!-- 19 no category start -->
        <div class="col-md-3 mb-3 mb-md-0">
            <?php
            $catNo = 19; //changeable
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
        <!-- 19 no category end -->

        <!-- 20 no category start -->
        <div class="col-md-3 mb-3 mb-md-0">
            <?php
            $catNo = 20; //changeable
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
        <!-- 20 no category end -->

        <!-- 21 no category start -->
        <div class="col-md-3 mb-3 mb-md-0">
            <?php
            $catNo = 21; //changeable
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
        <!-- 21 no category end -->
    </div>
</div>