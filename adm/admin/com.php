<?	session_start();
	//  define("__CASTLE_PHP_VERSION_BASE_DIR__",$_SERVER[DOCUMENT_ROOT]."/castle-php");
	//  include_once(__CASTLE_PHP_VERSION_BASE_DIR__."/castle_referee.php");

	date_default_timezone_set("Asia/Seoul");

    // if($_SERVER["REMOTE_ADDR"] != "220.118.14.129" && $_SERVER["REMOTE_ADDR"] !="59.10.112.187" && $_SERVER["REMOTE_ADDR"] !="59.10.147.95" && $_SERVER["REMOTE_ADDR"] != "220.123.234.23" && $_SERVER["REMOTE_ADDR"] != "59.29.250.196" && $_SERVER["REMOTE_ADDR"] != "121.166.250.65" && $_SERVER["REMOTE_ADDR"] != "222.107.242.183" && $_SERVER["REMOTE_ADDR"] != "222.107.242.131" && $_SERVER["REMOTE_ADDR"] != "59.9.212.163" && $_SERVER["REMOTE_ADDR"] != "211.104.148.213" && $_SERVER["REMOTE_ADDR"] != "121.166.250.222" && $_SERVER["REMOTE_ADDR"] != "61.74.179.70" && $_SERVER["REMOTE_ADDR"] != "211.104.135.68" && $_SERVER["REMOTE_ADDR"] != "222.107.242.200" && $_SERVER["REMOTE_ADDR"] != "59.10.112.99" && $_SERVER["REMOTE_ADDR"] != "59.9.194.200" && $_SERVER["REMOTE_ADDR"] != "59.9.153.239" && $_SERVER["REMOTE_ADDR"] != "61.82.87.10" ){
    //     exit;
    // }



	$CDOC = $_SERVER['DOCUMENT_ROOT'];
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/php_page.php";
	include "../lib/php_function.php";


	if(empty($_SESSION['adminid']))
	{
		echo("<script>alert('Try Again!');parent.location.href = '/adm';</script>");
	}


	$ip = $_SERVER['REMOTE_ADDR'];


	//c_ip!='220.123.234.23' and c_ip!='59.10.112.107' and c_ip!='1.231.96.220' and c_ip!='1.248.10.237' and c_ip!='175.193.6.62' and c_ip!='115.139.37.131' and c_ip!='122.37.138.85' and c_ip!='175.205.198.197' and c_ip!='59.10.112.107' and c_ip!='118.38.28.3' and c_ip!='211.192.158.234' and c_ip!='220.123.234.43'


$request_uri = $_SERVER['REQUEST_URI'];
$ip = $_SERVER['REMOTE_ADDR'];
$history="history";
$sql = "c_ip	='$ip',
c_date	='".date("Y-m-d H:i:s")."',
c_id	='".$_SESSION['adminid']."',
c_url	='$request_uri'";
$db->insert($history, $sql);

?>