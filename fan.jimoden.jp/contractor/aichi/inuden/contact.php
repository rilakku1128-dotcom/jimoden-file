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
$meta_canonical = $common_site_url . 'flow.php';
$meta_title = "お問い合わせ（メール）｜犬飼電気工事（名古屋市名東区）｜適正価格";
$meta_description = "名古屋市名東区「犬飼電気工事」へのお問合せ・無料お見積りページです。電気工事歴15年のプロ（代表：犬飼）が、LINE・メールで適正価格のお見積りを迅速にご提示します。しつこい営業は一切なし。対応エリア：名東区、東区、千種区など。";
$page_contact_promise_title = "犬飼電気工事 安心のお約束";
$page_contact_promise_list = '<ul class="promise-list" id="page-contact-promise-list"> <li>1.ご納得いただく前の、しつこい営業電話などは一切いたしません。</li> <li>2.お見積もりは無料です。（※対応エリア内の場合）内容にご納得いただけない限り、費用は一切発生しません。</li> <li>3.電気工事歴15年・累計1000件超の自社担当者が、「適正価格」で責任を持って対応します。下請け任せにはいたしません。</li> <li>4.お客様の個人情報を厳守します。</li> </ul>';

// 電話情報：$has_phone = false の場合表示されません
$page_contact_tel_number = "090-2943-1541";
$page_contact_tel_hours = "受付時間 9:00-17:00<br>（土日祝は除く）";
$page_contact_tel_link = "tel:090-2943-1541";
$page_contact_tel_annotation = "※メール・LINEでのお見積もりは24時間受付中です。<br>※作業中や移動中など、お電話に出られない場合がございます。";

$page_contact_pic_guide_text = '犬飼電気工事では、電気工事歴15年のプロ（代表：犬飼）が、お客様の状況を正確に把握するため、写真でのオンライン見積り（適正価格）を推奨しております。<br />すべて揃わなくても、品番（型番）だけで判断できる場合もございます。撮影が難しい場合はもちろん写真なしでも構いません。その際は、代表の犬飼、または自社スタッフが無料で現地調査に伺いますので、まずは下記のメールフォームにて「現地調査希望」とご入力ください。';
$page_contact_accordion_1_text = '【浴室換気扇の場合】<br />犬飼電気工事が正確な状況把握と「適正価格」でのお見積りを迅速に提出するために、以下の<span>4点</span>のお写真のご協力をお願いしております。撮影後、本ページのメールフォームにある「ファイルを選択」ボタンから添付してください。';
$page_contact_accordion_2_text = '【トイレ換気扇の場合】<br />名古屋市名東区を中心に施工する犬飼電気工事が、最適な機種を選定するために、以下の<span>3点</span>のお写真をご送付いただけますと、お見積りが大変スムーズです。';
$page_contact_accordion_3_text = '【天井内ダクトファンの場合】<br />このタイプは電気工事士の専門知識（15年の経験）が特に必要です。代表の犬飼が正確に判断いたしますので、可能な範囲で以下の<span>4点</span>のお写真をメールフォームに添付してください。';
$page_contact_form_action = "mail.php";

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
        "name": "<?php echo $has_phone ? '電話・メールでのお問合せ' : 'メールでのお問合せ'; // $has_phone で自動切替
                  ?>",
        "item": "<?php echo htmlspecialchars($meta_canonical, ENT_QUOTES, 'UTF-8'); ?>"
      }]
    }
  </script>
</head>

