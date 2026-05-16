<?

// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

include "../lib/basic_class.php";
include "../lib/config.php";
include "../lib/common.php";
include "../lib/php_function.php";

$set_date = "2022-09-28";
// for($aks=1; $ask<36;$ask++){
for ($aks = 1; $ask < 50; $ask++) {
 $ttt   = 0;
 $ttt2  = 0;
 $today = date("Y-m-d", strtotime("+$ask day" . $set_date));

 if ($today == "1970-01-01") {
  continue;
 }

 // $today = $_POST['date1'];

 $pay_date = $today;
//  echo $pay_date;
//  echo "<br>";
//  continue;

 $db->get("select * from calc_list where c_date='$pay_date' and c_title='daily'", $checks, $checkn);

 if ($today == "0000-00-00") {
  js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
  exit;
 }

 $days = explode("-", $today);

 $sdate1 = date("Y-m-d", strtotime("-1 day" . $today)) . " 00:00:00";
 $edate1 = date("Y-m-d", strtotime("-1 day" . $today)) . " 23:59:59";

 if ($day[2] == "01") {
  $sdate = date("Y-m", strtotime("-1 month" . $today)) . "-01 00:00:00";
  $edate = date("Y-m-d", strtotime("-1 day" . $today)) . " 23:59:59";
 } else {
  $sdate = date("Y-m", strtotime("-1 day" . $today)) . "-01 00:00:00";
  $edate = date("Y-m-d", strtotime("-1 day" . $today)) . " 23:59:59";
 }

 //수당지급일
 $s_date = date("Y-m-d", strtotime("-1 day" . $today));

 // echo $pay_date."///$days[2]";
 // echo "<bR>";
 //////////////////////////////////////////////////////////////////////////
 // C_PV_M4 는 3개월전 내 실적   M1는 당월 실적  PVM4 는 그냥 산하 실적
 //////////////////////////////////////////////////////////////////////////
 if ($days[2] == "02") {
  $db->get("select * from calc_list where c_date='$pay_date' and c_title='daily'", $rs, $rn);
  $rn = 0;
  if ($rn == 0) {

   $sql = "C_PVM6 = C_PVM5,C_PVM5 = C_PVM4,C_PVM4 = C_PVM3,C_PVM3 = C_PVM2, C_PVM2=C_PVM1,C_PVM1=0,C_PV_M6= C_PV_M5,C_PV_M5= C_PV_M4,C_PV_M4= C_PV_M3,C_PV_M3= C_PV_M2,C_PV_M2= C_PV_M1 ,C_PV_M1= 0,C_PV_MONTH6=C_PV_MONTH5,C_PV_MONTH5=C_PV_MONTH4,C_PV_MONTH4=C_PV_MONTH3,C_PV_MONTH3=C_PV_MONTH2,C_PV_MONTH2=C_PV_MONTH1,C_PV_MONTH1=0 where C_CODE > 0";
   $db->update("cust_member_debug", $sql);

   $sql = "C_PV_T6 = C_PV_T5,C_PV_T5 = C_PV_T4,C_PV_T4 = C_PV_T3,C_PV_T3 = C_PV_T2,C_PV_T2 = C_PV_T1, C_PV_T1=0,C_PV_TA6=C_PV_TA5,C_PV_TA5=C_PV_TA4,C_PV_TA4=C_PV_TA3,C_PV_TA3=C_PV_TA2,C_PV_TA2 =C_PV_TA1,C_PV_TA1=0,C_PV_TALL6=C_PV_TALL5,C_PV_TALL5=C_PV_TALL4,C_PV_TALL4=C_PV_TALL3,C_PV_TALL3=C_PV_TALL2,C_PV_TALL2 =C_PV_TALL1,C_PV_TALL1=0
   where C_CODE > 0";
   $db->update("cust_member_debug", $sql);
  }
 }
 // continue;

 //월 개인실적 초기화

 // if($pay_date<date("Y-m-02")){
 //  // echo "dd1";exit;
 //  $sql = "C_PV_M2=0,C_PV_MONTH2=0,C_PVM2=0,C_PV_TA2=0,C_PV_T2=0 where C_CODE>0";
 //  $db->update("cust_member_debug",$sql);

 //  $c_pv_m="C_PV_M2";
 //  $c_pv_m1="C_PV_M2";
 //  $c_pv_m2="C_PV_M3";
 //  $c_pv_m3="C_PV_M4";

 //  $c_pv_month="C_PV_MONTH2";
 //  $c_pv_month1="C_PV_MONTH3";
 //  $c_pv_month2="C_PV_MONTH4";
 //  $c_pv_month3="C_PV_MONTH5";

 //  $c_pvm="C_PVM2";
 //  $c_pvm1="C_PVM2";
 //  $c_pvm2="C_PVM3";
 //  $c_pvm3="C_PVM4";

 //  $c_pv_ta="C_PV_TA2";
 //  $c_pv_ta1="C_PV_TA2";
 //  $c_pv_ta2="C_PV_TA3";
 //  $c_pv_ta3="C_PV_TA4";
 //  $c_pv_t="C_PV_T2";
 //  $c_pv_t1="C_PV_T2";
 //  $c_pv_t2="C_PV_T3";
 //  $c_pv_t3="C_PV_T4";
//  $c_pv_tall  = "C_PV_TALL2";
//  $c_pv_tall1 = "C_PV_TALL2";
//  $c_pv_tall2 = "C_PV_TALL3";
//  $c_pv_tall3 = "C_PV_TALL4";
 // }else{
 // echo "dd2";exit;
 $sql = "C_PV_M1=0,C_PV_MONTH1=0,C_PVM1=0,C_PV_TA1=0,C_PV_TALL1=0,C_PV_T1=0 where C_CODE>0";
 $db->update("cust_member_debug", $sql);

 $c_pv_m  = "C_PV_M1";
 $c_pv_m1 = "C_PV_M1";
 $c_pv_m2 = "C_PV_M2";
 $c_pv_m3 = "C_PV_M3";

 $c_pv_month  = "C_PV_MONTH1";
 $c_pv_month1 = "C_PV_MONTH2";
 $c_pv_month2 = "C_PV_MONTH3";
 $c_pv_month3 = "C_PV_MONTH4";
 $c_pvm       = "C_PVM1";
 $c_pvm1      = "C_PVM1";
 $c_pvm2      = "C_PVM2";
 $c_pvm3      = "C_PVM3";

 $c_pv_ta    = "C_PV_TA1";
 $c_pv_ta1   = "C_PV_TA1";
 $c_pv_ta2   = "C_PV_TA2";
 $c_pv_ta3   = "C_PV_TA3";
 $c_pv_t     = "C_PV_T1";
 $c_pv_t1    = "C_PV_T1";
 $c_pv_t2    = "C_PV_T2";
 $c_pv_t3    = "C_PV_T3";
 $c_pv_tall  = "C_PV_TALL1";
 $c_pv_tall1 = "C_PV_TALL1";
 $c_pv_tall2 = "C_PV_TALL2";
 $c_pv_tall3 = "C_PV_TALL3";
 // }
 // exit;
 // echo"select * from money_upgrade_debug where  c_date between '$sdate' and '$edate'";exit;
 $db->get("select * from money_upgrade_debug where  c_date between '$sdate' and '$edate'", $rs, $rn);
 // echo "select * from money_upgrade_debug where  c_date between '$sdate' and '$edate' and c_stype1='N'";exit;
$ttt=0;
$ttt2=0;
$ttt3=0;
$ttt4=0;
$ttt5=0;
$ttt6=0;
$ttt7=0;
 for ($i = 0; $i < $rn; $i++) {
  $idx   = $rs[$i]['idx'];
  $pv    = $rs[$i]['c_pv'];
  $code  = $rs[$i]['c_code'];
  $id    = $rs[$i]['c_id'];
  $state = $rs[$i]['c_state'];

  $sql = "$c_pv_m = $c_pv_m + $pv where C_CODE='$code'";
  // echo $sql;
  // echo "<br>";
  $db->update("cust_member_debug", $sql);

  $db->get("select * from cust_member_debug where c_code='$code' order by C_SERIAL", $lows, $lown);

  $up_code = $lows[0]['C_C_CODE'];

  // $check_low = 1;

  // while ($check_low)
  // {
  //  $sql = '';
  //  $db->get("select * from cust_member_debug where C_CODE='$up_code' ", $lows2, $lown2);

  //   $sql = "$c_pvm = $c_pvm + $pv  where C_CODE='$up_code'";
  //   $db->update("cust_member_debug", $sql);

  //  $up_code   = $lows2[0]['C_C_CODE'];

  //  if ($up_code == "0" || $up_code =='')
  //  {
  //   $check_low = 0;
  //   break;
  //  }

  // }

  if ($state != "injung") {

   $sql = "$c_pvm = $c_pvm + $pv where C_CODE='$code'";
   // echo $sql;
   // echo "<br>";
   $db->update("cust_member_debug", $sql);

   $db->get("select * from cust_member_debug where C_CODE='$code'", $cs, $cn);
   $c_c_code = $cs[0]['C_C_CODE'];

   $sql = "$c_pv_month = $c_pv_month + $pv where C_CODE='$c_c_code'";
   $db->update("cust_member_debug", $sql);

   $db->get("select * from cust_member_debug where c_code='$code' order by C_SERIAL", $lows, $lown);

   $up_code = $lows[0]['C_C_CODE'];

   $check_low = 1;

   while ($check_low) {
    $sql = '';
    $db->get("select * from cust_member_debug where C_CODE='$up_code' ", $lows2, $lown2);
    $jik = $lows2[0]['C_JIK2'];

    if ($jik > 0) {
     $sql = "$c_pv_ta = $c_pv_ta + $pv  where C_CODE='$up_code'";
     echo $code."//".$up_code;
     echo "<br>";
     $db->update("cust_member_debug", $sql);
     if ($up_code == "10001003") {
      $ttt = $ttt + $pv;
     }
     if ($up_code == "10001006") {
      $ttt2 = $ttt2 + $pv;
     }
     if ($up_code == "10001007") {
        $ttt3 = $ttt3 + $pv;
       }
     if ($up_code == "10001008") {
      $ttt4 = $ttt4 + $pv;
     }
     if ($up_code == "10001275") {
      $ttt5 = $ttt5 + $pv;
     }
     if ($up_code == "10001009") {
      $ttt6 = $ttt6 + $pv;
     }
     if ($up_code == "10001290") {
      $ttt7 = $ttt7 + $pv;
     }
  

      echo "매출자 코드 :" . $code . "  매출 PV : " . number_format($pv) . "  받는이 : " . $up_code;
      echo "<br>";
     

     break;
    }

    $up_code = $lows2[0]['C_C_CODE'];
    $jik     = $lows2[0]['C_JIK2'];

    if ($up_code == "0" || $up_code == '') {
     $check_low = 0;
     break;
    }

   }

  }
 }

//  all

//  $db->get("select * from money_upgrade_debug where  c_date between '$sdate' and '$edate'", $rs, $rn);
//  // echo "select * from money_upgrade_debug where  c_date between '$sdate' and '$edate' and c_stype1='N'";exit;

//  for ($i = 0; $i < $rn; $i++) {
//   $idx   = $rs[$i]['idx'];
//   $pv    = $rs[$i]['c_pv'];
//   $code  = $rs[$i]['c_code'];
//   $id    = $rs[$i]['c_id'];
//   $state = $rs[$i]['c_state'];



//   $db->get("select * from cust_member_debug where c_code='$code' order by C_SERIAL", $lows, $lown);

//   $up_code = $lows[0]['C_C_CODE'];


//   if ($state != "injung") {

//    $sql = "$c_pvm = $c_pvm + $pv where C_CODE='$code'";
//    // echo $sql;
//    // echo "<br>";
//    $db->update("cust_member_debug", $sql);

//    $db->get("select * from cust_member_debug where C_CODE='$code'", $cs, $cn);
//    $c_c_code = $cs[0]['C_C_CODE'];

//    $sql = "$c_pv_month = $c_pv_month + $pv where C_CODE='$c_c_code'";
//    $db->update("cust_member_debug", $sql);

//    $db->get("select * from cust_member_debug where c_code='$code' order by C_SERIAL", $lows, $lown);

//    $up_code = $lows[0]['C_C_CODE'];

//    $check_low = 1;

//    while ($check_low) {
//     $sql = '';
//     $db->get("select * from cust_member_debug where C_CODE='$up_code' ", $lows2, $lown2);
//     $jik = $lows2[0]['C_JIK2'];

//     if ($jik > 0) {
//      $sql = "$c_pv_tall = $c_pv_tall + $pv  where C_CODE='$up_code'";
//      $db->update("cust_member_debug", $sql);
        
//     }

//     $up_code = $lows2[0]['C_C_CODE'];
//     $jik     = $lows2[0]['C_JIK2'];

//     if ($up_code == "0" || $up_code == '') {
//      $check_low = 0;
//      break;
//     }

//    }

//   }
//  }

//  all

 

 echo "10001003 내 팀 실적 : " . number_format($ttt) . "<br>";
 echo "10001006 내 팀 실적 : " . number_format($ttt2) . "<br>";
 echo "10001007 내 팀 실적 : " . number_format($ttt3) . "<br>";
 echo "10001008 내 팀 실적 : " . number_format($ttt4) . "<br>";
 echo "10001275 내 팀 실적 : " . number_format($ttt5) . "<br>";
 echo "10001009 내 팀 실적 : " . number_format($ttt6) . "<br>";
 echo "10001290 내 팀 실적 : " . number_format($ttt7) . "<br>";
 echo "10001290 내 팀 실적 : " . number_format($ttt8) . "<br>";

 ////////////////////////////////////////////////////////////////////////////////////
 // 팀실적 올리기
 ////////////////////////////////////////////////////////////////////////////////////

 $db->get("select * from $board_type where C_JIK2 >0 group by c_dep order by c_dep desc", $rs, $rn);
 $oo = 0;
 for ($i = 0; $i < $rn; $i++) {
  $dep = $rs[$i]['c_dep'];

  $db->get("select * from $board_type where c_dep='$dep'", $bs, $bn);

  for ($j = 0; $j < $bn; $j++) {
   $code = $bs[$j]['c_code'];

   $db->get("select * from cust_member_debug where c_code='$code'", $cs, $cn);

   // $total_my = $cs[0]['C_PV_T1']+$cs[0]['C_PV_T2']+$cs[0]['C_PV_T3']+$cs[0]['C_PV_TA1']+$cs[0]['C_PV_TA2']+$cs[0]['C_PV_TA3']+$cs[0]['C_PV_M3']+$cs[0]['C_PV_M2']+$cs[0]['C_PV_M1'];

   // $low_acc_total = $cs[0]['C_PV_T1']+$cs[0]['C_PV_T2']+$cs[0]['C_PV_T3']+$cs[0]['C_PV_TA1']+$cs[0]['C_PV_TA2']+$cs[0]['C_PV_TA3'];

   $total_my = $cs[0][$c_pv_tall1] + $cs[0][$c_pv_ta1] + $cs[0][$c_pv_ta2] + $cs[0][$c_pv_ta3] + $cs[0][$c_pvm1] + $cs[0][$c_pvm2] + $cs[0][$c_pvm3];


   $low_acc_total  = $cs[0][$c_pv_t1] + $cs[0][$c_pv_ta1] + $cs[0][$c_pv_ta2] + $cs[0][$c_pv_ta3];
   $low_acc_total2 = $cs[0][$c_pv_tall1] + $cs[0][$c_pv_ta1] + $cs[0][$c_pv_ta2] + $cs[0][$c_pv_ta3];

   $db->get("select * from cust_member_debug where c_code='$code' order by C_SERIAL", $lows, $lown);

   $up_code = $lows[0]['C_C_CODE'];

   $check_low = 1;
   while ($check_low) {
    $sql = '';

    $db->get("select * from cust_member_debug where C_CODE='$up_code' ", $lows2, $lown2);
    $jik = $lows2[0]['C_JIK2'];

    // echo "select * from cust_member_debug where C_CODE='$up_code' ";
    // print_r($lows2);
    $low_acc_pv = 0;

    if ($jik == 1 && $total_my >= 50000000) {
     $low_acc_pv     = 50000000 * 0.4;
    

    } elseif ($jik == 2 && $total_my >= 200000000) {
     $low_acc_pv     = 200000000 * 0.4;

    } elseif ($jik == 3 && $total_my >= 500000000) {
     $low_acc_pv     = 500000000 * 0.4;

    } elseif ($jik == 4 && $total_my >= 1000000000) {
     $low_acc_pv     = 1000000000 * 0.4;
        
    }
    
    if ($low_acc_pv == 0 && $jik > 0) {
     $low_acc_pv     = $low_acc_total2;

    }

    $low_acc_pv = $low_acc_pv;

    if ($low_acc_pv > 0 && $jik > 0) {
     $sql = "$c_pv_t = $c_pv_t + $low_acc_pv,$c_pv_tall = $c_pv_tall + $low_acc_total2   where C_CODE='$up_code'";
     $db->update("cust_member_debug", $sql);

    //  if ($up_code == "10001006" || $up_code == "10001007" || $up_code =="10001003") {
      

      // print_r($lows2);
      // echo $oo;
      $oo++;

      $db->get("select * from cust_member_debug where c_code='$up_code'", $ddds, $dddn);
      echo "$cs[0][$c_pv_ta1]." + ".$cs[0][$c_pv_ta2]." + ".$cs[0][$c_pv_ta3]";
      echo "[" . $pay_date . "]";
      echo "/($jik)";
      echo $total_my;
      echo "[";
      echo $low_acc_total;
      echo "/";
      echo $low_acc_total2;
      echo "]";
      echo $low_acc_pv;

      echo " 하위 코드 :" . $code . "  전체 팀 실적 : " . number_format($low_acc_pv) . "  받는이 : " . $up_code;
      echo "<br>";
      // exit;
    //  }

     break;
    }

    $up_code = $lows2[0]['C_C_CODE'];
    $jik     = $lows2[0]['C_JIK2'];

    if ($up_code == "0" || $up_code == '') {
     $check_low = 0;
     break;
    }

   }

  }

 }

 ////////////////////////////////////////////////////////////////////////////////////
 // 팀실적 올리기
 ////////////////////////////////////////////////////////////////////////////////////

 $db->get("select * from cust_member_debug where $c_pv_m >=600000 or ($c_pv_month3 +$c_pv_month2 + $c_pv_month1) >= 2000000  ", $custs, $custn);

 for ($j = 0; $j < $custn; $j++) {
  $code     = $custs[$j]['C_CODE'];
  $user_jik = $custs[$j]['C_JIK'];

  $sql = "C_JIK ='1', C_JIK1_DATE='$today' where C_CODE='$code'";
  $db->update("cust_member_debug", $sql);

 }

 $db->get("select * from cust_member_debug where $c_pv_m >=1500000 or ($c_pv_month3 +$c_pv_month2 + $c_pv_month1) >= 5000000 ", $custs, $custn);

 for ($j = 0; $j < $custn; $j++) {
  $code     = $custs[$j]['C_CODE'];
  $user_jik = $custs[$j]['C_JIK'];

  $sql = "C_JIK ='2', C_JIK2_DATE='$today' where C_CODE='$code'";
  $db->update("cust_member_debug", $sql);

 }

 $db->get("select * from cust_member_debug where $c_pv_m >=3000000 or ($c_pv_month3 +$c_pv_month2 + $c_pv_month1) >= 10000000", $custs, $custn);

 for ($j = 0; $j < $custn; $j++) {
  $code     = $custs[$j]['C_CODE'];
  $user_jik = $custs[$j]['C_JIK'];

  $sql = "C_JIK ='3', C_JIK3_DATE='$today' where C_CODE='$code'";
  $db->update("cust_member_debug", $sql);

 }

 //적립금
 // $db->get("select * from money_upgrade_debug where c_date between '$sdate1' and '$edate1' and c_stype1='N'", $rs, $rn);
 // // echo "select * from money_upgrade_debug where  c_date between '$sdate' and '$edate' and c_stype1='N'";exit;

 // for($i=0;$i<$rn;$i++)
 // {
 //  $idx  = $rs[$i]['idx'];
 //  $pv   = $rs[$i]['c_pv'];
 //  $code  = $rs[$i]['c_code'];
 //  $id   = $rs[$i]['c_id'];
 //  $state  = $rs[$i]['c_state'];

 //  if($state!="injung"){
 //   $values =  $pv * 0.2;
 //   ///////////////////////////////////////////////////////
 //   // 적립금
 //   ///////////////////////////////////////////////////////
 //   $sql = "c_code  ='$code',
 //     c_id  ='$id',
 //     sil   ='$values',
 //     c_date  ='$s_date',
 //     title_1  ='Save Point',
 //     title_2  ='SAVE',
 //     c_point  ='$idx',
 //     c_state  ='Pending'";
 //   // $db->insert("su",$sql);
 //  }
 // }

 //추천수당

 // $db->get("select * from money_upgrade_debug where c_state !='injung' and c_date between '$sdate1' and '$edate1' and c_stype1='N'", $sus, $sun);

 // for($i=0;$i<$sun;$i++)
 // {
 //  $idx = $sus[$i]['idx'];
 //  $code = $sus[$i]['c_code'];
 //  $cash = $sus[$i]['c_pv'];
 //  $pay_id  = $sus[$i]['c_id'];

 //  $sql = "c_stype1 = 'Y' where idx='$idx'";
 //  $db->update("money_upgrade_debug",$sql);

 //  $db->get("select C_C_CODE from cust_member_debug where C_CODE='$code'", $custs1, $custn1);
 //  $c_c_code = $custs1[0]['C_C_CODE'];

 //  if ($c_c_code != "")
 //  {
 //   $db->get("select C_ID,C_JIK,C_C_CODE,C_C_CNT,C_CODE,C_JIK_IN from cust_member_debug where C_CODE='$c_c_code'", $custs, $custn);
 //   $su_id  = $custs[0]['C_ID'];
 //   $su_code = $custs[0]['C_CODE'];
 //   $jik  = $custs[0]['C_JIK'];
 //   $rank  =$custs[0]['C_JIK2'];
 //   $jik1  =$custs[0]['C_JIK_IN'];

 //   if($jik1>$jik){
 //    $jik=$jik1;
 //   }else{
 //    $jik=$jik;
 //   }

 //   $per = 0;
 //   if ($jik == 1) $per = 10;
 //   else if ($jik == 2) $per = 15;
 //   else if ($jik == 3) $per = 20;

 //   $values = $cash * $per / 100;
 //   if ($values > 0){
 //    $sql = "c_code  ='$su_code',
 //      c_id  ='$su_id',
 //      c_cash      ='$cash',
 //      sil   ='$values',
 //      c_per  ='$per',
 //      c_date  ='$s_date',
 //      c_pay_id ='$pay_id',
 //      title_1  ='Recommend Bonus',
 //      title_2  ='RB',
 //      title_3  ='1',
 //      c_point  ='$idx',
 //      c_state  ='Pending'";
 //    // $db->insert("su", $sql);
 //   }
 //  }
 // }

 // $db->get("select * from calc_list where c_date='$pay_date' and c_title='daily'", $checks, $checkn);

 // $sql = "c_date ='$pay_date',
 //   c_title ='daily',
 //   calc_date ='$edate'";
 // // $db->insert("calc_list", $sql);
 // // echo "A";
 // js("alert('정산되었습니다.');location.replace('main.php?menu=5&sub_menu=1');");
 // exit;
 echo "<br>";
}

exit;
