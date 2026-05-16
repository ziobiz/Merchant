<?php
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
include_once("../lib/basic_class.php");
include_once("../lib/config.php");
include_once("../lib/common.php");
include_once("../lib/php_function.php");

$member_id		= $_POST['user_id'];
$sel_type = $_POST["sel_type"];
$deId			= $_POST['deId'];


if ($deId != $store_key) {
	$result = array("result" => "0", "msg" => "deId is wrong");
	echo json_encode($result);
} else {



	$DB->single("select * from $member_table where C_ID=:id ", $custs, $custn, array("id" => $member_id), "key");
	$member_code	= $custs['C_CODE'];
	$member_id	= $custs['C_ID'];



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
		$direct_count = 0;
		$jik2_0=0;
		$jik2_1=0;
		$jik2_2=0;
		$jik2_3=0;
		$jik2_4=0;
		$jik2_5=0;
		$jik2_6=0;
		$jik2_7=0;
		$my_idx=$member_code;
		// for ($j=0;$j<$cnt;$j++)
		// {

		// 	$temp = $maketree2[$j];

		// 	$my_idx= $temp["C_CODE"];

			// echo $my_idx;
			// echo $my_idx;exit;
			if ($my_idx != "")
			{

			$DB->get("select * from $member_table where C_C_CODE='$my_idx'",$updatas, $updatan);


				for ($ii=0;$ii<$updatan;$ii++)
				{

					$user_code  	= $updatas[$ii]['C_CODE'];
					$user_id  	= $updatas[$ii]['C_ID'];
					$c_c_code  	= $updatas[$ii]['C_C_CODE'];
					$jik3  	= $updatas[$ii]['C_JIK3'];

					$DB->single("select sum(totalPrice) as total,sum(pv) as pv,sum(usepoint) as stotal,c_date from product_order where c_code = :code and (status <>'주문취소' && status <>'전체반품' && status <>'일부반품' && status <>'결제실패') order by idx desc   ",$ps,$pn,array("code"=>$c_c_code),"key");

					$DB->get("select * from $member_table where C_CODE='$c_c_code'",$ccs, $ccn);
					$c_c_id=$ccs[0]["C_ID"];
					$c_c_name=$ccs[0]["C_NAME"];

					$DB->get("select * from $member_table where C_C_CODE='$user_code'",$ccs, $ccn);


					$DB->single("select * from $userinfo where c_code='$user_code' order by c_jik3+0 desc limit 1",$us, $un);
					$jik3_max = $us["c_jik3"];
					$start = date("Y-m-01");
					$start = date("Y-m-01", strtotime($start." -1 month"));
					$end =  date("Y-m-t", strtotime($start));

					$start = date("Y-m-01", strtotime($date." -1 month"));
					$DB->get("select * from $userinfo where c_code='$user_code' and (c_date >='$start' and c_date <='$end') order by c_date limit 1",$us_prev, $un);
					$jik3_prev = $us_prev["0"]["c_jik3"];
					$jik3_max == "" ? $jik3_max=0 : $jik3_max=$jik3_max;
					$jik3_prev == "" ? $jik3_prev=0 : $jik3_prev=$jik3_prev;
					$date=date("Y-m-01");
					$start = date("Y-m-01", strtotime($date." -1 month"));
					$end =  date("Y-m-t", strtotime($start));
					$DB->single("select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  ", $uuus1, $uuun1, array("member_code" => $member_code), "key");
					$start = date("Y-m-01", strtotime($date." -2 month"));
					$end =  date("Y-m-t", strtotime($start));
					$DB->single("select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  ", $uuus2, $uuun2, array("member_code" => $member_code), "key");
					$start = date("Y-m-01", strtotime($date." -3 month"));
					$end =  date("Y-m-t", strtotime($start));
					$DB->single("select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  ", $uuus3, $uuun3, array("member_code" => $member_code), "key");


					$mtv = $uuus1["c_mysell"]+$uuus1["c_cosell"]+$uuus1["c_pssell"]+$uuus1["c_pscosell"]+$uuus2["c_mysell"]+$uuus2["c_cosell"]+$uuus2["c_pssell"]+$uuus2["c_pscosell"]+$uuus3["c_mysell"]+$uuus3["c_cosell"]+$uuus3["c_pssell"]+$uuus3["c_pscosell"]
					;
					$ttv = $mtv+$uuus1["c_teamsell"]+$uuus2["c_teamsell"]+$uuus3["c_teamsell"];
					$active="";
					if($jik_grade[$jik3] <= $ttv){
						$active = "Active";
						$user_active++;
						$user_star=$user_star+$jik3;
						$user_all++;
					}else{
						$active ="inactive";
						$user_all++;
					}
					// $jik3=$jik3_array[$jik3];

					if($jik3 == 0 || $jik3 == ""){
						$user_active--;
						$active="";
						$jik3="";
					}

					// echo $jik3."/".$active."/".$user_id."<br>";
					if($member_code == $c_c_code){
						$direct_count++;
					}
					// echo $user_code;
					$jjjj  	= $updatas[$ii]['C_JIK'];

					$kkkk  	= $updatas[$ii]['C_JIK2'];
					$llll  	= $updatas[$ii]['C_JIK3'];
					$jik2 = "jik2_".$kkkk;
					$$jik2++;


					$DB->single("select * from $sell_table where c_code = :code   ",$ps,$pn,array("code"=>$user_code),"key");
					if($pn == 0){
						$noBuy="yes";
					}else{
						$noBuy="";
					}
					// $noBuy="yes";

					// if ($sel_type == 3 ) {
					// 	if ($noBuy != "yes") {
					// 		continue;
					// 	}
					// }else{
					// 	if($noBuy == "yes"){
					// 		continue;
					// 	}
					// }
					$maketree2 [$pos] = $updatas[$ii];
					$maketree2 [$pos]["ccn"] = $ccn;
					$maketree2 [$pos]["noBuy"] = $noBuy;
					$maketree2 [$pos]["c_c_id"] = $c_c_id;
					$maketree2 [$pos]["c_c_name"] = $c_c_name;
					$maketree2 [$pos]["jik3_max"] = $jik3_max;
					$maketree2 [$pos]["jik3_prev"] = $jik3_prev;
					$maketree2 [$pos]["active"] = $active;
					$maketree2 [$pos]["us"] = $us;
					$maketree2 [$pos]["pv"] = $ps["pv"];
					$maketree2 [$pos]["sell_date"] = $ps["c_date"];

					$pos++;

					// 유저인포 임시
					// $start_day = date("2022-11-01");
					// $end_day = date("2022-11-t");
					// $DB->get("select * from $userinfo where (c_date >='$start_day' and c_date <='$end_day') and c_code='$user_code'",$rs,$rn);
					// // echo "select * from $userinfo where (c_date >='$start_day' and c_date <='$end_day') and c_code='$user_code'";

					// if($rn >0){
					// $sql = "c_jik2 = '$C_JIK2',c_jik2date='$start_day'  where  c_code='$user_code' and (c_date >='$start_day' and c_date <='$end_day')";
					// // echo $sql;exit;
					// $DB->update($sql,array(),"key",$userinfo);
					// }else{
					// 	$sql     = "

					// 	c_code='$user_code'
					// 	,c_id='$user_id'
					// 	,c_date='$start_day'
					// 	,c_mysell='".rand(1000000,50000000)."'
					// 	,c_cosell='".rand(1000000,50000000)."'
					// 	,c_pssell='".rand(1000000,50000000)."'
					// 	,c_pscosell='".rand(1000000,50000000)."'
					// 	,c_teamsell='".rand(1000000,50000000)."'
					// 	,c_jik2='".rand(0,3)."'
					// 	,c_jik2date='$c_jik2date'
					// 	,c_jik3='".rand(0,3)."'
					// 	,c_jik_in='".rand(0,3)."'
					// 	,c_jik3date='$c_jik3date'
					// 	,c_jik1_1count='".rand(0,100)."'
					// 	,c_jik1_2count='".rand(0,100)."'
					// 	,c_jik1_3count='".rand(0,100)."'
					// 	,c_jik2_1count='".rand(0,100)."'
					// 	,c_jik2_2count='".rand(0,100)."'
					// 	,c_jik2_3count='".rand(0,100)."'


					// 	";
					// 	$DB->insert($sql, array(), "key", $userinfo);

					// }
					// 유저인포임시


				}
			// }

			$cnt = count($maketree2);
		}
		// echo "dd";
		// echo $jik2;
	// 매니저


	foreach ((array) $maketree2 as $key => $value) {
		if($sel_type == 0){
		$sort[$key] = $value['C_DATE'];
		}else if($sel_type == 1){
		$sort[$key] = $value['C_JIK2'];
		}else if($sel_type == 2){
		$sort[$key] = $value['C_JIK3'];
		}else{
			$sort[$key] = $value['C_DATE'];
		}
	}
	// echo "SAd";
	// print_r($sort);
	array_multisort($sort, SORT_DESC, $maketree2);


	$result = array("direct_count"=>$direct_count,"pos"=>$pos,"list"=>$maketree2,"jik2_1"=>$jik2_1,"jik2_2"=>$jik2_2
	,"jik2_3"=>$jik2_3
	,"jik2_4"=>$jik2_4
	,"jik2_5"=>$jik2_5
	,"jik2_6"=>$jik2_6
	,"jik2_7"=>$jik2_7

	,"jik2_0"=>$jik2_0

);




	echo json_encode($result);
	exit;
}
