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

// CSV「４、トップページ」より（犬飼電気工事様 仕様）
$meta_title = "名古屋市名東区の換気扇交換業者 犬飼電気工事｜費用総額表示・電気工事士在籍";
$meta_description = "名古屋市名東区の換気扇交換業者「犬飼電気工事」。電気工事歴15年、店舗・事務所工事の経験豊富。換気工事は累計1000件以上の実績で、住宅から施設まで幅広く対応します。適正価格と安心の施工をお約束。対応エリア：名東区、東区、千種区、守山区、北区、尾張旭市、長久手市、瀬戸市。無料見積もり受付中。";
$rep_mv_preload = "img/bg_mv_person.webp";
$mv_h1 = "名古屋市名東区の換気扇交換業者 犬飼電気工事";
$mv_h2 = '<span>名古屋市名東区で実績500件以上!</span><br /> <span>換気扇のトラブルは</span><br /> <span>犬飼電気工事へ！</span>';
$mv_rep_img = "img/bg_mv_person.webp";
$mv_rep_img_alt = "犬飼電気工事の担当：犬飼　孝則";

$sample_price_main_title = '記載の価格は全て<span>適正価格の総額表示！</span>';
$sample_price_1_title = '名東区の<br class="br-sp" />【戸建て】<br class="br-sp" />浴室換気扇<br />交換実績No1';
$sample_price_1_img = "/contractor/img/FY-17C8_logo.webp";
$sample_price_1_img_alt = "名古屋市名東区 犬飼電気工事の浴室換気扇交換で最も多いサイズの浴室換気扇交換費用";
$sample_price_1_price = "26,400";
$sample_price_2_title = '名東区の<br class="br-sp" />【マンション】<br class="br-sp" />2室換気扇<br />交換実績No1';
$sample_price_2_img = "/contractor/img/VD-15ZFC13_logo.webp";
$sample_price_2_img_alt = "名古屋市名東区 犬飼電気工事の集合住宅で最も多いサイズの2室換気扇交換費用";
$sample_price_2_price = "30,800";
$sample_price_3_title = '名東区の<br class="br-sp" />【事務所】<br class="br-sp" />天井換気扇<br />交換実績No1';
$sample_price_3_img = "/contractor/img/VD-15ZFC13_logo.webp";
$sample_price_3_img_alt = "名古屋市名東区 犬飼電気工事の事務所で最も多いサイズの換気扇交換費用";
$sample_price_3_price = "33,000";

$promise_h2 = '犬飼電気工事のお約束：<br class="br-sp" />「適正価格」と「安心施工」';
$promise_lead_1 = '私たちは価格の透明性を徹底しています。<br />サイト表示価格は、標準的な作業費をすべて含んだ「適正価格」であり、<br /><span class="emphasis">不当な追加請求は一切いたしません。</span>';
$promise_normal_const_text = "名古屋市名東区の換気扇交換業者『犬飼電気工事』の、出張費から処分までを含めた総額です。90％以上のお客様は標準工事で対応できます。";

$ranking_h2 = 'トイレ・浴室換気扇交換<br /> 名東区・東区・千種区・守山区・北区・尾張旭市・長久手市・瀬戸市での<br /> 犬飼電気工事実績数ランキング';
$ranking_intro_text = '犬飼電気工事は、名古屋市名東区を拠点に、東区、千種区、守山区、北区、尾張旭市、長久手市、瀬戸市での工事に迅速対応いたします。電気工事歴15年、累計1000件以上の換気工事の中でも、特に店舗・事務所での施工経験が豊富です。<br /><br />お使いの換気扇の型番（品番）がわかれば、多くの場合、同等性能を持つ「後継機種」への交換となります。当ランキングは、そうした名東区近郊で交換頻度の高い機種の費用を掲載しておりますので、ぜひ交換総額の目安としてご活用ください。';

