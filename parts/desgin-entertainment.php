<div id="entertainment" class="carousel slide mb-2 overflow-hidden wow zoomIn" data-ride="carousel" data-interval="5000">

    <div class="carousel-inner">
        <?php
        $active = 0;
        while (have_posts()) : the_post();
            $active++;
        ?>
            <div class="carousel-item <?php echo ($active == 1) ? 'active' : ''; ?>">
                <div class="imageBox position-relative">
                    <a href="<?php the_permalink(); ?>">
                        <?php
                        $videolink = get_field('embed_code');
                        $fbVideo = get_field('fbVideo');
                        if (!empty($videolink) || !empty($fbVideo)) {
                            get_template_part('parts/alter-images/for-542x348px');
                        } else {
                            $lead_image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), '542x348px');
                            if (!empty($lead_image)) {
                                echo '<img class="img-fluid" src="' . esc_url($lead_image[0]) . '" alt="' . esc_attr(get_the_title()) . '">';
                            } else {
                                echo '<img class="img-fluid" src="' . get_template_directory_uri() . '/assets/images/542x348px.jpg" alt="' . esc_attr(get_the_title()) . '">';
                            }
                        ?>
                            <h5 class="position-absolute bottom-0 bg-tf text-white text-center p-2 w-100 mb-0">
                                <?php the_title(); ?>
                            </h5>
                        <?php } ?>
                    </a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Carousel controls -->
    <a class="carousel-control-prev" href="#entertainment" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#entertainment" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>

</div>