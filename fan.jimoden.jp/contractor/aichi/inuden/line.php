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
// CSV「９、ＬＩＮＥページ」より
$meta_canonical = $common_site_url . 'line.php';
$meta_title = "LINEで簡単お見積り｜犬飼電気工事（名古屋市名東区）｜適正価格";
$meta_description = "名古屋市名東区「犬飼電気工事」のLINE見積りは簡単・便利です。写真を送るだけで、電気工事歴15年のプロ（代表：犬飼）が「適正価格」で迅速に費用をご提示。来店不要です。対応エリア：名東区、東区、千種区、守山区、北区、尾張旭市、長久手市、瀬戸市。";
$page_line_h1 = "LINEで簡単お見積り";
$page_line_promise_title = "犬飼電気工事 安心のお約束";
$page_line_promise_list = '<ul class="promise-list" id="page-line-promise-list"> <li>1.LINEでのご相談は、24時間受け付けております。（ご返信は営業時間内となります）</li> <li>2.お見積もりは無料です。（※対応エリア内の場合）ご納得いただけない場合、費用は一切発生しません。</li> <li>3.電気工事歴15年・累計1000件超の自社担当者が、「適正価格」で責任を持って対応します。下請け任せにはいたしません。</li> <li>4.お客様の個人情報を厳守します。</li> </ul>';

$page_line_intro_text = 'LINE公式アカウントからの無料お見積りは非常に簡単です！<br class="br-pc" />ご不明点のご相談だけでも、お気軽にお問い合わせください。';
$page_line_friend_link = "https://lin.ee/tmwB9Jn"; // ★要確認
$page_line_qr_img = "img/qr.png"; // ★要確認
$page_line_qr_img_alt = "名古屋市名東区 犬飼電気工事の公式LINE問い合わせ用QRコード";

$page_line_pic_guide_text = '犬飼電気工事のLINE見積りは、電気工事歴15年・店舗や事務所工事で培ったプロ（代表：犬飼）が、お客様の状況を正確に把握するために、お写真のご協力をお願いしております。<br />すべて揃わなくても、品番（型番）だけで判断できる場合もございます。もし撮影が難しい場合でもご安心ください。まずはLINEのトークで「現地調査希望」とそのままお送りいただければ、代表の犬飼、または自社スタッフが無料で現地調査（適正価格のお見積り）に伺います。';
$page_line_accordion_1_text = '【浴室換気扇の場合】<br />犬飼電気工事が正確な状況把握と「適正価格」でのお見積りを迅速に提出するために、以下の<span>4点</span>のお写真のご協力をお願いしております。撮影後、このままLINEのトーク画面に送信してください。';
$page_line_accordion_2_text = '【トイレ換気扇の場合】<br />名古屋市名東区を中心に施工する犬飼電気工事が、最適な機種を選定するために、以下の<span>3点</span>のお写真をご送付いただけますと、お見積りが大変スムーズです。';
$page_line_accordion_3_text = '【天井内ダクトファンの場合】<br />このタイプは電気工事士の専門知識（15年の経験）が特に必要です。代表の犬飼が正確に判断いたしますので、可能な範囲で以下の<span>4点</span>のお写真をLINEのトークに添付してください。';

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
  <link rel="canonical" href="<?php echo htmlspecialchars($meta_canonical, ENT_QUOTES, 'UTF-8'); ?>" id="meta-canonicalline.php" />
  <title id="meta-titleline.php"><?php echo htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($meta_description, ENT_QUOTES, 'UTF-8'); ?>" id="meta-descriptionline.php" />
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
        "name": "LINEで簡単お見積り",
        "item": "<?php echo htmlspecialchars($meta_canonical, ENT_QUOTES, 'UTF-8'); ?>"
      }]
    }
  </script>
</head>

