<div class="mb-md-4 mb-2">
    <?php
    $facebook = get_theme_mod('npa_social_media_1');
    if (empty($facebook)) {
        $facebook = 'https://www.facebook.com/webnewsdesign';
    }
    ?>

    <div class="fb-page" data-href="<?php echo $facebook ?>" data-tabs="timeline" data-width="350" data-height="" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
        <blockquote cite="<?php echo $facebook ?>" class="fb-xfbml-parse-ignore"><a
                href="<?php echo $facebook ?>"><?php bloginfo('name'); ?></a></blockquote>
    </div>
</div>