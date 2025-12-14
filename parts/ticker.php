<?php
$catNo = 1; //changeable
$catId = get_theme_mod("rjs_category_dropdown_{$catNo}"); // unique id of the framework
if (empty($catId)) {
    $catId = 1; //changeable
}

$newsticker = new WP_Query(array(
    'cat'               =>  $catId, //changeable
    'posts_per_page'    =>  10,
    'order'             =>  'DESC'
));
?>

<div class="container fPOff">
    <!-- category no on off start -->
    <?php
    if (is_user_logged_in()) {
        $categoryOnOff = get_theme_mod('npa_category_switcher_id');
        if ('0' != $categoryOnOff) { ?>
            <span class="text-denger"> <?php echo $catNo . ' No. Category' ?> </span>
    <?php }
    }
    ?>
    <!-- category no on off end -->

    <div class="row h6 mb-0 border-bottom border-top pt-2 bg-cat1 tickerHeight mx-0">
        <div class="tickerH text-color-ticker"> <?php echo get_cat_name($catId); ?> >>
        </div>
        <div class="tickerNewsList">
            <ul id="webticker">
                <?php while ($newsticker->have_posts()) : $newsticker->the_post(); ?>
                    <li class="text-color-ticker"> <a class="text-color-ticker" href="<?php the_permalink() ?>">
                            <?php the_title(); ?> </a> </li>
                <?php endwhile;
                wp_reset_query(); ?>
            </ul>
        </div>
    </div>
</div>