// ★★★ 不足していたランキング変数をすべて定義 ★★★
$ranking_category_1_title = "戸建て浴室換気扇";
$ranking_category_1_rank_1_img = "/contractor/img/fan/FY-17C8.webp";
$ranking_category_1_rank_1_img_alt = "名古屋市名東区 犬飼電気工事の戸建て浴室換気扇交換実績ランキング１位のFY-17C8";
$ranking_category_1_rank_1_model = "FY-17C8";
$ranking_category_1_rank_1_price = "26,400";
$ranking_category_1_rank_2_img = "/contractor/img/fan/FY-24C8.webp";
$ranking_category_1_rank_2_img_alt = "名古屋市名東区 犬飼電気工事の戸建て浴室換気扇交換実績ランキング２位のFY-24C8";
$ranking_category_1_rank_2_model = "FY-24C8";
$ranking_category_1_rank_2_price = "28,600";
$ranking_category_1_rank_3_img = "/contractor/img/fan/V-13BS7.webp";
$ranking_category_1_rank_3_img_alt = "名古屋市名東区 犬飼電気工事の戸建て浴室換気扇交換実績ランキング３位のV-13BS7";
$ranking_category_1_rank_3_model = "V-13BS7";
$ranking_category_1_rank_3_price = "26,400";
$ranking_category_2_title = "戸建てトイレ換気扇";
$ranking_category_2_rank_1_img = "/contractor/img/fan/V-08P8.webp";
$ranking_category_2_rank_1_img_alt = "名古屋市名東区 犬飼電気工事の戸建てトイレ換気扇交換実績ランキング１位のV-08P8";
$ranking_category_2_rank_1_model = "V-08P8";
$ranking_category_2_rank_1_price = "19,800";
$ranking_category_2_rank_2_img = "/contractor/img/fan/FY-08PFE9D.webp";
$ranking_category_2_rank_2_img_alt = "名古屋市名東区 犬飼電気工事の戸建てトイレ換気扇交換実績ランキング２位のFY-08PFE9D";
$ranking_category_2_rank_2_model = "FY-08PFE9D";
$ranking_category_2_rank_2_price = "19,800";
$ranking_category_2_rank_3_img = "/contractor/img/fan/FY-17C8.webp";
$ranking_category_2_rank_3_img_alt = "名古屋市名東区 犬飼電気工事の戸建てトイレ換気扇交換実績ランキング３位のFY-17C8";
$ranking_category_2_rank_3_model = "FY-17C8";
$ranking_category_2_rank_3_price = "26,400";
$ranking_category_3_title = "集合住宅浴室換気扇";
$ranking_category_3_rank_1_img = "/contractor/img/fan/VD-15ZFC13.webp";
$ranking_category_3_rank_1_img_alt = "名古屋市名東区 犬飼電気工事の集合住宅浴室換気扇交換実績ランキング１位のVD-15ZFC14";
$ranking_category_3_rank_1_model = "VD-15ZFC14";
$ranking_category_3_rank_1_price = "33,000";
$ranking_category_3_rank_2_img = "/contractor/img/fan/VD-15ZFLC13.webp";
$ranking_category_3_rank_2_img_alt = "名古屋市名東区 犬飼電気工事の集合住宅浴室換気扇交換実績ランキング２位のVD-15ZFLC14";
$ranking_category_3_rank_2_model = "VD-15ZFLC14";
$ranking_category_3_rank_2_price = "44,000";
$ranking_category_3_rank_3_img = "/contractor/img/fan/V-18ZMC6.webp";
$ranking_category_3_rank_3_img_alt = "名古屋市名東区 犬飼電気工事の集合住宅浴室換気扇交換実績ランキング３位のV-18ZMC6";
$ranking_category_3_rank_3_model = "V-18ZMC6";
$ranking_category_3_rank_3_price = "66,000";
$ranking_category_4_title = "集合住宅トイレ換気扇";
$ranking_category_4_rank_1_img = "/contractor/img/fan/VD-10ZC13.webp";
$ranking_category_4_rank_1_img_alt = "名古屋市名東区 犬飼電気工事の集合住宅トイレ換気扇交換実績ランキング１位のVD-10ZC14";
$ranking_category_4_rank_1_model = "VD-10ZC14";
$ranking_category_4_rank_1_price = "26,400";
$ranking_category_4_rank_2_img = "/contractor/img/fan/FY-17C8.webp";
$ranking_category_4_rank_2_img_alt = "名古屋市名東区 犬飼電気工事の集合住宅トイレ換気扇交換実績ランキング２位のFY-17C8";
$ranking_category_4_rank_2_model = "FY-17C8";
$ranking_category_4_rank_2_price = "26,400";
$ranking_category_4_rank_3_img = "/contractor/img/fan/VD-13ZC13.webp";
$ranking_category_4_rank_3_img_alt = "名古屋市名東区 犬飼電気工事の集合住宅トイレ換気扇交換実績ランキング３位のVD-13ZC14";
$ranking_category_4_rank_3_model = "VD-13ZC14";
$ranking_category_4_rank_3_price = "27,500";
// ★★★ ランキング変数定義ここまで ★★★

