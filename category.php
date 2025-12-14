<?php get_header(); ?>
<!--start wrap-->
<div class="container">
    <!--start category_and_other-->
    <div class="row mb-4">
        <!--start per_templat_matter-->
        <div class="col-md-8">
            <?php get_template_part('parts/breadcrumb'); ?>
            <div class="row">
                <?php if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); ?>
                        <div class="col-md-4 col-6 wow zoomIn mb-3">
                            <figure class="figure mb-2 overflow-hidden">
                                <a class="d-block" href="<?php the_permalink(); ?>">
                                    <?php
                                    $videolink = get_field('embed_code');
                                    $fbVideo = get_field('fbVideo');
                                    if (!empty($videolink) or !empty($fbVideo)) {
                                        get_template_part('parts/alter-images/for-category-page');
                                    } else { ?>

                                        <span class="overflow-hidden">
                                            <?php
                                            $lead_image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), '400x250px');
                                            if (!empty($lead_image)) { ?>
                                                <img class="fluid-img" src="<?php echo $lead_image[0] ?>" alt="<?php the_title(); ?>">
                                            <?php } else { ?>
                                                <img src="<?php echo get_template_directory_uri() . '/assets/images/400x250px.jpg' ?>" alt="<?php the_title(); ?>">
                                            <?php } ?>
                                        </span>

                                    <?php } ?>
                                </a>
                            </figure>
                            <h2 class="h6"> <a class="text-dark" href="<?php the_permalink(); ?>"> <?php the_title(); ?> </a> </h2>
                        </div>
                    <?php endwhile;
                else : ?>
                    <div class="col-12">
                        <p> আমরা আন্তরিকভাবে দুঃখিত, এখানে কোনো পোস্ট নেই। ওয়েবসাইট ব্রাউজ করার জন্য আপনাকে অসংখ্য ধন্যবাদ। </p>
                    </div>
                <?php endif; ?>
            </div>
            <?php get_template_part('parts/pagination'); ?>
            <div class="row mt-3">
                <div class="col-12">
                    <?php get_template_part('parts/advertisement/single_page_content_below_1'); ?>
                </div>
            </div>
        </div>
        <!--.end per_templat_matter-->

        <!--start namaz_writer_other-->
        <div class="col-md-4">
            <?php get_template_part('parts/advertisement/single-page-right-top-1'); ?>
            <!--start writeup-->
            <div class="w-100">
                <p class="color-el py-1 px-2 header_bg_3 text-white"> এ বিভাগের আরও খবর </p>


                <?php
                $category = get_the_category(); //get first current category ID
                $this_post = $post->ID; // get ID of current post
                $posts = get_posts('numberposts=13&order=DESC&category=' .
                    $category[0]->cat_ID . '&exclude=' .
                    $this_post);
                foreach ($posts as $post) { ?>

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



                    <div class="border-bottom mb-2 pb-2"></div>

                <?php }
                wp_reset_postdata(); ?>
                <!--.end writeup_image_body-->
            </div>
            <!--.end writeup-->

            <?php dynamic_sidebar('calendar'); ?>
            <?php get_template_part('parts/advertisement/single-page-right-top-2'); ?>
            <?php get_template_part('parts/advertisement/single-page-right-top-3'); ?>
            <?php get_template_part('parts/advertisement/single-page-right-top-4'); ?>
            <?php get_template_part('parts/advertisement/single-page-right-top-5'); ?>

            <?php get_template_part('parts/advertisement/single-page-right-top-6'); ?>

            <?php get_template_part('part/facebook-single'); ?>
        </div>
        <!--.end namaz_writer_other-->
    </div>
    <!--.endcategory_and_other-->
</div>
<!--.end wrap-->
<?php get_footer(); ?>