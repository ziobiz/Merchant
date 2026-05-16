<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
// echo "ASd";
include_once "../lib/basic_class.php";
include_once "../lib/config.php";
include_once "../lib/common.php";
include_once "../lib/php_function.php";

$Type    = $_POST['Type'];
$deId    = $_POST['deId'];
$status  = $_POST['status'];
$user_id = $_POST['user_id'];
$cook_id = $_POST["cook_id"];
$code1   = $_POST['code1'];
$code2   = $_POST['code2'];
$code3   = $_POST['code3'];
$code4   = $_POST['code4'];
$moid    = $_POST['mbsReserved2'];
// print_r($_POST);
// print_r($moid);
// echo "AsD";
$ORDER_ID = $_POST['ORDER_ID'];

if ($user_id == "" && $cook_id != "") {
 $user_id = $cook_id;
}

if ($cook_id == "" && $user_id != "") {
 $cook_id = $user_id;
}

// echo "Asd";
// print_r($_POST);exit;

if ($deId != $store_key) {
 $result = array("result" => "0", "msg" => "deId is wrong");
 echo json_encode($result);
} else {

 // echo
 $DB->get("select * from $member_table where c_id=:user_id", $custs, $custn, array("user_id" => $user_id));
 $member_code = $custs[0]['C_CODE'];
 $member_id   = $custs[0]['C_ID'];
 $user_jik    = $custs[0]['C_JIK2'];

 $data_list = array();

 if ($Type == "orderUpdate") {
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
      $addQuery=",C_JIK2='1',JIK2_CHN='jjj'";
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
 } else if ($Type == "orderUpdate_noti") {

  $kka = $_POST["kka"];

  $notiDate        = htmlspecialchars(addslashes($_POST['notiDate']));
  $notiTime        = htmlspecialchars(addslashes($_POST['notiTime']));
  $moid            = htmlspecialchars(addslashes($_POST['moid']));
  $pgReqDate       = htmlspecialchars(addslashes($_POST['pgReqDate']));
  $pgReqTime       = htmlspecialchars(addslashes($_POST['pgReqTime']));
  $pgResultCode    = htmlspecialchars(addslashes($_POST['pgResultCode']));
  $pgpgResultMsg   = htmlspecialchars(addslashes($_POST['pgpgResultMsg']));
  $pgAppDate       = htmlspecialchars(addslashes($_POST['pgAppDate']));
  $pgAppTime       = htmlspecialchars(addslashes($_POST['pgAppTime']));
  $pgTid           = htmlspecialchars(addslashes($_POST['pgTid']));
  $cardNo          = htmlspecialchars(addslashes($_POST['cardNo']));
  $cardQuota       = htmlspecialchars(addslashes($_POST['cardQuota']));
  $cardIssueCode   = htmlspecialchars(addslashes($_POST['cardIssueCode']));
  $tid             = htmlspecialchars(addslashes($_POST['tid']));
  $cardAcquireCode = htmlspecialchars(addslashes($_POST['cardAcquireCode']));
  $statusName      = htmlspecialchars(addslashes($_POST['statusName']));
  $cancelAppDate   = htmlspecialchars(addslashes($_POST['cancelAppDate']));
  $cancelAppTime   = htmlspecialchars(addslashes($_POST['cancelAppTime']));

  $ediDate = $pgAppDate . " " . $pgAppTime;

  // 페이스터

  $DB->single("select * from product_order where order_code='$moid'     order by idx desc", $pps, $ppn);
  $status = $pps["status"];
  $c_code = $pps["c_code"];
  if ($statusName != "결제취소") {
   if ($pgResultCode != 0000) {
    if ($status == "주문접수") {
     $status = "결제실패";
     $sql    = "status ='$status',tid='$tid',ORDER_ID='$moid',ORDER_DATE='$ediDate',RES_RESPONSE_MESSAGE='$pgResultMsg ___noti',RES_TRANSACTION_ID='$tid',RES_CARD_COMPANY_CODE='$cardAcquireCode',RES_PIN_NUMBER='$cardNo',RES_DETAIL_RESPONSE_CODE='$pgResultCode',RES_QUOTA='$cardQuota' where order_code='$moid'  and (status='주문접수'); ";
     $DB->update($sql, array(), "key", "product_order");
     $sql = "status ='$status' where c_order='$moid' $addQuery and (status='주문접수'); ";
     $DB->update($sql, array(), "key", "product_buy");

    } else {

    }
   } else {
    if ($status == "주문접수" || $status =="결제실패") {
     $status = "결제완료";
     $sql    = "status ='$status',tid='$tid',ORDER_ID='$moid',ORDER_DATE='$ediDate',RES_RESPONSE_MESSAGE='$pgResultMsg ___noti',RES_TRANSACTION_ID='$tid',RES_CARD_COMPANY_CODE='$cardAcquireCode',RES_PIN_NUMBER='$cardNo',RES_DETAIL_RESPONSE_CODE='$pgResultCode',RES_QUOTA='$cardQuota' where order_code='$moid' $addQuery and (status='주문접수' or status ='결제실패'); ";


     $DB->update($sql, array(), "key", "product_order");
     $sql = "status ='$status' where c_order='$moid' $addQuery and (status='주문접수' or status ='결제실패'); ";

     $DB->update($sql, array(), "key", "product_buy");

     if ($status == "결제완료") {

      $DB->get("select * from product_buy where c_order='$moid'     order by idx desc", $pps, $ppn);
      if($c_code == "" && $pps[0]["c_code"] != ""){
      $c_code =$pps[0]["c_code"];
      }else{
        $c_code=$c_code;
      }

      $DB->get("select * from $sell_table where c_code='$c_code'     order by idx desc", $sss, $ssn);
      if ($ssn == 0) {
       $c_state = "new";
      } else {
       $c_state = "upgrade";
      }
      $DB->get("select * from product_buy where c_order='$moid'     order by idx desc", $pps, $ppn);
      $DB->get("select * from $sell_table where c_order='$moid'     order by idx desc", $ses, $sen);
      if($sen == 0){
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
                                c_div='3',
                                c_product='1',
                                c_dis		='0'";

       $DB->insert($sql, array(), "key", $sell_table);

      }
     }
    }
     $DB->get("select sum(c_pv) as total from $sell_table  where c_code = '$c_code' and c_code1='02' ", $ms, $mn);

     $start_day = date("Y-m-01");
     $end_day   = date("Y-m-t");
     $DB->get("select * from $userinfo where (c_date >='$start_day' and c_date <='$end_day') and c_code='$c_code'", $rs, $rn);

     if ($rn > 0) {
      // $sql = "c_jik2 = '$C_JIK',c_jik2date='$start_day'  where  c_code='$member_code' and (c_date >='$start_day' and c_date <='$end_day')";
      // $DB->update($sql,array(),"key",$userinfo);
     } else {
      // $sql     = "
      // c_code        ='$member_code',
      // c_id        ='$member_id',
      // c_date        ='$start_day',

      // c_jik2date='$start_day',
      // c_jik2='$C_JIK'
      // ";
      // $DB->insert($sql, array(), "key", $userinfo);

     }
    }
   }
  } else {
   $ediDate = $cancelAppDate . " " . $cancelAppTime;
   $status  = "주문취소";
   $sql     = "status ='$status',ORDER_DATE='$ediDate' where order_code='$moid'  ; ";
   $DB->update($sql, array(), "key", "product_order");
   $sql = "status ='$status' where c_order='$moid' $addQuery ; ";
   $DB->update($sql, array(), "key", "product_buy");
  }

  echo "Asd";

  exit;

 } else if ($Type = "orderWait_delete") {

  $DB->get("select order_code from product_order where c_code=:member_code and  ( status = '주문접수') and payment_type='1' ", $des, $den, array("member_code" => $member_code), "key");
  $kk = 0;
  foreach ($des as $key => $value) {
   $d_order_code = $value["order_code"];
   if ($d_order_code != "") {
    // print_r($des);
    $DB->delete("order_code ='$d_order_code' and c_code =:member_code", array("member_code" => $member_code), "key", "product_order");
    $DB->delete("c_order ='$d_order_code' and c_code =:member_code", array("member_code" => $member_code), "key", "product_buy");
   }
   $kk++;
  }
  // echo "select order_code from product_order where c_code='$member_code' and  ( status = '주문접수') and payment_type='1' ";
  $result = array("kk" => $kk);
  echo json_encode($result);
  exit;

 }

}
