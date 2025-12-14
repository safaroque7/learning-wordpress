<?php get_header(); ?>
<!--start wrap-->
<div class="container">
    <div class="row mb-3">
        <div class="col-md-8">
            <!--start per_templat_matter-->
            <h5 class="d-block py-md-2 py-1 px-md-2 px-1 header_bg_1 text-white mb-md-4 mb-2">
                <?php if (have_posts()) : ?>
                    <?php
                    if (is_category()) {
                        single_cat_title();
                    } elseif (is_tag()) {
                        single_tag_title();
                    } elseif (is_author()) {
                        the_post();
                        echo '' . get_the_author();
                        rewind_posts();
                    } elseif (is_day()) {
                        echo '' . get_the_time('d M Y');
                    } elseif (is_month()) {
                        echo '' . get_the_date('F Y');
                    } elseif (is_year()) {
                        echo '' . get_the_date('Y');
                    }
                    ?> -এর পোস্ট করা সব খবর
            </h5>
            <?php
                    while (have_posts()) : the_post();
                        get_template_part('query/parts/query/archive-author-search-design');
            ?>
        <?php endwhile;
                endif; ?>

        <div class="my-md-4 my-2">
            <?php get_template_part('parts/pagination'); ?>
        </div>
        </div>
        <!--.endcategory_and_other-->
        <div class="col-md-4">
            <?php get_template_part('parts/advertisement/single-page-right-top-1'); ?>
            <div class="mb-md-4 mb-3">
                <?php dynamic_sidebar('calendar'); ?>
            </div>
            <?php get_template_part('parts/advertisement/single-page-right-top-2'); ?>
            <?php get_template_part('parts/advertisement/facebook'); ?>
            <?php get_template_part('parts/advertisement/single-page-right-top-3'); ?>
            <?php get_template_part('parts/advertisement/single-page-right-top-4'); ?>
        </div>
    </div>
    <!--start category_and_other-->
</div>
<!--.end wrap-->
<?php get_footer(); ?>