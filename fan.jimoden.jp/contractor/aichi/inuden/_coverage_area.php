<?php
/*
 * _coverage_area.php (スプレッドシート対応版)
 *
 * このファイルは、各ページ（index.phpやprice.php）で
 * スプレッドシート（CSV）から読み込まれた
 * 以下の「ページ固有」の変数を読み込んで表示します。
 *
 * 必要な変数：
 * $common_area_text : (例) '名東区、東区、千種区、守山区、北区、尾張旭市、長久手市、瀬戸市'
 */

// ▼ 警告： もし変数がセットされていない場合のエラー表示（保険）
if (!isset($common_area_text)) {
    $common_area_text = '（エラー：対応エリア情報がCSVから読み込まれていません）';
}
?>
<div class="coverage-area">
  <div class="box">
    <p class="ttl">対応エリア</p>
    <p class="municipalities" id="common-area-text"><?php echo htmlspecialchars($common_area_text, ENT_QUOTES, 'UTF-8'); ?></p>
  </div>
</div>