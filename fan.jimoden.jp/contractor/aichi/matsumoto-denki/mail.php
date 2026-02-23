<?php header("Content-Type:text/html;charset=utf-8"); ?>
<?php //error_reporting(E_ALL | E_STRICT);
##-----------------------------------------------------------------------------------------------------------------##
#
#  PHP工房メールフォームプログラム【MailForm_Full】
#
##-----------------------------------------------------------------------------------------------------------------##
if (version_compare(PHP_VERSION, '5.1.0', '>=')) {//PHP5.1.0以上の場合のみタイムゾーンを定義
	date_default_timezone_set('Asia/Tokyo');//タイムゾーンの設定（日本以外の場合には適宜設定ください）
}

//---------------------------　必須設定　必ず設定してください　-----------------------

// ↓ ID: site-top-url (サイトのトップページのURL ※「./」= トップページ)
$site_top = "./";	

// ↓ ID: admin-email (管理者メールアドレス ※メールを受け取るメールアドレス)
$to = "matsumoto-denki@fan.jimoden.jp";

// ↓ ID: from-email (自動返信メールの送信元メールアドレス ※業者ごとのドメイン推奨)
$from = "matsumoto-denki@fan.jimoden.jp";

//管理者宛メールの送信元（差出人）にユーザーが入力したメールアドレスを表示する(する=1, しない=0)
$from_add = 0;

//フォームのメールアドレス入力箇所のname属性の値
$Email = "Email";
//---------------------------　必須設定　ここまで　------------------------------------


//---------------------------　セキュリティ、スパム防止のための設定　------------------------------------

//スパム防止のためのリファラチェック
$Referer_check = 1;

//リファラチェックを「する」場合のドメイン ※「ジモカン」の共通ドメイン
$Referer_check_domain = "fan.jimoden.jp";

//セッションによるワンタイムトークン
$useToken = 1;
//---------------------------　セキュリティ、スパム防止のための設定　ここまで　------------------------------------


//---------------------- 任意設定　以下は必要に応じて設定してください ------------------------

// 管理者宛のメールで差出人を送信者のメールアドレスにする(する=1, しない=0)
$userMail = 1;

// Bccで送るメールアドレス(複数指定する場合は「,」で区切ってください)
$BccMail = "";

// ↓ ID: admin-subject (管理者宛に送信されるメールのタイトル（件名）)
$subject = "換気扇のお問い合わせ";

// 送信確認画面の表示(する=1, しない=0)
$confirmDsp = 1;

// 送信完了後に自動的に指定のページ(サンクスページなど)に移動する(する=1, しない=0)
$jumpPage = 1;

// ↓ ID: thanks-page-url (送信完了後に表示するページURL ※「complete.php」に修正済み)
$thanksPage = "complete.php";

// 必須入力項目を設定する(する=1, しない=0)
$requireCheck = 1;

// 必須入力項目(入力フォームで指定したname属性の値を指定してください）
$require = array('お名前','住所','Email');


//----------------------------------------------------------------------
//  自動返信メール設定(START)
//----------------------------------------------------------------------

// 差出人に送信内容確認メール（自動返信メール）を送る(送る=1, 送らない=0)
$remail = 1;

// ↓ ID: auto-reply-sender-name (自動返信メールの送信者欄に表示される名前)
$refrom_name = "松本電気工事";

// 差出人に送信確認メールを送る場合のメールのタイトル
$re_subject = "送信ありがとうございました";

//フォーム側の「名前」箇所のname属性の値
$dsp_name = 'お名前';

//自動返信メールの冒頭の文言
$remail_text = <<< TEXT

お問い合わせいただき、誠にありがとうございます。

ただいま内容を確認しておりますので、恐れ入りますが、今しばらくお待ちください。

送信内容は以下のとおりです。

TEXT;

//自動返信メールに署名（フッター）を表示(する=1, しない=0)
$mailFooterDsp = 1;

// ↓ ID: mail-signature (上記で「1」を選択時に表示する署名（フッター）)
$mailSignature = <<< FOOTER

＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝

松本電気工事
代表　松本　将哉

〒458-0021
愛知県名古屋市緑区滝ノ水1丁目916

携帯電話：090-5860-1412

＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝

FOOTER;

//----------------------------------------------------------------------
//  自動返信メール設定(END)
//----------------------------------------------------------------------

//メールアドレスの形式チェックを行うかどうか。(する=1, しない=0)
$mail_check = 1;

//全角英数字→半角変換を行うかどうか。(する=1, しない=0)
$hankaku = 0;

//全角英数字→半角変換を行う項目のname属性の値
$hankaku_array = array('電話番号','金額');

//-fオプションによるエンベロープFrom（Return-Path）の設定
$use_envelope = 1;

//機種依存文字の変換
$replaceStr['before'] = array('①','②','③','④','⑤','⑥','⑦','⑧','⑨','⑩','№','㈲','㈱','髙');
$replaceStr['after'] = array('(1)','(2)','(3)','(4)','(5)','(6)','(7)','(8)','(9)','(10)','No.','（有）','（株）','高');

//----------------------------------------------------------------------
// CSV保存用設定 （START）
//----------------------------------------------------------------------
$csv_backup = 0;
$csv_dir = "data/";
$csv_filename = "data.csv";
$csv_file_path = $csv_dir.$csv_filename;
$csv_data_esc = 1;
$regData = array();
$session_auth = 0;
$userid   = 'admin';
$password = 'iavwgvfzmegumi';
//----------------------------------------------------------------------
// CSV保存用設定 （END）
//----------------------------------------------------------------------


//----------------------------------------------------------------------
// スパムチェック用設定 （START）
//----------------------------------------------------------------------
$spamCheck = 1;
$ng_ip = array('000.000.00.1','000.000.00.2');
$ng_word = array('NGワード','http://www.php-factory.net/','おまえ');
$ng_word_name = "お問い合わせ内容";
$stri_check = 0;
//----------------------------------------------------------------------
// スパムチェック用設定 （END）
//----------------------------------------------------------------------

//----------------------------------------------------------------------
// メールアドレス2重チェック用設定 （START）
//----------------------------------------------------------------------
$mail_2check = 0;
$ConfirmEmail = "Email（確認）";
//----------------------------------------------------------------------
// メールアドレス2重チェック用設定 （END）
//----------------------------------------------------------------------


