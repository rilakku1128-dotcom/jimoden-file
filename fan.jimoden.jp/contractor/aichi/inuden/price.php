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
// CSV「５、料金表」より
$meta_canonical = $common_site_url . 'price.php';
$meta_title = "名古屋市名東区 犬飼電気工事の換気扇交換料金表｜適正価格で総額表示";
$meta_description = "名古屋市名東区の換気扇交換「犬飼電気工事」の料金表。電気工事歴15年のプロが、浴室・トイレ・店舗・事務所の換気扇交換費用を、本体・工事費・処分費すべて込みの「適正価格（総額）」でご提示します。追加工事費も明記。";
$page_price_h1 = "犬飼電気工事　料金表";
$page_price_intro_title = "私たちは「適正価格」での総額表示をお約束します";
$page_price_intro_text = "「作業費だけ」を安く見せるような、お客様の不安を招く価格表示は一切行いません。換気扇交換は、現場の状況（ダクトの腐食や排気口の詰まりなど）により、追加工事（※）が必要となる可能性もゼロではありません。しかし、電気工事歴15年・累計1000件以上の経験を持つ私たちが、お使いの品番やお写真から「交換工事一式」の費用を事前に算出いたします。当サイトの価格は、「本体代・工事費・出張費・処分費」を全て含んだ「コミコミ総額表示」です。作業前の追加費用についても、必ずお客様にご説明し、ご納得いただいてから作業に取り掛かりますので、どうぞご安心ください。";

// カテゴリ1
$price_category_1_title = "単独換気扇";
$price_item_1_1_img = "/contractor/img/fan/FY-17C8.webp";
$price_item_1_1_img_alt = "名古屋市名東区 犬飼電気工事の換気扇交換料金：FY-17C8";
$price_item_1_1_logo = "/contractor/img/logo_panasonic.png";
$price_item_1_1_logo_alt = "Panasonic";
$price_item_1_1_model = "FY-17C8";
$price_item_1_1_price = '26,400<span>円<span>（税込）</span></span>'; // ★要確認

$price_item_1_2_img = "/contractor/img/fan/FY-24C8.webp";
$price_item_1_2_img_alt = "名古屋市名東区 犬飼電気工事の換気扇交換料金：FY-24C8";
$price_item_1_2_logo = "/contractor/img/logo_panasonic.png";
$price_item_1_2_logo_alt = "Panasonic";
$price_item_1_2_model = "FY-24C8";
$price_item_1_2_price = '28,600<span>円<span>（税込）</span></span>'; // ★要確認

$price_item_1_3_img = "/contractor/img/fan/VD-10ZC13.webp";
$price_item_1_3_img_alt = "名古屋市名東区 犬飼電気工事の換気扇交換料金：VD-10ZC14";
$price_item_1_3_logo = "/contractor/img/logo_mitsubishi.png";
$price_item_1_3_logo_alt = "MITSUBISHI";
$price_item_1_3_model = "VD-10ZC14";
$price_item_1_3_price = '26,400<span>円<span>（税込）</span></span>'; // ★要確認

$price_item_1_4_img = "/contractor/img/fan/VD-13ZC13.webp";
$price_item_1_4_img_alt = "名古屋市名東区 犬飼電気工事の換気扇交換料金：VD-13ZC14";
$price_item_1_4_logo = "/contractor/img/logo_mitsubishi.png";
$price_item_1_4_logo_alt = "MITSUBISHI";
$price_item_1_4_model = "VD-13ZC14";
$price_item_1_4_price = '27,500<span>円<span>（税込）</span></span>'; // ★要確認

$price_item_1_5_img = "/contractor/img/fan/VD-15ZC13.webp";
$price_item_1_5_img_alt = "名古屋市名東区 犬飼電気工事の換気扇交換料金：VD-15ZC14";
$price_item_1_5_logo = "/contractor/img/logo_mitsubishi.png";
$price_item_1_5_logo_alt = "MITSUBISHI";
$price_item_1_5_model = "VD-15ZC14";
$price_item_1_5_price = '33,000<span>円<span>（税込）</span></span>'; // ★要確認

