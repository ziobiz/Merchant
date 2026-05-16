<?

   define("DB_HOST","localhost");
   define("DB_USER","icopay");
   define("DB_PASS","ico0227@");
   define("DB_NAME","icopay");

   // 아이피 차단


   $DB_HOST="localhost";
   $DB_USER="icopay";
   $DB_PWD="ico0227@";
   $DB_NAME="icopay";


$GLOBAL_PATH			= "";
$member_table 			= "cust_member";
$cust_member 			= "cust_member";
$board_type 			= "board1";
$sell_table 			= "money_upgrade";
$bonus_table			= "su";
$su_list				= "su_info";
$board_page				= "board_add/";
$notice					= "board";
$with_list				= "withdrawal";
$emoney_list			= "emoney";
$charge_list			= "charge_list";
$exchange_hnct			= "exchange_hntc";
$exchange_bonus			= "exchange_bonus";
$qna_list				= "qna_list";
$center_list				= "center";
$point_list				= "point_list";
$userinfo				= "userinfo";
$p2p = "p2p";

// if($_SESSION['level'] == "9"){
//    $notice					= "board_l";
// }

$WALLET_API_URL = "10.0.25.113:8080";

$store_list				= "store";
$cate				= "cate";
$product				= "product";
$order_list				= "product_buy";
$pay_list				= "payment_list";
$board_array = array("","notice","board","file","1on1","FAQ","EVENT","magazine","magazine");
$del_array = array("주문접수"=>"주문접수","결제완료"=>"결제완료","출고중"=>"출고중","출고완료"=>"출고완료","배송완료"=>"배송완료","주문취소"=>"주문취소","반품"=>"반품","직접수령"=>"직접수령","결제실패");
$menu_array=array("0"=>array(0=>1,1=>1,2=>1,3=>1,4=>1,5=>1,6=>1,7=>1,8=>1),"1"=>array(0=>1,1=>1,2=>1,3=>1,4=>1,5=>1,6=>1,7=>1,8=>1),"2"=>array(0=>1,1=>1,2=>1,3=>1,4=>1,5=>1,6=>1,7=>1,8=>1),"3"=>array(0=>0,1=>0,2=>0,3=>1,4=>1,5=>1,6=>1,7=>1,8=>1),"4"=>array(0=>1,1=>1,2=>1,3=>1,4=>1,5=>1,6=>1,7=>1,8=>1),"5"=>array(0=>1,1=>1,2=>1,3=>1,4=>1,5=>1,6=>1,7=>1,8=>1),"6"=>array(0=>1,1=>1,2=>1,3=>1,4=>1,5=>1,6=>1,7=>1,8=>1));




$master_password	= 	"master_blockchainusa";
$master_path		=	"";
$master_wallet		=	"";


$hntc_contract="";


$masterTronPk="";
$masterTronAd="";
$masterTronHa="";
$masterTronPb="";


$eth_key	= "_eth";

$master_account		= "master_blockchainusa";
$secret_key = "123456789";
$secret_iv = "#@$%^&*()_+=-";
$store_key = "0xab55bDEF7057B76482914e79f037999f4eBb6bF1";


$gas_api = "7ETWFAQ6W46PEY3XRQ5RIRKXYJJ161Y9XP";

date_default_timezone_set("Asia/Seoul");

$cash_array = "350000";
$pv_array = "250000";


$jik2_array=array("M","소비자","실장","팀장","점장","지사장","센터장","본부장");
$jik2_pv=array("0","900000","2000000","30000000");
$jikgraph_array=array("0","25","50","100");
$jik3_array=array("M","1-STAR","2-STAR","3-STAR");

define("_NICE_CLIENT_ID","c8fe52cb-4dfa-4bbd-b36d-2dd02d8c43e9");
define("_NICE_CLIENT_SEC","bc0782d582217005f7d6aed6c1d145e0");

