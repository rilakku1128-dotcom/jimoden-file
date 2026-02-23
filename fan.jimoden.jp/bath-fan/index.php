<?php
// ページ固有データ
$meta_title = '【総額2.4万円～】浴室換気扇の交換費用相場｜タイプ別目安と安く抑えるコツ【プロが解説】';
$meta_description = '浴室換気扇の交換費用、総額でいくらかかる？マンションなどの集合住宅・戸建て別に、タイプごとの料金目安をイラストで解説。「直接依頼」のメリットや追加費用、業者選びの注意点もプロが正直にお伝えします。';
$canonical = 'https://fan.jimoden.jp/bath-fan/';
$crumb_text = '浴室換気扇の交換費用';
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <script>
        if (location.hostname === 'fan.jimoden.jp') {
            window.dataLayer = window.dataLayer || [];
            function gtag() { dataLayer.push(arguments); }
            gtag('js', new Date());
            gtag('config', 'G-MHS1PL3QDC');
            var s = document.createElement('script');
            s.src = 'https://www.googletagmanager.com/gtag/js?id=G-MHS1PL3QDC';
            s.async = true;
            document.head.appendChild(s);
        }
    </script>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" href="/assets/img/favicon.webp" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet" />

    <title><?= htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?= htmlspecialchars($meta_description, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>" />

    <link rel="stylesheet" href="/assets/css/ress.min.css" />
    <link rel="stylesheet" href="/assets/css/common.css" />
    <link rel="stylesheet" href="/assets/css/pillar.css" />

    <style>
        /* ===== /bath-fan/index.php 追加CSS ===== */

        #mainvisual {
            background-image: url(img/bg-mv.jpg);
        }
        strong {
            font-weight: bold;
            background: none;
        }
        .type-cards-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-top: 30px;
        }
        .type-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background: #fff;
            display: flex;
            flex-direction: column;
        }
        .type-card h3 {
            color: var(--color-main, #00afcc);
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 0 15px;
        }
        .type-card img {
            max-width: 100%;
            height: auto;
            margin-bottom: 15px;
            border: 1px solid #eee;
        }
        .type-card .price {
            font-size: 1.3rem;
            font-weight: bold;
            margin: 10px 0;
            color: #e53e3e;
        }
        .type-card .housing-type {
            font-size: 0.9em;
            color: #555;
            margin-top: auto;
            padding-top: 10px;
        }
        .sos-section {
            background-color: #fffaf0;
        }
        .sos-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        .sos-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }
        .sos-card .icon {
            margin-bottom: 10px;
            color: #00afcc;
        }
        .sos-card h4 {
            margin: 0 0 10px;
            font-size: 1.1rem;
            font-weight: bold;
        }
        .risk-note {
            margin-top: 20px;
            padding: 15px;
            background-color: #f7f7f7;
            border-left: 4px solid #e53e3e;
        }
        .important-notice {
            background-color: #f7f7f7;
            padding: 20px;
            border-radius: 8px;
            margin-top: 40px;
            border-left: 4px solid #f9a825;
        }
        .case-study {
            margin-top: 40px;
        }
        .case-study-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            align-items: center;
            margin-top: 20px;
        }
        .case-study .breakdown ul {
            margin-top: 15px;
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 4px;
        }
        .comparison-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .comparison-table th,
        .comparison-table td {
            border: 1px solid #ddd;
            padding: 15px;
            text-align: left;
        }
        .comparison-table th {
            background-color: #f7f7f7;
            font-weight: bold;
            color: #000;
        }
        .summary-quote {
            margin-top: 30px;
            padding: 20px;
            background: #f7f7f7;
            border-left: 4px solid #00afcc;
        }
        .summary-quote p:first-child {
            font-weight: bold;
            margin-top: 0;
        }
        .photo-examples-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }
        .faq details {
            border-bottom: 1px solid #ddd;
        }
        .faq summary {
            font-weight: bold;
            cursor: pointer;
            position: relative;
            padding: 15px;
            list-style: none;
        }
        .faq summary::-webkit-details-marker {
            display: none;
        }
        .faq summary:hover {
            background-color: #f9f9f9;
        }
        .faq summary::after {
            content: "+";
            position: absolute;
            right: 20px;
            font-size: 1.8rem;
            line-height: 1;
            color: #00afcc;
        }
        .faq details[open]>summary::after {
            content: "−";
        }
        .faq .answer {
            padding: 0 20px 20px;
        }
        @media (max-width: 768px) {
            .wrapper {
                padding: 0 8px;
            }
            .type-cards-grid,
            .sos-grid,
            .case-study-grid,
            .photo-examples-grid,
            .toc-list {
                grid-template-columns: 1fr;
                column-count: 1;
            }
        }
        .supervisor-info {
            display: flex;
            gap: 2em;
            justify-content: center;
            align-items: center;
        }
        @media (max-width: 768px) {
            .supervisor-info {
                flex-direction: column;
            }
        }
    </style>

    <!-- JSON-LD（そのまま） -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "TechArticle",
            "headline": "【総額2.4万円～】浴室換気扇の交換費用相場｜タイプ別目安と安く抑えるコツ【プロが解説】",
            "description": "浴室換気扇の交換費用、総額でいくらかかる？マンションなどの集合住宅・戸建て別に、タイプごとの料金目安をイラストで解説。「直接依頼」のメリットや追加費用、業者選びの注意点もプロが正直にお伝えします。",
            "image": "https://fan.jimoden.jp/bath-fan/img/bath-fan-exchange2-before-after.jpg",
            "author": {
                "@type": "Person",
                "name": "岸 元気",
                "url": "https://fan.jimoden.jp/editor.html"
            },
            "publisher": {
                "@type": "Organization",
                "name": "ジモカン",
                "logo": {
                    "@type": "ImageObject",
                    "url": "https://fan.jimoden.jp/assets/img/logo.svg"
                }
            }
        }
    </script>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "支払い方法には何がありますか？",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "専門である電気工事業者の場合、現金または銀行振込が主流です。事業者によってはクレジットカードなどに対応している場合もありますので、詳しくは見積もり依頼時にお尋ねください。"
                    }
                },
                {
                    "@type": "Question",
                    "name": "見積もり金額以外に、当日追加で請求されることはありませんか？",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "事前の写真確認で判断できない問題が現地で発見された場合、追加のご提案をすることはありますが、作業前に状況と費用を説明し、ご納得いただいたうえで進めるのが一般的です。"
                    }
                },
                {
                    "@type": "Question",
                    "name": "工事後の保証はありますか？",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "新しく設置した換気扇本体には、通常1年程度のメーカー保証が付きます。また、工事そのものに対する「工事保証」を用意している事業者も多くいます。"
                    }
                }
            ]
        }
    </script>