$strengths_h2 = '名東区の換気扇事情と<br class="br-sp" />犬飼電気工事の強み';
$strengths_item_1_title = "名東区の特性と換気扇需要";
$strengths_item_1_text = "名古屋市名東区は、市内でも屈指の住環境が整った人気の住宅地です。特に転勤で住まわれるご家庭も多く、比較的新しい分譲マンションや高品質な賃貸住宅が非常に高い密度で集中しているエリアです。\n\nそのため、戸建て住宅の標準的な換気扇はもちろん、マンション特有の「2室・3室換気扇（浴室・洗面・トイレを1台でまかなうタイプ）」の交換需要が非常に安定して高いのが特徴です。\n\nその一方で、東山通（グリーンロード）や環状2号線といった幹線道路沿いには、飲食店、クリニック、小～中規模のオフィスや店舗が切れ目なく続いています。";
$strengths_item_2_title = "犬飼電気工事の地域への取り組み";
$strengths_item_2_text = "当社（犬飼電気工事）は、こうした名東区の多様なニーズ（マンションの多室換気扇から店舗の大型設備まで）に応えるため、電気工事歴15年で培った「店舗・事務所」の豊富な施工経験を最大の強みとしています。\n\n換気工事は累計1000件以上の実績を誇り、一般的な住宅用換気扇はもちろん、施設向けの大型換気扇や専門知識が必要なダクト工事にも迅速に対応可能です。住宅から施設まで、名東区の特性を熟知した専門家として、「適正価格」で最適な換気プランをご提案いたします。";

$work_subtitle = "名東区・近郊の事例";

// 施工事例 1
$work_item_1_img = "img/inuden-meitouku-bathroom-fan-01.webp";
$work_item_1_img_alt = "名古屋市名東区の戸建て住宅で交換した浴室換気扇VD-10ZC14（施工後）";
$work_item_1_title = "名古屋市名東区の戸建てにて浴室換気扇を交換（三菱VD-10ZC14)";
$work_item_1_text = "名古屋市名東区の戸建て住宅にお住まいのお客様より、「浴室換気扇の音が非常にうるさくなった」とご相談をいただきました。約25年ご使用された三菱電機製「VD-10ZC4」で、経年劣化によるモーターの軸ブレが原因でした。同等性能を持つ後継機種「VD-10ZC14」へ、適正価格にて交換をご提案。約1時間半の作業で、静かな浴室環境を取り戻しました。";

// 施工事例 2
$work_item_2_img = "img/inuden-setocity-bathroom-dryer-fan.webp";
$work_item_2_img_alt = "瀬戸市の戸建てで交換した浴室乾燥暖房機（V-141BZ5）";
$work_item_2_title = "瀬戸市の戸建てにて浴室乾燥暖房機を交換（三菱V-141BZ5）";
$work_item_2_text = "瀬戸市の戸建て住宅にお住まいのお客様より、「浴室乾燥暖房機の換気機能だけが全く動作しなくなった」とのご依頼でした。現地で確認したところ、換気用のモーター故障と判明しました。今回は、同等機能を持つ三菱電機の「V-141BZ5」への本体交換を実施。換気不良によるカビの悩みも解消され、お客様にもご安心いただけました。";

// 施工事例 3
$work_item_3_img = "img/inuden-meitouku-office-fan.webp";
$work_item_3_img_alt = "名東区の事務所で交換した換気扇（DVF-T14L）";
$work_item_3_title = "名東区の事務所にて換気扇を交換（東芝DVF-T14L）";
$work_item_3_text = "名古屋市名東区の事務所（オフィス）様より、「天井埋込型の換気扇から異音がする」とのことでご相談をいただきました。犬飼電気工事は、店舗・事務所の施工経験も豊富です。設置されていた東芝製の旧機種から、後継品である「DVF-T14L」への交換を実施。静かなオフィス環境が戻り、業務にも集中できると喜んでいただけました。";

// 施工事例 4
$work_item_4_img = "img/inuden-moriyamaku-industrial-fan.webp";
$work_item_4_img_alt = "守山区の工場で新設した有圧換気扇（EWF-25ASA2）";
$work_item_4_title = "守山区の工場にて有圧換気扇を増設（三菱EWF-25ASA2）";
$work_item_4_text = "守山区の工場を経営されているお客様より、「夏場の作業場が暑すぎてたまらない」という熱中症対策のご相談をいただきました。現場の空気の流れを計算し、排熱用の有圧換気扇「三菱 EWF-25ASA2」の増設をご提案。犬飼電気工事は電気工事歴15年のプロとして、換気扇の壁面開口工事だけでなく、必要な電源（単相100V）の配線・増設工事まで、すべて一貫して対応いたしました。";

