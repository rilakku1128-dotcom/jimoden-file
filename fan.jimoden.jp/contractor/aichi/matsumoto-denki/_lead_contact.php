<div class="lead-contact">
  <div class="wrapper">
    <p class="ttl" id="common-lead-contact-title"><?php echo $common_lead_contact_title; ?></p>
    <div class="column">
      <?php if ($has_phone): // 電話あり
      ?>
        <a class="btn-tel" href="contact.php" id="common-contact-mail-link-lead">電話・メールでのお問合せ</a>
      <?php else: // 電話なし
      ?>
        <a class="btn-tel" href="contact.php" id="common-contact-mail-link-lead">メールでのお問合せ</a>
      <?php endif; ?>
      <a class="btn-line" href="line.php" id="common-contact-line-link-lead">LINEで簡単お見積り</a>
    </div>
  </div>
</div>
