<?php
/*
 * _header.php (スプレッドシート対応版)
 *
 * このファイルは、各ページ（index.phpやprice.php）で
 * 既に読み込まれている _config.php の変数を参照します。
 *
 * 必要な変数：
 * $common_company_name : (例) '犬飼電気工事'
 * $has_phone             : (例) false
 */
?>
<header class="header">
  <a class="header-logo-column" href="./">
    <img alt="ジモカン" class="header-logo" src="/assets/img/ico_jimokan_fan.svg" />
    <p class="header-name" id="common-company-name"><?php echo htmlspecialchars($common_company_name, ENT_QUOTES, 'UTF-8'); ?></p>
  </a>
  <div class="header-btn-sp">
    <?php if ($has_phone): // 電話あり ?>
    <a class="header-btn-tel" href="contact.php" id="common-contact-mail-link-sp">電話･メールでのお問合せ</a>
    <?php else: // 電話なし ?>
    <a class="header-btn-notel" href="contact.php" id="common-contact-mail-link-sp">メールでのお問合せ</a>
    <?php endif; ?>
    <a class="header-btn-line" href="line.php" id="common-contact-line-link-sp">LINEで簡単お見積り</a>
  </div>
  <div class="header-nav">
    <nav class="gnav">
      <ul class="gnav-list">
        <li class="gnav-item"><a class="gnav-link" href="./">ホーム</a></li>
        <li class="gnav-item"><a class="gnav-link" href="flow.php">工事までの流れ</a></li>
        <li class="gnav-item"><a class="gnav-link" href="area.php">工事対応エリア</a></li>
        <li class="gnav-item"><a class="gnav-link" href="price.php">料金表</a></li>
        <li class="gnav-item"><a class="gnav-link" href="company.php">会社概要</a></li>
        <?php if ($has_phone): // 電話あり ?>
        <li class="gnav-item gnavi-contact-tel"><a class="gnav-link" href="contact.php" id="common-contact-mail-link-pc">電話･メールでのお問合せ</a></li>
        <?php else: // 電話なし ?>
        <li class="gnav-item gnavi-contact-tel"><a class="gnav-link" href="contact.php" id="common-contact-mail-link-pc">メールでのお問合せ</a></li>
        <?php endif; ?>
        <li class="gnav-item gnavi-contact-line"><a class="gnav-link" href="line.php" id="common-contact-line-link-pc">LINEで簡単お見積り</a></li>
      </ul>
    </nav>
    <button class="btn-menu" id="js-btn-menu" type="button"><span class="btn-menu-hamburger" aria-label="メニューを開く"></span></button>
  </div>
</header>