// カテゴリ2
$price_category_2_title = "２室換気扇";
$price_item_2_1_img = "/contractor/img/fan/FY-24CPS8.webp";
$price_item_2_1_img_alt = "名古屋市名東区 犬飼電気工事の換気扇交換料金：FY-24CPS8";
$price_item_2_1_logo = "/contractor/img/logo_panasonic.png";
$price_item_2_1_logo_alt = "Panasonic";
$price_item_2_1_model = "FY-24CPS8";
$price_item_2_1_price = '33,000<span>円<span>（税込）</span></span>'; // ★要確認

$price_item_2_2_img = "/contractor/img/fan/VD-13ZFC13.webp";
$price_item_2_2_img_alt = "名古屋市名東区 犬飼電気工事の換気扇交換料金：VD-13ZFC14";
$price_item_2_2_logo = "/contractor/img/logo_mitsubishi.png";
$price_item_2_2_logo_alt = "MITSUBISHI";
$price_item_2_2_model = "VD-13ZFC14";
$price_item_2_2_price = '28,600<span>円<span>（税込）</span></span>'; // ★要確認

$price_item_2_3_img = "/contractor/img/fan/VD-15ZFC13.webp";
$price_item_2_3_img_alt = "名古屋市名東区 犬飼電気工事の換気扇交換料金：VD-15ZFC14";
$price_item_2_3_logo = "/contractor/img/logo_mitsubishi.png";
$price_item_2_3_logo_alt = "MITSUBISHI";
$price_item_2_3_model = "VD-15ZFC14";
$price_item_2_3_price = '30,800<span>円<span>（税込）</span></span>'; // ★要確認

// カテゴリ3
$price_category_3_title = "3室換気扇";
$price_item_3_1_img = "/contractor/img/fan/FY-24CPTS8.webp";
$price_item_3_1_img_alt = "名古屋市名東区 犬飼電気工事の換気扇交換料金：FY-24CPTS8";
$price_item_3_1_logo = "/contractor/img/logo_panasonic.png";
$price_item_3_1_logo_alt = "Panasonic";
$price_item_3_1_model = "FY-24CPTS8";
$price_item_3_1_price = '33,000<span>円<span>（税込）</span></span>'; // ★要確認

$price_item_3_2_img = "/contractor/img/fan/VD-15ZFLC13.webp";
$price_item_3_2_img_alt = "名古屋市名東区 犬飼電気工事の換気扇交換料金：VD-15ZFLC14";
$price_item_3_2_logo = "/contractor/img/logo_mitsubishi.png";
$price_item_3_2_logo_alt = "MITSUBISHI";
$price_item_3_2_model = "VD-15ZFLC14";
$price_item_3_2_price = '44,000<span>円<span>（税込）</span></span>'; // ★要確認

// カテゴリ4
$price_category_4_title = "中間ダクトファン";
$price_item_4_1_img = "/contractor/img/fan/V-18ZMC6.webp";
$price_item_4_1_img_alt = "名古屋市名東区 犬飼電気工事の換気扇交換料金：V-18ZMC6";
$price_item_4_1_logo = "/contractor/img/logo_mitsubishi.png";
$price_item_4_1_logo_alt = "MITSUBISHI";
$price_item_4_1_model = "V-18ZMC6";
$price_item_4_1_price = '66,000<span>円<span>（税込）</span></span>'; // ★要確認

// 追加工事
$price_additional_1_label = "天井開口の拡張作業（1箇所）";
$price_additional_1_price = '5,500<span>円<span>（税込）</span></span>'; // ★要確認
$price_additional_2_label = "ダクト腐食による交換（1m）";
$price_additional_2_price = '5,500<span>円<span>（税込）</span></span>'; // ★要確認
$price_additional_3_label = "ボルト吊り設置換気扇の撤去（1箇所）";
$price_additional_3_price = '11,000<span>円<span>（税込）</span></span>'; // ★要確認

