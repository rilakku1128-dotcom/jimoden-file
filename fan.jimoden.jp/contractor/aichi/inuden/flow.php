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
// CSV「８、工事の流れページ」より
$meta_canonical = $common_site_url . 'flow.php';
$meta_title = "換気扇交換工事の流れ（無料見積り）｜犬飼電気工事（名古屋市名東区）";
$meta_description = "名古屋市名東区「犬飼電気工事」の工事の流れ。電気工事歴15年のプロが、お問い合せから適正価格での無料見積もり、工事完了、お支払い（現金・振込）まで5ステップで分かりやすくご説明します。";
$page_flow_h1 = "工事までの流れ";
$page_flow_step1_text = '換気扇の異音や吸い込み不良、その他電気設備のことでお困りごとはございませんか？犬飼電気工事では、LINEまたはメールで無料相談を受け付けております。<br /><br />スムーズな「適正価格」のお見積りのため、可能であれば現在ご使用中の換気扇の品番（型番）や設置状況が分かるお写真（浴室全体、換気扇本体など）をお送りいただけますと幸いです。「天井に点検口がない」「古いマンションの換気扇」といった簡単な情報でも、15年の経験を持つプロが判断いたします。もちろん、写真撮影が難しい場合でもご安心ください。まずは「現地調査希望」と添えて、お気軽にお問い合わせください。';

$page_flow_step2_text = 'お客様からお送りいただいた情報（品番、お写真）を基に、犬飼電気工事の担当者が「本体代＋標準工事費＋処分費」を全て含んだ「総額コミコミ価格」のお見積りを迅速にお知らせいたします。<br /><br />ただし、店舗・事務所の大型設備、天井裏に本体が隠れている中間ダクトファン、その他特殊な設置状況（古い工法など）が予想される場合は、写真だけでは正確な判断が難しいケースがございます。この場合は、正確な費用提示のために無料の現地調査をお願いする場合がございますが、お客様のご都合を最優先に日程を調整いたします。';

$page_flow_step3_text = 'ご提示したお見積り金額と工事内容に十分ご納得いただけましたら、正式なご依頼（ご契約）となります。<br /><br />この段階で、お客様のご希望される工事日をいくつかお伺いし、具体的な工事日程を確定させていただきます。お見積り内容についてご不明な点があれば、ご契約前のこの時点で何度でもご質問ください。犬飼電気工事は、お客様のご不安を解消しないまま、無理な営業やご契約を迫ることは一切ございませんのでご安心ください。';

$page_flow_step4_text = 'お約束した工事日時に、代表の犬飼 孝則（または当社の有資格スタッフ）がお伺いいたします。<br /><br />作業開始前に、改めて工事内容と手順についてご説明し、お客様の大切なご自宅・施設が汚れないよう、作業場所（浴室やトイレなど）の床や壁を丁寧に養生（ようじょう）します。電気工事歴15年の経験に基づき、安全を最優先に作業を進め、一般的な換気扇交換であれば、作業時間は約1時間半～2時間程度で完了いたします。作業完了後、新しい換気扇が正常に動作するか、お客様とご一緒に最終確認を行います。';

