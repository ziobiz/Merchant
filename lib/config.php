<?


$GLOBAL_PATH			= "";
$member_table 			= "cust_member";
$board_type 			= "board1";
$sell_table 			= "money_upgrade";
$bonus_table			= "su";
$su_list				= "su_info";
$board_page				= "board_add/";
$notice					= "board";
$with_list				= "withdrawal";
$emoney_list			= "emoney";
$charge_list			= "charge_list";
$ex_shop				= "ex_shop_point";

$secret_key = "123456789";
$secret_iv = "#@$%^&*()_+=-";
$store_key = "e7bb77ca2517821473681d3e9fe132e54c21bdff0ef170596f0414032aac3dbc";


$eth_creat_Wallet	= "http://eth.icopay.net/Mobile/Wallet/CreatAccount";
$eth_balance		= "http://eth.icopay.net/Mobile/Wallet/accountInfo";
$eth_send			= "http://eth.icopay.net/Mobile/Wallet/SendETH";

$mst_creat_Wallet	= "http://token.icopay.net/Mobile/Wallet/CreatAccount";
$mst_balance		= "http://token.icopay.net/Mobile/Wallet/accountInfo";
$mst_send			= "http://token.icopay.net/Mobile/Wallet/SendETH";



$master_passwd= "master_spo";
$eth_key	= "_eth";
date_default_timezone_set("Asia/Seoul");
$master_wallet = "";
$master_path = "";

$mst_contract="0x1977c795b5f52bf6f8150136b07822d1f00704f3";


$bank_array=array("002"=>"산업은행","003"=>"기업은행","004"=>"국민은행","007"=>"수협","011"=>"농협","012"=>"지역농축협","020"=>"우리은행","023"=>"SC제일은행","027"=>"한국씨티은행","031"=>"대구은행","032"=>"부산은행","034"=>"광주은행","035"=>"제주은행","037"=>"전북은행","039"=>"경남은행","045"=>"새마을금고","048"=>"신협","050"=>"저축은행","054"=>"HSBC은행","055"=>"도이치은행","057"=>"JP모간체이스은행","060"=>"BOA은행","061"=>"BNP파리바은행","062"=>"중국공상은행","064"=>"산림조합","067"=>"중국건설은행","071"=>"우체국","081"=>"하나은행","088"=>"신한은행","089"=>"케이뱅크","090"=>"카카오뱅크","092"=>"토스뱅크","209"=>"유안타증권","218"=>"KB증권","227"=>"KTB투자증권","238"=>"미래에셋대우","240"=>"삼성증권","243"=>"한국투자증권","247"=>"NH투자증권","261"=>"교보증권","262"=>"하이투자증권","263"=>"현대차증권","264"=>"키움증권","265"=>"이베스트투자증권","266"=>"SK증권","267"=>"대신증권","269"=>"한화투자증권","270"=>"하나금융투자","278"=>"신한금융투자","279"=>"DB금융투자","280"=>"유진투자증권","287"=>"메리츠종합금융증권","288"=>"카카오페이증권","290"=>"부국증권","291"=>"신영증권","292"=>"케이프투자증권","294"=>"펀드온라인코리아");



$jik2_array=array("M","소비자","실장","팀장","점장","지사장","센터장","본부장");
$jik2_pv=array("0","900000","2000000","30000000");
$jikgraph_array=array("0","25","50","100");

$jik3_mtv=array("0","30000000","20000000","10000000");
$jik3_ttv=array("0","30000000","200000000","500000000");


$bank_code = array("0052"=>"비씨 카드","0050"=>"국민 카드","0073"=>"현대 카드","0054"=>"삼성 카드","0053"=>"신한(LG) 카드","0055"=>"롯데 카드","0089"=>"저축 은행","0076"=>"하나(외환)","0079"=>"제주","0080"=>"광주","0073"=>"현대(신협)","0075"=>"수협","0081"=>"전북","0078"=>"농협","0084"=>"씨티","0077"=>"우리","003"=>"기업은행","004"=>"국민은행","011"=>"농협","020"=>"우리은행","023"=>"SC제일은행","027"=>"CITY은행","031"=>"대구은행","032"=>"부산은행","034"=>"광주은행","039"=>"경남은행","071"=>"우체국","081"=>"하나은행","08"=>"신한은행");

$a_key = "dlsA2";
define("_NICE_CLIENT_ID","");
define("_NICE_CLIENT_SEC","");

// Mailgun (set MAILGUN_API_KEY in server environment; never commit real keys)
$mailgun_api_key = getenv('MAILGUN_API_KEY') ?: '';
$mailgun_domain = getenv('MAILGUN_DOMAIN') ?: 'icopay.net';
?>