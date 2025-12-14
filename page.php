<?php get_header(); ?>
<!--start wrap-->
<div class="container">
    <!--start category_and_other-->
    <div class="row mb-2">
        <!--start per_templat_matter-->
        <div class="col-md-8">
            <?php get_template_part('parts/breadcrumb'); ?>
            <?php while (have_posts()): the_post(); ?>
                <?php the_content(); ?>
            <?php endwhile; ?>
        </div>

        <div class="col-md-4">
            <?php get_template_part('parts/advertisement/single-page-right-top-1'); ?>
            <div class="mb-4">
                <?php get_template_part('parts/top-most-latest'); ?>
            </div>

            <div class="mb-4">
                <?php get_template_part('part/facebook-single'); ?>
            </div>
            <?php dynamic_sidebar('calendar'); ?>
        </div>
        <!--.end namaz_writer_other-->
    </div>
    <!--.endcategory_and_other-->
</div>
<!--.end wrap-->
<?php get_footer(); ?>