//----------------------------------------------------------------------
//  添付ファイル処理用設定(BEGIN)
//----------------------------------------------------------------------
$maxImgSize = 5024000;
$tmp_dir_name = './tmp/';
$permission_file = array('jpg','jpeg','gif','png','pdf','txt','xls','xlsx','zip','lzh','doc');
$upfile_key = 'upfile';
$tempFileDel = 1;
$rename = 0;
$iniAddX = 0;
$attach2Csv = 0;
//----------------------------------------------------------------------
//  添付ファイル処理用設定(END)
//----------------------------------------------------------------------

//----------------------------------------------------------------------
//  メールアドレス振り分け用設定(START)
//----------------------------------------------------------------------
$setName = "";
$name_address_array = array(
"A店舗" => "aaaa@xxx.com",
"B店舗" => "bbbb@xxx.com",
"C店舗" => "cccc@xxx.com",

);
$name_bcc_address_array = array(
"A店舗" => "bcc_aaaa@xxx.com",
"B店舗" => "bcc_bbbb@xxx.com",
"C店舗" => "bcc_cccc@xxx.com",

);
//----------------------------------------------------------------------
//  メールアドレス振り分け用設定(END)
//----------------------------------------------------------------------



//------------------------------- 任意設定ここまで ---------------------------------------------

// (以下、PHP工房様のプログラム本体（Gmail対策済み）のため、編集不要)

//----------------------------------------------------------------------
//  関数実行、変数初期化
//----------------------------------------------------------------------
//トークンチェック用のセッションスタート
if($useToken == 1 && $confirmDsp == 1){
	session_name('PHPMAILFORMSYSTEM');
	session_start();
}
$encode = "UTF-8";//このファイルの文字コード定義（変更不可）
//選択項目によるメールアドレスのセット
if( isset($_POST[$setName]) && array_key_exists($_POST[$setName], $name_address_array) ){
	$to = $name_address_array[$_POST[$setName]];
	$BccMail = (isset($name_bcc_address_array[$_POST[$setName]])) ? $name_bcc_address_array[$_POST[$setName]] : $BccMail;
}

if(isset($_GET)) $_GET = sanitize($_GET);//NULLバイト除去//
if(isset($_POST)) $_POST = sanitize($_POST);//NULLバイト除去//
if(isset($_COOKIE)) $_COOKIE = sanitize($_COOKIE);//NULLバイト除去//
//----------------------------------------------------------------------
//  CSVダウンロード認証とダイアログ表示(START)
//----------------------------------------------------------------------
if(!empty($_GET['mode']) && $_GET['mode'] == 'download' && $session_auth == 0){ exit(); }
if(!empty($_GET['mode']) && $_GET['mode'] == 'download' && $session_auth == 1){
	csvDialog($csv_file_path,$userid,$password);
}
//----------------------------------------------------------------------
//  CSVダウンロード認証とダイアログ表示(END)
//----------------------------------------------------------------------
if($encode == 'SJIS') $_POST = sjisReplace($_POST,$encode);//Shift-JISの場合に誤変換文字の置換実行
$funcRefererCheck = refererCheck($Referer_check,$Referer_check_domain);//リファラチェック実行

//変数初期化
$sendmail = 0;
$empty_flag = 0;
$post_mail = '';
$errm ='';
$header ='';

//----------------------------------------------------------------------
//  CSV保存ディレクトリパーミッションチェック(BEGIN)
//----------------------------------------------------------------------
if($csv_backup == 1 && (!file_exists($csv_dir) || !is_writable($csv_dir))){
	exit('（重大なエラー）CSV保存用のディレクトリが無いかパーミッションが正しくありません。$csv_dirで指定してるディレクトリが存在するか、または$csv_dirで指定してるディレクトリのパーミッションを書き込み可能（777等※サーバによる）にしてください');	
}
//----------------------------------------------------------------------
//  CSV保存ディレクトリパーミッションチェック(END)
//----------------------------------------------------------------------

//----------------------------------------------------------------------
//  添付ファイル処理(BEGIN)
//----------------------------------------------------------------------

if(isset($_FILES[$upfile_key])){
	$file_count = count($_FILES[$upfile_key]["tmp_name"]);
	for ($i=0;$i<$file_count;$i++) {
	
		if (@is_uploaded_file($_FILES[$upfile_key]["tmp_name"][$i])) {
			if ($_FILES[$upfile_key]["size"][$i] < $maxImgSize) {
				
				//許可拡張子チェック
				$upfile_name_check = '';
				$upfile_name_array[$i] = explode('.',$_FILES[$upfile_key]['name'][$i]);
				$upfile_name_array_extension[$i] = strtolower(end($upfile_name_array[$i]));
				foreach($permission_file as $permission_val){
				  if($upfile_name_array_extension[$i] == $permission_val){
					  $upfile_name_check = 'checkOK';
				  }
				}
				if($upfile_name_check != 'checkOK'){
				  $errm .= "<p class=\"error_messe\">「".$_FILES[$upfile_key]['name'][$i]."」は許可されていない拡張子です。</p>\n";
				  $empty_flag = 1;
				}else{
				
					  $temp_file_name[$i] = $_FILES[$upfile_key]["name"][$i];
					  $temp_file_name_array[$i] =  explode('.',$temp_file_name[$i]);
					  
					  if(count($temp_file_name_array[$i]) < 2){
						$errm .= "<p class=\"error_messe\">ファイルに拡張子がありません。</p>\n";
						$empty_flag = 1;
					  }else{
						$extension = end($temp_file_name_array[$i]);
						
						  if(function_exists('uniqid')){
							  if(!file_exists($tmp_dir_name) || !is_writable($tmp_dir_name)){
							  exit("（重大なエラー）添付ファイル一時保存用のディレクトリが無いかパーミッションが正しくありません。{$tmp_dir_name}ディレクトリが存在するか、または{$tmp_dir_name}ディレクトリのパーミッションを書き込み可能（777等※サーバによる）にしてください");	
							  }
						  $upFileName[$i] = uniqid('temp_file_').mt_rand(10000,99999).'.'.$extension;
						  $upFilePath[$i] = $tmp_dir_name.$upFileName[$i];
						  
						  }else{
							  exit('（重大なエラー）添付ﾌｧｲﾙ一時ﾌｧｲﾙ用のﾕﾆｰｸIDを生成するuniqid関数が存在しません。<br>PHPのﾊﾞｰｼﾞｮﾝが極端に低い（PHP4未満）ようです。<br>PHPをﾊﾞｰｼﾞｮﾝｱｯﾌﾟするか配布元に相談ください');	
						  }
						  move_uploaded_file($_FILES[$upfile_key]['tmp_name'][$i],$upFilePath[$i]);
						  @chmod($upFilePath[$i], 0666);
					  }
				}
			}else{
				  $errm .= "<p class=\"error_messe\">「".$_FILES[$upfile_key]['name'][$i]."」はファイルサイズが大きすぎます。</p>\n";
				  $empty_flag = 1;
			}
		}
	}
}
//----------------------------------------------------------------------
//  添付ファイル処理(END)
//----------------------------------------------------------------------