</head>

<body>

<?php
// ■ ヘッダー読込
include __DIR__ . '/../assets/php/header.php';

// ■ パンくず読込
include __DIR__ . '/../assets/php/breadcrumbs.php';
?>

<!-- ここから本文 -->
<main class="main">
    <div id="mainvisual">
        <div class="mv-overlay">
            <div class="mv-content">
                <h1 class="main-title">
                    <span><em>【総額2.4万円～】</em></span><br>
                    <span>浴室換気扇の交換費用と、<br class="br-sp">失敗しない業者選び</span>
                </h1>
            </div>
        </div>
    </div>

    <div class="content-overview">
        <div class="inner-overview">
            <div class="lead">
                <p class="mid-title">「浴室の換気扇から変な音がする…、湿気が全然取れない…。交換したいけど、<strong>総額</strong>で一体いくらかかるんだろう？」</p>
                <p class="desc">このページでは、地元の電気工事業者に直接依頼した場合の総額の料金目安を、タイプ別に分かりやすく解説します。</p>
                <p class="desc">専門業者に直接頼むことで、中間マージン（紹介料など）がかからないため話が早く、費用も抑えやすいのが最大のメリットです。</p>

                <h2 class="sub-title">換気扇の仕組みを知ると、交換費用がもっと分かりやすくなります</h2>
                <p class="desc">浴室換気は、<strong>①換気扇本体</strong> → <strong>②排気ダクト</strong> → <strong>③屋外の排気口</strong>（ベントキャップ）の順に空気が流れます。うるささ（異音）は本体交換で解消される一方、<strong>換気能力の低下は換気扇本体以外のほこりの詰まりや劣化が原因のこともあります。</strong></p>
                <figure class="picture">
                    <figcaption class="pic-caption">浴室換気の構成図</figcaption>
                    <img class="diagram" src="img/system-diagram.jpg" alt="浴室換気の構成図。①換気扇本体、②排気ダクト、③屋外排気口の関係を示す図">
                </figure>

                <ul class="desc-list mt2">
                    <li>このページで紹介する<strong>総額目安は、①「換気扇本体」の交換</strong>を前提とした金額です。</li>
                    <li>②ダクト内のホコリ蓄積やアルミダクトの劣化（穴あき）があると、<strong>本体を新品にしても換気能力が十分に回復しない</strong>ことがあります。</li>
                    <li>③屋外排気口に<strong>防虫網</strong>がある場合、ホコリで詰まると<strong>空気がほとんど出ない</strong>ことがあります。</li>
                    <li>その場合は、<strong>本体交換に加えて</strong>清掃や交換などの<strong>追加作業</strong>が必要になることがあります。</li>
                </ul>
            </div>
        </div>

        <div class="btn-to-search-container">
            <p><span class="logo">ジモカン</span>なら<br><em>＼ 見積り・相談無料！ ／</em></p>
            <a href="../search/">料金表のある<br class="br-sp">地元の換気工事業者を探す</a>
        </div>
    </div>

    <div class="index-container">
        <div class="index">
            <p class="page-index-title">
                <span class="label-switch"> Index </span>
            </p>
            <ol class="index-list">
                <li class="index-item"><a href="#section-1"><span class="link-num">1.</span><span class="link-title">浴室換気扇 交換費用の総額目安【タイプ別】</span></a></li>
                <li class="index-item"><a href="#section-2"><span class="link-num">2.</span><span class="link-title">浴室換気扇の交換時期はいつ？寿命を知らせるSOSサイン</span></a></li>
                <li class="index-item"><a href="#section-3"><span class="link-num">3.</span><span class="link-title">【詳細解説】タイプ別の総額と内訳付き工事実例</span></a></li>
                <li class="index-item"><a href="#section-4"><span class="link-num">4.</span><span class="link-title">知っておけば安心！追加費用が発生しやすいケース</span></a></li>
                <li class="index-item"><a href="#section-5"><span class="link-num">5.</span><span class="link-title">浴室換気扇の交換は自分でできる？DIYをおすすめしない理由</span></a></li>
                <li class="index-item"><a href="#section-6"><span class="link-num">6.</span><span class="link-title">プロが教える！失敗しない換気扇本体の選び方</span></a></li>
                <li class="index-item"><a href="#section-7"><span class="link-num">7.</span><span class="link-title">より快適な浴室へ。「浴室暖房乾燥機」という選択肢</span></a></li>
                <li class="index-item"><a href="#section-8"><span class="link-num">8.</span><span class="link-title">【重要】業者選びで絶対に失敗しないためのポイント</span></a></li>
                <li class="index-item"><a href="#section-9"><span class="link-num">9.</span><span class="link-title">1回の訪問で完了へ！写真でできる事前見積もりの流れ</span></a></li>
                <li class="index-item"><a href="#section-10"><span class="link-num">10.</span><span class="link-title">よくある質問（FAQ）</span></a></li>
                <li class="index-item"><a href="#section-11"><span class="link-num">11.</span><span class="link-title">このページの監修・運営情報</span></a></li>
            </ol>
        </div>
    </div>

    <!-- 1. 総額目安（タイプ別） -->
    <section id="section-1" class="section" style="background-color:#f9fafb;">
        <div class="wrapper">
            <h2 class="sec-title">1. 浴室換気扇 交換費用の総額目安【タイプ別】</h2>
            <p class="mid-title">【補足】天井の換気扇（シロッコファン）と壁の換気扇（プロペラファン）について</p>
            <p class="desc">
                現在、ほとんどの浴室では、天井に埋め込まれた「シロッコファン」が使われています。このページでご紹介する4つのタイプは、すべてこのシロッコファンの一種です。古い戸建てなどでは壁に「プロペラファン」が使われていることもあります。このページではご相談が最も多い「天井埋込型（シロッコファン）」を中心に解説します。壁付けタイプの交換も、専門業者であれば対応可能な場合がほとんどですので、まずは相談してみましょう。
            </p>

            <div class="type-cards-grid">
                <!-- 単独 -->
                <div class="type-card">
                    <h3>単独タイプ <small>（浴室のみを換気）</small></h3>
                    <img src="img/single-bathroom-exhaust-fan-structure.jpg" alt="浴室だけを換気する単独タイプの構造イラスト">
                    <div class="price">戸建て：約 25,000円</div>
                    <div class="price">集合住宅：約 30,000円</div>
                    <p class="housing-type">戸建ては多くの場合で単独タイプが設置されています。集合住宅でも単独タイプはありますが、戸建てよりも能力が大きなタイプが設置されていることが多いです。</p>
                    <p class="example-link"><a href="#case-single">→ 料金実例を見る</a></p>
                </div>

                <!-- 2室 -->
                <div class="type-card">
                    <h3>2室同時タイプ <small>（浴室＋1部屋）</small></h3>
                    <img src="img/2-room-ventilation-fan-structure.jpg" alt="2部屋を同時に換気する2室同時タイプの構造イラスト">
                    <div class="price">総額目安：約 33,000円</div>
                    <p class="housing-type">親の浴室換気扇が動くと、もう一方（洗面所など）も同時に吸気します。（集合住宅で多い仕様です）</p>
                    <p class="example-link"><a href="#case-2room">→ 料金実例を見る</a></p>
                </div>

                <!-- 3室 -->
                <div class="type-card">
                    <h3>3室同時タイプ <small>（浴室＋2部屋）</small></h3>
                    <img src="img/two-and-three-room-bathroom-exhaust-fan-structure.png" alt="3部屋を同時換気する3室同時タイプの構造イラスト">
                    <div class="price">総額目安：約 44,000円</div>
                    <p class="housing-type">親の浴室換気扇1台で、洗面所・トイレなど複数をまとめて換気します。（集合住宅で多い仕様です）</p>
                    <p class="example-link"><a href="#case-3room">→ 料金実例を見る</a></p>
                </div>

                <!-- 中間ダクト -->
                <div class="type-card">
                    <h3>中間ダクトファン <small>（本体が天井裏）</small></h3>
                    <img src="img/three-room-bathroom-exhaust-fan-structure.jpg" alt="天井裏に本体がある中間ダクトファンの構造イラスト">
                    <div class="price">総額目安：55,000円〜</div>
                    <p class="housing-type">こちらも集合住宅特有の仕様で、換気扇本体が天井内に設置されており、複数の吸込み口を同時に換気。構造上、現地確認が必要で、工事の難易度が高い場合もあります。</p>
                    <p class="example-link"><a href="#case-duct">→ 料金実例を見る</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. 交換時期 -->
    <section id="section-2" class="section sos-section">
        <div class="wrapper">
            <h2 class="sec-title">2. 浴室換気扇の交換時期はいつ？寿命を知らせるSOSサイン</h2>

            <div class="sos-grid">
                <div class="sos-card">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48">
                            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                            <path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                        </svg>
                    </div>
                    <h4>異音</h4>
                    <p>「ゴーッ」「キィ」「カラカラ」といった音が続く。<br>（参考ページ：<a class="ref-link" href="/relation/noise.php">異音の原因と対策</a>）</p>
                </div>

                <div class="sos-card">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48">
                            <path d="M22 17H2a3 3 0 0 0 3-3V9a7 7 0 0 1 14 0v5a3 3 0 0 0 3 3zm-8.27 4a2 2 0 0 1-3.46 0"></path>
                            <path d="M10.3 21a2 2 0 0 1 3.4 0"></path>
                        </svg>
                    </div>
                    <h4>湿気・風量低下</h4>
                    <p>入浴後の曇りが以前より長く残る、においが抜けにくい。</p>
                </div>

                <div class="sos-card">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <h4>経年劣化</h4>
                    <p>設置から10〜15年以上。</p>
                </div>
            </div>

            <h3 class="sub-title" style="margin-top:28px;">掃除で直るケース／交換が必要なケース</h3>
            <ul class="desc-list">
                <li><strong>掃除で改善：</strong>カバーやファンのホコリ除去で吸引が戻ることがあります。</li>
                <li><strong>交換が必要：</strong>異音（ゴーッ／キーキー）はモーター寿命のことが多く、掃除では直りません。</li>
            </ul>

            <div class="summary-quote" style="margin-top:18px;">
                <p><strong>放置リスク：</strong>換気不足は<strong>浴室内</strong>のカビ要因になります。</p>
            </div>
        </div>
    </section>
    <!-- 3. 事例 -->
    <div class="wrapper">
        <section id="section-3" class="section">
            <h2 class="sec-title">3. 【詳細解説】タイプ別の総額と内訳付き工事実例</h2>

            <div class="important-notice">
                <strong>価格の見方：</strong>
                ここでの金額は、専門の電気工事業者に<strong>直接依頼</strong>した場合の目安です。
            </div>

            <!-- 単独 -->
            <div class="case-study" id="case-single">
                <h3 class="sub-title">単独タイプの交換実例</h3>

                <div class="case-study-grid">
                    <div>
                        <ul class="desc-list">
                            <li>事例概要：戸建て／築約20年／浴室のみの単独タイプ</li>
                            <li>お客様の課題：20年使用の換気扇から「キーキー」音が発生</li>
                            <li>解決策：後継品（Panasonic FY-17C8）へ交換</li>
                        </ul>

                        <div class="breakdown">
                            <ul>
                                <li><strong>お支払い総額：26,400円</strong></li>
                                <li>本体：8,800円／標準工事費：17,600円／工事時間：約1.5時間</li>
                            </ul>
                        </div>

                        <p class="desc" style="margin-top:8px;">
                            戸建て・アパートの<strong>浴室換気扇は単独換気扇</strong>で、このサイズが最も多い傾向です。
                            分譲マンションでは、<strong>換気ダクト距離が長く</strong>、1〜2サイズ大きめの換気扇も見られますが、
                            総額は概ね<strong>3万円前後</strong>が目安です。
                        </p>
                    </div>

                    <div class="case-photo">
                        <img src="img/bath-fan-exchange2-before-after.jpg" alt="単独タイプの交換前後（比較1）">
                    </div>
                </div>
            </div>

            <!-- 2室 -->
            <div class="case-study" id="case-2room">
                <h3 class="sub-title">2室同時タイプの交換実例</h3>

                <div class="case-study-grid">
                    <div>
                        <ul class="desc-list">
                            <li>事例概要：分譲マンション／築約20年／2室同時（浴室＋洗面）</li>
                            <li>お客様の課題：浴室と洗面の換気が弱い</li>
                            <li>解決策：三菱電機 VD-15ZFC13 へ交換</li>
                        </ul>

                        <div class="breakdown">
                            <ul>
                                <li><strong>お支払い総額：35,200円</strong></li>
                                <li>本体：14,300円／標準工事費：20,900円／工事時間：約2時間</li>
                            </ul>
                        </div>

                        <p class="desc" style="margin-top:8px;">
                            補足：分譲マンションでは「浴室＋洗面（またはトイレ）」の
                            2室同時タイプが多く採用されています。
                        </p>
                    </div>

                    <div class="case-photo">
                        <img src="img/mitsubishi-2room-fan-exchange-before-after.jpg" alt="2室同時タイプの交換前後（比較1）">
                    </div>
                </div>
            </div>

            <!-- 3室 -->
            <div class="case-study" id="case-3room">
                <h3 class="sub-title">3室同時タイプの交換実例</h3>

                <div class="case-study-grid">
                    <div>
                        <ul class="desc-list">
                            <li>事例概要：分譲マンション／築約25年／3室同時（浴室＋洗面＋トイレ）</li>
                            <li>お客様の課題：全体の換気効率が低下</li>
                            <li>解決策：Panasonic FY-24CPTS8 へ交換</li>
                        </ul>

                        <div class="breakdown">
                            <ul>
                                <li><strong>お支払い総額：46,200円</strong></li>
                                <li>本体：24,200円／標準工事費：22,000円／工事時間：約2.5時間</li>
                            </ul>
                        </div>

                        <p class="desc" style="margin-top:8px;">
                            補足：分譲マンションでの採用例が多い方式です。
                        </p>
                    </div>

                    <div class="case-photo">
                        <img src="img/panasonic-3fan-exchange-before-after.jpg" alt="3室同時タイプの交換前後（比較1）">
                    </div>
                </div>
            </div>

            <!-- 中間ダクト -->
            <div class="case-study" id="case-duct">
                <h3 class="sub-title">中間ダクトファンの交換実例</h3>

                <div class="case-study-grid">
                    <div>
                        <ul class="desc-list">
                            <li>事例概要：集合住宅／築約20年／中間ダクトファン（天井裏本体）</li>
                            <li>お客様の課題：天井裏からの異音</li>
                            <li>解決策：三菱電機 V-18ZMC6 へ交換（安全に作業スペースを確保）</li>
                        </ul>

                        <div class="breakdown">
                            <ul>
                                <li><strong>お支払い総額：66,000円</strong></li>
                                <li>本体：38,500円／標準工事費：27,500円／工事時間：約3時間（作業スペースが標準的な場合）</li>
                            </ul>
                        </div>

                        <p class="desc" style="margin-top:8px;">
                            集合住宅の中間ダクトファン交換は、天井裏のスペースが限られている場合が多く、
                            設置状況によって工事の難易度に大きな幅があります。
                            古い機種では同寸法後継品が販売終了している場合もあり、
                            代替機種の選定や作業スペースの確認も必要になります。
                            正確な見積もりには事前の現地確認が必要です。
                        </p>
                    </div>

                    <div class="case-photo">
                        <img src="img/bathroom_duct_fan_before_after.jpg" alt="中間ダクトファンの交換前後（比較1）">
                    </div>
                </div>
            </div>

            <div class="btn-to-search-container mt1">
                <p>＼ 見積もり相談は無料！ ／</p>
                <a href="/search/">あなたの地域の料金表を見る</a>
            </div>

        </section>
    </div>

    <!-- 4. 追加費用 -->
    <section id="section-4" class="section">
        <div class="wrapper">
            <h2 class="sec-title">4. 知っておけば安心！追加費用が発生しやすいケース</h2>

            <p class="desc">
                多くの場合、追加費用は発生しませんが、設置状況によっては次のようなケースで
                <strong>本体交換に加えた作業</strong>が必要になることがあります。
            </p>

            <div class="add-cost">
                <h3 class="sub-title">屋外排気口（ベントキャップ）の詰まり清掃</h3>

                <img src="img/bathroom-ventilation-exhaust-vent-cleaning-before-after.png"
                     alt="ホコリで詰まった屋外排気口と清掃後の比較"
                     style="max-width:640px; margin:14px auto; display:block;">

                <p class="desc">
                    外壁の排気口に<strong>防虫網</strong>があるとホコリが溜まりやすく、
                    <strong>換気扇を新品へ交換しても全く換気されない</strong>こともあります。
                    排気口を取り外して清掃することで換気能力が<strong>劇的に改善</strong>します。
                    <br><strong>目安：5,000〜10,000円</strong>
                </p>
                <p class="evidence">
                    ※オンライン見積もりでは、詰まり具合は写真だけでは判断が難しい場合があります。
                </p>
            </div>

            <div class="add-cost">
                <h3 class="sub-title">アルミダクトの劣化交換</h3>

                <img src="img/bath-fan-duct-corroded.jpg"
                     alt="劣化して破れたアルミダクト"
                     style="max-width:640px; margin:14px auto; display:block;">

                <p class="desc">
                    排気ダクトが<strong>アルミ製</strong>の場合、湿気などの影響で劣化し、
                    破れや穴あきが起こることがあります。
                    <strong>湿った空気が天井裏へ漏れるとカビの原因</strong>になるため交換が必要です。
                    <br><strong>目安：1mあたり 5,500円（税込）</strong>
                </p>
                <p class="evidence">
                    ※点検口から見える範囲の写真があると精度は上がりますが、
                    必要メートル数は現地での確認が必要です。
                </p>
            </div>

            <div class="add-cost">
                <h3 class="sub-title">天井点検口がない浴室での作業</h3>

                <img src="img/bolt-suspended-ventilation-fan.png"
                     alt="点検口がなく取り外しが困難な在来浴室の天井換気扇"
                     style="max-width:640px; margin:14px auto; display:block;">

                <p class="desc">
                    特に築古の浴室では<strong>天井点検口が無い</strong>場合があります。
                    加えて 40〜50年前の個体は「簡単に取り外せる前提で作られていない」ことも多く、
                    追加工程が必要になることがあります。
                    <br><strong>目安：11,000〜22,000円</strong>
                </p>
                <p class="evidence">
                    ※状況に応じて「点検口新設」や安全に取り出すための追加作業が必要になる場合があります。
                </p>
            </div>
        </div>
    </section>

    <!-- 5. DIY -->
    <section id="section-5" class="section diy-risk-section">
        <div class="wrapper">
            <h2 class="sec-title">5. 浴室換気扇の交換は自分でできる？DIYをおすすめしない理由</h2>

            <p class="desc" style="text-align:left;">
                交換費用を安く抑えたいと考え、DIYを検討する方もいらっしゃるかもしれません。
                しかし、浴室換気扇の交換は以下の理由から<strong>絶対におすすめしません。</strong>
            </p>

            <div class="check-list">
                <ul>
                    <li>
                        <strong>電気工事士の資格が必須です</strong><br>
                        換気扇の配線を伴う交換作業は、法律で定められた「電気工事士」の国家資格が必要です。
                        無資格での作業は違法行為となります。
                    </li>

                    <li>
                        <strong>感電・火災のリスクがあります</strong><br>
                        浴室は湿気が多く、不適切な配線接続は感電や漏電による火災を引き起こす最も危険な場所の一つです。
                    </li>

                    <li>
                        <strong>水漏れ・落下のリスクがあります</strong><br>
                        排気ダクトの接続が甘いと、結露した水が天井裏に漏れ、
                        天井のシミや腐食の原因となります。
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!-- 6. 本体選び：当初版へ戻す（画像も当初のものを使用） -->
    <section id="section-6" class="section">
        <div class="wrapper">
            <h2 class="sec-title">6. プロが教える！失敗しない換気扇本体の選び方</h2>

            <h3 class="sub-title">【大原則】まずは「後継品」への交換を検討しましょう</h3>
            <p class="desc">
                浴室換気扇の交換は、現在設置されている機種と同じメーカーの、同じサイズの「後継品」に交換するのが大原則です。
                なぜなら、換気扇の本体サイズが異なると、天井の開口部の大きさが合わなくなるからです。
                穴を広げる「開口工事」や、逆に隙間を埋めるための「塞ぎ板」の設置といった追加の加工作業が必要になり、
                工事が大幅に複雑になってしまいます。
            </p>

            <blockquote class="profile-text" style="margin-top:20px; padding:20px; background:#f7f7f7; border-left:4px solid #00afcc;">
                <p style="font-weight:bold;">【プロの視点】「もっと強力な換気扇にしたい」と思ったら…</p>
                <p>
                    性能が落ちてきたと感じる本当の原因は、換気扇本体の能力不足や劣化ではなく、
                    排気ダクトや排気口に溜まったホコリによる「空気の詰まり」であることがほとんどです。
                    大切なのは、新しい換気扇に交換し、システム全体の詰まりを解消して、
                    新品当時の換気能力を100%回復させることです。
                </p>
            </blockquote>

            <h3 class="sub-title" style="margin-top:40px;">【コストを抑える最重要ポイント】デザイン性の「住宅設備メーカー」vs コスパの「電気メーカー」</h3>
            <p class="desc">
                もし現在お使いの換気扇が、デザイン性の高いLIXILやTOTOなど、比較的高価な「住宅設備メーカー」製のものであっても、
                多くの場合、よりお値打ちな「電気メーカー」製の換気扇へ交換することが可能です。
            </p>

            <figure style="margin:20px auto;">
                <img src="img/maker-comparison.jpg" alt="換気扇メーカーの比較。コスパ重視のパナソニック・三菱電機と、デザイン重視のLIXIL・TOTO。" style="max-width:600px; width:100%; height:auto; display:block; border:1px solid #ddd;">
                <figcaption style="text-align:center; font-size:0.9em; margin-top:5px;">
                    デザイン性の高い住宅設備メーカー製（右）から、価格が手頃な電気メーカー製（左）へ交換できる場合があります。
                </figcaption>
            </figure>

            <h3 class="sub-title" style="margin-top:40px;">【選択肢】省エネ性能で選ぶ場合の注意点</h3>
            <p class="desc">
                省エネ性を高める選択肢として「DCモーター」を搭載したモデルもあります。
                従来の換気扇に比べ、消費電力を1/3程度に抑えられるモデルも存在します。
                しかし、換気扇は元々の消費電力が非常に小さいため、実際に節約できる電気代は、1ヶ月あたり数十円程度と、
                実感できるほどの効果は期待できないのが実情です。
                DCモーター搭載モデルは本体価格が1.5倍ほど高くなるため、
                初期費用とのバランスを考えて慎重に検討することをおすすめします。
            </p>
        </div>
    </section>

    <!-- 7. 乾燥機の選択肢：追記版へ変更 -->
    <section id="section-7" class="section">
        <div class="wrapper">
            <h2 class="sec-title">7. より快適な浴室へ。「浴室暖房乾燥機」という選択肢</h2>

            <p class="desc">
                「せっかく換気扇を交換するなら、冬の寒さ対策や衣類乾燥ができる浴室暖房乾燥機に」と
                お考えになる方もいらっしゃるかもしれません。
                ただし、これは単純な換気扇交換とは異なり、専門的で大掛かりな工事となります。
                例えば、エアコンと同様の専用電源（分電盤からの配線）の新設や、
                浴室天井の開口拡大、重量のある本体を支えるための天井補強工事などが必要になるためです。
                機器本体の価格に加えてこれらの追加工事費も必要となるため、
                費用目安も<strong>12万円以上</strong>からと高額になります。
            </p>

            <div class="btn-to-search-container" style="margin-top:16px;">
                <a href="/bath-fan/fan-to-dryer.php">→ 浴室暖房乾燥機への交換費用と注意点はこちら</a>
            </div>
        </div>
    </section>

    <!-- 8. 業者選び：当初版へ戻す -->
    <section id="section-8" class="section">
        <div class="wrapper">
            <h2 class="sec-title">8. 【重要】業者選びで絶対に失敗しないためのポイント</h2>

            <h3 class="sub-title">そもそも、どこに頼むのが一番お得？</h3>
            <p class="desc">
                換気扇の交換は、一般的に電気工事業者、街の電気屋さん、ホームセンター、リフォーム会社、工務店などに依頼できます。
                しかし、家電量販店や一部のホームセンターでは「換気扇交換のみ」の工事は断られたり、
                担当部署を何度も回されてスムーズに進まない、というケースも少なくありません。
                （<a href="/bath-fan/where-to-ask.php">→業者ごとの詳しい比較はこちら</a>）
            </p>

            <table class="comparison-table">
                <thead>
                    <tr>
                        <th>依頼先</th>
                        <th>メリット</th>
                        <th>注意点</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>◎ 電気工事業者</strong></td>
                        <td>専門家が直接施工するため、中間マージンがなく費用が最も安くなる傾向がある。</td>
                        <td>自分で探す必要がある。</td>
                    </tr>
                    <tr>
                        <td><strong>△ リフォーム会社など</strong></td>
                        <td>他のリフォームと一緒に頼める手軽さがある。</td>
                        <td>下請け業者が施工することが多く、中間マージンで費用が割高になる。</td>
                    </tr>
                </tbody>
            </table>

            <h3 class="sub-title" style="margin-top:24px;">優良な業者を見極める、3つのチェックポイント</h3>

            <div class="check-list">
                <ul class="desc-list">
                    <li>
                        <strong>「ヒアリング」か「写真」で、概算の総額を提示してくれるか</strong><br>
                        優良な業者は、お客様からの最初の問い合わせを大切にし、
                        品番や設置状況について丁寧にヒアリングを行ったり、
                        写真の送付をお願いしたりすることで、標準的な交換工事の「総額」を提示できます。
                    </li>

                    <li>
                        <strong>「現地を見ないと分からない」と一蹴せず、プロとして提案してくれるか</strong><br>
                        プロであれば、「もしダクトがこのような状態なら、追加で〇〇円かかります」といった
                        「条件付きの総額」や、考えられるパターンをいくつか提示してくれます。
                        「行ってみないと分かりません」の一点張りの業者は、不親切な可能性があります。
                    </li>

                    <li>
                        <strong>「現地調査が必須」な場合、その明確な理由を説明してくれるか</strong><br>
                        築年数が古い場合など、本当に現地調査が必要なこともあります。
                        その際、信頼できる業者は「〇〇という理由で、写真だけでは判断できないため」と、
                        なぜ現地調査が必要なのかを具体的に説明してくれます。
                    </li>
                </ul>
            </div>

            <div class="summary-quote">
                <p><strong>【まとめ】業者選びの本質</strong><br>
                    お客様が不安な気持ちで問い合わせをしてくれていることを理解し、
                    その不安を和らげるために、どれだけ親身になって正直に、
                    そして分かりやすく料金や工事内容を伝えようと努力してくれるか。
                    その誠実な姿勢こそが、結果的に丁寧な工事にも繋がります。
                    これこそが、業者選びのポイントだと私は考えています。
                </p>
            </div>

            <div class="btn-to-search-container" style="margin-top:36px;">
                <p>＼ 見積もり相談は無料！ ／</p>
                <a href="/search/">あなたの地域の料金表を見る</a>
            </div>
        </div>
    </section>

    <!-- 9. 写真で事前見積もり：文面調整 -->
    <section id="section-9" class="section">
        <div class="wrapper">
            <h2 class="sec-title">9. 1回の訪問で完了へ！写真でできる事前見積もりの流れ</h2>

            <p class="desc">
                換気扇の交換工事は、<strong>機種や設置状況が事前にわかれば、概算ではなく「総額」</strong>の見積もりを提示できる業者も多くいます。
                電話でのヒアリングに加え、お客様ご自身で以下の3点の写真を撮影し、
                見積もりを依頼したい業者へ送付することで、その後のやり取りが非常にスムーズに進む場合があります。
            </p>

            <ol class="desc-list" style="margin:14px 0;">
                <li><strong>型番の分かる写真</strong></li>
                <li><strong>設置状況の写真</strong>（点検口が写っているとベスト）</li>
                <li><strong>【可能であれば】天井裏ダクトの写真</strong></li>
            </ol>

            <h3 class="sub-title">写真の撮り方（見本）</h3>

            <div class="photo-examples-grid">
                <figure>
                    <img src="img/photo-for-estimate01.png" alt="型番シールの接写例">
                    <figcaption>（例1）内側の型番シール</figcaption>
                </figure>

                <figure>
                    <img src="img/bath-fan-photo-guide-model-number.jpg" alt="カバー縁の型番の接写例">
                    <figcaption>（例2）カバー縁の型番</figcaption>
                </figure>
            </div>

            <div class="photo-examples-grid" style="margin-top:12px;">
                <figure>
                    <img src="img/bath-fan-photo-guide-overview.jpg" alt="設置状況の見本（換気扇と点検口が写っている）">
                    <figcaption>（例3）設置状況</figcaption>
                </figure>

                <figure>
                    <img src="img/bath-fan-photo-guide-inspection-hatch.jpg" alt="天井裏ダクトの見本">
                    <figcaption>（例4）天井裏のダクト</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- 10. FAQ（据え置き） -->
    <section id="section-10" class="section faq">
        <div class="wrapper">
            <h2 class="sec-title">10. よくある質問（FAQ）</h2>

            <h3 class="sub-title">費用について</h3>

            <details>
                <summary>支払い方法には何がありますか？</summary>
                <div class="answer">
                    <p>
                        専門である電気工事業者の場合、
                        <strong>現金または銀行振込</strong>が主流です。
                        事業者によってはクレジットカードに対応している場合もあります。
                        詳しくは見積もり依頼時にお尋ねください。
                    </p>
                </div>
            </details>

            <details>
                <summary>見積もり金額以外に、当日追加で請求されることはありませんか？</summary>
                <div class="answer">
                    <p>
                        写真では判断しづらい問題が現地で見つかった場合、
                        <strong>作業前に状況と費用を説明</strong>し、
                        ご納得いただいたうえで進めるのが一般的です。
                    </p>
                </div>
            </details>

            <h3 class="sub-title" style="margin-top:24px;">工事について</h3>

            <details>
                <summary>土日や祝日でも工事は可能ですか？</summary>
                <div class="answer">
                    <p>
                        対応できる事業者は多いですが、
                        追加料金や管理規約で日時が制限される場合があります。
                    </p>
                </div>
            </details>

            <details>
                <summary>工事中、家が汚れたりしませんか？</summary>
                <div class="answer">
                    <p>
                        搬入経路や作業場所に養生を施し、
                        汚れや傷を防ぐのが一般的です。
                    </p>
                </div>
            </details>

            <h3 class="sub-title" style="margin-top:24px;">保証・その他</h3>

            <details>
                <summary>工事後の保証はありますか？</summary>
                <div class="answer">
                    <p>
                        新しい換気扇本体に通常1年程度のメーカー保証が付きます。
                        工事保証を設けている事業者も多くあります。
                    </p>
                </div>
            </details>

            <details>
                <summary>集合住宅ですが、管理組合への申請は必要ですか？</summary>
                <div class="answer">
                    <p>
                        室内のみの交換は不要な場合がほとんどですが、
                        屋外の排気口に触れる作業は申請が必要な場合があります。
                    </p>
                </div>
            </details>
        </div>
    </section>
    <!-- 11. 監修・運営情報（据え置き） -->
    <section id="section-11" class="section">
        <div class="wrapper">
            <h2 class="sec-title">11. このページの監修・運営情報</h2>

            <div class="supervisor-info">
                <div>
                    <img src="/assets/img/denkei-kishi.jpg" alt="監修者 株式会社電恵 代表取締役 岸 元気">
                </div>

                <div>
                    <p><strong>監修者：岸 元気（第一種電気工事士）</strong><br>
                        （登録番号：愛知県第356095）
                    </p>

                    <p><strong>運営会社：</strong> 株式会社電恵</p>
                    <p><strong>所在地：</strong> 愛知県春日井市大留町3丁目12番地13</p>
                    <p><strong>許認可：</strong> 登録電気工事業（愛知県 第071126号）</p>
                    <p><strong>加入保険：</strong> 請負業者賠償責任保険（補償額：1億円）</p>
                </div>
            </div>

            <div style="text-align:left; margin-top:14px;">
                <h3 class="sub-title">監修者より</h3>
                <p>
                    電気工事歴は20年以上。令和2年に独立後、集客ゼロから自らホームページを作り、
                    電気工事・換気設備工事を受注してきました。
                    浴室・トイレ等の換気扇交換は<strong>累計1,000件超</strong>。
                    丁寧な説明と確かな施工を心がけ、クレームは一切ありません。
                    お住まいの地域でも、誠実に対応してくれる専門業者がきっと見つかります。
                </p>

                <p style="margin-top:8px; color:#555;">最終更新：2025年11月1日</p>
            </div>
        </div>
    </section>

