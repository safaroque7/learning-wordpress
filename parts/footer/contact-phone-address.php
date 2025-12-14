<?php
// =========================
// Dynamic Contact Section
// =========================

// Customizer থেকে কয়টি ঠিকানা ব্যবহার হবে তা পাওয়া যাচ্ছে
$address_count = get_theme_mod('npa_address_count', 1);

// Bootstrap col class নির্ধারণ (২টির বেশি হলে সব col-md-6)
if ($address_count == 1) {
  $col_class = 'col-md-12';
} elseif ($address_count == 2) {
  $col_class = 'col-md-6';
} else {
  $col_class = 'col-md-6'; // ৩ বা ৪ হলে দুই কলাম করে নিচে যাবে
}
?>

<div class="row">

  <?php for ($i = 1; $i <= $address_count; $i++) : ?>

    <?php
    $title   = get_theme_mod("npa_contact_title_$i");
    $address = get_theme_mod("npa_address_$i");
    $phone   = get_theme_mod("npa_phone_number_$i");
    $email   = get_theme_mod("npa_email_address_$i");

    // ফাঁকা ব্লক স্কিপ করা
    if (empty($title) && empty($address) && empty($phone) && empty($email)) continue;
    ?>

    <div class="<?php echo esc_attr($col_class); ?> mb-4">
      <div class="contact-box h-100">

        <?php if ($title) : ?>
          <h6 class="fw-bold text-dark font-weight-bold mb-2">
            <i class="bi bi-geo-alt-fill me-1"></i> <?php echo esc_html($title); ?>
          </h6>
        <?php endif; ?>

        <ul class="list-unstyled mb-0 text-muted">

          <?php if ($address) : ?>
            <li class="mb-2">
              <i class="bi bi-house-door-fill me-2 text-secondary"></i>
              <?php echo nl2br(esc_html($address)); ?>
            </li>
          <?php endif; ?>

          <?php if ($phone) : ?>
            <li class="mb-2">
              <i class="bi bi-telephone-fill me-2 text-secondary"></i>
              <a href="tel:<?php echo esc_attr($phone); ?>" class="text-decoration-none text-muted">
                <?php echo esc_html($phone); ?>
              </a>
            </li>
          <?php endif; ?>

          <?php if ($email) : ?>
            <li>
              <i class="bi bi-envelope-fill me-2 text-secondary"></i>
              <a href="mailto:<?php echo esc_attr($email); ?>" class="text-decoration-none text-muted">
                <?php echo esc_html($email); ?>
              </a>
            </li>
          <?php endif; ?>

        </ul>
      </div>
    </div>

  <?php endfor; ?>

</div>