// 禁止IP,スパムチェック
if($spamCheck == 1){
	$spamCheckRes = spamCheck($ng_ip,$ng_word_name,$ng_word,$stri_check);
	$errm .= $spamCheckRes['errm'];
	if($spamCheckRes['empty_flag'] == 1) $empty_flag = $spamCheckRes['empty_flag'];
}
if($requireCheck == 1) {
	$requireResArray = requireCheck($require);//必須チェック実行し返り値を受け取る
	$errm .= $requireResArray['errm'];
	if($requireResArray['empty_flag'] == 1) $empty_flag = $requireResArray['empty_flag'];
}
//メールアドレスチェック
if(empty($errm)){
	foreach($_POST as $key=>$val) {
		if($val == "confirm_submit") $sendmail = 1;
		if($key == $Email) $post_mail = h($val);
		if($key == $Email && $mail_check == 1 && !empty($val)){
			if(!checkMail($val)){
				$errm .= "<p class=\"error_messe\">【".$key."】はメールアドレスの形式が正しくありません。</p>\n";
				$empty_flag = 1;
			}
		}
		//メール2重チェック用確認メールアドレス取得
		if($key == $ConfirmEmail){
			$post_mail2 = h($val);
		}
	}
	//----------------------------------------------------------------------
	//  メール2重チェック(BEGIN)
	//----------------------------------------------------------------------
	if(!empty($post_mail) && !empty($post_mail2) && $post_mail != $post_mail2 && $mail_2check == 1){
			  $errm .= "<p class=\"error_messe\">確認メールアドレスが一致しません。</p>\n";
			  $empty_flag = 1;
	}
	//----------------------------------------------------------------------
	//  メール2重チェック(BEGIN)
	//----------------------------------------------------------------------
}

if(($confirmDsp == 0 || $sendmail == 1) && $empty_flag != 1){
	
	//トークンチェック（CSRF対策）※確認画面がONの場合のみ実施
	if($useToken == 1 && $confirmDsp == 1){
		if(empty($_SESSION['mailform_token']) || ($_SESSION['mailform_token'] !== $_POST['mailform_token'])){
			exit('ページ遷移が不正です');
		}
		if(isset($_SESSION['mailform_token'])) unset($_SESSION['mailform_token']);//トークン破棄
		if(isset($_POST['mailform_token'])) unset($_POST['mailform_token']);//トークン破棄
	}
	
	//差出人に届くメールをセット
	if($remail == 1) {
		$userBody = mailToUser($_POST,$dsp_name,$remail_text,$mailFooterDsp,$mailSignature,$encode);
		$reheader = userHeader($refrom_name,$from,$encode);
		$re_subject = "=?iso-2022-jp?B?".base64_encode(mb_convert_encoding($re_subject,"JIS",$encode))."?=";
	}
	//管理者宛に届くメールをセット
	$adminBody = mailToAdmin($_POST,$subject,$mailFooterDsp,$mailSignature,$encode,$confirmDsp);
	$header = adminHeader($userMail,$post_mail,$BccMail,$to);
	  
	//トラバーサルチェック
	if(isset($_POST['upfilePath'])){
		traversalCheck($tmp_dir_name);
	}
	
	//-fオプションによるエンベロープFrom（Return-Path）の設定(safe_modeがOFFの場合かつ上記設定がONの場合のみ実施)
	if($use_envelope == 0){
		$result = mb_send_mail($to,$subject,$adminBody,$header);
		if($remail == 1 && !empty($post_mail)) mail($post_mail,$re_subject,$userBody,$reheader,'-f'.$to);
	}else{
		$result = mb_send_mail($to,$subject,$adminBody,$header,'-f'. $from);
		if($remail == 1 && !empty($post_mail)) mail($post_mail,$re_subject,$userBody,$reheader,'-f'. $from);
	}
	
	//サーバ上の一時ファイルを削除
	$dir = rtrim($tmp_dir_name,'/');
	deleteFile($dir,$tempFileDel);
	
  	//CSVバックアップ処理
	if($csv_backup == 1){
		csvBackup($csv_file_path,$csv_data_esc,$regData);
	}
}
else if($confirmDsp == 1){ 

/*　▼▼▼送信確認画面のレイアウト※編集可　オリジナルのデザインも適用可能▼▼▼　*/
?>
<!DOCTYPE HTML>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
<meta name="format-detection" content="telephone=no">
<title>確認画面</title>
<style type="text/css">
/* 自由に編集下さい */
#formWrap {
	width:700px;
	margin:0 auto;
	color:#555;
	line-height:120%;
	font-size:90%;
}
table.formTable{
	width:100%;
	margin:0 auto;
	border-collapse:collapse;
}
table.formTable td,table.formTable th{
	border:1px solid #ccc;
	padding:10px;
}
table.formTable th{
	width:30%;
	font-weight:normal;
	background:#efefef;
	text-align:left;
}
p.error_messe{
	margin:5px 0;
	color:red;
}
/*　簡易版レスポンシブ用CSS（必要最低限のみとしています。ブレークポイントも含め自由に設定下さい）　*/
@media screen and (max-width:572px) {
#formWrap {
	width:95%;
	margin:0 auto;
}
table.formTable th, table.formTable td {
	width:auto;
	display:block;
}
table.formTable th {
	margin-top:5px;
	border-bottom:0;
}
input[type="submit"], input[type="reset"], input[type="button"] {
	display:block;
	width:100%;
	height:40px;
}
}
</style>
</head>
<body>