<body id="mail">

  <?php include '_header.php'; ?>

  <main class="contents">
    <div class="atcl-ttl">
      <?php if ($has_phone): // 電話あり
      ?>
        <h1 class="jp" id="page-contact-h1">電話・メールでのお問合せ</h1>
      <?php else: // 電話なし
      ?>
        <h1 class="jp" id="page-contact-h1">メールでのお問合せ</h1>
      <?php endif; ?>
      <p class="en">contact</p>
    </div>

    <?php include '_coverage_area.php'; ?>

    <div class="promise-for-relief" id="page-contact-promise-block">
      <div class="outer">
        <p class="promise-title" id="page-contact-promise-title"><?php echo htmlspecialchars($page_contact_promise_title, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php echo $page_contact_promise_list; // HTMLタグを含む
        ?>
      </div>
    </div>

    <?php if ($has_phone): ?>
      <div class="contact-tel">
        <h2 class="atcl-sub-ttl">お電話</h2>
        <div class="tel-detail">
          <div class="staff">
            <p class="avatar"><img src="<?php echo htmlspecialchars($common_rep_avatar_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($common_rep_avatar_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="page-contact-rep-avatar-img" /></p>
            <p class="name" id="page-contact-rep-name"><?php echo $common_rep_name_area; // HTMLタグを含む
                                                        ?></p>
          </div>
          <div class="tel">
            <a class="number" href="<?php echo htmlspecialchars($page_contact_tel_link, ENT_QUOTES, 'UTF-8'); ?>" id="page-contact-tel-number"><?php echo htmlspecialchars($page_contact_tel_number, ENT_QUOTES, 'UTF-8'); ?></a>
            <p class="business-hours" id="page-contact-tel-hours"><?php echo $page_contact_tel_hours; // HTMLタグを含む
                                                                  ?></p>
            <p class="annotation"><?php echo $page_contact_tel_annotation; // HTMLタグを含む
                                  ?></p>
          </div>
        </div>
        <div class="btn-call-number">
          <a href="<?php echo htmlspecialchars($page_contact_tel_link, ENT_QUOTES, 'UTF-8'); ?>">電話をかける</a>
        </div>
      </div>
    <?php endif; ?>

    <div class="contact-mail">
      <h2 class="atcl-sub-ttl">メール</h2>
      <div class="mail-detail">
        <p>お見積り(無料)のご依頼やご不明点など、お気軽にお問い合わせください。</p>
      </div>
      <div class="pic-guide">
        <div class="wrapper">
          <div class="balloon">
            <p class="ttl">現在の設置状況の写真だけで、<br class="br-sp" />オンライン見積りができます！</p>
            <p class="text" id="page-contact-pic-guide-text"><?php echo $page_contact_pic_guide_text; // HTMLタグを含む
                                                              ?></p>
          </div>
        </div>
        <div class="howto-take-pics">
          <p class="ttl">写真の撮り方<span>（タップすると開きます）</span></p>
          <div class="accordion-item">
            <div class="accordion-title js-accordion-title">
              <p>浴室換気扇</p>
              <span class="toggle-mark js-toggle-mark">＋</span>
            </div>
            <div class="accordion-content js-accordion-content">
              <p class="text-lead" id="page-contact-accordion-1-text"><?php echo $page_contact_accordion_1_text; // HTMLタグを含む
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
                    <dd class="text">なるべく広く</dd>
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
              <p class="text-lead" id="page-contact-accordion-2-text"><?php echo $page_contact_accordion_2_text; // HTMLタグを含む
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
              <p class="text-lead" id="page-contact-accordion-3-text"><?php echo $page_contact_accordion_3_text; // HTMLタグを含む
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
      <div class="mail-form">
        <p class="title">お問合せフォーム</p>
        <div class="form-wrap">
          <form action="<?php echo htmlspecialchars($page_contact_form_action, ENT_QUOTES, 'UTF-8'); ?>" method="post" enctype="multipart/form-data" id="page-contact-form-action">
            <table class="formTable">
              <tr>
                <th>お名前<span class="rqrd">必須</span></th>
                <td><input type="text" name="お名前" required placeholder="例：山田太郎" /></td>
              </tr>
              <tr>
                <th>住所<span class="rqrd">必須</span></th>
                <td><input type="text" name="住所" required placeholder="例：春日井市愛知町1-2-3" /></td>
              </tr>
              <tr>
                <th>メールアドレス(半角)<span class="rqrd">必須</span></th>
                <td><input type="email" name="Email" required placeholder="例：xxxx@sample.com" /></td>
              </tr>
              <tr>
                <th>電話番号(半角)</th>
                <td><input type="tel" name="電話番号" placeholder="例：0123456789" /></td>
              </tr>
              <tr>
                <th>画像1<span class="limit">※5MBまで</span></th>
                <td>
                  <input type="file" name="upfile[]" class="btn-file" />
                </td>
              </tr>
              <tr>
                <th>画像2<span class="limit">※5MBまで</span></th>
                <td>
                  <input type="file" name="upfile[]" class="btn-file" />
                </td>
              </tr>
              <tr>
                <th>画像3<span class="limit">※5MBまで</span></th>
                <td>
                  <input type="file" name="upfile[]" class="btn-file" />
                </td>
              </tr>
              <tr>
                <th>画像4<span class="limit">※5MBまで</span></th>
                <td>
                  <input type="file" name="upfile[]" class="btn-file" />
                </td>
              </tr>
              <tr>
                <th>お問い合わせ内容<span class="rqrd">必須</span></th>
                <td><textarea name="お問い合わせ内容" rows="6" required placeholder="例：浴室換気扇から異音がします。換気もあまりできていないような気がします。"></textarea></td>
              </tr>
            </table>
            <p class="btn-wrap">
              <input type="reset" value="リセット" />
              <input type="submit" value="確認" />
            </p>
          </form>
        </div>
      </div>
      <div class="privacy-policy">
        <p class="ttl">プライバシーポリシー</p>
        <p>お客様個人に関する情報（以下「個人情報」といいます。）を適切に保護することを社会的責務と考え、下記の方針に基づき、その保護を徹底してまいります。</p>
        <ol>
          <li>お客様の個人情報を取得させていただく場合は、利用目的をできる限り特定するとともに、適法かつ公正な手段で必要な範囲の個人情報を取得させていただきます。</li>
          <li>
            お客様からお預かりした個人情報の利用目的は以下のとおりです。
            <ul>
              <li>商品やサービス内容の確認</li>
              <li>商品等の発送</li>
              <li>新着情報や新商品等の広告・宣伝等</li>
              <li>お問い合わせへの返事、ご連絡等</li>
            </ul>
          </li>
          <li>お客様より取得させていただいた個人情報は適切に管理し、法律に基づき必要と判断される場合を除き、お客様の同意を得た第三者以外への提供、開示等一切いたしません。</li>
          <li>お客様よりお預かりした個人情報の安全管理は合理的、組織的、物理的、技術的施策を講じるとともに、関連法令に準じた適切な取り扱いを行うことで個人情報への不正な侵入、紛失、改ざん、漏えい等の危険防止に努めます。</li>
          <li>個人情報について、開示・訂正・利用停止・削除などの要求がある場合には、本人からの要求であることが確認できた場合に限り、法令に従って対応します。</li>
        </ol>
      </div>
    </div>
  </main>

  <?php include '_footer.php'; ?>

</body>

</html>
