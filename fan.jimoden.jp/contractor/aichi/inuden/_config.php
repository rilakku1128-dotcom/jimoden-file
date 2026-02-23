<?php
/*
/*****************************************************************/
/* サイト共通設定ファイル
/*
/* ここで設定した値が、全ページの構造化マークアップや
/* 電話番号の表示/非表示の切り替えに使われます。
/*****************************************************************/

$css_ress   = '/assets/css/ress.min.css';
$css_common = '/contractor/css/common.css';
$css_top = '/contractor/css/top.css';
$css_sub    = '/contractor/css/sub.css';

/* -----------------------------------------------------------
 * 1. 電話番号の表示設定（最重要）
 * ----------------------------------------------------------- */

// 電話番号を公開する ( true ) / 公開しない ( false )
$has_phone = false;


/* -----------------------------------------------------------
 * 2. 構造化マークアップ用 共通情報
 * ----------------------------------------------------------- */

// ▼ 事業者名（構造化マークアップ "name" 用）
$common_company_name = "犬飼電気工事";

// ▼ サイトのURL（構造化マークアップ "url" "id" 用 ※末尾のスラッシュ必須）
$common_site_url = "https://fan.jimoden.jp/contractor/aichi/inuden/";

// ▼ OGP画像のURL（構造化マークアップ "image" 用 ※絶対パス）
$common_logo_url = "https://fan.jimoden.jp/contractor/aichi/inuden/img/ogp.jpg";

// ▼ 住所：番地（構造化マークアップ "streetAddress" 用）
$common_street_address = "香南１丁目303番地";

// ▼ 住所：市区町村（構造化マークアップ "addressLocality" 用）
$common_address_locality = "名古屋市名東区";

// ▼ 住所：郵便番号（構造化マークアップ "postalCode" 用）
$common_postal_code = "465-0004";

// ▼ 電話番号（構造化マークアップ "telephone" 用）
// ※ $has_phone が true の場合のみ出力されます。
$common_tel = "090-2943-1541";

// ▼ 対応エリア（構造化マークアップ "areaServed" 用）
// ※ 必ず「カンマ(,)」区切りで入力してください
$common_area_served = "名東区,東区,千種区,守山区,北区,尾張旭市,長久手市,瀬戸市";


/* -----------------------------------------------------------
 * 3. 構造化マークアップ用（エリア）の自動生成（編集不要）
 * ----------------------------------------------------------- */

$area_served_json = '';
if (!empty($common_area_served)) {
    $areas = explode(',', $common_area_served);
    $area_parts = [];
    foreach ($areas as $areaName) {
        if (strpos($areaName, '市') !== false || strpos($areaName, '区') !== false) {
            $type = "City";
        } elseif (strpos($areaName, '町') !== false || strpos($areaName, '村') !== false) {
            $type = "AdministrativeArea";
        } else {
            $type = "Place";
        }
        $area_parts[] = '{ "@type": "' . $type . '", "name": "' . trim($areaName) . '" }';
    }
    $area_served_json = implode(',', $area_parts);
}


/* -----------------------------------------------------------
 * 共通部品 エリア + 業者 + 担当者
 * ----------------------------------------------------------- */

// 表示用エリアテキスト (_coverage_area.php用)
$common_area_text = "名東区・東区・千種区・守山区・北区・尾張旭市・長久手市・瀬戸市";

// お問い合わせの誘導文 (_lead_contact.php用)
$common_lead_contact_title = "<span>お気軽に</span>ご相談ください！";

// 担当者の吹き出し一言 (_staff_info.php用)
$common_rep_comment = "<span>お気軽に</span>ご相談ください！";

// 担当者の顔写真URL (_staff_info.php用)
$common_rep_avatar_img = "img/img_staff.webp";

// 写真のalt属性 (_staff_info.php用)
$common_rep_avatar_alt = "犬飼電気工事の担当：犬飼 孝則";

// 名前・エリア表記 (HTML可) (_staff_info.php用)
$common_rep_name_area = "名古屋市名東区・近郊<br />換気扇工事 担当：犬飼 孝則";

// 担当者からのメッセージ (長文) (_staff_info.php用)
$common_rep_message = "名古屋市名東区を拠点に電気工事業を営んでおります、犬飼電気工事の犬飼孝則です。<br><br>電気工事士として15年、戸建て住宅から大型の店舗・事務所まで、多岐にわたる現場で技術を磨いてまいりました。<br>換気工事におきましても、累計1500件以上の豊富な施工実績がございます。特に経験豊富な店舗・事務所の複雑な換気設備から、ご家庭の換気扇交換まで、幅広く対応しております。<br><br>比較的新しい住宅や多様な建物が多い名東区の地域特性を深く理解し、それぞれの構造に合わせた最適な施工プランをご提案いたします。<br>私たちが最も大切にしているのは、不明瞭な見積もりではなく、お客様にご納得いただける「適正価格」で、15年の経験に裏打ちされた「安心・安全な施工」をご提供することです。<br><br>親切な対応を心がけておりますので、換気扇の不具合や交換のご相談など、どんな些細なことでも、まずはお気軽にご相談ください。";

// 会社概要テーブルの中身 (HTML) (_staff_info.php用)
$common_company_specs = '
<dt>犬飼電気工事</dt>
<dd>・登録電気工事業者許可：愛知県知事登録　第050034号</dd>
<dd>・保有資格：第二種電気工事士 愛知県 第89660号</dd>
<dd>・工事賠償責任保険：補償上限1億円</dd>
<dt>実績</dt>
<dd>・電気工事歴15年、累計施工実績1500件以上（換気工事）</dd>
';

// 証明書  (HTML) (_staff_info.php用)
$common_company_certificates = '
<dd>・電気工事歴15年、累計施工実績1500件以上（換気工事）</dd>
<dt>第二種電気工事士免状</dt>
<dd><img src="img/img_engineer_license.jpg" alt="名古屋市名東区の電気工事業者：犬飼電気工事の第二種電気工事士の免状""></dd>
<dt>登録電気工事許可証</dt>
<dd><img src="img/img_work_permit.jpg" alt="名古屋市名東区の電気工事業者：犬飼電気工事の愛知県登録電気工事許可証"></dd>
';
// 会社のマップURL
$common_company_map_src = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6521.481644655136!2d137.00143409999998!3d35.1880118!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60036f8d660fa59b%3A0xcda49df26efc2374!2z44CSNDY1LTAwMDQg5oSb55-l55yM5ZCN5Y-k5bGL5biC5ZCN5p2x5Yy66aaZ5Y2X77yR5LiB55uu77yT77yQ77yTIOODkeODqeODreODvOOCr-mmmea1gQ!5e0!3m2!1sja!2sjp!4v1763685535043!5m2!1sja!2sjp";
