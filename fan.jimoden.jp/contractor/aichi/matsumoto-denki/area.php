<?php
/*
 * ===================================================================
 * 1. 共通設定ファイルの読み込み
 * ===================================================================
 */
include '_config.php';

/*
 * ===================================================================
 * 2. このページ固有のCSV（スプレッドシート）情報の読み込み
 * ===================================================================
 */

// CSV「７、対応エリアページ」より
$meta_canonical = $common_site_url . 'area.php';
$meta_title = "工事対応エリア｜名古屋市緑区の換気扇交換業者｜松本電気工事";
$meta_description = "名古屋市緑区の換気扇交換『松本電気工事』の工事対応エリア。名古屋市緑区・天白区、瑞穂区、中区、中村区、昭和区、西区、日進市、東郷町、みよし市へ、電気工事歴8年の代表（松本）が責任を持って伺います。";
$page_area_h1 = "工事対応エリア";
$page_area_list_block = '<div class="area-list" id="page-area-list-block"><p class="atcl-sub-ttl">愛知県</s_p><dl><dt>た行</dt><dd>東郷町</dd><dt>な行</dt><dd>名古屋市（緑区・天白区・瑞穂区・中区・中村区・昭和区・西区）・日進市</dd><dt>ま行</dt><dd>みよし市</dd></dl></div>';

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
  <meta charset="utf-8" />
  <meta name="robots" content="noindex" />
  <link rel="canonical" href="<?php echo htmlspecialchars($meta_canonical, ENT_QUOTES, 'UTF-8'); ?>" id="meta-canonical" />
  <title id="meta-title"><?php echo htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($meta_description, ENT_QUOTES, 'UTF-8'); ?>" id="meta-description" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="format-detection" content="telephone=no, address=no, email=no" />
  <link href="https://fan.jimoden.jp/assets/img/favicon.webp" rel="icon" />
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet" />

  <link href="/assets/css/ress.min.css" rel="stylesheet" />
  <link href="/contractor/css/common.css?ver=2.0" rel="stylesheet" />
  <link href="/contractor/css/sub.css?ver=2.0" rel="stylesheet" />

  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Electrician",
      "name": "<?php echo htmlspecialchars($common_company_name, ENT_QUOTES, 'UTF-8'); ?>",
      "image": "<?php echo htmlspecialchars($common_logo_url, ENT_QUOTES, 'UTF-8'); ?>",
      "@id": "<?php echo htmlspecialchars($common_site_url, ENT_QUOTES, 'UTF-8'); ?>",
      "url": "<?php echo htmlspecialchars($common_site_url, ENT_QUOTES, 'UTF-8'); ?>",
      "priceRange": "¥¥",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo htmlspecialchars($common_street_address, ENT_QUOTES, 'UTF-8'); ?>",
        "addressLocality": "<?php echo htmlspecialchars($common_address_locality, ENT_QUOTES, 'UTF-8'); ?>",
        "addressRegion": "愛知県",
        "postalCode": "<?php echo htmlspecialchars($common_postal_code, ENT_QUOTES, 'UTF-8'); ?>",
        "addressCountry": "JP"
      },
      "areaServed": [
        <?php echo $area_served_json; // _config.php で自動生成されたJSON
        ?>
      ]
      <?php if ($has_phone && !empty($common_tel)): // 電話ありの場合のみ出力
      ?>,
        "telephone": "<?php echo htmlspecialchars($common_tel, ENT_QUOTES, 'UTF-8'); ?>"
      <?php endif; ?>
    }
  </script>

  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [{
        "@type": "ListItem",
        "position": 1,
        "name": "ホーム",
        "item": "<?php echo htmlspecialchars($common_site_url, ENT_QUOTES, 'UTF-8'); ?>"
      }, {
        "@type": "ListItem",
        "position": 2,
        "name": "対応エリア",
        "item": "<?php echo htmlspecialchars($meta_canonical, ENT_QUOTES, 'UTF-8'); ?>"
      }]
    }
  </script>
</head>

<body id="area">

  <?php include '_header.php'; ?>

  <main class="contents">
    <div class="atcl-ttl">
      <h1 class="jp" id="page-area-h1"><?php echo htmlspecialchars($page_area_h1, ENT_QUOTES, 'UTF-8'); ?></h1>
      <p class="en">area</p>
    </div>

    <?php echo $page_area_list_block; ?>

    <?php include '_lead_contact.php'; ?>

  </main>

  <?php include '_footer.php'; ?>

</body>

</html>
