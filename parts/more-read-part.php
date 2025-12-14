<!--start more_read_section_all-->
<div class="mostRead">
    <!--start more_read_section-->
    <p class="bg-b10 color-el py-1 px-2 text-uppercase wow slideInLeft"> <?php $category_name = single_cat_title('', true); ?> এ বিভাগের সর্বাধিক পঠিত </p>
    <!--start more_read_box-->
    <div class="more_read_box">
        <div class="row">
            <?php
            $category = get_the_category(); //get first current category ID
            $this_post = $post->ID; // get ID of current post
            $posts = get_posts('numberposts=33&meta_key=post_views_count&orderby=meta_value_num&category=' .
                $category[0]->cat_ID . '&exclude=' .
                $this_post);
            foreach ($posts as $post) { ?>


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




            <?php }
            wp_reset_postdata(); ?>
        </div>
    </div>
    <!--//colse more_read_box-->
</div>
<!--//close more_read_section_all-->