<?php
/*
 * ===================================================================
 * 1. 共通設定ファイルの読み込み
 * ===================================================================
 */
include '_config.php';

$meta_canonical = $common_site_url; // 正規URL（トップページを指す）
$meta_title = "お問い合わせ完了｜" . $common_company_name; // _config.php から事業者名を取得

?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <script>
    if (location.hostname === "fan.jimoden.jp") {
      window.dataLayer = window.dataLayer || [];

      function gtag() {
        dataLayer.push(arguments);
      }
      gtag("js", new Date());
      gtag("config", "G-MHS1PL3QDC");
    }
  </script>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <meta name="robots" content="noindex" />

  <link href="https://fan.jimoden.jp/assets/img/favicon.webp" rel="icon" />
  <link rel="canonical" href="<?php echo htmlspecialchars($meta_canonical, ENT_QUOTES, 'UTF-8'); ?>" />
  <title id="meta-title"><?php echo htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?></title>

  <style>
    html {
      padding-top: 30px;
      font-family: sans-serif;
      line-height: 1.6;
    }

    a.btn-back {
      border-radius: 30px;
      line-height: 60px;
      font-size: 20px;
      font-weight: bold;
      text-align: center;
      height: 60px;
      width: 100%;
      max-width: 300px;
      display: inline-block;
      text-decoration: none;
      background: #004986;
      /* (common.css の --color-main を想定) */
      color: white;
    }

    @media (hover: hover) and (pointer: fine) {
      a.btn-back:hover {
        opacity: 0.7;
        transition: 0.3s;
      }
    }
  </style>
</head>

<body>
  <div align="center">

    <p>送信ありがとうございました。<br />
      送信は正常に完了しました。</p>

    <br /><br />

    <a href="<?php echo htmlspecialchars($common_site_url, ENT_QUOTES, 'UTF-8'); ?>" class="btn-back" id="page-complete-back-to-top">トップページへ戻る</a>

  </div>
</body>

</html>
