<?php
/*
 * _lead_contact.php (スプレッドシート対応版)
 *
 * このファイルは、各ページ（index.phpやprice.php）で
 * 既に読み込まれている _config.php の変数を参照します。
 *
 * 必要な変数：
 * $has_phone             : (例) false
 *
 * また、このファイルはスプレッドシート（CSV）から渡された
 * 以下の「ページ固有」の変数を読み込んで表示します。
 *
 * $common_lead_contact_title : (例) '<span>お気軽に</span>ご相談ください！'
 */

// ▼ 警告： もし変数がセットされていない場合のエラー表示（保険）
if (!isset($common_lead_contact_title)) {
  $common_lead_contact_title = '<span>エラー</span>：CSV情報がありません';
}
?>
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
