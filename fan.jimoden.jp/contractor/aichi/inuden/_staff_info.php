<?php
/*
 * _staff_info.php (スプレッドシート対応版)
 *
 * このファイルは、各ページ（index.phpやprice.php）で
 * スプレッドシート（CSV）から読み込まれた
 * 以下の「ページ固有」の変数を読み込んで表示します。
 *
 * 必要な変数（「２、業者＋担当者 のコピー.xlsx」から読み込む）：
 * $common_rep_avatar_img   : (例) 'img/img_staff.webp'
 * $common_rep_avatar_alt   : (例) '犬飼電気工事の担当：犬飼 孝則'
 * $common_rep_name_area    : (例) '名古屋市名東区<br />換気扇工事 担当：犬飼 孝則'
 * $common_rep_comment      : (例) '<span>お気軽に</span>ご相談ください！'
 * $common_rep_message      : (例) '名古屋市名東区を拠点に...（スプレッドシートのセル内改行された文章）'
 * $common_company_specs    : (例) '<dt>犬飼電気工事</dt><dd>・登録電気工事許可：...（会社概要テーブルのHTML）'
 */

// ▼ 警告： もし変数がセットされていない場合のエラー表示（保険）
if (!isset($common_rep_message)) {
  echo '<p style="color:red; font-weight:bold; text-align:center;">エラー：_staff_info.php を表示するためのスプレッドシート情報（CSV: ２、業者＋担当者）が読み込まれていません。</p>';
  return; // ここで処理を中断
}
?>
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
      <?php
      $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

      if (
        preg_match('#/$#', $path) &&                // ← トップページだけ
        !empty($common_company_certificates)        // ← 証明書が空でない
      ):
      ?>
        <?php echo $common_company_certificates;  // HTMLタグを含む
        ?>
        <p>※個人情報保護のため一部加工しています</p>
      <?php
      endif;
      ?>
    </dl>

  </div>
</div>
