<!-- /assets/php/breadcrumbs.php -->
<?php
// $crumb_text が未設定の場合のデフォルト保険
if (!isset($crumb_text)) {
    $crumb_text = '';
}
?>
<div class="breadcrumbs">
    <div class="wrapper">
        <ol>
            <li><a href="/">ホーム</a></li>
            <li><?= htmlspecialchars($crumb_text, ENT_QUOTES, 'UTF-8'); ?></li>
        </ol>
    </div>
</div>
