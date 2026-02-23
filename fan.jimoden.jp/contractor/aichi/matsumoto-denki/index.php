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

$meta_canonical = $common_site_url;

// CSV「４、トップページ」より（松本電気工事様 仕様）
$meta_title = '名古屋市緑区の換気扇交換業者 松本電気工事｜電気工事士在籍・費用総額表示';
$meta_description = '名古屋市緑区の換気扇交換業者「松本電気工事」。電気工事歴8年、店舗・事務所工事の経験豊富。住宅から店舗まであらゆる換気扇に年間50件対応。安心の自社施工。対応エリア：緑区、天白区、瑞穂区、中区、中村区、昭和区、西区、日進市、東郷町、みよし市。無料見積もり受付中。';
$rep_mv_preload = 'img/bg_mv_person.webp';
$mv_h1 = '名古屋市緑区の換気扇交換業者 松本電気工事';
$mv_h2 = '<span>名古屋市緑区で実績350件！</span><br /> <span>換気扇のトラブルは</span><br /> <span>松本電気工事へ！</span>';
$mv_rep_img = 'img/bg_mv_person.webp';
$mv_rep_img_alt = '松本電気工事の担当者イメージ';

// サンプル価格
$sample_price_main_title = '記載の価格は全て<span>標準工事付き！</span>';

$sample_price_1_title = '緑区の<br class="br-sp" />【戸建て】<br class="br-sp" />浴室換気扇<br />交換実績No1';
$sample_price_1_img = '/contractor/img/FY-17C8_logo.webp';
$sample_price_1_img_alt = '名古屋市緑区の戸建ての浴室換気扇交換で最も多いサイズの浴室換気扇交換費用';
$sample_price_1_price = "26,400";
$sample_price_2_title = '緑区の<br class="br-sp" />【集合住宅】<br class="br-sp" />浴室換気扇<br />交換実績No1';
$sample_price_2_img = '/contractor/img/VD-10ZC13_logo.webp';
$sample_price_2_img_alt = '名古屋市緑区の集合住宅の浴室換気扇交換で最も多いサイズの2室換気扇交換費用';
$sample_price_2_price = "30,800";
$sample_price_3_title = '緑区の<br class="br-sp" />【集合住宅】<br class="br-sp" />トイレ換気扇<br />交換実績No1';
$sample_price_3_img = '/contractor/img/VD-15ZFC13_logo.webp';
$sample_price_3_img_alt = '名古屋市緑区の集合住宅のトイレで最も多いサイズの換気扇交換費用';
$sample_price_3_price = "33,000";

// お約束セクション
$promise_h2 = '松本電気工事のお約束：<br class="br-sp" />正確な総額表示とプロの診断';
$promise_lead_1 = '私たちは価格の透明性を徹底しています。<br />サイト表示価格は、標準的な作業費をすべて含んだ「コミコミ総額」であり、<br /><span class="emphasis">不当な追加請求は一切いたしません。</span>';
$promise_normal_const_text = '名古屋市緑区の換気扇交換業者『松本電気工事』の、出張費から処分までを含めた総額です。90％のお客様は標準工事で対応できます。';

// ランキング見出し・導入
$ranking_h2 = 'トイレ・浴室換気扇交換<br /> 名古屋市緑区・天白区、瑞穂区、中区、中村区、昭和区、西区、日進市、東郷町、三好市での<br /> 松本電気工事実績数ランキング';
$ranking_intro_text = '松本電気工事は、名古屋市緑区を中心に、天白区、瑞穂区、中区、中村区、昭和区、西区、日進市、東郷町、みよし市へ迅速対応します。 店舗・事務所の電気工事を主軸としており、換気扇交換工事も年間50件以上の実績がございます。その実績から、戸建て・集合住宅・店舗ごとに交換実績の多いモデルをご紹介します。<br /><br />換気扇交換は現在ご使用中の機種の「後継品」へ交換するケースが多いため、皆様のご家庭や店舗の交換費用も、おおよそこのランキングに掲載されている価格帯になる可能性が高いです。 費用の目安として、ぜひご参考ください。';

// ★★★ ランキング各カテゴリ（CSVに合わせて上書き） ★★★
$ranking_category_1_title = '戸建て浴室換気扇';
$ranking_category_1_rank_1_img = '/contractor/img/fan/FY-17C8.webp';
$ranking_category_1_rank_1_img_alt = '名古屋市緑区の換気扇交換業者【松本電気工事】戸建て浴室換気扇交換実績ランキング１位のFY-17C8';
$ranking_category_1_rank_1_model = 'FY-17C8';
$ranking_category_1_rank_1_price = '26,400';
$ranking_category_1_rank_2_img = '/contractor/img/fan/FY-24C8.webp';
$ranking_category_1_rank_2_img_alt = '名古屋市緑区の換気扇交換業者【松本電気工事】戸建て浴室換気扇交換実績ランキング２位のFY-24C8';
$ranking_category_1_rank_2_model = 'FY-24C8';
$ranking_category_1_rank_2_price = '28,600';
$ranking_category_1_rank_3_img = '/contractor/img/fan/V-13BS7.webp';
$ranking_category_1_rank_3_img_alt = '名古屋市緑区の換気扇交換業者【松本電気工事】戸建て浴室換気扇交換実績ランキング３位のV-13BS7';
$ranking_category_1_rank_3_model = 'V-13BS7';
$ranking_category_1_rank_3_price = '26,400';

$ranking_category_2_title = '戸建てトイレ換気扇';
$ranking_category_2_rank_1_img = '/contractor/img/fan/V-08P8.webp';
$ranking_category_2_rank_1_img_alt = '名古屋市緑区の換気扇交換業者【松本電気工事】戸建てトイレ換気扇交換実績ランキング１位のV-08P8';
$ranking_category_2_rank_1_model = 'V-08P8';
$ranking_category_2_rank_1_price = '19,800';
$ranking_category_2_rank_2_img = '/contractor/img/fan/FY-08PFE9D.webp';
$ranking_category_2_rank_2_img_alt = '名古屋市緑区の換気扇交換業者【松本電気工事】戸建てトイレ換気扇交換実績ランキング２位のFY-08PFE9D';
$ranking_category_2_rank_2_model = 'FY-08PFE9D';
$ranking_category_2_rank_2_price = '19,800';
$ranking_category_2_rank_3_img = '/contractor/img/fan/FY-17C8.webp';
$ranking_category_2_rank_3_img_alt = '名古屋市緑区の換気扇交換業者【松本電気工事】戸建てトイレ換気扇交換実績ランキング３位のFY-17C8';
$ranking_category_2_rank_3_model = 'FY-17C8';
$ranking_category_2_rank_3_price = '26,400';

$ranking_category_3_title = '集合住宅浴室換気扇';
$ranking_category_3_rank_1_img = '/contractor/img/fan/VD-15ZFC13.webp';
$ranking_category_3_rank_1_img_alt = '名古屋市緑区の換気扇交換業者【松本電気工事】集合住宅浴室換気扇交換実績ランキング１位のVD-15ZFC14';
$ranking_category_3_rank_1_model = 'VD-15ZFC14';
$ranking_category_3_rank_1_price = '33,000';
$ranking_category_3_rank_2_img = '/contractor/img/fan/VD-15ZFLC13.webp';
$ranking_category_3_rank_2_img_alt = '名古屋市緑区の換気扇交換業者【松本電気工事】集合住宅浴室換気扇交換実績ランキング２位のVD-15ZFLC14';
$ranking_category_3_rank_2_model = 'VD-15ZFLC14';
$ranking_category_3_rank_2_price = '44,000';
$ranking_category_3_rank_3_img = '/contractor/img/fan/V-18ZMC6.webp';
$ranking_category_3_rank_3_img_alt = '名古屋市緑区の換気扇交換業者【松本電気工事】集合住宅浴室換気扇交換実績ランキング３位のV-18ZMC6';
$ranking_category_3_rank_3_model = 'V-18ZMC6';
$ranking_category_3_rank_3_price = '66,000';