<div id="formWrap">
<?php if($empty_flag == 1){ ?>
<div align="center">
<h4>入力にエラーがあります。下記をご確認の上「戻る」ボタンにて修正をお願い致します。</h4>
<?php echo $errm; ?><br /><br /><input type="button" value=" 前画面に戻る " onclick="history.back()">
</div>
<?php }else{ ?>
<h3>確認画面</h3>
<p align="center">以下の内容で間違いがなければ、「送信する」ボタンを押してください。</p>
<?php iniGetAddMailXHeader($iniAddX);//php.ini設定チェック?>
<form action="<?php echo h($_SERVER['SCRIPT_NAME']); ?>" method="POST">
<table class="formTable">
<?php echo confirmOutput($_POST);//入力内容を表示?>
</table>
<p align="center"><input type="hidden" name="mail_set" value="confirm_submit">
<input type="hidden" name="httpReferer" value="<?php echo h($_SERVER['HTTP_REFERER']) ;?>">
<?php
if(isset($_FILES[$upfile_key]["tmp_name"])){
	$file_count = count($_FILES[$upfile_key]["tmp_name"]);
	for ($i=0;$i<$file_count;$i++) {
		if(!empty($_FILES[$upfile_key]["tmp_name"][$i])){
?>
<input type="hidden" name="upfilePath[]" value="<?php echo h($upFilePath[$i]);?>">
<input type="hidden" name="upfileType[]" value="<?php echo h($_FILES[$upfile_key]['type'][$i]);?>">
<input type="hidden" name="upfileOriginName[]" value="<?php echo h($_FILES[$upfile_key]['name'][$i]);?>">
<?php 
		}
	}
}
?>
<input type="submit" value="　送信する　">
<input type="button" value="前画面に戻る" onclick="history.back()"></p>
</form>
<?php copyright();} ?>
</div></body>
</html>
<?php
/* ▲▲▲送信確認画面のレイアウト　※オリジナルのデザインも適用可能▲▲▲　*/
}

if(($jumpPage == 0 && $sendmail == 1) || ($jumpPage == 0 && ($confirmDsp == 0 && $sendmail == 0))) { 

/* ▼▼▼送信完了画面のレイアウト　編集可 ※送信完了後に指定のページに移動しない場合のみ表示▼▼▼　*/
?>
<!DOCTYPE HTML>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
<meta name="format-detection" content="telephone=no">
<title>完了画面</title>
</head>
<body>
<div align="center">
<?php if($empty_flag == 1){ ?>
<h4>入力にエラーがあります。下記をご確認の上「戻る」ボタンにて修正をお願い致します。</h4>
<div style="color:red"><?php echo $errm; ?></div>
<br /><br /><input type="button" value=" 前画面に戻る " onclick="history.back()">
</div>
</body>
</html>
<?php }else{ ?>
送信ありがとうございました。<br />
送信は正常に完了しました。<br /><br />
<a href="<?php echo $site_top ;?>">トップページへ戻る&raquo;</a>
</div>
<?php copyright(); ?>
</body>
</html>
<?php 
/* ▲▲▲送信完了画面のレイアウト 編集可 ※送信完了後に指定のページに移動しない場合のみ表示▲▲▲　*/
  }
}
//確認画面無しの場合の表示、指定のページに移動する設定の場合、エラーチェックで問題が無ければ指定ページヘリダイレクト
else if(($jumpPage == 1 && $sendmail == 1) || $confirmDsp == 0) { 
	if($empty_flag == 1){ ?>
<div align="center"><h4>入力にエラーがあります。下記をご確認の上「戻る」ボタンにて修正をお願い致します。</h4><div style="color:red"><?php echo $errm; ?></div><br /><br /><input type="button" value=" 前画面に戻る " onclick="history.back()"></div>
<?php 
	}else{ header("Location: ".$thanksPage); }
}

// 以下の変更は知識のある方のみ自己責任でお願いします。

