<?php
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
include_once("../lib/basic_class.php");
include_once("../lib/config.php");
include_once("../lib/common.php");
include_once("../lib/php_function.php");

$member_id		= $_POST['user_id'];
$login_date		= $_POST['login_date'];
$deId			= $_POST['deId'];


if ($deId != $store_key) {
	$result = array("result" => "0", "msg" => "deId is wrong");
	echo json_encode($result);
} else {



	$DB->single("select * from $member_table where C_ID=:id ", $custs, $custn, array("id" => $member_id), "key");
	$member_code	= $custs['C_CODE'];
	$name			= $custs["C_NAME"];
	$email			= $custs['C_EMAIL'];
	$rcount			= $custs['C_C_CNT'];
	$lowacc			= $custs['C_C_LOW'];
	$level			= $custs['C_JIK'];
	$eth_addr		= $custs['C_ETH'];
	$rank			= $custs['C_JIK2'];
	$C_CODE=$custs["C_CODE"];
	$C_SERIAL=$custs["C_SERIAL"];
	$C_DEL=$custs["C_DEL"];
	$C_DATE=$custs["C_DATE"];
	$C_NAME=$custs["C_NAME"];
	$C_JISA=$custs["C_JISA"];
	$C_HAND=$custs["C_HAND"];
	$C_ID=$custs["C_ID"];
	$C_PASS=$custs["C_PASS"];
	$C_JIK=$custs["C_JIK"];
	$C_JIK2=$custs["C_JIK2"];
	$C_JIK3=$custs["C_JIK3"];
	$C_EMAIL=$custs["C_EMAIL"];
	$c_country_num=$custs["c_country_num"];
	$C_FIN_PASS=$custs["C_FIN_PASS"];
	$C_C_CNT=$custs["C_C_CNT"];
	$C_C_ACC=$custs["C_C_ACC"];
	$C_KIND=$custs["C_KIND"];
	$C_C_ID=$custs["C_C_ID"];
	$C_C_CODE=$custs["C_C_CODE"];
	$C_H_ID=$custs["C_H_ID"];
	$C_H_CODE=$custs["C_H_CODE"];
	$C_NAL=$custs["C_NAL"];
	$C_ETH=$custs["C_ETH"];
	$C_ETH_PATH=$custs["C_ETH_PATH"];
	$c_country=$custs["c_country"];
	$C_CAMPPRICE=$custs["C_CAMPPRICE"];
	$C_CAMPRICEETH=$custs["C_CAMPRICEETH"];
	$C_CAMPDATE=$custs["C_CAMPDATE"];
	$C_SU=$custs["C_SU"];
	$C_R=$custs["C_R"];
	$C_Edate=$custs["C_Edate"];
	$C_CHANGE=$custs["C_CHANGE"];
	$C_OLD_EMAIL=$custs["C_OLD_EMAIL"];
	$C_EMAILDATE=$custs["C_EMAILDATE"];
	$C_C_LOW=$custs["C_C_LOW"];
	$C_JDATE=$custs["C_JDATE"];
	$C_C_JISA=$custs["C_C_JISA"];
	$C_OTP=$custs["C_OTP"];
	$C_JIK_PAY=$custs["C_JIK_PAY"];
	$C_JIK_ACC=$custs["C_JIK_ACC"];
	$C_BANK=$custs["C_BANK"];
	$C_BANKNAME=$custs["C_BANKNAME"];
	$C_BANKNUM=$custs["C_BANKNUM"];
	$C_OTPNO=$custs["C_OTPNO"];
	$C_DIV=$custs["C_DIV"];
	$C_ZIP=$custs["C_ZIP"];
	$C_ADDR=$custs["C_ADDR"];
	$C_ADDR2=$custs["C_ADDR2"];
	$C_PDIV=$custs["C_PDIV"];
	$C_LOW_JIK1=$custs["C_LOW_JIK1"];
	$C_LOW_JIK2=$custs["C_LOW_JIK2"];
	$C_PVM1=$custs["C_PVM1"];
	$C_PVM2=$custs["C_PVM2"];
	$C_PVM3=$custs["C_PVM3"];
	$C_PVM4=$custs["C_PVM4"];
	$C_PVM5=$custs["C_PVM5"];
	$C_ALL_IM			= $custs['C_ALL_IM'];


	$i = 0;
		$maketree = array();
		$textdata = array();
		$mymm_code = "";


		$DB->get("select * from $member_table where C_ID='$member_id'", $rs, $rn);



		$maketree2[0] = $rs[0];
	// print_r($maketree2);


		$pos = count($maketree2);
		$cnt = count($maketree2);
		$check_cnt = 0;
		$grade = 0;
		// for ($j=0;$j<$cnt;$j++)
		// {

		// 	$temp = $maketree2[$j];

		// 	$my_idx= $temp["C_CODE"];
		// 	// echo $my_idx;
		// 	// echo $my_idx;exit;
		// 	if ($my_idx != "")
		// 	{

		// 	$DB->get("select * from $member_table where C_C_CODE='$my_idx'",$updatas, $updatan);


		// 		for ($ii=0;$ii<$updatan;$ii++)
		// 		{

		// 			$user_code  	= $updatas[$ii]['C_CODE'];
		// 			// echo $user_code;
		// 			$jjjj  	= $updatas[$ii]['C_JIK'];

		// 			$kkkk  	= $updatas[$ii]['C_JIK2'];


		// 			$jk="jik$jjjj";
		// 			$$jk++;


		// 			$rr="rank$kkkk";
		// 			$$rr++;

		// 			$maketree2 [$pos] = $updatas[$ii];

		// 			$pos++;

		// 		}
		// 	}

		// 	$cnt = count($maketree2);

		// }
		// echo "dd";
		// echo $jik2;
	// 매니저


	$DB->single("select * from $bonus_table where c_code=:member_code order by idx desc ", $ss, $sn, array("member_code" => $member_code), "key");
	$last_update=$ss["c_date"];

	$start = date("Y-m-01");
	$end = date("Y-m-t");
	$DB->single("select sum(sil) as total from $bonus_table where c_code=:member_code and (c_date >='$start' and c_date <='$end') ", $boms, $bomn, array("member_code" => $member_code), "key");

	

	$start = date("Y-m-01", strtotime($start." -1 month"));
	$end =  date("Y-m-t", strtotime($end." -1 month"));
	$DB->single("select sum(sil) as total from $bonus_table where c_code=:member_code and (c_date >='$start' and c_date <='$end') ", $bomps, $bompn, array("member_code" => $member_code), "key");

	$DB->single("select sum(sil) as total from $bonus_table where c_code=:member_code  ", $boas, $boan, array("member_code" => $member_code), "key");

	$start = date('Y-m-01', strtotime($login_date));
	$end = date('Y-m-t', strtotime($login_date));
	$DB->get("select c_date from login where c_code=:member_code group by c_date ", $logs, $logn, array("member_code" => $member_code), "key");
	$login_array=array();
	foreach ($logs as $key => $value) {
		$login_array[$value["c_date"]]="1";
	}

	$DB->single("select * from userinfo where c_code=:member_code order by c_date desc  ", $us, $un, array("member_code" => $member_code), "key");
	$start = date("Y-m-01");
	$end = date("Y-m-t");

	$start = date("Y-m-01", strtotime($start." -1 month"));
	$end =  date("Y-m-t", strtotime($start));

	$DB->single("select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  ", $us_prev, $un_prev, array("member_code" => $member_code), "key");

	$start = date("Y-m-01", strtotime($start." -1 month"));
	$end =  date("Y-m-t", strtotime($start));

	$DB->single("select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  ", $us_prev2, $un_prev2, array("member_code" => $member_code), "key");



	$DB->single("select * from $sell_table where c_code=:member_code order by idx desc  ", $sells, $selln, array("member_code" => $member_code), "key");
	$c_order = $sells["c_order"];

	$DB->single("select sum(c_pv) as c_pv ,sum(c_cash) as c_cash ,c_date from $sell_table where c_code=:member_code and c_order='$c_order' order by idx desc  ", $sells, $selln, array("member_code" => $member_code), "key");
	$last_pv = $sells["c_pv"];
	$last_cash = $sells["c_cash"];
	$last_date = $sells["c_date"];




	$DB->single("select * from userinfo where c_code=:member_code order by c_jik3+0 desc limit 1  ", $jik3_tops, $jik3_topn, array("member_code" => $member_code), "key");
	$jik3_top=$jik3_tops["c_jik3"];



	$date=date("Y-01-01");
	$jik_grade = array(0,30000000,200000000,500000000);
	$jik_active=array();
	$user_all=0;
	$user_active=0;
	$user_star=0;
for ($i =0; $i<=11;$i++) {


    $start = date("Y-m-01", strtotime($date." +$i month"));
    $end =  date("Y-m-t", strtotime($start));
	$DB->single("select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  ", $uuus, $uuun, array("member_code" => $member_code), "key");


	$start = date("Y-m-01", strtotime($start." -".(1)." month"));
	$end =  date("Y-m-t", strtotime($start));
	// echo "select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  <br>";
	$DB->single("select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  ", $uuus1, $uuun1, array("member_code" => $member_code), "key");
	$start = date("Y-m-01", strtotime($start." -".(1)." month"));
	$end =  date("Y-m-t", strtotime($start));
	// echo "select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  <br>";
	$DB->single("select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  ", $uuus2, $uuun2, array("member_code" => $member_code), "key");
	$start = date("Y-m-01", strtotime($start." -".(1)." month"));
	$end =  date("Y-m-t", strtotime($start));
	// echo "select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  <br>//<br>";
	$DB->single("select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  ", $uuus3, $uuun3, array("member_code" => $member_code), "key");


	$mtv = $uuus1["c_mysell"]+$uuus1["c_cosell"]+$uuus1["c_pssell"]+$uuus1["c_pscosell"]+$uuus2["c_mysell"]+$uuus2["c_cosell"]+$uuus2["c_pssell"]+$uuus2["c_pscosell"]+$uuus3["c_mysell"]+$uuus3["c_cosell"]+$uuus3["c_pssell"]+$uuus3["c_pscosell"]
	;
	$ttv = $mtv+$uuus1["c_teamsell"]+$uuus2["c_teamsell"]+$uuus3["c_teamsell"];


	$jik3 = $uuus["c_jik3"];
	if($jik3 ==1){
		$star=1;
	}else if($jik3 ==2){
		$star=4;
	}else if($jik3 ==3){
		$star=10;
	}else{
		$star=0;
	}

	if($jik_grade[$jik3] <= $ttv){
		$active = "yes";
		$user_active++;
		$user_star=$user_star+$star;
		$user_all++;
	}else{
		$active ="no";
		$user_all++;

		// 임시
		$active = "yes";
		$user_active++;
		$user_star=$user_star+$star;
		$user_all++;
		// 임시


	}
	$jik3=$jik3_array[$jik3];
	if($jik3 == 0 || $jik3 == ""){
		$user_active--;
		$active="no";
		$jik3="";
	}

	// echo date("M",strtotime($date." +$i month"));
	$jik_active["list"][$i]["active"]=$active;
	$jik_active["list"][$i]["jik3"]=$jik3;
	$jik_active["list"][$i]["date"]=date("M",strtotime($date." +$i month"));
	$jik_active["user_active"]=$user_active;
	$jik_active["user_star"]=$user_star;
	$jik_active["user_all"]=$user_all;


}


	$DB->get("select sum(c_pv) as total from $sell_table  where c_code = '$member_code' and c_code1='02' order by c_date desc"  ,$ms,$mn);
	$jik2_date = $ms[0]["c_date"];
	$jik2_pv = $ms[0]["total"];

	$jik2_1=0;
	$jik2_2=0;
	$jik2_3=0;
	$jik1_1=0;
	$jik1_2=0;
	$jik1_3=0;
	$DB->get("select * from $member_table where C_C_CODE='$member_code'",$updatas, $updatan);
	foreach ($updatas as $key => $value) {
		$jik2_="jik2_".$value["C_JIK2"];
		$$jik2_++;
		$jik1_="jik1_".$value["C_JIK2"];
		$$jik1_++;
	}

// 페이백

$DB->single("select sum(sil) as total from $bonus_table where c_code=:member_code and title_2='PRO'  ", $pros, $pron, array("member_code" => $member_code), "key");
$pro = $pros["total"];
$DB->single("select sum(sil) as total from $bonus_table where c_code=:member_code and title_2='SAVE' and title_1 ='Promotion Bonus'  ", $pros, $pron, array("member_code" => $member_code), "key");
$pro_save = $pros["total"];
// 페이백

//추천수
$DB->single("select * from $member_table where C_C_CODE=:member_code and C_JIK2>0", $ccnts, $ccntn, array("member_code" => $member_code), "key");

	$result = array("level"=>$level,"rank"=>$rank,"jik_state"=>$jik_state,"rank_state"=>$rank_state,"total_bonus"=>$total_bonus,"C_JIK_PAY"=>$C_JIK_PAY,"C_JIK_ACC"=>$C_JIK_ACC,"C_BANK"=>$C_BANK,"C_BANKNAME"=>$C_BANKNAME,"C_BANKNUM"=>$C_BANKNUM,"C_OTPNO"=>$C_OTPNO,"C_DIV"=>$C_DIV,"C_ZIP"=>$C_ZIP,"C_ADDR"=>$C_ADDR,"C_ADDR2"=>$C_ADDR2,"C_PDIV"=>$C_PDIV,"jik0"=>$jik0,"jik1"=>$jik1,"jik2"=>$jik2,"jik3"=>$jik3,"rank0"=>$rank0,"rank1"=>$rank1,"rank2"=>$rank2,"rank3"=>$rank3,"d_total"=>$d_total,"last_update"=>$last_update,"boms"=>$boms["total"],"bomps"=>$bomps["total"],"boas"=>$boas["total"],"logs"=>$login_array,"us"=>$us,"C_DATE"=>$C_DATE
	,"us_prev"=>$us_prev
	,"us_prev2"=>$us_prev2
	,"jik2_date"=>$jik2_date
	,"jik2_1"=>$jik2_1
	,"jik2_2"=>$jik2_2
	,"pro"=>$pro
	,"pro_save"=>$pro_save
	,"jik2_3"=>$jik2_3
	,"jik1_1"=>$jik1_1
	,"jik1_2"=>$jik1_2
	,"jik1_3"=>$jik1_3
	,"jik_active"=>$jik_active
	,"C_JIK2"=>$C_JIK2
	,"logn"=>$logn
	,"C_JIK3"=>$C_JIK3
	,"C_LOW_JIK1"=>$C_LOW_JIK1
	,"C_LOW_JIK2"=>$C_LOW_JIK2
	,"jik3_top"=>$jik3_top
	,"jik2_pv"=>$jik2_pv
	,"last_pv"=>$last_pv
	,"last_cash"=>$last_cash
	,"last_date"=>$last_date
	,"C_PVM1"=>$C_PVM1
	,"C_PVM2"=>$C_PVM2
	,"C_PVM3"=>$C_PVM3
	,"C_PVM4"=>$C_PVM4
	,"C_PVM5"=>$C_PVM5
	,"ccntn"=>$ccntn
	,"C_ALL_IM"=>$C_ALL_IM
);




	echo json_encode($result);
	exit;
}
