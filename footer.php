<section class="container-fluid bg-light footer1_color_id py-4 wow slideInUp">
  <div class="container footerPrintCenter">
    <div class="row d-flex justify-content-between">
      <div class="col-md-3 mb-3 mb-md-0">
        <?php get_template_part('parts/footer/footer-main-logo'); ?>
      </div>

      <!-- position_names start-->
      <div class="col-md-4 fotter-text-color-id">
        <?php get_template_part('parts/footer/editor-and-others-name'); ?>
      </div>
      <!-- position_names end -->

      <!-- যোগাযোগ হেল্প লাইন মোবাইল ই-মেইল start -->
      <div class="col-md-5 fotter-text-color-id">
        <?php get_template_part('parts/footer/contact-phone-address'); ?>       
      </div>
      <!-- যোগাযোগ হেল্প লাইন মোবাইল ই-মেইল end -->
    </div>
  </div>
</section>

<!-- extra-message start -->
<?php get_template_part('parts/footer/extra-message');?>
<!-- extra-message end -->

<section class="container-fluid bg-footer footer-2-color-id py-md-3 py-2">
  <div class="container">

    <div class="row">
      <div class="col-md-8">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'policy-menu',
                'menu_class'     => 'footer-last-menubar pl-0 d-md-flex mb-0 list-unstyled mb-md-0 mb-4 d-print-none',
                'container'      => false,
                'fallback_cb'    => 'fallback_policy_menu',
            ));
            ?>
      </div>
      <div class="col-md-4 d-flex justify-content-end align-items-center">
        <p class="footer-2-text-color mb-0 printTextColor"> Design and Development by : <a class="footer2_text_color" href="http://webnewsdesign.com" target="_blank"> webnewsdesign.com</a> </p>
      </div>

    </div>
  </div>
</section>
<?php wp_footer(); ?>

<script>
  new WOW().init();

  // বাংলা সংখ্যায় রূপান্তর করার ফাংশন
  function replaceEnglishDigitWithBangla(text) {
    const englishDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    const banglaDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

    for (let i = 0; i < englishDigits.length; i++) {
      const regex = new RegExp(englishDigits[i], 'g');
      text = text.replace(regex, banglaDigits[i]);
    }

    return text;
  }

  // DOM লোড হলে কাজ শুরু
  window.addEventListener('DOMContentLoaded', function() {
    const contentElement = document.getElementById("full-content-of-single-page");
    const estimateTimeElement = document.getElementById("estimate-time-to-read");

    if (contentElement && estimateTimeElement) {
      const fullContent = contentElement.innerText || contentElement.textContent;
      const wordArray = fullContent.trim().split(/\s+/); // একাধিক স্পেস হ্যান্ডেল করে
      const wordCount = wordArray.length;

      const estimateTime = Math.ceil(wordCount / 200); // প্রতি ২০০ শব্দে ১ মিনিট

      // বাংলা সংখ্যায় রূপান্তর করে দেখানো
      estimateTimeElement.innerText = replaceEnglishDigitWithBangla(estimateTime.toString());
    }
  });
</script>

</body>

</html>