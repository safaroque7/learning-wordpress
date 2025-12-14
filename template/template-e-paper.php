<?php
/**
 * Template Name: ই-পেপার
 */
get_header();
?>

<!-- start wrap -->
<div class="container">

    <div class="row mb-2">
        <div class="col-12">
            <?php get_template_part('parts/breadcrumb'); ?>
        </div>
    </div>

    <div class="row">

        <?php
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $e_paper_query = new WP_Query(array(
      'post_type'      => 'e_paper',
      'posts_per_page' => 12,
      'orderby'        => 'date',
      'order'          => 'DESC',
      'paged'          => $paged,
    ));

    if ($e_paper_query->have_posts()):
      while ($e_paper_query->have_posts()): $e_paper_query->the_post(); ?>
        <div class="col-md-6 col-12 mb-md-5 mb-3 shadow-sm">
            <div class="border border-secondary p-md-2 p-1">
                <div class="overflow-hidden">
                    <a href="#" target="_blank">
                        <?php if (has_post_thumbnail()): ?>
                        <?php the_post_thumbnail('full', array('class' => 'img-fluid')); ?>
                        <?php else: ?>
                        <img src="https://picsum.photos/271/386" alt="E-paper image" class="img-fluid">
                        <?php endif; ?>
                    </a>
                </div>
            </div>
            <h5 class="text-center py-md-4 py-2 text-decoration-none"> <a href="#" class="text-dark">
                    <?php the_title();?> </a> </h5>
        </div>
        <?php endwhile; ?>


        <div class="col-12">
            <nav aria-label="E-paper pagination">
                <ul class="pagination justify-content-center mt-4">

                    <?php
      


      $pagination_links = paginate_links(array(
        'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
        'format'    => '?paged=%#%',
        'current'   => max(1, $paged),
        'total'     => $e_paper_query->max_num_pages,
        'prev_text' => __('« পূর্ববর্তী', 'npa'),
        'next_text' => __('পরবর্তী »', 'npa'),
        'type'      => 'array', // array হিসেবে পাবে
      ));


      if (is_array($pagination_links)) {
        foreach ($pagination_links as $link) {
          // active পেজে "active" ক্লাস যোগ করা
          if (strpos($link, 'current') !== false) {
            echo '<li class="page-item active">' . str_replace('page-numbers', 'page-link', $link) . '</li>';
          } else {
            echo '<li class="page-item">' . str_replace('page-numbers', 'page-link', $link) . '</li>';
          }
        }
      }

      ?>

                </ul>
            </nav>
        </div>




        <?php
            wp_reset_postdata();
        else: ?>
        <p class="text-muted text-center py-3">কোনো ই-পেপার পোস্ট পাওয়া যায়নি।</p>
        <?php endif; ?>

    </div>
</div>
<!-- end wrap -->

<?php get_footer(); ?>