// お支払い・保証
$page_price_payment_title = "お支払い方法について";
$page_price_payment_text = "工事完了後、現金または銀行振込にてお支払いをお願いしております。（※犬飼電気工事では、クレジットカード、QRコード決済、電子マネー等には対応しておりません。）";
$page_price_warranty_title = "工事保証について";
$page_price_warranty_text = "当社の施工には、安心の「5年間」の工事保証をお付けしております（製品本体はメーカー保証の1年間となります）。電気工事歴15年の経験に基づき、安全で確実な施工を行いますが、万が一の不具合にも、拠点である名古屋市名東区から迅速に対応いたします。";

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
  <link rel="canonical" href="<?php echo htmlspecialchars($meta_canonical, ENT_QUOTES, 'UTF-8'); ?>" id="meta-canonicalprice.php" />
  <title id="meta-titleprice.php"><?php echo htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($meta_description, ENT_QUOTES, 'UTF-8'); ?>" id="meta-descriptionprice.php" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="format-detection" content="telephone=no, address=no, email=no" />
  <link href="https://fan.jimoden.jp/assets/img/favicon.webp" rel="icon" />
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?php echo $css_ress; ?>?ver=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . $css_ress); ?>">
  <link rel="stylesheet" href="<?php echo $css_common; ?>?ver=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . $css_common); ?>">
  <link rel="stylesheet" href="<?php echo $css_sub; ?>?ver=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . $css_sub); ?>">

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
        "name": "料金表",
        "item": "<?php echo htmlspecialchars($meta_canonical, ENT_QUOTES, 'UTF-8'); ?>"
      }]
    }
  </script>

  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ItemList",
      "name": "換気扇交換 料金表",
      "itemListElement": [{
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_category_1_title . ' ' . $price_item_1_1_model, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_item_1_1_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_category_1_title . ' ' . $price_item_1_2_model, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_item_1_2_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_category_1_title . ' ' . $price_item_1_3_model, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_item_1_3_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_category_1_title . ' ' . $price_item_1_4_model, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_item_1_4_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_category_1_title . ' ' . $price_item_1_5_model, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_item_1_5_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_category_2_title . ' ' . $price_item_2_1_model, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_item_2_1_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_category_2_title . ' ' . $price_item_2_2_model, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_item_2_2_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_category_2_title . ' ' . $price_item_2_3_model, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_item_2_3_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_category_3_title . ' ' . $price_item_3_1_model, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_item_3_1_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_category_3_title . ' ' . $price_item_3_2_model, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_item_3_2_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_category_4_title . ' ' . $price_item_4_1_model, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_item_4_1_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_additional_1_label, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_additional_1_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_additional_2_label, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_additional_2_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        },
        {
          "@type": "Offer",
          "name": "<?php echo htmlspecialchars($price_additional_3_label, ENT_QUOTES, 'UTF-8'); ?>",
          "price": "<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $price_additional_3_price), ENT_QUOTES, 'UTF-8'); ?>",
          "priceCurrency": "JPY"
        }
      ]
    }
  </script>
</head>