$ranking_category_4_title = '集合住宅トイレ換気扇';
$ranking_category_4_rank_1_img = '/contractor/img/fan/VD-10ZC13.webp';
$ranking_category_4_rank_1_img_alt = '名古屋市緑区の換気扇交換業者【松本電気工事】集合住宅トイレ換気扇交換実績ランキング１位のVD-10ZC14';
$ranking_category_4_rank_1_model = 'VD-10ZC14';
$ranking_category_4_rank_1_price = '26,400';
$ranking_category_4_rank_2_img = '/contractor/img/fan/FY-17C8.webp';
$ranking_category_4_rank_2_img_alt = '名古屋市緑区の換気扇交換業者【松本電気工事】集合住宅トイレ換気扇交換実績ランキング２位のFY-17C8';
$ranking_category_4_rank_2_model = 'FY-17C8';
$ranking_category_4_rank_2_price = '26,400';
$ranking_category_4_rank_3_img = '/contractor/img/fan/VD-13ZC13.webp';
$ranking_category_4_rank_3_img_alt = '名古屋市緑区の換気扇交換業者【松本電気工事】集合住宅トイレ換気扇交換実績ランキング３位のVD-13ZC14';
$ranking_category_4_rank_3_model = 'VD-13ZC14';
$ranking_category_4_rank_3_price = '27,500';

// 強みセクション
$strengths_h2 = '名古屋市緑区の換気扇事情と<br class="br-sp" />松本電気工事の強み';
$strengths_item_1_title = '名古屋市緑区の特性と換気扇需要';
$strengths_item_1_text = '名古屋市緑区は、名古屋市内でも有数のベッドタウンとして発展しており、お客様のおっしゃる通り、新興住宅地や新しい戸建て・マンションが非常に多い地域です。 そのため、住宅用の「標準的な浴室・トイレ換気扇」の交換需要が、安定して高いエリアです。 その一方で、駅周辺や幹線道路沿いには、大型商業施設やロードサイド型の店舗・事務所、クリニックなども多く点在しており、こうした施設からの「業務用換気扇」や「デザイン性の高い換気扇」に関するご相談が多いのも、緑区の大きな特徴です。';
$strengths_item_2_title = '松本電気工事の地域への取り組み';
$strengths_item_2_text = '当社（松本電気工事）は、こうした緑区の多様なニーズに応えるため、一般的な住宅用換気扇（年間50件以上）の経験はもちろん、電気工事歴8年で培った「店舗・事務所」の施工経験を活かし、店舗・事務所・工場などの施設向け大型換気扇やダクト工事にも迅速に対応しております。住宅から施設まで、緑区の特性を熟知した専門家として、最適な換気プランをご提案いたします。';

// 施工事例サブタイトル
$work_subtitle = '名古屋市緑区・近郊の事例';

// 施工事例 1
$work_item_1_img = 'img/matsumoto-midoriku-kodate-bathroom-fy17c8-after.webp';
$work_item_1_img_alt = '名古屋市緑区の戸建て住宅で松本電気工事が交換した浴室換気扇FY-17C8（施工後）';
$work_item_1_title = '名古屋市緑区の戸建てにて浴室換気扇を交換（FY-17C8）';
$work_item_1_text = '名古屋市緑区の戸建て住宅にお住まいのお客様より、「浴室換気扇の異音がすごくて困っている」とご相談をいただきました。設置されていたのは約20年前に製造されたパナソニックのFY-17C6でした。今回は、後継品であるパナソニックのFY-17C8へ交換をご提案いたしました。交換後は「とても静かになった」と、お客様にも大変ご満足いただけました。';

// 施工事例 2
$work_item_2_img = 'img/matsumoto-showaku-apartment-2room-fan-vd15zfc14-after.webp';
$work_item_2_img_alt = '名古屋市昭和区の集合住宅で交換した三菱製2室換気扇VD-15ZFC14（施工後）';
$work_item_2_title = '名古屋市昭和区の集合住宅にて2室換気扇を交換（VD-15ZFC14）';
$work_item_2_text = '名古屋市昭和区の集合住宅（マンション）にお住まいのお客様より、「浴室と脱衣所の換気が弱くなった」とのご相談でお伺いしました。設置されていたのは22年前の三菱電機製VD-15ZFC6でした。取り外して内部を確認したところ、シロッコファンにホコリがびっしりと詰まっており、これが換気能力低下の主な原因でした。後継品であるVD-15ZFC14へ交換し、換気能力が劇的に回復しました。';

// 施工事例 3
$work_item_3_img = 'img/matsumoto-midoriku-apartment-chuukan-duct-fan-before.webp';
$work_item_3_img_alt = '名古屋市緑区の築45年の集合住宅で交換が必要な古い中間ダクトファン（施工前）';
$work_item_3_title = '名古屋市緑区（築45年）の集合住宅にて中間ダクトファンを交換';
$work_item_3_text = '名古屋市緑区の築45年となる集合住宅にて、浴室・脱衣所・トイレを1台で換気する「中間ダクトファン」の交換工事を行いました。この年代の中間ダクトファンは、同サイズの後継品が存在しない場合や、天井裏の設置スペースが極端に狭い場合が多く、難易度の高い工事となります。松本電気工事は、店舗・事務所工事で培った豊富な経験と技術を活かし、このような特殊な設置状況のダクト工事・換気扇交換にも柔軟に対応いたします。他社で断られたようなケースでも、ぜひ一度ご相談ください。';

// 施工事例 4
$work_item_4_img = 'img/matsumoto-nisshin-kodate-bathroom-dryer-v141bz5-after.webp';
$work_item_4_img_alt = '日進市の戸建て住宅で交換した三菱電機製 浴室乾燥暖房機 V-141BZ5（施工後）';
$work_item_4_title = '日進市の戸建てにて浴室乾燥暖房機を交換（V-141BZ5）';
$work_item_4_text = '日進市の戸建てにお住まいのお客様より、「浴室乾燥暖房機の換気用のファンが、""ゴーッ""と非常にうるさくなった」とのご相談をいただきました。現地で確認したところ、長年のご使用によるモーターの経年劣化と判断しました。同等機能を持つ新しい機種（三菱電機 V-141BZ5）への交換をご提案し、施工いたしました。異音もなくなり、快適に浴室をお使いいただけるようになりました。';

// お客様の声
$review_subtitle = '名古屋市緑区・近郊の施工実績';

$review_item_1_img = '/assets/img/customer_w02.png';
$review_item_1_img_alt = '住宅の浴室換気扇を交換のレビューを寄せてくれた名古屋市緑区 A様';
$review_item_1_caption = '名古屋市緑区 A様';
$review_item_1_title = '「音が本当に静かになり、湿気も取れるようになりました！」（名古屋市緑区 A様）';
$review_item_1_text = '浴室の換気扇から「ゴーッ」というすごくうるさい音がするようになり、最近は湿気も取れにくい気がしてカビも心配でした。松本電気工事さんに見積もりをお願いしたところ、すぐに状態を説明してくれました。交換作業もスムーズで、新しい換気扇は本当に静かです。お風呂上がりの空気もカラッとするようになり、もっと早くお願いすれば良かったです。ありがとうございました。';
$review_item_1_reply = "";

$review_item_2_img = '/assets/img/customer_m01.png';
$review_item_2_img_alt = 'クリニック待合室の換気扇を交換のレビューを寄せてくれた日進市 Bクリニック様';
$review_item_2_caption = '日進市 Bクリニック様';
$review_item_2_title = '「待合室の空気がきれいになり、本当に良かったです」（日進市 Bクリニック様）';
$review_item_2_text = 'クリニックの待合室の換気扇パネルが汚れているのが気になり、中を見てみたところ、ごっそりとホコリだらけで驚きました。そういえば、最近待合室の空気が少しどんよりしているようにも感じていました。松本電気工事さんに相談し、店舗工事の経験が豊富とのことでしたので、安心して取り替えをお願いしました。交換後は空気がスッキリした気がします。やはり換気能力がかなり劣化していたのだと思います。交換してみて本当に良かったです。';
$review_item_2_reply = "";