//----------------------------------------------------------------------
//  関数定義(START)
//----------------------------------------------------------------------
function checkMail($str){
	$mailaddress_array = explode('@',$str);
	if(preg_match("/^[\.!#%&\-_0-9a-zA-Z\?\/\+]+\@[!#%&\-_0-9a-zA-Z]+(\.[!#%&\-_0-9a-zA-Z]+)+$/", "$str") && count($mailaddress_array) ==2){
		return true;
	}else{
		return false;
	}
}
function h($string) {
	global $encode;
	return htmlspecialchars($string, ENT_QUOTES,$encode);
}
function sanitize($arr){
	if(is_array($arr)){
		return array_map('sanitize',$arr);
	}
	return str_replace("\0","",$arr);
}
//Shift-JISの場合に誤変換文字の置換関数
function sjisReplace($arr,$encode){
	foreach($arr as $key => $val){
		$key = str_replace('＼','ー',$key);
		$resArray[$key] = $val;
	}
	return $resArray;
}
//送信メールにPOSTデータをセットする関数
function postToMail($arr){
	global $hankaku,$hankaku_array;
	$resArray = '';
	foreach($arr as $key => $val){
		$out = '';
		if(is_array($val)){
			foreach($val as $key02 => $item){ 
				//連結項目の処理
				if(is_array($item)){
					$out .= connect2val($item);
				}else{
					$out .= $item . ', ';
				}
			}
			$out = rtrim($out,', ');
			
		}else{ $out = $val; }//チェックボックス（配列）追記ここまで
		
		if (version_compare(PHP_VERSION, '5.1.0', '<=')) {//PHP5.1.0以下の場合のみ実行（7.4でget_magic_quotes_gpcが非推奨になったため）
			if(get_magic_quotes_gpc()) { $out = stripslashes($out); }
		}
		
		
		//全角→半角変換
		if($hankaku == 1){
			$out = zenkaku2hankaku($key,$out,$hankaku_array);
		}
		
		if($out != "confirm_submit" && $key != "httpReferer" && $key != "upfilePath" && $key != "upfileType") {
			
			if($key == "upfileOriginName" && $out !=''){
				$key = '添付ファイル';
			}elseif($key == "upfileOriginName" && $out ==''){
				continue;
			}
			
			$resArray .= "【 ".$key." 】 ".$out."\n";
		}
	}
	return $resArray;
}
//確認画面の入力内容出力用関数
function confirmOutput($arr){
	global $upFilePath,$upfile_key,$encode,$hankaku,$hankaku_array,$useToken,$confirmDsp,$replaceStr;
	$html = '';
	foreach($arr as $key => $val) {
		$out = '';
		if(is_array($val)){
			foreach($val as $key02 => $item){ 
				//連結項目の処理
				if(is_array($item)){
					$out .= connect2val($item);
				}else{
					$out .= $item . ', ';
				}
			}
			$out = rtrim($out,', ');
			
		}else{ $out = $val; }//チェックボックス（配列）追記ここまで
		
		if (version_compare(PHP_VERSION, '5.1.0', '<=')) {//PHP5.1.0以下の場合のみ実行（7.4でget_magic_quotes_gpcが非推奨になったため）
			if(get_magic_quotes_gpc()) { $out = stripslashes($out); }
		}
		
		$out = nl2br(h($out));//※追記 改行コードを<br>タグに変換
		$key = h($key);
		$out = str_replace($replaceStr['before'], $replaceStr['after'], $out);//機種依存文字の置換処理
		
		//全角→半角変換
		if($hankaku == 1){
			$out = zenkaku2hankaku($key,$out,$hankaku_array);
		}
		
		$html .= "<tr><th>".$key."</th><td>".mb_convert_kana($out,"K", $encode);
		$html .= '<input type="hidden" name="'.$key.'" value="'.str_replace(array("<br />","<br>"),"",mb_convert_kana($out,"K", $encode)).'" />';
		$html .= "</td></tr>\n";
		
	}
	
	//添付ファイル表示処理
	if(isset($_FILES[$upfile_key]["tmp_name"])){
		$file_count = count($_FILES[$upfile_key]["tmp_name"]);
		$j = 1;
		for($i=0;$i<$file_count;$i++,$j++) {
			//添付があったらファイル名表示
			if(!empty($upFilePath[$i])){
			  $html .= "<tr><th>添付ファイル名{$j}.</th><td>{$_FILES[$upfile_key]['name'][$i]}</td></tr>\n";
			}
		}
	}
	
	//トークンをセット
	if($useToken == 1 && $confirmDsp == 1){
		$token = sha1(uniqid(mt_rand(), true));
		$_SESSION['mailform_token'] = $token;
		$html .= '<input type="hidden" name="mailform_token" value="'.$token.'" />';
	}
	
	return $html;
}
//全角→半角変換
function zenkaku2hankaku($key,$out,$hankaku_array){
	global $encode;
	if(is_array($hankaku_array) && function_exists('mb_convert_kana')){
		foreach($hankaku_array as $hankaku_array_val){
			if($key == $hankaku_array_val){
				$out = mb_convert_kana($out,'a',$encode);
			}
		}
	}
	return $out;
}
//配列連結の処理
function connect2val($arr){
	$out = '';
	foreach($arr as $key => $val){
		if($key === 0 || $val == ''){//配列が未記入（0）、または内容が空のの場合には連結文字を付加しない（型まで調べる必要あり）
			$key = '';
		}elseif(strpos($key,"円") !== false && $val != '' && preg_match("/^[0-9]+$/",$val)){
			$val = number_format($val);//金額の場合には3桁ごとにカンマを追加
		}
		$out .= $val . $key;
	}
	return $out;
}
//管理者宛送信メールヘッダ
function adminHeader($userMail,$post_mail,$BccMail,$to){
	global $encode, $from; // ★「$from」変数をグローバル宣言に追加（Gmail対策で重要）
	$header = '';
	
	//メールで日本語使用するための設定
	mb_language("Ja") ;
	mb_internal_encoding($encode);
	
	if($userMail == 1 && !empty($post_mail)) {
		// ★Gmail対策：Fromは$fromで固定し、Reply-Toにユーザーメルアドを指定
		$header="From: ".$from."\n";
		if($BccMail != '') {
		  $header.="Bcc: $BccMail\n";
		}
		$header.="Reply-To: ".$post_mail."\n";
	}else {
		// ★Gmail対策：Fromは$fromで固定
		$header="From: ".$from."\n";
		if($BccMail != '') {
		  $header="Bcc: $BccMail\n";
		}
		$header.="Reply-To: ".$to."\n";
	}
	
	//----------------------------------------------------------------------
	//  添付ファイル処理(START)
	//----------------------------------------------------------------------
	if(isset($_POST['upfilePath'])){
		$header .= "MIME-Version: 1.0\n";
		$header .= "Content-Type: multipart/mixed; boundary=\"__PHPFACTORY__\"\n";
	}else{
		$header.="Content-Type:text/plain;charset=iso-2022-jp\nX-Mailer: PHP/".phpversion();
	}
	
	return $header;
}
//管理者宛送信メールボディ
function mailToAdmin($arr,$subject,$mailFooterDsp,$mailSignature,$encode,$confirmDsp){
	global $rename;
	$adminBody = '';
	//----------------------------------------------------------------------
	//  添付ファイル処理(START)
	//----------------------------------------------------------------------
	if(isset($_POST['upfilePath'])){
		$adminBody .= "--__PHPFACTORY__\n";
		$adminBody .= "Content-Type: text/plain; charset=\"ISO-2022-JP\"\n";
		$adminBody .= "\n";
	}
	//----------------------------------------------------------------------
	//  添付ファイル処理(END)
	//----------------------------------------------------------------------
	
	$adminBody .="「".$subject."」からメールが届きました\n\n";
	$adminBody .="＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝\n\n";
	$adminBody .= postToMail($arr);//POSTデータを関数からセット
	$adminBody .="\n＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝\n";
	$adminBody .="送信された日時：".date( "Y/m/d (D) H:i:s", time() )."\n";
	if($confirmDsp != 1){
		$adminBody.="問い合わせのページURL：".@h($_SERVER['HTTP_REFERER'])."\n";
	}else{
		$adminBody.="問い合わせのページURL：".@$arr['httpReferer']."\n";
	}
	if($mailFooterDsp == 1) $adminBody.= $mailSignature."\n";
	
//----------------------------------------------------------------------
//  添付ファイル処理(START)
//----------------------------------------------------------------------

if(isset($_POST['upfilePath'])){
	
	$default_internal_encode = mb_internal_encoding();
	if($default_internal_encode != $encode){
		mb_internal_encoding($encode);
	}

	$file_count = count($_POST['upfilePath']);
											 
	for ($i=0;$i<$file_count;$i++) {
	
		if(isset($_POST['upfilePath'][$i])){
		
		$adminBody .= "--__PHPFACTORY__\n";
		$filePath = h(@$_POST['upfilePath'][$i]);//ファイルパスを指定
		$fileName = h(mb_encode_mimeheader(@$_POST['upfileOriginName'][$i]));
		$imgType = h(@$_POST['upfileType'][$i]);
		
		//ファイル名が文字化けする場合には連番ファイル名とする
		if($rename == 1){
			$fileNameArray = explode(".",$fileName);
			$fileName = $i.'.'.end($fileNameArray);
		}
		
		
		# 添付ファイルへの処理をします。
		$handle = @fopen($filePath, 'r');
		$attachFile = @fread($handle, filesize($filePath));
		@fclose($handle);
		$attachEncode = base64_encode($attachFile);
		
		$adminBody .= "Content-Type: {$imgType}; name=\"$filePath\"\n";
		$adminBody .= "Content-Transfer-Encoding: base64\n";
		$adminBody .= "Content-Disposition: attachment; filename=\"$fileName\"\n";
		$adminBody .= "\n";
		$adminBody .= chunk_split($attachEncode) . "\n";
		}
	}
		$adminBody .= "--__PHPFACTORY__--\n";
}
//----------------------------------------------------------------------
//  添付ファイル処理(END)
//----------------------------------------------------------------------
	
	//return mb_convert_encoding($adminBody,"JIS",$encode);
	return $adminBody;
}

