<!-- Extra message start -->
<?php
$npaFooterExtraMessage = get_theme_mod('npa_footer_extra_setting');
if (!empty($npaFooterExtraMessage)) { ?>
  <div class="container-fluid bg-secondary text-white my-2 py-2">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <p class="text-center mb-0">
            <?php
            $npaFooterExtraMessage = get_theme_mod('npa_footer_extra_setting');
            echo $npaFooterExtraMessage;
            ?>
          </p>
        </div>
      </div>
    </div>
  </div>
<?php } ?>
<!-- Extra message end -->