<?php
$facebook = get_theme_mod('npa_social_media_1');
if (empty($facebook)) {
  $facebook = 'https://www.facebook.com/webnewsdesign';
}
?>

<div class="fb-page" data-href="<?php echo $facebook ?>" data-tabs="timeline" data-width="271" data-height="385"
  data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
  <blockquote cite="<?php echo $facebook ?>" class="fb-xfbml-parse-ignore"><a
      href="<?php echo $facebook ?>"><?php bloginfo('name'); ?></a></blockquote>
</div>