//ユーザ宛送信メールヘッダ
function userHeader($refrom_name,$from,$encode){ // ★「$from」を引数で受け取る
	$reheader = "From: ";
	if(!empty($refrom_name)){
		$default_internal_encode = mb_internal_encoding();
		if($default_internal_encode != $encode){
			mb_internal_encoding($encode);
		}
		// ★Gmail対策：Fromは$fromで固定
		$reheader .= mb_encode_mimeheader($refrom_name)." <".$from.">\nReply-To: ".$from;
	}else{
		$reheader .= "$from\nReply-To: ".$from;
	}
	$reheader .= "\nContent-Type: text/plain;charset=iso-2022-jp\nX-Mailer: PHP/".phpversion();
	return $reheader;
}
//ユーザ宛送信メールボディ
function mailToUser($arr,$dsp_name,$remail_text,$mailFooterDsp,$mailSignature,$encode){
	$userBody = '';
	if(isset($arr[$dsp_name])) $userBody = h($arr[$dsp_name]). " 様\n";
	$userBody.= $remail_text;
	$userBody.="\n＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝\n\n";
	$userBody.= postToMail($arr);//POSTデータを関数からセット
	$userBody.="\n＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝\n\n";
	$userBody.="送信日時：".date( "Y/m/d (D) H:i:s", time() )."\n";
	if($mailFooterDsp == 1) $userBody.= $mailSignature;
	return mb_convert_encoding($userBody,"JIS",$encode);
}
//必須チェック関数
function requireCheck($require){
	$res['errm'] = '';
	$res['empty_flag'] = 0;
	foreach($require as $requireVal){
		$existsFalg = '';
		foreach($_POST as $key => $val) {
			if($key == $requireVal) {
				
				//連結指定の項目（配列）のための必須チェック
				if(is_array($val)){
					$connectEmpty = 0;
					foreach($val as $kk => $vv){
						if(is_array($vv)){
							foreach($vv as $kk02 => $vv02){
								if($vv02 == ''){
									$connectEmpty++;
								}
							}
						}
						
					}
					if($connectEmpty > 0){
						$res['errm'] .= "<p class=\"error_messe\">【".h($key)."】は必須項目です。</p>\n";
						$res['empty_flag'] = 1;
					}
				}
				//デフォルト必須チェック
				elseif($val == ''){
					$res['errm'] .= "<p class=\"error_messe\">【".h($key)."】は必須項目です。</p>\n";
					$res['empty_flag'] = 1;
				}
				
				$existsFalg = 1;
				break;
			}
			
		}
		if($existsFalg != 1){
				$res['errm'] .= "<p class=\"error_messe\">【".$requireVal."】が未選択です。</p>\n";
				$res['empty_flag'] = 1;
		}
	}
	
	return $res;
}
//リファラチェック
function refererCheck($Referer_check,$Referer_check_domain){
	if($Referer_check == 1 && !empty($Referer_check_domain)){
		if(strpos(h($_SERVER['HTTP_REFERER']),$Referer_check_domain) === false){
			return exit('<p align="center">リファラチェックエラー。フォームページのドメインとこのファイルのドメインが一致しません</p>');
		}
	}
}
function copyright(){
	echo '<a style="display:block;text-align:center;margin:15px 0;font-size:11px;color:#aaa;text-decoration:none" href="http://www.php-factory.net/" target="_blank">- PHP工房 -</a>';
}
//ファイル添付用一時ファイルの削除
function deleteFile($dir,$tempFileDel){
	global $permission_file;
	
	if($tempFileDel == 1){
		if(isset($_POST['upfilePath'])){
			foreach($_POST['upfilePath'] as $key => $val){
				
				foreach($permission_file as $permission_file_val){
					if(strpos(strtolower($val),$permission_file_val) !== false && file_exists($val)){
						if(strpos($val,'htaccess') !== false) exit();
						unlink($val);
						break;
					}
				}
					
			}
		}
		
		//ゴミファイルの削除（1時間経過したもののみ）※確認画面→戻る→確認画面の場合、先の一時ファイルが残るため
		if(file_exists($dir) && !empty($dir)){
		$handle = opendir($dir);
		  while($temp_filename = readdir($handle)){
			if(strpos($temp_filename,'temp_file_') !== false ){
				if( strtotime(date("Y-m-d H:i:s",filemtime($dir."/".$temp_filename))) < strtotime(date("Y-m-d H:i:s",strtotime("-1 hour"))) ){
					@unlink("$dir/$temp_filename");
				}
			}
		  }
		}
	}
}	
//php.iniのmail.add_x_headerのチェック
function iniGetAddMailXHeader($iniAddX){
	if($iniAddX == 1){ 
		if(@ini_get('mail.add_x_header') == 1) echo '<p style="color:red">php.iniの「mail.add_x_header」がONになっています。添付がうまくいかない可能性が高いです。htaccessファイルかphp.iniファイルで設定を変更してOFFに設定下さい。サーバーにより設定方法は異なります。詳しくはサーバーマニュアル等、またはサーバー会社にお問い合わせ下さい。正常に添付できていればOKです。このメーッセージはmail.php内のオプションで非表示可能です</p>'; 
	}
}