</main>

<footer class="footer">
    <div class="footer-upper">

        <div class="footer-nav">
            <ul class="footer-nav-list">
                <li><a href="/bath-fan/">浴室換気扇交換費用は？</a></li>
                <li><a href="/bath-fan/where-to-ask.php">浴室換気扇交換どこに頼む？</a></li>
                <li><a href="/bath-fan/fan-to-dryer.php">浴室換気扇から暖房乾燥機への交換</a></li>
            </ul>
        </div>

        <div class="footer-nav">
            <ul class="footer-nav-list">
                <li><a href="/toilet-fan/">トイレ換気扇交換費用は？</a></li>
                <li><a href="/toilet-fan/where-to-ask.php">トイレ換気扇交換どこに頼む？</a></li>
            </ul>
        </div>

        <div class="footer-nav">
            <ul class="footer-nav-list">
                <li><a href="/relation/noise.php">換気扇の異音の原因と対策</a></li>
                <li><a href="/relation/suction.php">換気扇が吸わない原因と対策</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-logo">
            <a href="/"><img src="/assets/img/logo_white.svg" alt="ジモカン"></a>
        </div>

        <p class="copyright">© ジモカン All rights reserved.</p>
    </div>
</footer>

<div id="page_top"><a href="#"></a></div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="/assets/js/script.js"></script>

</body>
</html>