<body id="price">
  <?php include '_header.php'; ?>
  <main class="contents">
    <div class="atcl-ttl">
      <h1 class="jp" id="page-price-h1price.php"><?php echo htmlspecialchars($page_price_h1, ENT_QUOTES, 'UTF-8'); ?></h1>
      <p class="en">price</p>
    </div>
    <?php include '_coverage_area.php'; ?>
    <div class="price-intro">
      <h2 class="title" id="page-price-intro-titleprice.php"><?php echo htmlspecialchars($page_price_intro_title, ENT_QUOTES, 'UTF-8'); ?></h2>
      <p class="text" id="page-price-intro-textprice.php"><?php echo nl2br(htmlspecialchars($page_price_intro_text, ENT_QUOTES, 'UTF-8')); ?></p>
    </div>
    <?php include '_staff_info.php'; ?>

    <div class="price-normal">
      <h2 class="atcl-sub-ttl">標準工事費<span>（換気扇本体＋出張費＋工事費＋処分費）</span></h2>
      <div class="category-wrap">
        <h3 class="category-ttl" id="price-category-1-titleprice.php"><?php echo htmlspecialchars($price_category_1_title, ENT_QUOTES, 'UTF-8'); ?></h3>
        <div class="price-table normal">
          <div class="row">
            <div><img src="<?php echo htmlspecialchars($price_item_1_1_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_1_1_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-1-1-imgprice.php" /></div>
            <div><img src="<?php echo htmlspecialchars($price_item_1_1_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_1_1_logo_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-1-1-logoprice.php" /></div>
            <div id="price-item-1-1-modelprice.php"><?php echo htmlspecialchars($price_item_1_1_model, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-item-1-1-priceprice.php"><?php echo $price_item_1_1_price; // HTMLタグを含む
                                                                  ?></div>
          </div>
          <div class="row">
            <div><img src="<?php echo htmlspecialchars($price_item_1_2_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_1_2_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-1-2-imgprice.php" /></div>
            <div><img src="<?php echo htmlspecialchars($price_item_1_2_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_1_2_logo_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-1-2-logoprice.php" /></div>
            <div id="price-item-1-2-modelprice.php"><?php echo htmlspecialchars($price_item_1_2_model, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-item-1-2-priceprice.php"><?php echo $price_item_1_2_price; // HTMLタグを含む
                                                                  ?></div>
          </div>
          <div class="row">
            <div><img src="<?php echo htmlspecialchars($price_item_1_3_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_1_3_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-1-3-imgprice.php" /></div>
            <div><img src="<?php echo htmlspecialchars($price_item_1_3_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_1_3_logo_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-1-3-logoprice.php" /></div>
            <div id="price-item-1-3-modelprice.php"><?php echo htmlspecialchars($price_item_1_3_model, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-item-1-3-priceprice.php"><?php echo $price_item_1_3_price; // HTMLタグを含む
                                                                  ?></div>
          </div>
          <div class="row">
            <div><img src="<?php echo htmlspecialchars($price_item_1_4_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_1_4_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-1-4-imgprice.php" /></div>
            <div><img src="<?php echo htmlspecialchars($price_item_1_4_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_1_4_logo_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-1-4-logoprice.php" /></div>
            <div id="price-item-1-4-modelprice.php"><?php echo htmlspecialchars($price_item_1_4_model, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-item-1-4-priceprice.php"><?php echo $price_item_1_4_price; // HTMLタグを含む
                                                                  ?></div>
          </div>
          <div class="row">
            <div><img src="<?php echo htmlspecialchars($price_item_1_5_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_1_5_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-1-5-imgprice.php" /></div>
            <div><img src="<?php echo htmlspecialchars($price_item_1_5_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_1_5_logo_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-1-5-logoprice.php" /></div>
            <div id="price-item-1-5-modelprice.php"><?php echo htmlspecialchars($price_item_1_5_model, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-item-1-5-priceprice.php"><?php echo $price_item_1_5_price; // HTMLタグを含む
                                                                  ?></div>
          </div>
        </div>
        <h3 class="category-ttl" id="price-category-2-titleprice.php"><?php echo htmlspecialchars($price_category_2_title, ENT_QUOTES, 'UTF-8'); ?></h3>
        <div class="price-table normal">
          <div class="row">
            <div><img src="<?php echo htmlspecialchars($price_item_2_1_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_2_1_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-2-1-imgprice.php" /></div>
            <div><img src="<?php echo htmlspecialchars($price_item_2_1_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_2_1_logo_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-2-1-logoprice.php" /></div>
            <div id="price-item-2-1-modelprice.php"><?php echo htmlspecialchars($price_item_2_1_model, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-item-2-1-priceprice.php"><?php echo $price_item_2_1_price; // HTMLタグを含む
                                                                  ?></div>
          </div>
          <div class="row">
            <div><img src="<?php echo htmlspecialchars($price_item_2_2_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_2_2_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-2-2-imgprice.php" /></div>
            <div><img src="<?php echo htmlspecialchars($price_item_2_2_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_2_2_logo_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-2-2-logoprice.php" /></div>
            <div id="price-item-2-2-modelprice.php"><?php echo htmlspecialchars($price_item_2_2_model, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-item-2-2-priceprice.php"><?php echo $price_item_2_2_price; // HTMLタグを含む
                                                                  ?></div>
          </div>
          <div class="row">
            <div><img src="<?php echo htmlspecialchars($price_item_2_3_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_2_3_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-2-3-imgprice.php" /></div>
            <div><img src="<?php echo htmlspecialchars($price_item_2_3_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_2_3_logo_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-2-3-logoprice.php" /></div>
            <div id="price-item-2-3-modelprice.php"><?php echo htmlspecialchars($price_item_2_3_model, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-item-2-3-priceprice.php"><?php echo $price_item_2_3_price; // HTMLタグを含む
                                                                  ?></div>
          </div>
        </div>
        <h3 class="category-ttl" id="price-category-3-titleprice.php"><?php echo htmlspecialchars($price_category_3_title, ENT_QUOTES, 'UTF-8'); ?></h3>
        <div class="price-table normal">
          <div class="row">
            <div><img src="<?php echo htmlspecialchars($price_item_3_1_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_3_1_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-3-1-imgprice.php" /></div>
            <div><img src="<?php echo htmlspecialchars($price_item_3_1_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_3_1_logo_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-3-1-logoprice.php" /></div>
            <div id="price-item-3-1-modelprice.php"><?php echo htmlspecialchars($price_item_3_1_model, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-item-3-1-priceprice.php"><?php echo $price_item_3_1_price; // HTMLタグを含む
                                                                  ?></div>
          </div>
          <div class="row">
            <div><img src="<?php echo htmlspecialchars($price_item_3_2_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_3_2_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-3-2-imgprice.php" /></div>
            <div><img src="<?php echo htmlspecialchars($price_item_3_2_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_3_2_logo_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-3-2-logoprice.php" /></div>
            <div id="price-item-3-2-modelprice.php"><?php echo htmlspecialchars($price_item_3_2_model, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-item-3-2-priceprice.php"><?php echo $price_item_3_2_price; // HTMLタグを含む
                                                                  ?></div>
          </div>
        </div>
        <h3 class="category-ttl" id="price-category-4-titleprice.php"><?php echo htmlspecialchars($price_category_4_title, ENT_QUOTES, 'UTF-8'); ?></h3>
        <div class="price-table normal">
          <div class="row">
            <div><img src="<?php echo htmlspecialchars($price_item_4_1_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_4_1_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-4-1-imgprice.php" /></div>
            <div><img src="<?php echo htmlspecialchars($price_item_4_1_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($price_item_4_1_logo_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="price-item-4-1-logoprice.php" /></div>
            <div id="price-item-4-1-modelprice.php"><?php echo htmlspecialchars($price_item_4_1_model, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-item-4-1-priceprice.php"><?php echo $price_item_4_1_price; // HTMLタグを含む
                                                                  ?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="price-additional">
      <h2 class="atcl-sub-ttl">追加工事費</h2>
      <div class="wrap">
        <div class="price-table additional">
          <div class="row">
            <div id="price-additional-1-label"><?php echo htmlspecialchars($price_additional_1_label, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-additional-1-price"><?php echo $price_additional_1_price; // HTMLタグを含む
                                                              ?></div>
          </div>
          <div class="row">
            <div id="price-additional-2-label"><?php echo htmlspecialchars($price_additional_2_label, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-additional-2-price"><?php echo $price_additional_2_price; // HTMLタグを含む
                                                              ?></div>
          </div>
          <div class="row">
            <div id="price-additional-3-label"><?php echo htmlspecialchars($price_additional_3_label, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="price" id="price-additional-3-price"><?php echo $price_additional_3_price; // HTMLタグを含む
                                                              ?></div>
          </div>
        </div>
      </div>
    </div>

    <section class="guarantee">
      <div class="outer">
        <div class="content">
          <h2 class="title" id="page-price-payment-titleprice.php"><?php echo htmlspecialchars($page_price_payment_title, ENT_QUOTES, 'UTF-8'); ?></h2>
          <p class="text" id="page-price-payment-textprice.php"><?php echo htmlspecialchars($page_price_payment_text, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <div class="content">
          <h2 class="title" id="page-price-warranty-titleprice.php"><?php echo htmlspecialchars($page_price_warranty_title, ENT_QUOTES, 'UTF-8'); ?></h2>
          <p class="text" id="page-price-warranty-textprice.php"><?php echo htmlspecialchars($page_price_warranty_text, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
      </div>
    </section>

    <?php include '_lead_contact.php'; ?>
  </main>
  <?php include '_footer.php'; ?>
</body>

</html>