<body id="line">
  <?php include '_header.php'; ?>
  <main class="contents">
    <div class="atcl-ttl">
      <h1 class="jp" id="page-line-h1line.php"><?php echo htmlspecialchars($page_line_h1, ENT_QUOTES, 'UTF-8'); ?></h1>
      <p class="en">contact</p>
    </div>
    <?php include '_coverage_area.php'; ?>
    <div class="promise-for-relief">
      <div class="outer">
        <p class="promise-title" id="page-line-promise-titleline.php"><?php echo htmlspecialchars($page_line_promise_title, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php echo $page_line_promise_list; // HTMLタグを含む
        ?>
      </div>
    </div>

    <div class="staff-comment">
      <p class="comment">お気軽にお問い合わせください！</p>
      <div class="staff">
        <p class="avatar"><img src="<?php echo htmlspecialchars($common_rep_avatar_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($common_rep_avatar_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="page-line-rep-avatar-imgline.php" /></p>
        <p class="name" id="page-line-rep-name-arealine.php"><?php echo $common_rep_name_area; // HTMLタグを含む
                                                              ?></p>
      </div>
    </div>

    <div class="contact-line">
      <h2 class="atcl-sub-ttl">公式LINE</h2>
      <div class="line-detail">
        <p id="page-line-intro-textline.php"><?php echo $page_line_intro_text; // HTMLタグを含む
                                              ?></p>
        <p class="lead-line-friend">まずは友だち追加をお願いします！</p>
        <div class="btn-line-friend"><a href="<?php echo htmlspecialchars($page_line_friend_link, ENT_QUOTES, 'UTF-8'); ?>" id="page-line-friend-linkline.php">友だち追加</a></div>
        <div class="qr-code"><img src="<?php echo htmlspecialchars($page_line_qr_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($page_line_qr_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="page-line-qr-imgline.php" /></div>
      </div>

      <div class="pic-guide">
        <div class="wrapper">
          <div class="balloon">
            <p class="ttl">現在の設置状況の写真だけで、<br class="br-sp" />オンライン見積りができます！</p>
            <p class="text" id="page-line-pic-guide-textline.php"><?php echo $page_line_pic_guide_text; // HTMLタグを含む
                                                                  ?></p>
          </div>
        </div>
        <div class="howto-take-pics">
          <h2 class="ttl">写真の撮り方<span>（タップすると開きます）</span></h2>

          <div class="accordion-item">
            <div class="accordion-title js-accordion-title">
              <p>浴室換気扇</p>
              <span class="toggle-mark js-toggle-mark">＋</span>
            </div>
            <div class="accordion-content js-accordion-content">
              <p class="text-lead" id="page-line-accordion-1-textline.php"><?php echo $page_line_accordion_1_text; // HTMLタグを含む
                                                                            ?></p>
              <ul class="pic-list">
                <li class="pic-item">
                  <dl>
                    <dt class="place">1.天井全体</dt>
                    <dd class="image"><img src="/contractor/img/photo/photo-for-estimate01.webp" alt="天井全体" loading="lazy" /></dd>
                    <dd class="text">なるべく広く</dd>
                  </dl>
                </li>
                <li class="pic-item">
                  <dl>
                    <dt class="place">2.換気扇本体</dt>
                    <dd class="image"><img src="/contractor/img/photo/photo-for-estimate02.webp" alt="換気扇本体" loading="lazy" /></dd>
                    <dd class="text">なるべく広く</Ddd>
                  </dl>
                </li>
                <li class="pic-item">
                  <dl>
                    <dt class="place">3.換気扇品番</dt>
                    <dd class="image"><img src="/contractor/img/photo/photo-for-estimate03.webp" alt="換気扇品番" loading="lazy" /></dd>
                    <dd class="text">カバー表面またはカバーを取った本体に記載があります</dd>
                  </dl>
                </li>
                <li class="pic-item">
                  <dl>
                    <dt class="place">4.天井内設置状況</dt>
                    <dd class="image"><img src="/contractor/img/photo/photo-for-estimate04.webp" alt="天井内設置状況" loading="lazy" /></dd>
                    <dd class="text">浴室の点検口から<br />※無理はなさらずに！</dd>
                  </dl>
                </li>
              </ul>
            </div>
          </div>
          <div class="accordion-item toilet">
            <div class="accordion-title js-accordion-title">
              <p>トイレ換気扇</p>
              <span class="toggle-mark js-toggle-mark">＋</span>
            </div>
            <div class="accordion-content js-accordion-content">
              <p class="text-lead" id="page-line-accordion-2-textline.php"><?php echo $page_line_accordion_2_text; // HTMLタグを含む
                                                                            ?></p>
              <ul class="pic-list">
                <li class="pic-item">
                  <dl>
                    <dt class="place">1.換気扇本体</dt>
                    <dd class="image"><img src="/contractor/img/photo/photo-for-estimate05.webp" alt="換気扇本体" loading="lazy" /></dd>
                    <dd class="text">なるべく近く</dd>
                  </dl>
                </li>
                <li class="pic-item">
                  <dl>
                    <dt class="place">2.カバーを取った画像</dt>
                    <dd class="image"><img src="/contractor/img/photo/photo-for-estimate06.webp" alt="カバーを取った画像" loading="lazy" /></dd>
                    <dd class="text">なるべく近く</dd>
                  </dl>
                </li>
                <li class="pic-item">
                  <dl>
                    <dt class="place">3.換気扇品番</dt>
                    <dd class="image"><img src="/contractor/img/photo/photo-for-estimate07.webp" alt="換気扇品番" loading="lazy" /></dd>
                    <dd class="text">換気扇本体の底面、側面に銘板があります</dd>
                  </dl>
                </li>
              </ul>
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-title js-accordion-title">
              <p>天井内に設置のダクトファン</p>
              <span class="toggle-mark js-toggle-mark">＋</span>
            </div>
            <div class="accordion-content js-accordion-content">
              <p class="text-lead" id="page-line-accordion-3-textline.php"><?php echo $page_line_accordion_3_text; // HTMLタグを含む
                                                                            ?></p>
              <ul class="pic-list">
                <li class="pic-item">
                  <dl>
                    <dt class="place">1.天井全体</dt>
                    <dd class="image"><img src="/contractor/img/photo/photo-for-estimate08.webp" alt="天井全体" loading="lazy" /></dd>
                    <dd class="text">換気口が設置されている場合は不要です</dd>
                  </dl>
                </li>
                <li class="pic-item">
                  <dl>
                    <dt class="place">2.天井内設置状況</dt>
                    <dd class="image"><img src="/contractor/img/photo/photo-for-estimate09.webp" alt="天井内設置状況" loading="lazy" /></dd>
                    <dd class="text">なるべく広く</dd>
                  </dl>
                </li>
                <li class="pic-item">
                  <dl>
                    <dt class="place">3.中間ダクトファン品番</dt>
                    <dd class="image"><img src="/contractor/img/photo/photo-for-estimate10.webp" alt="中間ダクトファン品番" loading="lazy" /></dd>
                    <dd class="text">換気扇本体の底面、側面に銘板があります</dd>
                  </dl>
                </li>
                <li class="pic-item">
                  <dl>
                    <dt class="place">4.浴室乾燥機品番</dt>
                    <dd class="image"><img src="/contractor/img/photo/photo-for-estimate11.webp" alt="浴室乾燥機品番" loading="lazy" /></dd>
                    <dd class="text">換気口が設置されている場合は不要です</dd>
                  </dl>
                </li>
              </ul>
              <div class="text-alert">
                <p>※基本的にダクトファンの見積もりには現地調査が必要となるため、オンライン見積もりは概算となります。（設置状況によりかなり難工事となる場合があるため）</p>
                <p>※品番不明な場合や撮れない画像がありましても構いません。</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
  <?php include '_footer.php'; ?>
</body>

</html>