$review_item_3_img = '/assets/img/customer_w06.png';
$review_item_3_img_alt = '工場のトイレ換気扇を交換のレビューを寄せてくれた瑞穂区 C工場様';
$review_item_3_caption = '瑞穂区 C工場様';
$review_item_3_title = '「トイレの匂いが消え、従業員も喜んでいます！」（瑞穂区 C工場様）';
$review_item_3_text = '築35年の工場で、設備点検をしていたところ、従業員から「事務所のトイレの匂いが気になる」という声が上がるようになりました。換気扇を見てみると、音は少しうるさいものの、本当に換気されているのか不安な状態でした。松本電気工事さんに点検してもらったところ、耐用年数をとうに超えているだけでなく、屋外の換気口（出口）がひどく詰まってしまっていたことが判明しました。そこで、工場内のトイレ換気扇14台の交換と、換気口の清掃をまとめてお願いしました。作業後はトイレの匂いが全く気にならなくなり、従業員も喜んでいます。ありがとうございました。';
$review_item_3_reply = "";

// よくある質問 (FAQ)
// 質問文はそのまま、回答だけ松本電気工事様用に差し替え

$faq_answer_1_q = '見積もりは本当に無料ですか？';
$faq_answer_1_a = 'はい、お見積もりは無料にて承っております。<br />特にLINEやメールをご利用いただき、現在お使いの換気扇の型番（品番）や設置場所（浴室やトイレなど）のお写真をお送りいただければ、オンライン上で「ほぼ確定」の交換費用をお答えできます。※ただし、天井裏に隠れている中間ダクトファンや、築年数がかなり経過した建物の場合、現地での確認が必要となるケースが多くなります。';

$faq_answer_2_q = 'サイトに載っている「標準工事費」には何が含まれていますか？';
$faq_answer_2_a = '掲載価格は「商品本体代」＋「交換作業費」＋「出張費」＋「古い換気扇の処分費」が全て含まれたコミコミ価格です。9割以上のお客様は、この標準工事費のみで完了しております。';

$faq_answer_3_q = '「追加工事」とは、どのような場合に発生するのですか？';
$faq_answer_3_a = 'まず、<span class="faq-company-name">松本電気工事</span>ではLINEやメールで頂いたお写真をもとに、「換気扇本体の交換費用」として迅速にお見積もりをお出ししています。<br />しかしながら、お写真だけでは判断が難しく、工事当日に旧機種を撤G去してみて初めて判明する問題もございます。具体的には、<br /><br /> ・天井裏の構造の問題で、天井の開口部を広げなければ新しい換気扇を設置できない（または古い機種を撤去できない）。<br /> ・湿気によりアルミダクト（配管）の腐食が激しい。<br /> ・屋外の排気口がホコリやゴミ、鳥の巣などで詰まっている。<br /> ・古い建物で、旧機種の撤去がボルト吊りなどで特殊な作業となる。<br /><br /> といったケースです。これらは本体交換とは別の作業となりますので、追加工事（追加費用）の対象となります。もし当日にこうした問題が判明した際は、必ずお客様に状況をご説明し、ご納得いただいてから作業を続けますので、ご安心ください。';

$faq_answer_4_q = 'お支払い方法は何がありますか？';
$faq_answer_4_a = '工事完了後に、現金または後日のお振込みにてお願いしております。';

$faq_answer_5_q = '換気扇の交換作業は、どのくらいの時間がかかりますか？';
$faq_answer_5_a = '浴室やトイレの一般的な換気扇（シロッコファン）であれば、約1時間～1時間半程度で完了します。';

$faq_answer_6_q = '今使っている換気扇と違うメーカーの機種にも交換できますか？';
$faq_answer_6_a = 'はい、可能です。<br />                ただし、換気扇交換は基本的に現在設置されている機種の「後継品」または「同等性能・同サイズの機種」に交換するのが最もスムーズです。お客様のご要望（例：もっと静かなものがいい、浴室乾燥機にしたい）があれば、電気工事のプロとして最適な機種をご提案します。';

$faq_answer_7_q = '事務所や工場の大きな換気扇（有圧換気扇）もお願いできますか？';
$faq_answer_7_a = 'はい、お任せください。<br /> <span class="faq-company-name">松本電気工事</span>は、一般的な住宅の換気扇交換（年間50件）はもちろん、電気工事歴8年の経験を活かし、「店舗」や「事務所」の電気工事・換気設備工事を得意としております。高所での作業や専用の電源工事が伴う場合でも、電気工事の専門家として安全・確実に対応いたします。';

$faq_answer_8_q = '土日や祝日でも工事は可能ですか？';
$faq_answer_8_a = 'はい、お客様のご都合に合わせて柔軟に対応いたします。<br />                お見積もりの際に、ご希望の曜日や時間帯をお気軽にお申し付けください。';

// 追加工事アコーディオン本文（トップにも表示する分）
$page_index_add_1_alert = '※集合住宅のトイレ換気扇に多いです。';
$page_index_add_1_text1 = '通常はこのような状態で設置されていますが';
$page_index_add_1_text2 = '換気扇がこのように全て天井の中にあると取り外せないので…';
$page_index_add_1_text3 = '天井ボードの開口を拡張する工事が必要となります。';
$page_index_add_1_text4 = '天井開口を大きくして新しい換気扇を設置します。';
$page_index_add_1_text5 = '天井内の空気を吸い込まないようにすきまを塞ぎます。';

$page_index_add_2_text1 = '浴室の排気ダクトはアルミ製が多く、湿気による腐食でボロボロになり、湿った空気が天井内に漏れていることも！';
$page_index_add_2_text2 = '<p>アルミダクトの腐食は換気扇に近いほど大きくなり、換気扇から１m離れると小さくなります。</p><br /><p>※アルミダクトの交換は手の届く範囲までとなります。</p>';

$page_index_add_3_alert = '※築40年以上の集合住宅のトイレ、浴室換気扇に多いです。';
$page_index_add_3_text1 = '稀に換気扇がボルト吊りされており、天井に点検口がない場合は、換気扇を破壊し撤去する工事が必要となります。';
$page_index_add_3_text2 = '換気扇を壊して取り出すしかありません。';
$page_index_add_3_text3 = '撤去作業には1～2時間を要します。';

