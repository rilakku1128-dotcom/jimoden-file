<!DOCTYPE html>
<?php
$bodyID = 'jimoden-top'; // ページによって設定
?>
<html lang="ja">

<head>
    <!-- Google tag (gtag.js) -->
    <script>
        if (location.hostname === 'jimoden.jp') {
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }

            var s = document.createElement('script');
            s.src = 'https://www.googletagmanager.com/gtag/js?id=G-8JGM5XKBDS';
            s.async = true;
            s.onload = () => {
                gtag('js', new Date());
                gtag('config', 'G-8JGM5XKBDS');
            };
            document.head.appendChild(s);
        }
    </script>
    <meta charset="utf-8" />
    <title>料金表のある地元の電気工事業者と直接つながる -ジモデン-</title>
    <link rel="canonical" href="https://jimoden.jp/" />
    <meta name="description" content="ジモデンは電気工事の料金表がある地元の電気工事業者を探すサイト。スイッチ交換、コンセント交換、蛍光灯・水銀灯からＬＥＤヘ交換、分電盤、ブレーカーの交換など、各種電気工事の料金をわかりやすく掲載しています。" />
    <meta name="keywords" content="電気工事,地元" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" href="assets/img/favicon.webp" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/css/ress.min.css" />
    <link rel="stylesheet" href="assets/css/common.css" />
    <link rel="stylesheet" href="jimoden/css/jimoden.css" />
</head>

