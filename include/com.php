<?
header('P3P: CP="NOI CURa ADMa DEVa TAIa OUR DELa BUS IND PHY ONL UNI COM NAV INT DEM PRE"');

// ini_set("session.cookie_samesite", "none");
// ini_set("session.cookie_secure", 1);
@session_start();

	 @define("__CASTLE_PHP_VERSION_BASE_DIR__",$_SERVER["DOCUMENT_ROOT"]."/castle-php");
	//  include_once(__CASTLE_PHP_VERSION_BASE_DIR__."/castle_referee.php");

	// echo $_SERVER["DOCUMENT_ROOT"]."/lib/basic_class.php";exit;
	include_once( $_SERVER["DOCUMENT_ROOT"]."/lib/basic_class.php");
	include_once( $_SERVER["DOCUMENT_ROOT"]."/lib/common_db.php");
	include_once( $_SERVER["DOCUMENT_ROOT"]."/lib/api_list.php");
	include_once( $_SERVER["DOCUMENT_ROOT"]."/lib/config.php");
	// echo "AsD";exit;



	/*
	$ip = $_SERVER['REMOTE_ADDR'];


	if($ip!="220.123.234.23"){

		exit;
	}
	//&& $ip!="175.205.198.197"
	*/

	// if ($_SESSION['member_id'] == ""  )
	// {

	// 	$tools->alertJavaGo('try again',"../login.php");
	// }

	date_default_timezone_set("Asia/Seoul");


	if ($_SESSION['lang'] =="" ) { $_SESSION['lang'] = "kr"; }
	else if ($_GET['lang'] != $_SESSION['lang'] && $_GET['lang'] != "") { $_SESSION['lang'] = $_GET['lang']; }
	$_SESSION['lang'] = "kr";
	$img = "";

	if ($_SESSION['lang'] == "kr") {include  $_SERVER["DOCUMENT_ROOT"]."/include/set_lang_kr.php"; $img_lang = "../img/82_img.png"; $title_lang="KR";}
	else if ($_SESSION['lang'] == "en")	{include  $_SERVER["DOCUMENT_ROOT"]."/include/set_lang_en.php"; $img_lang = "../img/44_img.png";  $title_lang="EN";}
	else if ($_SESSION['lang'] == "ch") {include  $_SERVER["DOCUMENT_ROOT"]."/include/set_lang_ch.php"; $img_lang = "../img/cny.png"; $title_lang="CH";}
	else if ($_SESSION['lang'] == "jp") {include  $_SERVER["DOCUMENT_ROOT"]."/include/set_lang_jp.php"; $img_lang = "../img/jpn.png"; $title_lang="JP";}
	else if ($_SESSION['lang'] == "tw") {include  $_SERVER["DOCUMENT_ROOT"]."/include/set_lang_tw.php"; $img_lang = "../img/jpn.png"; $title_lang="TW";}
	else if ($_SESSION['lang'] == "hi") {include  $_SERVER["DOCUMENT_ROOT"]."/include/set_lang_hi.php"; $img_lang = "../img/jpn.png"; $title_lang="HI";}
	else {include  $_SERVER["DOCUMENT_ROOT"]."/include/set_lang_kr.php"; $img_lang = "../img/82_img.png";  $title_lang="KR";}

?>