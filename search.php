<?php get_header(); ?>

<!--start wrap-->
<div class="container">

    <!--start category_and_other-->
    <div class="row">
        <!--start per_templat_matter-->
        <div class="col-md-8 mb-md-5 mb-3">
            <div class="text-uppercase bg-b10 text-el py-1 px-2 mb-3"> আপনি "<?php echo get_search_query(); ?>" কী ওয়ার্ড
                দিয়ে সার্চ করেছেন। ফলাফল পাওয়া গেছে
                <?php $all_search_result = new WP_Query("s=$s&showposts=-1"); ?>
                <?php $count = $all_search_result->post_count; ?>
                <?php echo $count . '';
                wp_reset_query(); ?>টি
            </div>
            <?php if (have_posts()): ?>
                <?php
                while (have_posts()) : the_post();
                    get_template_part('parts/query/archive-author-search-design');
                ?>
            <?php endwhile;
            endif; ?>
            <?php get_template_part('parts/pagination'); ?>
        </div>
        <!--.end per_templat_matter-->
        <!--start namaz_writer_other-->
        <div class="col-md-4">
            <?php get_template_part('parts/advertisement/single-page-right-top-1'); ?>
            <!--start writeup-->
            <?php dynamic_sidebar('calendar'); ?>
            <!--.end writeup-->

            <!--start facebook-->
            <?php get_template_part('parts/facebook-single'); ?>
            <!--.end facebook-->
            <?php get_template_part('parts/advertisement/single-page-right-top-2'); ?>
            <?php get_template_part('parts/advertisement/single-page-right-top-3'); ?>
            <?php get_template_part('parts/advertisement/single-page-right-top-4'); ?>

        </div>
        <!--.end namaz_writer_other-->
    </div>
    <!--.endcategory_and_other-->
</div>
<!--.end wrap-->
<?php get_footer(); ?>