// 追加工事「価格」（ここは元のまま：犬飼さん用のサンプルロジック）
$price_additional_1_price_num = preg_replace('/[^0-9]/', '', '5,500<span>円<span>（税込）</span></span>');
$price_additional_1_price_unit = '1箇所';
$price_additional_2_price_num = preg_replace('/[^0-9]/', '', '5,500<span>円<span>（税込）</span></span>');
$price_additional_2_price_unit = '1m';
$price_additional_3_price_num = preg_replace('/[^0-9]/', '', '11,000<span>円<span>（税込）</span></span>');
$price_additional_3_price_unit = '1箇所';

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

  <link rel="preload" href="<?php echo htmlspecialchars($rep_mv_preload, ENT_QUOTES, 'UTF-8'); ?>" as="image" id="rep-mv-preload" />

  <link rel="preload" href="/contractor/img/bg_mv.webp" as="image" />
  <link rel="preload" href="/contractor/img/mv_3points.png" as="image" />
  <link rel="preload" href="/contractor/img/mv_images.webp" as="image" />
  <link rel="preload" href="/contractor/img/mv_images_pc.webp" as="image" />

  <link href="https://fan.jimoden.jp/assets/img/favicon.webp" rel="icon" />
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet" />

  <link href="/assets/css/ress.min.css" rel="stylesheet" />
  <link href="/contractor/css/common.css?ver=2.0" rel="stylesheet" />
  <link href="/contractor/css/top.css?ver=2.0" rel="stylesheet" />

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
      }]
    }
  </script>

  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FAQPage",
      "mainEntity": [{
        "@type": "Question",
        "name": "<?php echo htmlspecialchars(strip_tags($faq_answer_1_q), ENT_QUOTES, 'UTF-8'); ?>",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "<?php echo htmlspecialchars(strip_tags($faq_answer_1_a), ENT_QUOTES, 'UTF-8'); ?>"
        }
      }, {
        "@type": "Question",
        "name": "<?php echo htmlspecialchars(strip_tags($faq_answer_2_q), ENT_QUOTES, 'UTF-8'); ?>",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "<?php echo htmlspecialchars(strip_tags($faq_answer_2_a), ENT_QUOTES, 'UTF-8'); ?>"
        }
      }, {
        "@type": "Question",
        "name": "<?php echo htmlspecialchars(strip_tags($faq_answer_3_q), ENT_QUOTES, 'UTF-8'); ?>",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "<?php echo htmlspecialchars(strip_tags($faq_answer_3_a), ENT_QUOTES, 'UTF-8'); ?>"
        }
      }, {
        "@type": "Question",
        "name": "<?php echo htmlspecialchars(strip_tags($faq_answer_4_q), ENT_QUOTES, 'UTF-8'); ?>",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "<?php echo htmlspecialchars(strip_tags($faq_answer_4_a), ENT_QUOTES, 'UTF-8'); ?>"
        }
      }, {
        "@type": "Question",
        "name": "<?php echo htmlspecialchars(strip_tags($faq_answer_5_q), ENT_QUOTES, 'UTF-8'); ?>",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "<?php echo htmlspecialchars(strip_tags($faq_answer_5_a), ENT_QUOTES, 'UTF-8'); ?>"
        }
      }, {
        "@type": "Question",
        "name": "<?php echo htmlspecialchars(strip_tags($faq_answer_6_q), ENT_QUOTES, 'UTF-8'); ?>",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "<?php echo htmlspecialchars(strip_tags($faq_answer_6_a), ENT_QUOTES, 'UTF-8'); ?>"
        }
      }, {
        "@type": "Question",
        "name": "<?php echo htmlspecialchars(strip_tags($faq_answer_7_q), ENT_QUOTES, 'UTF-8'); ?>",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "<?php echo htmlspecialchars(strip_tags($faq_answer_7_a), ENT_QUOTES, 'UTF-8'); ?>"
        }
      }, {
        "@type": "Question",
        "name": "<?php echo htmlspecialchars(strip_tags($faq_answer_8_q), ENT_QUOTES, 'UTF-8'); ?>",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "<?php echo htmlspecialchars(strip_tags($faq_answer_8_a), ENT_QUOTES, 'UTF-8'); ?>"
        }
      }]
    }
  </script>
</head>