// お客様の声
$review_subtitle = "名東区・近郊の施工実績";
$review_item_1_img = "/assets/img/customer_w02.png";
$review_item_1_img_alt = "浴室換気扇の交換レビューを寄せてくれた名古屋市名東区 A様";
$review_item_1_caption = "名古屋市名東区 A様";
$review_item_1_title = "「浴室の“ゴーッ”という音が消えました！」（名古屋市名東区 A様）";
$review_item_1_text = "浴室の換気扇からすごい音がするようになり、夜間は特に気になっていました。犬飼電気工事さんに相談したところ、すぐに状態を確認して、適正価格で見積もりを出してくれました。工事も手際が良く、交換後は本当に静かになりました。これで安心して入浴できます。頼んで良かったです。";
$review_item_1_reply = "";
$review_item_2_img = "/assets/img/customer_m04.png";
$review_item_2_img_alt = "店舗（ペットショップ）の換気扇交換レビューを寄せてくれた名古屋市名東区 S店長様";
$review_item_2_caption = "名東区 ペットショップ S店長様";
$review_item_2_title = "「店内の匂いが激減！原因は排気口の詰まりでした」（名東区 ペットショップ S店長様）";
$review_item_2_text = "名東区でペットショップを営んでいます。最近どうにも店内の匂いがきつく、換気扇を回しても空気が循環していないと感じていました。犬飼電気工事さんは店舗の経験も豊富だと聞き相談したところ、原因は換気扇本体だけでなく、屋外の排気口に動物の毛がびっしりと詰まっていたことだと判明。全ての換気扇を新しいものに交換し、排気ダクトと排気口も徹底的に清掃してもらいました。おかげで換気能力が完全に復活し、匂いもかなりなくなりました。専門家にお願いして本当に良かったです。";
$review_item_2_reply = "";
$review_item_3_img = "/assets/img/customer_w06.png";
$review_item_3_img_alt = "病院のトイレ換気扇交換レビューを寄せてくれた日進市 B病院様";
$review_item_3_caption = "日進市 B病院様";
$review_item_3_title = "「トイレが静かになり、患者様からも好評です」（日進市 B病院様）";
$review_item_3_text = "日進市の病院です。施設全体が築20年を超え、患者様が利用されるトイレの換気扇から「ブーン」という異音が目立つようになりました。犬飼電気工事さんに相談し、施設全体の点検をお願いしたところ、まずは音が大きいトイレ数カ所を最優先で交換していただくことに。作業もスムーズで、交換後は本当に静かになり、患者様からも「音が気にならなくなった」と好評です。他のフロアも順次お願いしようと思います。";
$review_item_3_reply = "";

// よくある質問 (FAQ)
$faq_answer_1_q = "見積もりは本当に無料ですか？";
$faq_answer_1_a = 'はい、お見積もりは無料です。特に対応エリア（名東区、東区、千種区など）は迅速に対応いたします。<br />LINEやメールで、お使いの換気扇の型番（品番）や設置状況のお写真をお送りいただければ、電気工事歴15年の担当（犬飼）が「適正価格」での交換費用をオンラインでご提示します。※ただし、天井裏に隠れている中間ダクトファンや、古いマンションなどで特殊な設置状況が予想される場合は、正確な費用を算出するため無料の現地調査をお願いする場合がございます。';
$faq_answer_2_q = "サイトに載っている「標準工事費」には何が含まれていますか？";
$faq_answer_2_a = '掲載価格は「商品本体代」＋「交換作業費」＋「出張費」＋「古い換気扇の処分費」を全て含んだ「コミコミ総額表示」です。犬飼電気工事では、これが「適正価格」の基本だと考えています。ほとんどのお客様は、この標準工事費のみで完了しております。';
$faq_answer_3_q = "「追加工事」とは、どのような場合に発生するのですか？";
$faq_answer_3_a = 'まず、<span class="faq-company-name">犬飼電気工事</span>では、お客様に安心してご依頼いただくため、まずお写真（LINE・メール）をもとに「総額コミコミ価格」のお見積もりをご提示します。<br />しかし、稀に古い換気扇を撤去した際に、お写真では判断できなかった問題（例：ダクト配管の腐食、屋外排気口の詰まり、天井裏の特殊な固定方法など）が判明することがございます。<br /><br />これらは「換気扇本体の交換」とは別の作業となるため、追加工事費の対象となりますが、その際は必ず作業を中断し、お客様に現状をご説明・ご確認いただいた上で、ご納得いただいてから作業を再開します。不明瞭な追加請求は一切行いませんのでご安心ください。';
$faq_answer_4_q = "お支払い方法は何がありますか？";
$faq_answer_4_a = '工事完了後に、現金または後日のお振込みにてお願いしております。（※クレジットカードやQRコード決済には対応しておりません。）';
$faq_answer_5_q = "換気扇の交換作業は、どのくらいの時間がかかりますか？";
$faq_answer_5_a = '浴室やトイレの一般的な天井換気扇（シロッコファン）であれば、約1時間～1時間半程度で完了します。店舗や事務所の作業は、規模により半日～1日いただく場合がございます。';
$faq_answer_6_q = "今使っている換気扇と違うメーカーの機種にも交換できますか？";
$faq_answer_6_a = 'はい、可能です。<br />ただし、換気扇交換は基本的に現在設置されている機種の「後継品」または「同等性能・同サイズの機種」に交換するのが最もスムーズで適正価格となります。お客様のご要望（例：もっと静音タイプが良い、乾燥機能が欲しい）があれば、15年の経験を持つプロとして最適な機種をご提案します。';
$faq_answer_7_q = "事務所や工場の大きな換気扇（有圧換気扇）もお願いできますか？";
$faq_answer_7_a = 'はい、もちろんです。店舗・事務所・施設の換気工事は<span class="faq-company-name">犬飼電気工事</span>の最も得意とする分野です。<br />電気工事歴15年・換気工事累計1000件以上の実績は、その多くが店舗・事務所での施工経験です。高所作業や、有圧換気扇などのための専用電源工事、ダクト工事が伴う場合でも、専門家として「適正価格」で安全・確実に対応いたします。住宅から施設まで安心してお任せください。';
$faq_answer_8_q = "土日や祝日でも工事は可能ですか？";
$faq_answer_8_a = 'はい、お客様のご都合に合わせて柔軟に対応いたします。<br />名東区を拠点に地域密着で動いておりますので、お見積もりの際に、ご希望の曜日や時間帯をお気軽にお申し付けください。';

