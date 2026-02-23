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

// CSV「６、会社概要」より
$meta_canonical = $common_site_url . 'company.php';
$meta_title = "事業者概要｜犬飼電気工事（名古屋市名東区）｜適正価格の換気扇交換";
$meta_description = "名古屋市名東区「犬飼電気工事」の事業者概要。電気工事歴15年、累計1000件超の実績（店舗・事務所含む）。適正価格と安心施工をお約束。対応エリア：名東区、東区、千種区、守山区、北区、尾張旭市、長久手市、瀬戸市。";
$page_company_h1 = "事業者概要";
$page_company_rep_img = "img/img_ceo.webp";
$page_company_rep_img_alt = "犬飼電気工事代表：犬飼　孝則";
$page_company_rep_greeting = '<p class="text">ホームページをご覧いただき、誠にありがとうございます。犬飼電気工事、代表の犬飼 孝則です。</p><p class="text">私は電気工事士として15年、現場の第一線に携わってまいりました。特に名古屋市名東区・千種区エリアを中心に、お客様の「暮らし」と「事業」を支える電気設備工事、中でもノウハウが必要となる店舗や事務所の電気工事を主軸として、技術と経験を磨いてまいりました。</p><p class="text">換気工事は累計1000件以上の実績があり、住宅はもちろん、得意とする店舗・事務所の換気設備まで幅広く対応しております。</p><p class="text">「ジモカン」を通じて、これまで培ってきた専門知識を活かし、地域の皆様の「換気」に関するお悩みに、迅速かつ「適正価格」で対応したいと考えております。</p><p class="text">さて、換気扇は快適な空間を維持するために不可欠な設備です。多くの方は「ファンが動いてさえいれば、きちんと換気できている」と思いがちですが、実はそうではありません。換気設備は常にホコリとの戦いであり、目に見えない内部に蓄積したホコリが空気の通り道を塞ぎ、その性能（換気能力）は日々確実に奪われています。<br /> 私たち犬飼電気工事は、電気工事のプロとして、建物の構造や電気系統の知識を活かし、換気設備が本来持つ能力を最大限に引き出すことを重視しています。単なる「新しい機器への交換作業」で終わらせず、ホコリの侵入経路や排気効率まで考慮した施工で、お客様の空間に「本物の快適な空気環境」をお届けすることをお約束いたします。</p><p class="text">換気扇の音がうるさくなった、吸い込みが弱くなったなど、どんな小さなお悩みでも、ぜひ一度ご相談ください。 今後とも犬飼電気工事を、どうぞよろしくお願い申し上げます。</p><p class="text-end">犬飼電気工事 代表 犬飼 孝則</p>';

// CSV「６」 の会社概要テーブル
$page_company_info_table_dl = '<dt>事業者名</dt><dd>犬飼電気工事</dd>
      <dt>創業年月日</dt><dd>令和4年11月1日</dd>
      <dt>所在地</dt><dd>〒465-0004<br />愛知県名古屋市名東区香南１丁目303番地</dd>
      <dt>代表者名</dt><dd>代表　犬飼 孝則</dd>
      <?php if ($has_phone && !empty($common_tel)): // _config.php で電話ありの場合のみ、この<dt>と<dd>を表示 ?>
      <dt>電話番号</dt><dd><?php echo htmlspecialchars($common_tel, ENT_QUOTES, "UTF-8"); ?></dd>
      <?php endif; ?>
      <dt>事業内容</dt><dd>電気工事業・換気工事業・空調設備工事</dd>
      <dt>登録電気工事業者許可</dt><dd>愛知県知事登録　第050034号</dd>
      <dt>保有資格</dt><dd>第二種電気工事士：愛知県　第89660号</dd>
      <dt>証明書</dt>
      <dd class="certificates">
      <figure>
      <figcaption>第二種電気工事士免状</figcaption>
      <img src="img/img_engineer_license.jpg" alt="犬飼電気工事の第二種電気工事士の免状">
      </figure>
      <figure>
      <figcaption>登録電気工事許可証</figcaption>
      <img src="img/img_work_permit.jpg" alt="犬飼電気工事の愛知県登録電気工事許可証">
      <p>※個人情報保護のため一部加工しています</p>
      </figure>
      </dd>';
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
        "name": "事業者概要",
        "item": "<?php echo htmlspecialchars($meta_canonical, ENT_QUOTES, 'UTF-8'); ?>"
      }]
    }
  </script>
</head>

<body id="company">

  <?php include '_header.php'; ?>

  <main class="contents">
    <div class="atcl-ttl">
      <h1 class="jp" id="page-company-h1"><?php echo htmlspecialchars($page_company_h1, ENT_QUOTES, 'UTF-8'); ?></h1>
      <p class="en">about</p>
    </div>

    <?php include '_coverage_area.php'; ?>

    <section class="message-from-ceo">
      <div class="outer">
        <h2 class="title">代表挨拶</h2>
        <div class="message-content">
          <p class="ceo-photo"><img src="<?php echo htmlspecialchars($page_company_rep_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($page_company_rep_img_alt, ENT_QUOTES, 'UTF-8');
                                                                                                                            ?>" id="page-company-rep-img" /></p>
          <div class="ceo-message">
            <div id="page-company-rep-greeting">
              <?php echo $page_company_rep_greeting; // HTMLタグを含む
              ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="info-list" id="page-company-info-table">
      <dl>
        <?php eval('?>' . $page_company_info_table_dl); ?>
      </dl>
    </div>

    <?php if (!empty($common_company_map_src)): // マップURLが空でない場合のみ、このセクションを表示
    ?>
      <section class="access-info">
        <h2 class="title">アクセス</h2>
        <div class="map">
          <iframe id="page-company-map" src="<?php echo htmlspecialchars($common_company_map_src, ENT_QUOTES, 'UTF-8'); ?>" width="100%" height="450" style="border: 0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </section>
    <?php endif; ?>

    <?php include '_lead_contact.php'; ?>

  </main>

  <?php include '_footer.php'; ?>

</body>

</html>