<body id="top">

  <?php include '_header.php'; ?>

  <main class="contents">
    <div class="mainvisual">
      <div class="mv-wrapper">
        <h1 class="mv-title" id="mv-h1"><?php echo htmlspecialchars($mv_h1, ENT_QUOTES, 'UTF-8'); ?></h1>
        <h2 class="mv-sub-title" id="mv-h2"><?php echo $mv_h2; // HTMLタグを含む
                                            ?></h2>
        <div class="mv-sub-infos">
          <div class="mv-3points"><img alt="適正価格・現地確認も無料で対応・LINEでカンタン見積もりOK" src="/contractor/img/mv_3points.png" loading="eager" /></div>
          <div class="mv-images"><img alt="オフィス・店舗の換気設備も対応！" src="/contractor/img/mv_images.webp" loading="eager" /></div>
          <div class="mv-images-pc"><img alt="オフィス・店舗の換気設備も対応！" src="/contractor/img/mv_images_pc.webp" loading="eager" /></div>
        </div>
        <div class="mv-media"><img alt="<?php echo htmlspecialchars($mv_rep_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($mv_rep_img, ENT_QUOTES, 'UTF-8'); ?>" loading="eager" id="mv-rep-img" /></div>
      </div>
    </div>

    <?php include '_coverage_area.php'; ?>

    <div class="smpl-cost">
      <div class="wrapper">
        <p class="ttl" id="sample-price-main-title"><?php echo $sample_price_main_title; // HTMLタグを含む
                                                    ?></p>
        <ul class="smpl-list">
          <li class="smpl" id="sample-price-1">
            <p class="smpl-ttl" id="sample-price-1-title"><?php echo $sample_price_1_title; // HTMLタグを含む
                                                          ?></p>
            <img alt="<?php echo htmlspecialchars($sample_price_1_img_alt, ENT_QUOTES, 'UTF-8'); ?>" class="img-fan" src="<?php echo htmlspecialchars($sample_price_1_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="sample-price-1-img" />
            <div>
              <p class="price-label">本体＋標準工事費</p>
              <p class="price"><span id="sample-price-1-price"><?php echo htmlspecialchars($sample_price_1_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
              <p class="tax">(税込)</p>
            </div>
          </li>
          <li class="smpl" id="sample-price-2">
            <p class="smpl-ttl" id="sample-price-2-title"><?php echo $sample_price_2_title; // HTMLタグを含む
                                                          ?></p>
            <img alt="<?php echo htmlspecialchars($sample_price_2_img_alt, ENT_QUOTES, 'UTF-8'); ?>" class="img-fan" src="<?php echo htmlspecialchars($sample_price_2_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="sample-price-2-img" />
            <div>
              <p class="price-label">本体＋標準工事費</p>
              <p class="price"><span id="sample-price-2-price"><?php echo htmlspecialchars($sample_price_2_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
              <p class="tax">(税込)</p>
            </div>
          </li>
          <li class="smpl" id="sample-price-3">
            <p class="smpl-ttl" id="sample-price-3-title"><?php echo $sample_price_3_title; // HTMLタグを含む
                                                          ?></p>
            <img alt="<?php echo htmlspecialchars($sample_price_3_img_alt, ENT_QUOTES, 'UTF-8'); ?>" class="img-fan" src="<?php echo htmlspecialchars($sample_price_3_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="sample-price-3-img" />
            <div>
              <p class="price-label">本体＋標準工事費</p>
              <p class="price"><span id="sample-price-3-price"><?php echo htmlspecialchars($sample_price_3_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
              <p class="tax">(税込)</p>
            </div>
          </li>
        </ul>
      </div>
    </div>
    <?php include '_staff_info.php'; ?>

    <?php include '_lead_contact.php'; ?>

    <section class="company-promise">
      <div class="wrapper">
        <h2 class="sec-title" id="promise-h2"><?php echo $promise_h2; // HTMLタグを含む
                                              ?></h2>
        <p class="lead" id="promise-lead-1"><?php echo $promise_lead_1; // HTMLタグを含む
                                            ?></p>

        <div class="exp-const normal">
          <h3 class="ttl"><span>標準工事とは？</span></h3>
          <p class="txt" id="promise-normal-const-text"><?php echo htmlspecialchars($promise_normal_const_text, ENT_QUOTES, 'UTF-8'); ?></p>
          <div class="normal-detail">
            <p class="lead-list">全て<span>コミコミ価格</span>です！</p>
            <ol class="normal-list">
              <li><img alt="出張費" src="/contractor/img/ventilation-fan-replacement-cost-including-construction01.png" loading="lazy" /></li>
              <li><img alt="換気扇本体" src="/contractor/img/ventilation-fan-replacement-cost-including-construction02.png" loading="lazy" /></li>
              <li><img alt="工事費" src="/contractor/img/ventilation-fan-replacement-cost-including-construction03.png" loading="lazy" /></li>
              <li><img alt="処分費" src="/contractor/img/ventilation-fan-replacement-cost-including-construction04.png" loading="lazy" /></li>
            </ol>
          </div>
        </div>

        <p class="lead">ただし、換気扇工事は設置状況によって作業内容が大きく異なります。<br />プロの視点から、以下のケースでは「追加工事」が必要となる場合がございます。</p>

        <div class="additional-case">
          <div class="sub-title">1.換気扇本体「以外」にも問題がある場合</div>
          <p class="text">長年使用していると、換気扇本体の故障（異音など）と同時に、目に見えない部分が劣化していたり、詰まりにより空気が排出されないことがあります。その場合、本体を新品に交換するだけでは換気能力が完全には回復しませんので、そうした（ダクトや排気口などの）原因となっている箇所の点検や対処も必要となります。</p>
          <div class="mid-title">ダクト（空気の通り道）の劣化・破損</div>
          <p class="text">特に浴室などで使われるアルミ製のダクトは湿気に弱く、ボロボロになったり、穴が開いたりすることがあります。</p>
          <div class="mid-title">排気口（屋外に設置されている空気の出口）の詰まり</div>
          <p class="text">空気の出口がホコリなどで完全に詰まっていると、空気が全く外に押し出されず、換気不良の大きな原因となります。</p>
        </div>

        <div class="additional-case">
          <div class="sub-title">2.特に古い建物で、交換作業が困難な場合（難工事）</div>
          <p class="text">築40年以上などの古い建物では、現在とは工法が異なります。当時の換気扇は、将来的な交換を前提として設計されていないことも多く、取り外し自体が非常に困難な場合があります。<br />主に以下のような状況で、困難な作業となります。</p>
          <ul class="difficult-case-list">
            <li>浴室内に天井裏を確認するための「点検口」がない</li>
            <li>主に集合住宅のトイレで、天井のボードの開口を大きくする作業が必要</li>
            <li>換気扇本体がボルトで強固に吊り下げられている（ボルト吊り設置）</li>
          </ul>
          <p class="text">このような状況では、換気扇の取り外しや設置が非常に困難な作業（難工事）となり、通常よりも多くの時間と技術が必要になります。</p>
        </div>
        <div class="exp-const additional">
          <div class="wrapper">
            <h3 class="ttl"><span>主な追加作業内容詳細</span></h3>
            <ul class="additional-list">
              <li>
                <img alt="天井開口の拡張作業の様子" src="/contractor/img/photo/additional-construction01.webp" loading="lazy" />
                <p class="label">天井開口の拡張作業</p>
              </li>
              <li>
                <img alt="ダクト腐食による交換の様子" src="/contractor/img/photo/additional-construction02.webp" loading="lazy" />
                <p class="label">ダクト腐食による交換</p>
              </li>
              <li>
                <img alt="ボルト吊り換気扇の撤去作業の様子" src="/contractor/img/photo/additional-construction03.webp" loading="lazy" />
                <p class="label">ボルト吊り換気扇の撤去作業</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="sec-ranking">
      <div class="wrapper">
        <h2 class="sec-title" id="ranking-h2"><?php echo $ranking_h2; // HTMLタグを含む
                                              ?></h2>
        <p class="text" id="ranking-intro-text"><?php echo $ranking_intro_text; // HTMLタグを含む
                                                ?></p>
      </div>

      <div class="rnk-list-wrap" id="ranking-category-1">
        <h3 class="rnk-ttl" id="ranking-category-1-title"><?php echo htmlspecialchars($ranking_category_1_title, ENT_QUOTES, 'UTF-8'); ?></h3>
        <ul class="rnk-list">
          <li id="ranking-category-1-rank-1">
            <p class="rnk-icon rnk1">1位</p>
            <div class="info-wrap">
              <div class="img-fan"><img alt="<?php echo htmlspecialchars($ranking_category_1_rank_1_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($ranking_category_1_rank_1_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="ranking-category-1-rank-1-img" /></div>
              <div class="detail">
                <p class="label">天井換気扇</p>
                <p class="brand"><img alt="Panasonic" src="/contractor/img/logo_panasonic.png" loading="lazy" /></p>
                <p class="number" id="ranking-category-1-rank-1-model"><?php echo htmlspecialchars($ranking_category_1_rank_1_model, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="price-wrap">
                  <p class="price-label">本体＋標準工事費</p>
                  <p class="price"><span id="ranking-category-1-rank-1-price"><?php echo htmlspecialchars($ranking_category_1_rank_1_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
                  <p class="tax">(税込)</p>
                </div>
              </div>
            </div>
          </li>
          <li id="ranking-category-1-rank-2">
            <p class="rnk-icon rnk2">2位</p>
            <div class="info-wrap">
              <div class="img-fan"><img alt="<?php echo htmlspecialchars($ranking_category_1_rank_2_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($ranking_category_1_rank_2_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="ranking-category-1-rank-2-img" /></div>
              <div class="detail">
                <p class="label">天井換気扇</p>
                <p class="brand"><img alt="Panasonic" src="/contractor/img/logo_panasonic.png" loading="lazy" /></p>
                <p class="number" id="ranking-category-1-rank-2-model"><?php echo htmlspecialchars($ranking_category_1_rank_2_model, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="price-wrap">
                  <p class="price-label">本体＋標準工事費</p>
                  <p class="price"><span id="ranking-category-1-rank-2-price"><?php echo htmlspecialchars($ranking_category_1_rank_2_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
                  <p class="tax">(税込)</p>
                </div>
              </div>
            </div>
          </li>
          <li id="ranking-category-1-rank-3">
            <p class="rnk-icon rnk3">3位</p>
            <div class="info-wrap">
              <div class="img-fan"><img alt="<?php echo htmlspecialchars($ranking_category_1_rank_3_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($ranking_category_1_rank_3_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="ranking-category-1-rank-3-img" /></div>
              <div class="detail">
                <p class="label">浴室換気扇</p>
                <p class="brand"><img alt="MITSUBISHI" src="/contractor/img/logo_mitsubishi.png" loading="lazy" /></p>
                <p class="number" id="ranking-category-1-rank-3-model"><?php echo htmlspecialchars($ranking_category_1_rank_3_model, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="price-wrap">
                  <p class="price-label">本体＋標準工事費</p>
                  <p class="price"><span id="ranking-category-1-rank-3-price"><?php echo htmlspecialchars($ranking_category_1_rank_3_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
                  <p class="tax">(税込)</p>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </div>
      <div class="rnk-list-wrap" id="ranking-category-2">
        <h3 class="rnk-ttl" id="ranking-category-2-title"><?php echo htmlspecialchars($ranking_category_2_title, ENT_QUOTES, 'UTF-8'); ?></h3>
        <ul class="rnk-list">
          <li id="ranking-category-2-rank-1">
            <p class="rnk-icon rnk1">1位</p>
            <div class="info-wrap">
              <div class="img-fan"><img alt="<?php echo htmlspecialchars($ranking_category_2_rank_1_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($ranking_category_2_rank_1_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="ranking-category-2-rank-1-img" /></div>
              <div class="detail">
                <p class="label">パイプファン</p>
                <p class="brand"><img alt="MITSUBISHI ELECTRIC" src="/contractor/img/logo_mitsubishi.png" loading="lazy" /></p>
                <p class="number" id="ranking-category-2-rank-1-model"><?php echo htmlspecialchars($ranking_category_2_rank_1_model, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="price-wrap">
                  <p class="price-label">本体＋標準工事費</p>
                  <p class="price"><span id="ranking-category-2-rank-1-price"><?php echo htmlspecialchars($ranking_category_2_rank_1_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
                  <p class="tax">(税込)</p>
                </div>
              </div>
            </div>
          </li>
          <li id="ranking-category-2-rank-2">
            <p class="rnk-icon rnk2">2位</p>
            <div class="info-wrap">
              <div class="img-fan"><img alt="<?php echo htmlspecialchars($ranking_category_2_rank_2_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($ranking_category_2_rank_2_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="ranking-category-2-rank-2-img" /></div>
              <div class="detail">
                <p class="label">パイプファン</p>
                <p class="brand"><img alt="Panasonic" src="/contractor/img/logo_panasonic.png" loading="lazy" /></p>
                <p class="number" id="ranking-category-2-rank-2-model"><?php echo htmlspecialchars($ranking_category_2_rank_2_model, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="price-wrap">
                  <p class="price-label">本体＋標準工事費</p>
                  <p class="price"><span id="ranking-category-2-rank-2-price"><?php echo htmlspecialchars($ranking_category_2_rank_2_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
                  <p class="tax">(税込)</p>
                </div>
              </div>
            </div>
          </li>
          <li id="ranking-category-2-rank-3">
            <p class="rnk-icon rnk3">3位</p>
            <div class="info-wrap">
              <div class="img-fan"><img alt="<?php echo htmlspecialchars($ranking_category_2_rank_3_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($ranking_category_2_rank_3_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="ranking-category-2-rank-3-img" /></div>
              <div class="detail">
                <p class="label">天井換気扇</p>
                <p class="brand"><img alt="Panasonic" src="/contractor/img/logo_panasonic.png" loading="lazy" /></p>
                <p class="number" id="ranking-category-2-rank-3-model"><?php echo htmlspecialchars($ranking_category_2_rank_3_model, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="price-wrap">
                  <p class="price-label">本体＋標準工事費</p>
                  <p class="price"><span id="ranking-category-2-rank-3-price"><?php echo htmlspecialchars($ranking_category_2_rank_3_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
                  <p class="tax">(税込)</p>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </div>
      <div class="rnk-list-wrap" id="ranking-category-3">
        <h3 class="rnk-ttl" id="ranking-category-3-title"><?php echo htmlspecialchars($ranking_category_3_title, ENT_QUOTES, 'UTF-8'); ?></h3>
        <ul class="rnk-list">
          <li id="ranking-category-3-rank-1">
            <p class="rnk-icon rnk1">1位</p>
            <div class="info-wrap">
              <div class="img-fan"><img alt="<?php echo htmlspecialchars($ranking_category_3_rank_1_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($ranking_category_3_rank_1_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="ranking-category-3-rank-1-img" /></div>
              <div class="detail">
                <p class="label">2室換気扇</p>
                <p class="brand"><img alt="MITSUBISHI ELECTRIC" src="/contractor/img/logo_mitsubishi.png" loading="lazy" /></p>
                <p class="number" id="ranking-category-3-rank-1-model"><?php echo htmlspecialchars($ranking_category_3_rank_1_model, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="price-wrap">
                  <p class="price-label">本体＋標準工事費</p>
                  <p class="price"><span id="ranking-category-3-rank-1-price"><?php echo htmlspecialchars($ranking_category_3_rank_1_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
                  <p class="tax">(税込)</p>
                </div>
              </div>
            </div>
          </li>
          <li id="ranking-category-3-rank-2">
            <p class="rnk-icon rnk2">2位</p>
            <div class="info-wrap">
              <div class="img-fan"><img alt="<?php echo htmlspecialchars($ranking_category_3_rank_2_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($ranking_category_3_rank_2_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="ranking-category-3-rank-2-img" /></div>
              <div class="detail">
                <p class="label">3室換気扇</p>
                <p class="brand"><img alt="MITSUBISHI" src="/contractor/img/logo_mitsubishi.png" loading="lazy" /></p>
                <p class="number" id="ranking-category-3-rank-2-model"><?php echo htmlspecialchars($ranking_category_3_rank_2_model, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="price-wrap">
                  <p class="price-label">本体＋標準工事費</p>
                  <p class="price"><span id="ranking-category-3-rank-2-price"><?php echo htmlspecialchars($ranking_category_3_rank_2_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
                  <p class="tax">(税込)</p>
                </div>
              </div>
            </div>
          </li>
          <li id="ranking-category-3-rank-3">
            <p class="rnk-icon rnk3">3位</p>
            <div class="info-wrap">
              <div class="img-fan"><img alt="<?php echo htmlspecialchars($ranking_category_3_rank_3_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($ranking_category_3_rank_3_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="ranking-category-3-rank-3-img" /></div>
              <div class="detail">
                <p class="label">中間ダクトファン</p>
                <p class="brand"><img alt="MITSUBISHI" src="/contractor/img/logo_mitsubishi.png" loading="lazy" /></p>
                <p class="number" id="ranking-category-3-rank-3-model"><?php echo htmlspecialchars($ranking_category_3_rank_3_model, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="price-wrap">
                  <p class="price-label">本体＋標準工事費</p>
                  <p class="price"><span id="ranking-category-3-rank-3-price"><?php echo htmlspecialchars($ranking_category_3_rank_3_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
                  <p class="tax">(税込)</p>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </div>
      <div class="rnk-list-wrap" id="ranking-category-4">
        <h3 class="rnk-ttl" id="ranking-category-4-title"><?php echo htmlspecialchars($ranking_category_4_title, ENT_QUOTES, 'UTF-8'); ?></h3>
        <ul class="rnk-list">
          <li id="ranking-category-4-rank-1">
            <p class="rnk-icon rnk1">1位</p>
            <div class="info-wrap">
              <div class="img-fan"><img alt="<?php echo htmlspecialchars($ranking_category_4_rank_1_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($ranking_category_4_rank_1_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="ranking-category-4-rank-1-img" /></div>
              <div class="detail">
                <p class="label">天井換気扇</p>
                <p class="brand"><img alt="MITSUBISHI ELECTRIC" src="/contractor/img/logo_mitsubishi.png" loading="lazy" /></p>
                <p class="number" id="ranking-category-4-rank-1-model"><?php echo htmlspecialchars($ranking_category_4_rank_1_model, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="price-wrap">
                  <p class="price-label">本体＋標準工事費</p>
                  <p class="price"><span id="ranking-category-4-rank-1-price"><?php echo htmlspecialchars($ranking_category_4_rank_1_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
                  <p class="tax">(税込)</p>
                </div>
              </div>
            </div>
          </li>
          <li id="ranking-category-4-rank-2">
            <p class="rnk-icon rnk2">2位</p>
            <div class="info-wrap">
              <div class="img-fan"><img alt="<?php echo htmlspecialchars($ranking_category_4_rank_2_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($ranking_category_4_rank_2_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="ranking-category-4-rank-2-img" /></div>
              <div class="detail">
                <p class="label">天井換気扇</p>
                <p class="brand"><img alt="Panasonic" src="/contractor/img/logo_panasonic.png" loading="lazy" /></p>
                <p class="number" id="ranking-category-4-rank-2-model"><?php echo htmlspecialchars($ranking_category_4_rank_2_model, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="price-wrap">
                  <p class="price-label">本体＋標準工事費</p>
                  <p class="price"><span id="ranking-category-4-rank-2-price"><?php echo htmlspecialchars($ranking_category_4_rank_2_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
                  <p class="tax">(税込)</p>
                </div>
              </div>
            </div>
          </li>
          <li id="ranking-category-4-rank-3">
            <p class="rnk-icon rnk3">3位</p>
            <div class="info-wrap">
              <div class="img-fan"><img alt="<?php echo htmlspecialchars($ranking_category_4_rank_3_img_alt, ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($ranking_category_4_rank_3_img, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="ranking-category-4-rank-3-img" /></div>
              <div class="detail">
                <p class="label">天井換気扇</p>
                <p class="brand"><img alt="MITSUBISHI ELECTRIC" src="/contractor/img/logo_mitsubishi.png" loading="lazy" /></p>
                <p class="number" id="ranking-category-4-rank-3-model"><?php echo htmlspecialchars($ranking_category_4_rank_3_model, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="price-wrap">
                  <p class="price-label">本体＋標準工事費</p>
                  <p class="price"><span id="ranking-category-4-rank-3-price"><?php echo htmlspecialchars($ranking_category_4_rank_3_price, ENT_QUOTES, 'UTF-8'); ?></span>円</p>
                  <p class="tax">(税込)</p>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </section>

    <section class="sec-additional-detail">
      <div class="wrapper">
        <h2 class="sec-title">
          トイレ・浴室換気扇交換<br />
          主な追加工事
        </h2>
        <div class="accordion-container">
          <div class="accordion ac01">
            <div class="accordion-visible">
              <div class="column">
                <div class="label">
                  <h3 class="sub-ttl">天井ボード開口の拡張作業</h3>
                  <p class="block-price">
                    <span class="per"><?php echo htmlspecialchars($price_additional_1_price_unit, ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="price"><span><?php echo htmlspecialchars(number_format((int)$price_additional_1_price_num), ENT_QUOTES, 'UTF-8'); ?></span>円</span>
                    <span class="tax">(税込)</span>
                  </p>
                </div>
                <div class="image"><img alt="追加工事１、換気扇先行取付けによる天井開口の拡張作業" src="/contractor/img/photo/additional-construction01.webp" loading="lazy" /></div>
              </div>
            </div>
            <div class="accordion-content">
              <div class="incident">
                <p class="txt-alert" id="page-index-add-1-alert"><?php echo htmlspecialchars($page_index_add_1_alert, ENT_QUOTES, 'UTF-8'); ?></p>
                <p id="page-index-add-1-text1"><?php echo htmlspecialchars($page_index_add_1_text1, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="content-image"><img alt="通常、換気扇は後付けで設置されている" src="/contractor/img/photo/normal-installation-condition.webp" loading="lazy" /></div>
                <p id="page-index-add-1-text2"><?php echo htmlspecialchars($page_index_add_1_text2, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="content-image"><img alt="換気扇が先行取付けされていると、そのままでは撤去できない" src="/contractor/img/photo/advance-installation-condition.webp" loading="lazy" /></div>
              </div>
              <div class="approach">
                <p id="page-index-add-1-text3"><?php echo htmlspecialchars($page_index_add_1_text3, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="content-image next-exist"><img alt="天井開口を大きくする工事が必要となる" src="/contractor/img/photo/board-opening-expansion01.webp" loading="lazy" /></div>
                <p id="page-index-add-1-text4"><?php echo htmlspecialchars($page_index_add_1_text4, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="content-image next-exist"><img alt="天井開口を大きくして新しい換気扇を設置する" src="/contractor/img/photo/board-opening-expansion02.webp" loading="lazy" /></div>
                <p id="page-index-add-1-text5"><?php echo htmlspecialchars($page_index_add_1_text5, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="content-image"><img alt="換気効率が低下しないようにアルミテープですき間を塞ぐ" src="/contractor/img/photo/board-opening-expansion03.webp" loading="lazy" /></div>
              </div>
            </div>
            <div class="accordion-header" onclick="toggleAccordion(this)">
              <span class="js-toggle-text toggle-text">詳細をみる</span><span class="js-toggle-symbol toggle-symbol">＋</span>
            </div>
          </div>
          <div class="accordion ac02">
            <div class="accordion-visible">
              <div class="column">
                <div class="label">
                  <h3 class="sub-ttl">ダクト腐食による交換</h3>
                  <p class="block-price">
                    <span class="per"><?php echo htmlspecialchars($price_additional_2_price_unit, ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="price"><span><?php echo htmlspecialchars(number_format((int)$price_additional_2_price_num), ENT_QUOTES, 'UTF-8'); ?></span>円</span>
                    <span class="tax">(税込)</span>
                  </p>
                </div>
                <div class="image"><img alt="追加工事２、アルミダクト腐食による交換工事" src="/contractor/img/photo/additional-construction02.webp" loading="lazy" /></div>
              </div>
            </div>
            <div class="accordion-content">
              <div class="incident">
                <p id="page-index-add-2-text1"><?php echo htmlspecialchars($page_index_add_2_text1, ENT_QUOTES, 'UTF-8'); ?></p>
                <ul class="compare-duct">
                  <li class="duct">
                    <p>ボロボロ</p><img alt="浴室換気扇のアルミダクトは腐食していることがある" src="/contractor/img/photo/corroded-aluminum-duct.webp" loading="lazy" />
                  </li>
                  <li class="duct normal">
                    <p>正常</p><img alt="浴室換気扇のアルミダクトが腐食してたら交換が必要" src="/contractor/img/photo/aluminum-duct-replacement.webp" loading="lazy" />
                  </li>
                </ul>
                <div id="page-index-add-2-text2"><?php echo $page_index_add_2_text2; // HTMLタグを含む
                                                  ?></div>
              </div>
            </div>
            <div class="accordion-header" onclick="toggleAccordion(this)">
              <span class="js-toggle-text toggle-text">詳細をみる</span><span class="js-toggle-symbol toggle-symbol">＋</span>
            </div>
          </div>
          <div class="accordion ac03">
            <div class="accordion-visible">
              <div class="column">
                <div class="label">
                  <h3 class="sub-ttl">ボルト吊り設置換気扇の撤去</h3>
                  <p class="block-price">
                    <span class="per"><?php echo htmlspecialchars($price_additional_3_price_unit, ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="price"><span><?php echo htmlspecialchars(number_format((int)$price_additional_3_price_num), ENT_QUOTES, 'UTF-8'); ?></span>円程</span>
                    <span class="tax">(税込)</span>
                  </p>
                </div>
                <div class="image"><img alt="追加工事３、ボルト吊り設置による換気扇の撤去工事" src="/contractor/img/photo/additional-construction03.webp" loading="lazy" /></div>
              </div>
            </div>
            <div class="accordion-content">
              <div class="incident">
                <p class="txt-alert" id="page-index-add-3-alert"><?php echo htmlspecialchars($page_index_add_3_alert, ENT_QUOTES, 'UTF-8'); ?></p>
                <p id="page-index-add-3-text1"><?php echo htmlspecialchars($page_index_add_3_text1, ENT_QUOTES, 'UTF-8'); ?></p>
                <ul class="bolt-problem">
                  <li class="problem">
                    <p>ボルト吊りされている！</p><img alt="ボルト吊りされている換気扇" src="/contractor/img/photo/bolt-hanging.webp" loading="lazy" />
                  </li>
                  <li class="problem">
                    <p>天井点検口がない！</p><img alt="天井点検口がないと換気扇撤去が困難になることも" src="/contractor/img/photo/no-ceiling-access-doors.webp" loading="lazy" />
                  </li>
                </ul>
              </div>
              <div class="approach">
                <p id="page-index-add-3-text2"><?php echo htmlspecialchars($page_index_add_3_text2, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="content-image next-exist"><img alt="換気扇を壊して撤去する" src="/contractor/img/photo/need-to-break.webp" loading="lazy" /></div>
                <p id="page-index-add-3-text3"><?php echo htmlspecialchars($page_index_add_3_text3, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="content-image"><img alt="換気扇を壊して撤去するには１～２時間を要する" src="/contractor/img/photo/takes-1-2-hours-to-remove.webp" loading="lazy" /></div>
              </div>
            </div>
            <div class="accordion-header" onclick="toggleAccordion(this)">
              <span class="js-toggle-text toggle-text">詳細をみる</span><span class="js-toggle-symbol toggle-symbol">＋</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="sec-strengths">
      <div class="wrapper">
        <h2 class="sec-title" id="strengths-h2"><?php echo $strengths_h2; // HTMLタグを含む
                                                ?></h2>
        <ul class="strengths-list">
          <li class="strengths-item" id="strengths-item-1">
            <h3 class="sub-title" id="strengths-item-1-title"><?php echo htmlspecialchars($strengths_item_1_title, ENT_QUOTES, 'UTF-8'); ?></h3>
            <p class="text" id="strengths-item-1-text"><?php echo nl2br(htmlspecialchars($strengths_item_1_text, ENT_QUOTES, 'UTF-8')); // nl2brで自動改行
                                                        ?></p>
          </li>
          <li class="strengths-item" id="strengths-item-2">
            <h3 class="sub-title" id="strengths-item-2-title"><?php echo htmlspecialchars($strengths_item_2_title, ENT_QUOTES, 'UTF-8'); ?></h3>
            <p class="text" id="strengths-item-2-text"><?php echo nl2br(htmlspecialchars($strengths_item_2_text, ENT_QUOTES, 'UTF-8')); // nl2brで自動改行
                                                        ?></p>
          </li>
        </ul>
      </div>
      <div class="any-place">
        <h3 class="sub-title">オフィス・店舗・工場の大きな換気扇にも対応しております！</h3>
        <ul class="place-list">
          <li class="office"><img alt="オフィスの換気扇交換にも対応" src="/contractor/img/office-ventilation-fan-replacement.webp" loading="lazy" /></li>
          <li class="kitchen"><img alt="厨房の換気扇・中間ファン交換にも対応" src="/contractor/img/kitchen-fan-replacement.webp" loading="lazy" /></li>
          <li class="pressure"><img alt="工場・倉庫の有圧換気扇交換にも対応" src="/contractor/img/pressure-ventilation-fan-replacement.webp" loading="lazy" /></li>
        </ul>
      </div>
    </section>

    <section class="sec-work">
      <div class="wrapper">
        <h2 class="sec-title">換気扇交換：施工事例</h2>
        <p class="sec-sub-title" id="work-subtitle"><?php echo htmlspecialchars($work_subtitle, ENT_QUOTES, 'UTF-8'); ?></p>
        <ul class="work-list">
          <li class="work-item" id="work-item-1">
            <img src="<?php echo htmlspecialchars($work_item_1_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($work_item_1_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="work-item-1-img" />
            <h3 class="title" id="work-item-1-title"><?php echo htmlspecialchars($work_item_1_title, ENT_QUOTES, 'UTF-8'); ?></h3>
            <p class="text" id="work-item-1-text"><?php echo htmlspecialchars($work_item_1_text, ENT_QUOTES, 'UTF-8'); ?></p>
          </li>
          <li class="work-item" id="work-item-2">
            <img src="<?php echo htmlspecialchars($work_item_2_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($work_item_2_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="work-item-2-img" />
            <h3 class="title" id="work-item-2-title"><?php echo htmlspecialchars($work_item_2_title, ENT_QUOTES, 'UTF-8'); ?></h3>
            <p class="text" id="work-item-2-text"><?php echo htmlspecialchars($work_item_2_text, ENT_QUOTES, 'UTF-8'); ?></p>
          </li>
          <li class="work-item" id="work-item-3">
            <img src="<?php echo htmlspecialchars($work_item_3_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($work_item_3_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="work-item-3-img" />
            <h3 class="title" id="work-item-3-title"><?php echo htmlspecialchars($work_item_3_title, ENT_QUOTES, 'UTF-8'); ?></h3>
            <p class="text" id="work-item-3-text"><?php echo htmlspecialchars($work_item_3_text, ENT_QUOTES, 'UTF-8'); ?></p>
          </li>
          <li class="work-item" id="work-item-4">
            <img src="<?php echo htmlspecialchars($work_item_4_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($work_item_4_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="work-item-4-img" />
            <h3 class="title" id="work-item-4-title"><?php echo htmlspecialchars($work_item_4_title, ENT_QUOTES, 'UTF-8'); ?></h3>
            <p class="text" id="work-item-4-text"><?php echo htmlspecialchars($work_item_4_text, ENT_QUOTES, 'UTF-8'); ?></p>
          </li>
        </ul>
      </div>
    </section>

    <section class="sec-reviews">
      <div class="wrapper">
        <h2 class="sec-title">お客様の声</h2>
        <p class="sec-sub-title" id="review-subtitle"><?php echo htmlspecialchars($review_subtitle, ENT_QUOTES, 'UTF-8'); ?></p>
        <ul class="reviews-list">
          <li class="review-item" id="review-item-1">
            <figure class="customer">
              <img src="<?php echo htmlspecialchars($review_item_1_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($review_item_1_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="review-item-1-img" />
              <figcaption id="review-item-1-caption"><?php echo htmlspecialchars($review_item_1_caption, ENT_QUOTES, 'UTF-8'); ?></figcaption>
            </figure>
            <div class="review">
              <h3 class="title" id="review-item-1-title"><?php echo htmlspecialchars($review_item_1_title, ENT_QUOTES, 'UTF-8'); ?></h3>
              <p class="text" id="review-item-1-text"><?php echo htmlspecialchars($review_item_1_text, ENT_QUOTES, 'UTF-8'); ?></p>
              <div class="shop-reply" id="review-item-1-reply"><?php echo $review_item_1_reply; // HTMLタグを含む
                                                                ?></div>
            </div>
          </li>
          <li class="review-item" id="review-item-2">
            <figure class="customer">
              <img src="<?php echo htmlspecialchars($review_item_2_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($review_item_2_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="review-item-2-img" />
              <figcaption id="review-item-2-caption"><?php echo htmlspecialchars($review_item_2_caption, ENT_QUOTES, 'UTF-8'); ?></figcaption>
            </figure>
            <div class="review">
              <h3 class="title" id="review-item-2-title"><?php echo htmlspecialchars($review_item_2_title, ENT_QUOTES, 'UTF-8'); ?></h3>
              <p class="text" id="review-item-2-text"><?php echo htmlspecialchars($review_item_2_text, ENT_QUOTES, 'UTF-8'); ?></p>
              <div class="shop-reply" id="review-item-2-reply"><?php echo $review_item_2_reply; // HTMLタグを含む
                                                                ?></div>
            </div>
          </li>
          <li class="review-item" id="review-item-3">
            <figure class="customer">
              <img src="<?php echo htmlspecialchars($review_item_3_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($review_item_3_img_alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" id="review-item-3-img" />
              <figcaption id="review-item-3-caption"><?php echo htmlspecialchars($review_item_3_caption, ENT_QUOTES, 'UTF-8'); ?></figcaption>
            </figure>
            <div class="review">
              <h3 class="title" id="review-item-3-title"><?php echo htmlspecialchars($review_item_3_title, ENT_QUOTES, 'UTF-8'); ?></h3>
              <p class="text" id="review-item-3-text"><?php echo htmlspecialchars($review_item_3_text, ENT_QUOTES, 'UTF-8'); ?></p>
              <div class="shop-reply" id="review-item-3-reply"><?php echo $review_item_3_reply; // HTMLタグを含む
                                                                ?></div>
            </div>
          </li>
        </ul>
      </div>
    </section>

    <section class="sec-faq">
      <div class="wrapper">
        <h2 class="sec-title">よくある質問</h2>
        <div class="faq">
          <div class="faq-item js-faq-item is-open">
            <div class="faq-question js-faq-question"><?php echo htmlspecialchars($faq_answer_1_q, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="faq-answer js-faq-answer" id="faq-answer-1"><?php echo $faq_answer_1_a; // HTMLタグを含む
                                                                    ?></div>
          </div>
          <div class="faq-item js-faq-item">
            <div class="faq-question js-faq-question"><?php echo htmlspecialchars($faq_answer_2_q, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="faq-answer js-faq-answer" id="faq-answer-2"><?php echo $faq_answer_2_a; // HTMLタグを含む
                                                                    ?></div>
          </div>
          <div class="faq-item js-faq-item">
            <div class="faq-question js-faq-question"><?php echo htmlspecialchars($faq_answer_3_q, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="faq-answer js-faq-answer" id="faq-answer-3"><?php echo $faq_answer_3_a; // HTMLタグを含む
                                                                    ?></div>
          </div>
          <div class="faq-item js-faq-item">
            <div class="faq-question js-faq-question"><?php echo htmlspecialchars($faq_answer_4_q, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="faq-answer js-faq-answer" id="faq-answer-4"><?php echo $faq_answer_4_a; // HTMLタグを含む
                                                                    ?></div>
          </div>
          <div class="faq-item js-faq-item">
            <div class="faq-question js-faq-question"><?php echo htmlspecialchars($faq_answer_5_q, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="faq-answer js-faq-answer" id="faq-answer-5"><?php echo $faq_answer_5_a; // HTMLタグを含む
                                                                    ?></div>
          </div>
          <div class="faq-item js-faq-item">
            <div class="faq-question js-faq-question"><?php echo htmlspecialchars($faq_answer_6_q, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="faq-answer js-faq-answer" id="faq-answer-6"><?php echo $faq_answer_6_a; // HTMLタグを含む
                                                                    ?></div>
          </div>
          <div class="faq-item js-faq-item">
            <div class="faq-question js-faq-question"><?php echo htmlspecialchars($faq_answer_7_q, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="faq-answer js-faq-answer" id="faq-answer-7"><?php echo $faq_answer_7_a; // HTMLタグを含む
                                                                    ?></div>
          </div>
          <div class="faq-item js-faq-item">
            <div class="faq-question js-faq-question"><?php echo htmlspecialchars($faq_answer_8_q, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="faq-answer js-faq-answer" id="faq-answer-8"><?php echo $faq_answer_8_a; // HTMLタグを含む
                                                                    ?></div>
          </div>
        </div>
      </div>
    </section>

    <?php include '_lead_contact.php'; ?>

  </main>

  <?php include '_footer.php'; ?>

</body>

</html>