//トラバーサル対策
function traversalCheck($tmp_dir_name){
	if(isset($_POST['upfilePath']) && is_array($_POST['upfilePath'])){
		foreach($_POST['upfilePath'] as $val){
			if(strpos($val,$tmp_dir_name) === false || strpos($val,'temp_file_') === false) exit('Warning!! you are wrong..1');//ルール違反は強制終了
			if(substr_count($tmp_dir_name,'/') != substr_count($val,'/') ) exit('Warning!! you are wrong..2');//ルール違反は強制終了
			if(strpos($val,'htaccess') !== false) exit('Warning!! you are wrong..3');
			if(!file_exists($val)) exit('Warning!! you are wrong..4');
			if(strpos(str_replace($tmp_dir_name,'',$val),'..') !== false)  exit('Warning!! you are wrong..5');
		}
	}
}
//文字列をCSV出力形式に変換
function csv_string($str){
	global $encode;
	$csv_data = $str;
	$csv_data = str_replace('"','""',$csv_data);
	$csv_data = str_replace(',','、',$csv_data);
	return '"'.mb_convert_encoding($csv_data, "sjis-win", $encode).'"';
}
//CSV生成と登録
function csvBackup($csv_file_path,$csv_data_esc,$regData){
	global $attach2Csv;
		$countRegData = count($regData);
		//----------------------------------------------------------------------
		//  CSVファイルの存在チェック(BEGIN)
		//----------------------------------------------------------------------
		//ファイルが存在しない場合にはヘッダーをつけてファイルを生成します
		if(!file_exists($csv_file_path)){
			
			$csv  = "";//初期値
			
			//登録データが指定されている場合の処理
			if($countRegData > 0){
				foreach($regData as $regDataVal){
					$csv .= csv_string($regDataVal).",";
				}
			}
			//登録データが指定されていない場合にはPOSTデータすべてを保存
			else{
				
				foreach($_POST as $key=>$val) {
					if($val != "confirm_submit" && $key != "httpReferer" && $key != "upfilePath" && $key != "upfileType" && $key != "upfileOriginName") {
							$csv .= csv_string($key).",";
					}
				}
			}
			
			$csv .= ($attach2Csv == 1) ? csv_string("添付ファイル名")."," : '';//添付ファイル（不要な場合削除可）
			$csv .= csv_string("問い合わせのページURL").",";//問い合わせのページURL（不要な場合削除可）
			$csv .= csv_string('問い合わせ日付').",";//申し込み日付（不要な場合削除可）
			$csv .= csv_string('IPアドレス').",";//IPアドレス（不要な場合削除可）
			
			$csv = rtrim($csv,",");
			$csv .= "\n";
		  
			$fp = fopen($csv_file_path, 'a');//ファイルを生成します
			flock($fp,LOCK_EX);
			fwrite($fp,$csv);
			fflush($fp);
			flock($fp,LOCK_UN);
			fclose($fp);
			@chmod($csv_file_path, 0666);
		}
		//----------------------------------------------------------------------
		//  CSVファイルの存在チェック(END)
		//----------------------------------------------------------------------
		
		//----------------------------------------------------------------------
		//  CSV形式での保存処理(BEGIN)
		//----------------------------------------------------------------------
		// 入力フォームで入力された内容の保存
		$csv  = "";//初期値
		
		
		//登録データが指定されている場合の処理
		if($countRegData > 0){
		
			foreach($regData as $regDataVal){
				//データ未入力の場合には空データで埋める
				$out = "";
				
				if(isset($_POST[$regDataVal]) && $_POST[$regDataVal] != ""){
					
					if(is_array($_POST[$regDataVal])){
						foreach($_POST[$regDataVal] as $item){ 
						
							//連結項目の処理
							if(is_array($item)){
								$out .= connect2val($item);
							}else{
								$out .= $item . ', ';
							}
						
						}
						$out = rtrim($out,", ");
						
					}else{
						$out = $_POST[$regDataVal];
					}
					
				}
				
				$writeData = $out;
				
				if (version_compare(PHP_VERSION, '5.1.0', '<=')) {//PHP5.1.0以下の場合のみ実行（7.4でget_magic_quotes_gpcが非推奨になったため）
					if(get_magic_quotes_gpc()) { $writeData = stripslashes($writeData); }
				}
				//先頭に0が含まれていたら「=」を追記　※エクセル先頭0消える問題対策
				if(strpos($writeData,'0') === 0 && $csv_data_esc ==1) {
					$csv .= '=';
				}
				$csv .= csv_string($writeData).",";
			}
		}
		//登録データが指定されていない場合にはPOSTデータすべてを保存
		else{
			
			foreach($_POST as $key=>$val) {
				$out = '';
				if(is_array($val)){
					foreach($val as $item){ 
						//連結項目の処理
						if(is_array($item)){
							$out .= connect2val($item);
						}else{
							$out .= $item . ', ';
						}
					}
					$out = rtrim($out,", ");
					
				}else{ 
					$out = $val;
				}
				
		
				if (version_compare(PHP_VERSION, '5.1.0', '<=')) {//PHP5.1.0以下の場合のみ実行（7.4でget_magic_quotes_gpcが非推奨になったため）
					if(get_magic_quotes_gpc()) { $out = stripslashes($out); }
				}
		
			  
				if($out != "confirm_submit" && $key != "httpReferer" && $key != "upfilePath" && $key != "upfileType" && $key != "upfileOriginName") {
					
					//先頭に0が含まれていたら「=」を追記　※エクセル先頭0消える問題対策
					if(strpos($out,'0') === 0 && $csv_data_esc ==1) {
					  $csv .= '=';
					}
					
					$csv .= csv_string($out).",";
					
				}
			}
				
		}
		
		//添付ファイル名表示
		if($attach2Csv == 1){
			$upfilename = '';
			if(isset($_POST['upfileOriginName'])){
				foreach($_POST['upfileOriginName'] as $val){
					$upfilename .= $val.'、';	
				}
				$upfilename = rtrim($upfilename,'、');
			}
			$csv .= csv_string($upfilename).",";
		}

		$csv .= (isset($_POST["httpReferer"])) ? csv_string(@$_POST["httpReferer"])."," : csv_string(@$_SERVER['HTTP_REFERER']).",";//問い合わせのページURL（不要な場合削除可）
		$csv .= csv_string(@date( "Y/m/d (D) H:i:s", time() )).",";//申し込み日付（不要な場合削除可）
		$csv .= csv_string(@$_SERVER["REMOTE_ADDR"]).",";//IPアドレス（不要な場合削除可）
		
		$csv = rtrim($csv,",");
		$csv .= "\n";//I改行コード挿入
		
		$fp = fopen($csv_file_path, 'a');
		
		flock($fp,LOCK_EX);
		fwrite($fp,$csv);
		fflush($fp);
		flock($fp,LOCK_UN);
		fclose($fp);
		
		//----------------------------------------------------------------------
		//  CSV形式での保存処理(END)
		//----------------------------------------------------------------------
}
//スパムチェック
function spamCheck($ng_ip,$ng_word_name,$ng_word,$stri_check){
	global $encode;
	$res = array();
	$res['empty_flag'] = 0;
	$res['errm'] = '';
	foreach($_POST as $key => $val) {
		
		//----------------------------------------------------------------------
		//  禁止IPチェック　引っかかった場合、メッセージを表示(BEGIN)
		//----------------------------------------------------------------------
		if(count($ng_ip)>0){
			foreach($ng_ip as $ng_ip_val){
				if($ng_ip_val == $_SERVER["REMOTE_ADDR"]){
					$res['errm'] .= "<p class=\"error_messe\">禁止IPアドレスです。</p>\n";
					$res['empty_flag'] = 1;
					break 2;
				}
			}
		}
		//----------------------------------------------------------------------
		//  禁止IPチェック(END)
		//----------------------------------------------------------------------
		
		//----------------------------------------------------------------------
		//  スパムチェック　※禁止ワードに引っかかった場合、メッセージを表示(BEGIN)
		//----------------------------------------------------------------------
		if($key == $ng_word_name && count($ng_word)>0){
			foreach($ng_word as $ng_word_val){
				
				if($stri_check == 1){
					$val = strtolower($val);
					$ng_word_val = strtolower($ng_word_val);
				}
				if(mb_strpos($val,$ng_word_val,0,$encode) !== false){
					$res['errm'] .= "<p class=\"error_messe\">禁止文字列が含まれています。</p>\n";
					$res['empty_flag'] = 1;
					break 2;
				}
			}
		}
		//----------------------------------------------------------------------
		//  スパムチェック(END)
		//----------------------------------------------------------------------
	}
	return $res;
}
//ダウンロードダイアログ
function csvDialog($csv_file_path,$userid,$password){
	
	if(!file_exists($csv_file_path)) exit('CSVファイルがまだありません。CSV保存機能がONの場合に初回送信時に自動生成されます。');
	
	if(session_name() == 'PHPMAILFORMSYSTEM'){
		$_SESSION = array();//既存セッションを破棄(トークン用のセッション)
		session_destroy();//既存セッションを破棄(トークン用のセッション)
	}
	
	session_name('PHPMAILFORMCSVSYSTEM');//セキュリティを上げるため念のためトークン用セッションとは異なるものとする
	session_start();
	
	
	if(isset($_GET['logout'])){
		$_SESSION = array();
		session_destroy();//セッションを破棄
	}
	$login_error = '';
	# セッション変数を初期化
	if (!isset($_SESSION['auth'])) {
	  $_SESSION['auth'] = FALSE;
	}
	if (!empty($_POST['userid']) && !empty($_POST['password'])){
		
		if ($_POST['userid'] === $userid &&
			$_POST['password'] === $password) {
		  $oldSid = session_id();
		  session_regenerate_id(TRUE);
		  if (version_compare(PHP_VERSION, '5.1.0', '<')) {
			$path = session_save_path() != '' ? session_save_path() : '/tmp';
			$oldSessionFile = $path . '/sess_' . $oldSid;
			if (file_exists($oldSessionFile)) {
			  unlink($oldSessionFile);
			}
		  }
		  $_SESSION['auth'] = TRUE;
		  
		}
	  if ($_SESSION['auth'] === FALSE) {
		$login_error = '<center><font color="red">ユーザーIDかパスワードに誤りがあります。</font></center>';
	  }
	}
	if ($_SESSION['auth'] !== TRUE) {
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="ja" lang="ja">
<head>
<meta name="robots" content="noindex,nofollow" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>CSVダウンロード画面</title>
<style type="text/css">
#login_form{
	width:500px;	
	margin:25px auto;
    border: 1px solid #ccc;
    border-radius: 10px;
    box-shadow: 0 0px 7px #aaa;
    font-weight: normal;
    padding: 16px 16px 20px;
	color:#666;
	line-height:1.3;
	font-size:90%;
}
form .input {
    font-size: 20px;
    margin:2px 6px 10px 0;
    padding: 3px;
    width: 97%;
}
input[type="text"], input[type="password"], input[type="file"], input[type="button"], input[type="submit"], input[type="reset"] {
    background-color: #FFFFFF;
    border: 1px solid #999;
}
.button-primary {
    border: 1px solid #000;
    border-radius: 11px;
    cursor: pointer;
    font-size: 18px;
    padding: 3px 10px;
	width:450px;
	height:38px;
}
.Tac{text-align:center}
</style>
</head>
<body>
<?php if(isset($login_error)) echo $login_error;?>
 <div id="login_form">

 <p class="Tac">CSVをダウンロードするには認証する必要があります。<br />
   ID、パスワードを記述して下さい。<br />管理者以外のアクセスは固くお断りします。</p>
<form action="file:///C|/Users/genki/Desktop/動画練習/練習１/エフェクト/MailForm_FULL_utf8/?mode=download" method="post">
<label for="userid">ユーザーID</label>
<input class="input" type="text" name="userid" id="userid" value="" style="ime-mode:disabled" />
<label for="password">パスワード</label>      
<input class="input" type="password" name="password" id="password" value="" size="30" />
<p class="Tac">
<input class="button-primary" type="submit" name="login_submit" value="　認証　" />
</p>
</form>
</div>
</body>
</html>
<?php
	exit();
}else{
	header('Content-Type: application/octet-stream');
	header('Content-Disposition: attachment; filename=' . date('Y-m-d-H-i').'.csv');
	header('Content-Transfer-Encoding: binary');
	header('Content-Length: ' . filesize($csv_file_path));
	readfile($csv_file_path);
	
	$_SESSION = array();//セッションを破棄
	session_destroy();//セッションを破棄
	exit();
}
	
}


//----------------------------------------------------------------------
//  関数定義(END)
//----------------------------------------------------------------------
?>
}