$bank_array=array("002"=>"산업은행","003"=>"기업은행","004"=>"국민은행","007"=>"수협","011"=>"농협","012"=>"지역농축협","020"=>"우리은행","023"=>"SC제일은행","027"=>"한국씨티은행","031"=>"대구은행","032"=>"부산은행","034"=>"광주은행","035"=>"제주은행","037"=>"전북은행","039"=>"경남은행","045"=>"새마을금고","048"=>"신협","050"=>"저축은행","054"=>"HSBC은행","055"=>"도이치은행","057"=>"JP모간체이스은행","060"=>"BOA은행","061"=>"BNP파리바은행","062"=>"중국공상은행","064"=>"산림조합","067"=>"중국건설은행","071"=>"우체국","081"=>"하나은행","088"=>"신한은행","089"=>"케이뱅크","090"=>"카카오뱅크","092"=>"토스뱅크","209"=>"유안타증권","218"=>"KB증권","227"=>"KTB투자증권","238"=>"미래에셋대우","240"=>"삼성증권","243"=>"한국투자증권","247"=>"NH투자증권","261"=>"교보증권","262"=>"하이투자증권","263"=>"현대차증권","264"=>"키움증권","265"=>"이베스트투자증권","266"=>"SK증권","267"=>"대신증권","269"=>"한화투자증권","270"=>"하나금융투자","278"=>"신한금융투자","279"=>"DB금융투자","280"=>"유진투자증권","287"=>"메리츠종합금융증권","288"=>"카카오페이증권","290"=>"부국증권","291"=>"신영증권","292"=>"케이프투자증권","294"=>"펀드온라인코리아");



$bank_array2=array(
"산업은행"=>"002",
"기업은행"=>"003",
"국민은행"=>"004",
"KB국민은행"=>"004",
"수협"=>"007","수협은행"=>"007","NH농협은행"=>"011","농협"=>"011","단위농협"=>"0012","지역농축협"=>"012","우리은행"=>"020","SC제일은행"=>"023","한국씨티"=>"027","대구은행"=>"031","부산은행"=>"032","광주은행"=>"034","제주은행"=>"035","전북은행"=>"037","경남은행"=>"039","새마을금고중앙회"=>"045","신협중앙회"=>"048","상호저축은행중앙회"=>"050","HSBC은행"=>"054","도이치은행"=>"055","JP모간체이스은행"=>"057","BOA은행"=>"060","BNP파리바은행"=>"061","중국공상은행"=>"062","산림조합중앙회"=>"064","중국건설은행"=>"067","우체국"=>"071","하나은행"=>"081","신한은행"=>"088","케이뱅크"=>"089","카카오뱅크"=>"090","토스뱅크"=>"092","유안타증권"=>"209","KB증권"=>"218","KTB투자증권"=>"227","미래에셋대우"=>"238","삼성증권"=>"240","한국투자증권"=>"243","NH투자증권"=>"247","교보증권"=>"261","하이투자증권"=>"262","현대차증권"=>"263","키움증권"=>"264","이베스트투자증권"=>"265","SK증권"=>"266","대신증권"=>"267","한화투자증권"=>"269","하나금융투자"=>"270","신한금융투자"=>"278","DB금융투자"=>"279","유진투자증권"=>"280","메리츠종합금융증권"=>"287","카카오페이증권"=>"288","부국증권"=>"290","신영증권"=>"291","케이프투자증권"=>"292");


/*
//트론

$data = "passwd=".$master_password.$eth_key;
$ch = curl_init();
curl_setopt ($ch, CURLOPT_URL, $tron_creat_Wallet);
curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt ($ch, CURLOPT_POST, 1);
curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
$result = curl_exec ($ch);
echo $result;
exit;


//이더
$data = "passwd=".$master_password.$eth_key;
$ch = curl_init();
curl_setopt ($ch, CURLOPT_URL, $eth_creat_Wallet);
curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt ($ch, CURLOPT_POST, 1);
curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
$result = curl_exec ($ch);
curl_close ($ch);

var_dump($result);
exit;
*/
$ip = $_SERVER['REMOTE_ADDR'];

// if($ip!="220.123.234.23" ){
// 	exit;
// }


?>