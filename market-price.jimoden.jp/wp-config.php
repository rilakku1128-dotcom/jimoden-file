<?php
/**
 * WordPress の基本設定
 *
 * このファイルは、インストール時に wp-config.php 作成ウィザードが利用します。
 * ウィザードを介さずにこのファイルを "wp-config.php" という名前でコピーして
 * 直接編集して値を入力してもかまいません。
 *
 * このファイルは、以下の設定を含みます。
 *
 * * MySQL 設定
 * * 秘密鍵
 * * データベーステーブル接頭辞
 * * ABSPATH
 *
 * @link https://ja.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// 注意:
// Windows の "メモ帳" でこのファイルを編集しないでください !
// 問題なく使えるテキストエディタ
// (http://wpdocs.osdn.jp/%E7%94%A8%E8%AA%9E%E9%9B%86#.E3.83.86.E3.82.AD.E3.82.B9.E3.83.88.E3.82.A8.E3.83.87.E3.82.A3.E3.82.BF 参照)
// を使用し、必ず UTF-8 の BOM なし (UTF-8N) で保存してください。

// ** MySQL 設定 - この情報はホスティング先から入手してください。 ** //
/** WordPress のためのデータベース名 */
define( 'DB_NAME', 'denkikouji_vsfj5' );

/** MySQL データベースのユーザー名 */
define( 'DB_USER', 'denkikouji_idlhv' );

/** MySQL データベースのパスワード */
define( 'DB_PASSWORD', '8dw45b7m3f' );

/** MySQL のホスト名 */
define( 'DB_HOST', 'mysql7069.xserver.jp' );

/** データベースのテーブルを作成する際のデータベースの文字セット */
define( 'DB_CHARSET', 'utf8' );

/** データベースの照合順序 (ほとんどの場合変更する必要はありません) */
define( 'DB_COLLATE', '' );

/**#@+
 * 認証用ユニークキー
 *
 * それぞれを異なるユニーク (一意) な文字列に変更してください。
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org の秘密鍵サービス} で自動生成することもできます。
 * 後でいつでも変更して、既存のすべての cookie を無効にできます。これにより、すべてのユーザーを強制的に再ログインさせることになります。
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'm;^O]O?=Fwe%fr=^D%y<yTV%/t*pF:.sE_bTEfloTf@6gLnn3BBgo@y-x=X}E^!O' );
define( 'SECURE_AUTH_KEY',  'KMbu4eE}MxA`VY8(F[1%.ZDwZGpg<b<p{ 8?>a|5(WxKs|!^kZ5v@Dmfth},((8~' );
define( 'LOGGED_IN_KEY',    '=E-!S9^J_O6HK0F9WmF+q NA{C.Ti?ofc+&wEvai0]%Z0=K^6;gd)u!T%Zhe~00;' );
define( 'NONCE_KEY',        'ZWB!|J{0x#o@_kemdA{2BDQp.l7q@c|(NmYi!0Y#e`(.lBaB>36>z5?Kh*(i-Mci' );
define( 'AUTH_SALT',        'PHtExWLun!Pm`Z],H^r0Fs*9>lHx7(H3{U.FKB|R&Mt!#jNZX8D OD3Ae4FVRS$~' );
define( 'SECURE_AUTH_SALT', 's6]O5G/`an`zcK2tPdUN/_G}1x])8/:dLN0L)C*yt3oad!C(xzO=~iT9&2=wjMg3' );
define( 'LOGGED_IN_SALT',   '%11JC3_XE TUxRA_X3VbHZ]c(_Ur3^b)Y=DU-+76CQ{b[{1 TXpS)Z,yJq3GY7v}' );
define( 'NONCE_SALT',       'hR7w#mk@1@ +W5W+o8wFK,xkW6Ib|}vymAGU[7pNXO;V&$%`WsO:yII/]gPP4h~a' );
define( 'WP_CACHE_KEY_SALT','`V<M)Q3IdT9#kymVlm!v*Y_Z:&6ut14}d^_WMU<U23/4M.QFJ$VCX|@cK`r.M^-2' );

/**#@-*/

/**
 * WordPress データベーステーブルの接頭辞
 *
 * それぞれにユニーク (一意) な接頭辞を与えることで一つのデータベースに複数の WordPress を
 * インストールすることができます。半角英数字と下線のみを使用してください。
 */
$table_prefix = 'wp_';

/**
 * 開発者へ: WordPress デバッグモード
 *
 * この値を true にすると、開発中に注意 (notice) を表示します。
 * テーマおよびプラグインの開発者には、その開発環境においてこの WP_DEBUG を使用することを強く推奨します。
 *
 * その他のデバッグに利用できる定数についてはドキュメンテーションをご覧ください。
 *
 * @link https://ja.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* カスタム値は、この行と「編集が必要なのはここまでです」の行の間に追加してください。 */



/* 編集が必要なのはここまでです ! WordPress でのパブリッシングをお楽しみください。 */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
