<?php
/*
 * _footer.php (スプレッドシート対応版)
 *
 * このファイルは、各ページ（index.phpやprice.php）で
 * 既に読み込まれている _config.php の変数を参照します。
 *
 * 必要な変数：
 * $common_company_name   : (例) '犬飼電気工事'
 * $common_postal_code    : (例) '465-0004'
 * $common_address_locality : (例) '名古屋市名東区'
 * $common_street_address : (例) '香南１丁目303番地'
 * $has_phone             : (例) false
 */
?>
<footer class="footer">
  <ul class="footer-nav">
    <li><a href="flow.php">工事までの流れ</a></li>
    <li><a href="area.php">工事対応エリア</a></li>
    <li><a href="price.php">料金表</a></li>
    <li><a href="company.php">会社概要</a></li>

    <?php if ($has_phone): // 電話あり
    ?>
      <li><a href="contact.php" id="common-contact-mail-link-footer">電話･メールでのお問合せ</a></li>
    <?php else: // 電話なし
    ?>
      <li><a href="contact.php" id="common-contact-mail-link-footer">メールでのお問合せ</a></li>
    <?php endif; ?>

    <li><a href="line.php" id="common-contact-line-link-footer">LINEで簡単お見積り</a></li>
  </ul>
  <div class="footer-bottom">
    <div class="footer-logo">
      <a href="./">
        <img src="/assets/img/ico_jimokan_fan.svg" loading="lazy" />
        <p id="common-company-name-footer"><?php echo htmlspecialchars($common_company_name, ENT_QUOTES, 'UTF-8'); ?></p>
      </a>
    </div>
    <address class="footer-address" id="common-address-footer">
      〒<?php echo htmlspecialchars($common_postal_code, ENT_QUOTES, 'UTF-8'); ?><br class="br-sp" />
      <?php echo htmlspecialchars($common_address_locality, ENT_QUOTES, 'UTF-8'); ?><?php echo htmlspecialchars($common_street_address, ENT_QUOTES, 'UTF-8'); ?><br />

      <?php if ($has_phone && !empty($common_tel)): // 電話ありの場合のみ電話番号を表示 
      ?>
        TEL：<?php echo htmlspecialchars($common_tel, ENT_QUOTES, 'UTF-8'); ?>
      <?php endif; ?>
    </address>

    <p class="copyright">&copy; ジモカン All rights reserved.</p>
  </div>
</footer>
<div id="page_top"><a href="#"></a></div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="/contractor/js/script.js"></script>
