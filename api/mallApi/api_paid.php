<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );


include_once "../lib/basic_class.php";
include_once "../lib/config.php";
include_once "../lib/common.php";
include_once "../lib/php_function.php";

$Type    = htmlspecialchars(addslashes($_REQUEST['Type']));
$deId    = htmlspecialchars(addslashes($_REQUEST['deId']));
$user_id = htmlspecialchars(addslashes($_POST['userid']));
$date    = htmlspecialchars(addslashes($_POST["date"]));
$idx     = htmlspecialchars(addslashes($_POST["idx"]));
$num     = htmlspecialchars(addslashes($_POST["num"]));
$end     = htmlspecialchars(addslashes($_POST["end"]));
$sdate   = htmlspecialchars(addslashes($_POST["sdate"]));
$edate   = htmlspecialchars(addslashes($_POST["edate"]));
$a_key   = htmlspecialchars(addslashes($_POST["a_key"]));
$year	= htmlspecialchars(addslashes($_POST['year']));
$month	= htmlspecialchars(addslashes($_POST['month']));
$status  = $_POST['status'];
$moid    = $_POST['mbsReserved2'];
if(strlen($month) == 1){
    $month = "0".$month;
}

if ($deId != $store_key) {
    $result = array("result" => "0", "msg" => "deId is wrong");
    echo json_encode($result);
} else {

    $DB->single("select * from $member_table where C_ID=:id ", $custs, $custn, array("id" => $user_id), "key");
    $member_code = $custs['C_CODE'];
    $C_DIV = $custs['C_DIV'];
    $C_C_CODE    = $custs['C_C_CODE'];

    $data_list = array();
    if($Type == "orderView"){
        $ordNo = htmlspecialchars(addslashes($_POST["ordNo"]));
        $type = htmlspecialchars(addslashes($_POST["type"]));

            $sql_su = "select * from product_order where order_code='$ordNo'  order by idx desc ";
            $DB->get($sql_su, $ns, $nn, array(), "key");




        $data_list = $ns[0];

        $sql_su = "select * from product_buy where c_order='$ordNo'  order by idx desc ";
         $DB->get($sql_su, $ns, $nn, array(), "key");
         $i=0;
         foreach ($ns as $key => $value) {
            $data_list["buy"][$i]=$value;
            $i++;
         }

        echo json_encode($data_list);
        exit;
    }
    else if ($Type == "orderUpdate") {


     $kka = $_POST["kka"];

     $AppCardName = htmlspecialchars(addslashes(trim($_POST["AppCardName"])));
     $AppCardCode = htmlspecialchars(addslashes(trim($_POST["AppCardCode"])));
     $CardNum     = htmlspecialchars(addslashes(trim($_POST["CardNum"])));
     $CardQuota   = htmlspecialchars(addslashes(trim($_POST["CardQuota"])));
     $ErrorCD     = htmlspecialchars(addslashes(trim($_POST["ErrorCD"])));
     $ErrorMSG    = htmlspecialchars(addslashes(trim($_POST["ErrorMSG"])));
     $ordNo       = htmlspecialchars(addslashes(trim($_POST["ordNo"])));
     $ResultCode  = htmlspecialchars(addslashes(trim($_POST["ResultCode"])));
     $ResultMsg   = htmlspecialchars(addslashes(trim($_POST["ResultMsg"])));
     $Tid         = htmlspecialchars(addslashes(trim($_POST["Tid"])));
     $UserId      = htmlspecialchars(addslashes(trim($_POST["UserId"])));

    $user_id=$UserId;
     $DB->get("select * from $member_table where c_id=:user_id", $custs, $custn, array("user_id" => $user_id));
     $member_code = $custs[0]['C_CODE'];
     $member_id   = $custs[0]['C_ID'];
     $user_jik    = $custs[0]['C_JIK2'];

     $data_list = array();

     // 페이스터

     if ($member_code != "") {
      $addQuery = "and c_code ='$member_code'";
     } else {
      $addQuery = "";
     }
     $moid = $ordNo;
     $sql  = "status ='$status',tid='$Tid',ORDER_ID='$moid',ORDER_DATE='$ediDate',RES_RESPONSE_MESSAGE='$ResultMsg',RES_TRANSACTION_ID='$Tid',RES_CARD_COMPANY_CODE='$AppCardCode',RES_PIN_NUMBER='$CardNum',RES_DETAIL_RESPONSE_CODE='$ResultCode',RES_QUOTA='$cardQuota' where order_code='$moid' $addQuery and (status='주문접수' or status ='결제실패'); ";
     $DB->update($sql, array(), "key", "product_order");
     $sql = "status ='$status' where c_order='$moid' $addQuery and (status='주문접수' or status ='결제실패'); ";
     $DB->update($sql, array(), "key", "product_buy");

     if ($status == "결제완료") {

       $DB->get("select * from product_buy where c_order='$moid'     order by idx desc", $pps, $ppn);
       if($member_code == "" && $pps[0]["c_code"] != ""){
         $member_code =$pps[0]["c_code"];
       }else{
         $member_code=$member_code;
       }
       $DB->get("select * from $sell_table where c_code='$member_code'     order by idx desc", $sss, $ssn);
       if ($ssn == 0) {
        $c_state = "new";
       } else {
        $c_state = "upgrade";
       }
      $DB->get("select * from product_buy where c_order='$moid'     order by idx desc", $pps, $ppn);
      foreach ($pps as $key => $value) {
       $cash    = $value["total"];
       $code    = $value["c_code"];
       $user_id = $value["c_id"];
       $pv      = $value["pv"];
       $date    = $value["date"];
       $c_idx   = $value["idx"];
       $c_code1 = $value["code1"];

       $product_code = $value["code"];
       $product_su = $value["su"];

       $sql = "jaego=jaego-$product_su where code='$product_code'";

       $DB->update($sql,array(),"key","product");


       // $date=date("Y-m-d H:i:s");
       $sql = "c_cash		='$cash',
                       c_code		='$code',
                       c_id		='$user_id',
                       c_date		='$date',
                       c_state		='$c_state',
                       c_state1	='Active',
                       c_price		='1',
                       c_bit		='$cash',
                       c_type		='$btype',
                       c_pv		='$pv',
                       c_qty		='$cash',
                       c_type2		='KRW',
                       c_edate='$date',
                       c_order='$moid',
                       c_idx='$c_idx',
                       c_code1='$c_code1',
             c_div='2',
                       c_product='1',
                       c_dis		='0'";

       $DB->insert($sql, array(), "key", $sell_table);

      }
     }
     $DB->single("select * from $member_table where C_CODE=:member_code   ", $mems, $memn,array("member_code"=>$member_code),"key");
     $now_jik = $mems["C_JIK2"];

     $DB->get("select sum(c_pv) as total from $sell_table  where c_code = '$member_code' and c_state1='Active' "  ,$ms,$mn);
     $cjik=0;
     if($ms[0]["total"]>0){
       $cjik=1;
       if($now_jik == 0){
         $addQuery=",C_JIK2='1',JIK2_CHN='kkk'";
       }
     }


      $sql = "C_JIK=:cjik$addQuery where C_CODE=:member_code";

       $DB->update($sql,array("cjik"=>$cjik,"member_code"=>$member_code),"key",$member_table);

     $start_day = date("Y-m-01");
     $end_day   = date("Y-m-t");
     $DB->get("select * from $userinfo where (c_date >='$start_day' and c_date <='$end_day') and c_code='$member_code'", $rs, $rn);

     if ($rn > 0) {
      // $sql = "c_jik2 = '$C_JIK',c_jik2date='$start_day'  where  c_code='$member_code' and (c_date >='$start_day' and c_date <='$end_day')";
      // $DB->update($sql,array(),"key",$userinfo);
     } else {
       $sql     = "
       c_code        ='$member_code',
       c_id        ='$member_id',
       c_date        ='$start_day'
       ";
       $DB->insert($sql, array(), "key", $userinfo);

     }

     exit;
    }



        echo json_encode($data_list);

    }
