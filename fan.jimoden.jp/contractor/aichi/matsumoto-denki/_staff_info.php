<div class="staff-company-info">
  <div class="outer">
    <div class="staff-info">
      <div class="staff">
        <p class="comment" id="common-rep-comment"><?php echo $common_rep_comment; ?></p>
        <div class="staff">
          <p class="avatar"><img src="<?php echo htmlspecialchars($common_rep_avatar_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($common_rep_avatar_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="common-rep-avatar-img" /></p>
          <p class="name" id="common-rep_name_area"><?php echo $common_rep_name_area; ?></p>
        </div>
        <div class="message" id="common-rep-message">
          <?php echo $common_rep_message;  // HTMLタグを含む
          ?>
        </div>
      </div>
    </div>
    <dl class="company-info" id="common-company-specs">
      <?php echo $common_company_specs;  // HTMLタグを含む
      ?>
    </dl>
  </div>
</div>