<body id="<?php echo $bodyID; ?>">
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>
    <main class="main">
        <section class="mainvisual">
            <div class="wrapper">
                <h1>
                    <div class="mv-title"><em class="highlight">料金表</em>がある<br /><em>地元</em>の電気工事屋さんと<em>直接</em>繋がる</div>
                    <div class="mv-logo"><img src="assets/img/logo.svg" alt="ジモデン" width="370" /></div>
                </h1>
                <p class="mv-lead">「〇〇円～」の表記は料金表とは言いません<br /><em>ジモデンの料金表は違います</em></p>
                <ul class="mv-3points">
                    <li>見積もり<br />お問い合わせ<br /><em>無料</em></li>
                    <li>地元だから<br /><em>出張費無料</em></li>
                    <li><em>登録電気工事<br />工事損害保険<br />加入済</em></li>
                </ul>
            </div>
        </section>
        <section class="service-types">
            <div class="wrapper">
                <h2 class="service-types-title">住宅・店舗・工場・倉庫などの<br />あらゆる建物の電気工事に対応！</h2>
                <ul class="service-list">
                    <li><img src="assets/img/service_switch.png" alt="スイッチ" /></li>
                    <li><img src="assets/img/service_outlet.png" alt="コンセント" /></li>
                    <li><img src="assets/img/service_fluorescent_to_led.png" alt="蛍光灯からLEDへの交換" /></li>
                    <li><img src="assets/img/service_mercury_to_led.png" alt="水銀灯からLEDヘの交換:" /></li>
                    <li><img src="assets/img/service_downlight.png" alt="LED照明・ダウンライト" /></li>
                    <li><img src="assets/img/service_emergency_light.png" alt="誘導灯・非常灯" /></li>
                    <li><img src="assets/img/service_breaker_repair.png" alt="ブレーカー漏電改修" /></li>
                    <li><img src="assets/img/service_distribution_panel.png" alt="分電盤" /></li>
                </ul>
                <div class="btn-to-search-container"><a class="btn-to-search" href="jimoden/search.php">地元の電気工事屋さんを探す</a></div>
            </div>
        </section>
        <div class="problem-and-solution">
            <div class="wrapper">
                <p class="problem-title"><em>悩み・不安・疑問、</em>なんでもどうぞ</p>
                <picture class="problem-list">
                    <source media="(min-width: 768px)" srcset="jimoden/img/img_problem.png" alt="外が暗くて怖い…古くなった分電盤やブレーカーを交換したい。コンセントが壊れた！LEDにすると電気代が安くなるってホント？でも…どうしたらいいのかわからない！" />
                    <source media="(max-width: 767px)" srcset="jimoden/img/img_problem_sp.png" alt="外が暗くて怖い…古くなった分電盤やブレーカーを交換したい。コンセントが壊れた！LEDにすると電気代が安くなるってホント？でも…どうしたらいいのかわからない！" />
                    <img src="jimoden/img/img_problem.png" alt="外が暗くて怖い…古くなった分電盤やブレーカーを交換したい。コンセントが壊れた！LEDにすると電気代が安くなるってホント？でも…どうしたらいいのかわからない！" />
                </picture>
                <p class="solution-title">お任せください！</p>
                <p class="solution-text"> 「何を」「何台」「どうしたいか」なんて明確にわからなくて当たり前。<br /> とりあえずお問い合わせください。<br /> 困りごとを聞いて調べたり良い解決案を考えたりするのが、プロの仕事です。</p>
            </div>
        </div>
        <section class="section sec-features">
            <div class="wrapper">
                <div class="sub-title"><img src="assets/img/logo.svg" alt="ジモデン" class="small-logo" />
                    <p class="sub-heading">電気工事のプロ集団</p>
                </div>
                <p class="main-title">３つの特徴</p>
                <ul class="features-list">
                    <li class="feature-item">
                        <div class="feature-number-wrapper"></div>
                        <div class="feature-number">1</div>
                        <h3 class="feature-title">信頼できる<br />地元業者に直接依頼</h3><img src="jimoden/img/feature1.jpg" alt="信頼できる地元業者に直接依頼" />
                        <p class="feature-text">事業者名、住所、電話番号を公開しており、<em>各都道府県で許認可を受けた地元の電気工事業者へ直接依頼できます。</em>すべての業者が工事損害保険に加入済み。電気工事は、地元を熟知し、近距離で迅速に駆け付けてくれる地元の電気屋さんに依頼するのが一番です。</p>
                    </li>
                    <li class="feature-item">
                        <div class="feature-number-wrapper"></div>
                        <div class="feature-number">2</div>
                        <h3 class="feature-title">明朗な料金設定が<br />あるから安心</h3><img src="jimoden/img/feature2.jpg" alt="明朗な料金設定があるから安心" />
                        <p class="feature-text">スイッチやコンセントの故障・破損による交換、照明器具の交換など、単純な電気工事に関しては、<em>わかりやすい料金表をご用意しています。</em>料金の不透明さを解消し、安心してサービスをご利用いただけます。</p>
                    </li>
                    <li class="feature-item">
                        <div class="feature-number-wrapper"></div>
                        <div class="feature-number">3</div>
                        <h3 class="feature-title">メールやLINEで<br />簡単見積もり！<br />現地訪問は最小限に</h3><img src="jimoden/img/feature3.jpg" alt="メールやLINEで簡単見積もり！現地訪問は最小限に" />
                        <p class="feature-text">ジモデンでは、メールやLINEで写真を送っていただくことで、現地に行かずに多くの見積りが可能です。<em>現地訪問の回数を最小限に抑え、その分工事価格に反映しています。</em>現地確認が必要な場合でも、お見積りやご相談はすべて無料です。</p>
                    </li>
                </ul>
                <div class="btn-to-search-container"><a class="btn-to-search" href="jimoden/search.php">地元の電気工事屋さんを探す</a></div>
            </div>
        </section>
        <section class="section sec-price-example">
            <div class="wrapper">
                <div class="sub-title"><img src="assets/img/logo.svg" alt="ジモデン" class="small-logo" />
                    <p class="sub-heading">全国共通の</p>
                </div>
                <h3 class="main-title">電気工事料金例</h3>
                <div class="price-example">
                    <table class="example-table">
                        <tr>
                            <td><img src="assets/img/switch.png" alt="スイッチ交換" class="service-img" /></td>
                            <td>スイッチ交換</td>
                            <td><em><span class="price-label">8,800</span>円</em><br class="br-sp" />&nbsp;+&nbsp;<br class="br-sp" />スイッチ部材費</td>
                        </tr>
                        <tr>
                            <td><img src="assets/img/outlet.png" alt="コンセント交換" class="service-img" /></td>
                            <td>コンセント交換</td>
                            <td><em><span class="price-label">8,800</span>円</em><br class="br-sp" />&nbsp;+&nbsp;<br class="br-sp" />コンセント部材費</td>
                        </tr>
                        <tr>
                            <td><img src="assets/img/outlet.png" alt="コンセント増設" class="service-img" /></td>
                            <td>コンセント増設</td>
                            <td><em><span class="price-label">10</span>m</em> まで <br class="br-sp" /><em><span class="price-label">22,000</span>円</em></td>
                        </tr>
                        <tr>
                            <td><img src="assets/img/downlight.png" alt="ダウンライト交換" class="service-img" /></td>
                            <td>ダウンライト交換</td>
                            <td><em><span class="price-label">8,800</span>円</em><br class="br-sp" />&nbsp;+&nbsp;<br class="br-sp" />ダウンライト器具代</td>
                        </tr>
                        <tr>
                            <td><img src="assets/img/fluorescent.png" alt="オフィス・施設の蛍光灯→LED交換" class="service-img" /></td>
                            <td>オフィス・施設の<br />蛍光灯→LED交換</td>
                            <td><em><span class="price-label">10</span>台</em> で <br class="br-sp" /><em><span class="price-label">165,000</span>円</em><br class="br-sp" />目安</td>
                        </tr>
                        <tr>
                            <td><img src="assets/img/mercury.png" alt="オフィス・施設の蛍光灯→LED交換" class="service-img" /></td>
                            <td>水銀灯→LED交換</td>
                            <td><em><span class="price-label">6</span>台</em> で <br class="br-sp" /><em><span class="price-label">363,000</span>円</em><br class="br-sp" />目安</td>
                        </tr>
                    </table>
                </div>
                <!-- <div class="btn-to-more-container"><a class="btn-to-more" href="price/">ジモデンの料金表をもっと見る</a></div> -->
                <div class="price-text">電気工事は多岐にわたるため、料金表に記載されていない工事も承っております。<br class="br-pc">まずはLINEやメールでお写真をお送りいただき、お気軽にご相談ください。</div>
            </div>
        </section>
        <section class="section sec-flow">
            <div class="wrapper">
                <h3 class="main-title">工事までの流れ</h3>
                <ol class="service-flow">
                    <li>
                        <p class="label">お問い合わせ<span class="free">無料</span></p>
                        <p class="detail">お電話・メール・LINEにてお気軽にお問合せください。</p>
                    </li>
                    <li>
                        <p class="label">お見積り・ご提案<span class="free">無料</span></p>
                        <p class="detail">写真やヒアリングで対応可能な場合は、お見積りをすぐにご案内します。もし写真だけでは判断できない場合は、現地確認を行い、その後にお見積りをお出しします。写真の撮り方は料金表のページを参考にしていただけます。わからない場合もプロが丁寧に聞き取りをしますのでご安心ください。まずはお気軽にご相談ください。</p>
                    </li>
                    <li>
                        <p class="label">ご契約</p>
                        <p class="detail">お見積りにご納得いただけましたらご契約となります。</p>
                    </li>
                    <li>
                        <p class="label">工事日決定→工事</p>
                        <p class="detail">工事日を決定し、工事を行います。</p>
                    </li>
                    <li>
                        <p class="label">お支払い</p>
                        <p class="detail">お支払いは工事後に現金またはお振込みにてお願いします。</p>
                    </li>
                </ol>
                <div class="btn-to-search-container"><a class="btn-to-search" href="jimoden/search.php">地元の電気工事屋さんを探す</a></div>
            </div>
        </section>
    </main>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    <div id="page_top"><a href="#"></a></div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>

</html>