$page_flow_step5_text = '全ての作業が完了し、お客様に新しい換気扇の動作をご確認いただき、ご納得いただけた後で、お支払いをお願いしております。<br /><br />お支払い方法は、工事当日に担当者への「現金」でのお支払い、または後日の「銀行振込」に対応しております。（※領収書は当日その場で発行、またはお振込確認後に郵送いたしますので、お気軽にお申し付けください）。';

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
        "name": "工事までの流れ",
        "item": "<?php echo htmlspecialchars($meta_canonical, ENT_QUOTES, 'UTF-8'); ?>"
      }]
    }
  </script>

  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "HowTo",
      "name": "<?php echo htmlspecialchars($page_flow_h1, ENT_QUOTES, 'UTF-8'); ?>",
      "description": "<?php echo htmlspecialchars(strip_tags($meta_description), ENT_QUOTES, 'UTF-8'); // meta descriptionからHTMLタグを除去して使用
                      ?>",
      "step": [{
          "@type": "HowToStep",
          "name": "お問合せ（無料）",
          "text": "<?php echo htmlspecialchars(strip_tags($page_flow_step1_text), ENT_QUOTES, 'UTF-8'); // HTMLタグを除去
                    ?>",
          "url": "<?php echo htmlspecialchars($common_site_url . 'contact.php', ENT_QUOTES, 'UTF-8'); ?>",
          https: //fan.jimoden.jp/contractor/img/step01.webp"
        },
        {
          "@type": "HowToStep",
          "name": "お見積り・ご提案（無料）",
          "text": "<?php echo htmlspecialchars(strip_tags($page_flow_step2_text), ENT_QUOTES, 'UTF-8'); // HTMLタグを除去
                    ?>",
          https: //fan.jimoden.jp/contractor/img/step02.webp"
        },
        {
          "@type": "HowToStep",
          "name": "ご契約",
          "text": "<?php echo htmlspecialchars(strip_tags($page_flow_step3_text), ENT_QUOTES, 'UTF-8'); // HTMLタグを除去
                    ?>",
          https: //fan.jimoden.jp/contractor/img/step03.webp"
        },
        {
          "@type": "HowToStep",
          "name": "工事日決定→工事",
          "text": "<?php echo htmlspecialchars(strip_tags($page_flow_step4_text), ENT_QUOTES, 'UTF-8'); // HTMLタグを除去
                    ?>",
          https: //fan.jimoden.jp/contractor/img/step04.webp"
        },
        {
          "@type": "HowToStep",
          "name": "お支払い",
          "text": "<?php echo htmlspecialchars(strip_tags($page_flow_step5_text), ENT_QUOTES, 'UTF-8'); // HTMLタグを除去
                    ?>"
        }
      ]
    }
  </script>
</head>

<body id="flow">

  <?php include '_header.php'; ?>

  <main class="contents">
    <div class="atcl-ttl">
      <h1 class="jp" id="page-flow-h1"><?php echo htmlspecialchars($page_flow_h1, ENT_QUOTES, 'UTF-8'); ?></h1>
      <p class="en">flow</p>
    </div>

    <?php include '_coverage_area.php'; ?>

    <?php include '_staff_info.php'; ?>

    <div class="step-contents">
      <div class="step-container">
        <h2 class="ttl">
          <p class="order">1</p>
          <p class="label">お問合せ</p>
          <span class="free">無料</span>
        </h2>
        <div class="detail">
          <p id="page-flow-step1-text"><?php echo $page_flow_step1_text; // HTMLタグ(<br>)を含む
                                        ?></p>
          <div class="img-step"><img src="/contractor/img/step01.webp" loading="lazy" /></div>
        </div>
      </div>
      <div class="step-container">
        <h2 class="ttl">
          <p class="order">2</p>
          <p class="label">お見積り・ご提案</p>
          <span class="free">無料</span>
        </h2>
        <div class="detail">
          <p id="page-flow-step2-text"><?php echo $page_flow_step2_text; // HTMLタグ(<br>)を含む
                                        ?></p>
          <div class="img-step"><img src="/contractor/img/step02.webp" loading="lazy" /></div>
        </div>
      </div>
      <div class="step-container">
        <h2 class="ttl">
          <p class="order">3</p>
          <p class="label">ご契約</p>
        </h2>
        <div class="detail">
          <p id="page-flow-step3-text"><?php echo $page_flow_step3_text; // HTMLタグ(<br>)を含む
                                        ?></p>
          <div class="img-step"><img src="/contractor/img/step03.webp" loading="lazy" /></div>
        </div>
      </div>
      <div class="step-container">
        <h2 class="ttl">
          <p class="order">4</p>
          <p class="label">工事日決定→工事</p>
        </h2>
        <div class="detail">
          <p id="page-flow-step4-text"><?php echo $page_flow_step4_text; // HTMLタグ(<br>)を含む
                                        ?></p>
          <div class="img-step"><img src="/contractor/img/step04.webp" loading="lazy" /></div>
        </div>
      </div>
      <div class="step-container step5">
        <h2 class="ttl">
          <p class="order">5</p>
          <p class="label">お支払い</p>
        </h2>
        <div class="detail">
          <p id="page-flow-step5-text"><?php echo $page_flow_step5_text; // HTMLタグ(<br>)を含む
                                        ?></p>
        </div>
      </div>
    </div>

    <?php include '_lead_contact.php'; ?>

  </main>

  <?php include '_footer.php'; ?>

</body>

</html>