// 追加工事のアコーディオン本文
$page_index_add_1_alert = "※マンション・集合住宅のトイレ換気扇に多いです。";
$page_index_add_1_text1 = "通常は天井ボードの「後から」換気扇が設置されていますが、";
$page_index_add_1_text2 = "古い工法だと、換気扇を「先に」設置してから天井ボードが貼られているため、そのままでは取り外せません…";
$page_index_add_1_text3 = "この場合、天井ボードの開口を拡張する（広げる）作業が必要となります。";
$page_index_add_1_text4 = "天井開口を広げ、新しい換気扇を安全に設置します。";
$page_index_add_1_text5 = "最後に、換気効率が落ちないよう、隙間をアルミテープなどで確実に塞ぎます。";
$page_index_add_2_text1 = "特に浴室のアルミ製排気ダクトは、長年の湿気で腐食し、穴が開いたり、ボロボロになっていることがあります。これでは湿気が天井裏に漏れてしまいます。";
$page_index_add_2_text2 = '<p>ダクトの腐食は換気扇本体の近くだけで、奥にいくほど軽微な場合が多いため、交換は手の届く範囲（主に1m程度）となります。</p>';
$page_index_add_3_alert = "※築年数が古い（築30年以上など）集合住宅の浴室・トイレ換気扇で見られます。";
$page_index_add_3_text1 = "稀に、換気扇本体が天井裏のコンクリートから金属製のボルトで強固に吊り下げられている場合があります。";
$page_index_add_3_text2 = "天井に点検口が無い場合、換気扇を（場合によっては）破壊しながら撤去するしかなく、非常に困難な作業となります。";
$page_index_add_3_text3 = "この撤去作業だけで、追加で1～2時間程度を要する場合があります。";

// 追加工事「価格」（CSV「５」より）
$price_additional_1_price_num = preg_replace('/[^0-9]/', '', "5,500<span>円<span>（税込）</span></span>");
$price_additional_1_price_unit = "1箇所";
$price_additional_2_price_num = preg_replace('/[^0-9]/', '', "5,500<span>円<span>（税込）</span></span>");
$price_additional_2_price_unit = "1m";
$price_additional_3_price_num = preg_replace('/[^0-9]/', '', "11,000<span>円<span>（税込）</span></span>");
$price_additional_3_price_unit = "1箇所";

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

  <link rel="stylesheet" href="<?php echo $css_ress; ?>?ver=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . $css_ress); ?>">
  <link rel="stylesheet" href="<?php echo $css_common; ?>?ver=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . $css_common); ?>">
  <link rel="stylesheet" href="<?php echo $css_top; ?>?ver=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . $css_top); ?>">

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
