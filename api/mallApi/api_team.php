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
$date			= $_POST['date'];


if ($deId != $store_key) {
	$result = array("result" => "0", "msg" => "deId is wrong");
	echo json_encode($result);
} else {
	
	$DB->single("select * from $member_table where C_ID=:id ", $custs, $custn, array("id" => $member_id), "key");
	$member_code	= $custs['C_CODE'];
	$member_id	= $custs['C_ID'];
	$C_JIK3	= $custs['C_JIK3'];


	$start = $date."-01";
	$end = date("Y-m-t",strtotime($start));
	$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date limit 1",$uuus1, $un);
	
	$start = date("Y-m-01", strtotime($date."-01"." -1 month"));
	$end = date("Y-m-t", strtotime($date."-01"." -1 month"));
	$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date limit 1",$uuus2, $un1);
	// echo "select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date limit 1";
	
	$start = date("Y-m-01", strtotime($date."-01"." -2 month"));
	$end = date("Y-m-t", strtotime($date."-01"." -2 month"));
	$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date limit 1",$uuus3, $un2);

	$mtv = $uuus1["c_mysell"]+$uuus1["c_cosell"]+$uuus1["c_pssell"]+$uuus1["c_pscosell"];
	$mtv_prev = $uuus2["c_mysell"]+$uuus2["c_cosell"]+$uuus2["c_pssell"]+$uuus2["c_pscosell"]+$uuus3["c_mysell"]+$uuus3["c_cosell"]+$uuus3["c_pssell"]+$uuus3["c_pscosell"];
					;
	$ttv = $mtv+$uuus1["c_teamsell"];
	$ttv_prev = $mtv_prev+$uuus2["c_teamsell"]+$uuus3["c_teamsell"];
	$c_mysell=$uuus1["c_mysell"];
	$c_cosell=$uuus1["c_cosell"];
	$c_pssell=$uuus1["c_pssell"];
	$c_pscosell=$uuus1["c_pscosell"];

	$start = $date."-01 00:00:00";
	$start = date("Y-m-01 23:59:59",strtotime($start." -2 month"));
	$end = date("Y-m-t 23:59:59");
	$addQuery = " c_code =:code";
	$sql      = "select * from product_order where $addQuery and (c_date >='$start' and c_date <='$end')    order by idx desc";
	
	
	$DB->get($sql, $sells, $selln, array("code" => $member_code), "key");
	$k=0;
	$total_price=0;
	$total_pv=0;
	// foreach ($sells as $key => $value) {
	// 	$order_code = $value["order_code"];
	// 	$sql      = "select * from product_buy where   c_order='$order_code' order by idx desc";
	// 	$DB->get($sql, $sss, $sssn, array("code" => $member_code), "key");
	// 	foreach ($sss as $key2 => $value2) {
	// 		if ($value["status"] !="주문취소" && $value["status"] !="전체반품" && $value["status"] !="일부반품") {
	// 		$total_price=$total_price+$value2['total'];
	// 		$total_pv=$total_pv+$value2['pv'];
	// 		}
	// 		$code=  $value2['code'];
	// 		$sql = "select * from product where code=:code  order by idx desc";
	// 		$DB->get($sql, $ss2, $ssn2, array("code" => $code), "key");
	// 		$data_list["list"][$k]=$value2;
	// 		$data_list["list"][$k]["pr_img"] = $ss2[0]["pr_img"];
	// 		$data_list["list"][$k]["pname"]  = $ss2[0]["pname"];
	// 		$data_list["list"][$k]["cont"]   = $ss2[0]["cont"];                
	// 	  $k++;
	// 	}
	// }
	$date=date("Y-m-01");
	for ($i =2; $i>=0;$i--) {

		$start = date("Y-m-01", strtotime($date." -$i month"));
		$end =  date("Y-m-t", strtotime($start));
		$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') ",$rs,$rb,array("code"=>$member_code),"key");

		$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') group by c_order ",$rrs,$rrn,array("code"=>$member_code),"key");
		

		$data_list["list"][$i]["date"]=date("n",strtotime($date." -$i month"));
		// $data_list["list"][$i]["date"]=$start;
		$data_list["list"][$i]["count"]=$rrn;
		$data_list["list"][$i]["total"]=$rs["total"];
		$data_list["list"][$i]["pv"]=$rs["pv"];
	}

// 전체 구매리스트

		$DB->get("select * from $member_table where C_CODE='$member_code'", $rs, $rn);


		$i = 0;
		$maketree = array();
		$textdata = array();
		$mymm_code = "";

		// $maketree2[0] = $rs[0]['C_CODE'].",".$rs[0]['C_ID'].",".$rs[0]['C_C_CODE'].",$s_total,0,".$rs[0]['C_SERIAL'].",".$rs[0]['C_DATE'].",".$rs[0]['C_NAME'].",".$rs[0]['C_JIK'].",".$rs[0]['C_JIK2'].",0";
		$maketree2[0] =$rs[0];
		$maketree2[0]["s_total"] =$s_total;
		$maketree2[0]["leg_step"] =0;


		$pos = count($maketree2);
		$cnt = count($maketree2);
		$check_cnt = 0;
		$grade = 0;

		$my_total1=0;
		$my_total2=0;
		$co_total1=0;
		$co_total2=0;
		$mem_total1=0;
		$mem_total2=0;
		$memco_total1=0;
		$memco_total2=0;

		$my_count1=0;
		$my_count2=0;
		$co_count1=0;
		$co_count2=0;
		$mem_count1=0;
		$mem_count2=0;
		$memco_count1=0;
		$memco_count2=0;

		$my_pv1=0;
		$my_pv2=0;
		$co_pv1=0;
		$co_pv2=0;
		$mem_pv1=0;
		$mem_pv2=0;
		$memco_pv1=0;
		$memco_pv2=0;
		
		for ($j=0;$j<$cnt;$j++)
		{
			
			$temp = $maketree2[$j];
			
			$my_idx= $temp["C_CODE"];
			$leg_step = $temp["leg_step"] + 1;
			if ($my_idx != "")
			{
			
			$DB->get("select * from $member_table where C_C_CODE='$my_idx'",$updatas, $updatan);


				for ($ii=0;$ii<$updatan;$ii++)
				{

					$DB->get("select sum(c_cash) as total from $sell_table where c_code='".$updatas[$ii]['C_CODE']."'", $sells, $selln);

					$s_total = $sells[0]['total'];
					$C_DIV = $updatas[$ii]['C_DIV'];
					if($C_DIV == 0){

						$start = date("Y-m-01", strtotime($date." -3 month"));
						$end = date("Y-m-t", strtotime($date." -1 month"));
						// $end =  date("Y-m-t", strtotime($start));
						$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') and c_product='0' ",$rs,$rb,array("code"=>$updatas[$ii]['C_CODE']),"key");
				
						$start = date("Y-m-01");
						$end = date("Y-m-t");
						$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') and c_product='0'  ",$rrs,$rrb,array("code"=>$updatas[$ii]['C_CODE']),"key");
						$mem_total1 = $mem_total1+ $rs["total"];
						$mem_total2 = $mem_total2+ $rrs["total"];
						$mem_count1 = $mem_count1+ $rs["count"];
						$mem_count2 = $mem_count2+ $rrs["count"];
						$mem_pv1 = $mem_pv1+ $rs["pv"];
						$mem_pv2 = $mem_pv2+ $rrs["pv"];


						$start = date("Y-m-01", strtotime($date." -3 month"));
						$end = date("Y-m-t", strtotime($date." -1 month"));
						// $end =  date("Y-m-t", strtotime($start));
						$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') and c_product='0' ",$rs,$rb,array("code"=>$updatas[$ii]['C_CODE']),"key");
				
						$start = date("Y-m-01");
						$end = date("Y-m-t");
						$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') and c_product='0'  ",$rrs,$rrb,array("code"=>$updatas[$ii]['C_CODE']),"key");
						$memco_total1 =$memco_total1+ $rs["total"];
						$memco_total2 =$memco_total2+ $rrs["total"];
						$memco_count1 = $memco_count1+ $rs["count"];
						$memco_count2 = $memco_count2+ $rrs["count"];
						$memco_pv1 =$memco_pv1+ $rs["pv"];
						$memco_pv2 =$memco_pv2+ $rrs["pv"];

					}else{
						$start = date("Y-m-01", strtotime($date." -3 month"));
						$end = date("Y-m-t", strtotime($date." -1 month"));
						// $end =  date("Y-m-t", strtotime($start));
						$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') ",$rs,$rb,array("code"=>$updatas[$ii]['C_CODE']),"key");
				
						$start = date("Y-m-01");
						$end = date("Y-m-t");
						$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') ",$rrs,$rrb,array("code"=>$updatas[$ii]['C_CODE']),"key");
						$co_total1 = $co_total1+ $rs["total"];
						$co_total2 = $co_total2+ $rrs["total"];
						$co_count1 = $co_count1+ $rs["count"];
						$co_count2 = $co_count2+ $rrs["count"];
						$co_pv1 = $co_pv1+ $rs["pv"];
						$co_pv2 = $co_pv2+ $rrs["pv"];
					}

					


					// $maketree2 [$pos] = $updatas[$ii]['C_CODE'].",".$updatas[$ii]['C_ID'].",".$updatas[$ii]['C_C_CODE'].",".$s_total.",0,".$updatas[$ii]['C_SERIAL'].",".$updatas[$ii]['C_DATE'].",".$updatas[$ii]['C_NAME'].",".$updatas[$ii]['C_JIK'].",".$updatas[$ii]['C_JIK2'].",".$leg_step;
					$maketree2[$pos] =$updatas[$ii];
				


					$pos++;	
			
				}
			}

		}


		$start = date("Y-m-01", strtotime($date." -3 month"));
		$end = date("Y-m-t", strtotime($date." -1 month"));
		// $end =  date("Y-m-t", strtotime($start));
		$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') ",$rs,$rb,array("code"=>$member_code),"key");

		$start = date("Y-m-01");
		$end = date("Y-m-t");
		$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') ",$rrs,$rrb,array("code"=>$member_code),"key");
		$my_total1 = $my_total1+ $rs["total"];
		$my_total2 = $my_total2+ $rrs["total"];
		$my_count1 = $my_count1+ $rs["count"];
		$my_count2 = $my_count2+ $rrs["count"];
		$my_pv1 = $my_pv1+ $rs["pv"];
		$my_pv2 = $my_pv2+ $rrs["pv"];
	
// 전체 구매리스트


	$data_list["my_count1"]=$my_count1;
	$data_list["my_count2"]=$my_count2;
	$data_list["co_count1"]=$co_count1;
	$data_list["co_count2"]=$co_count2;
	$data_list["mem_count1"]=$mem_count1;
	$data_list["mem_count2"]=$mem_count2;
	$data_list["memco_count1"]=$memco_count1;
	$data_list["memco_count2"]=$memco_count2;
	$data_list["mem_total1"] =$mem_total1;
	$data_list["mem_total2"] =$mem_total2;
	$data_list["mem_pv1"] =$mem_pv1;
	$data_list["mem_pv2"] =$mem_pv2;
	$data_list["memco_total1"] =$memco_total1;
	$data_list["memco_total2"] =$memco_total2;
	$data_list["memco_pv1"] =$memco_pv1;
	$data_list["memco_pv2"] =$memco_pv2;
	$data_list["co_total1"] =$co_total1;
	$data_list["co_total2"] =$co_total2;
	$data_list["co_pv1"] =$co_pv1;
	$data_list["co_pv2"] =$co_pv2;
	$data_list["my_total1"] =$my_total1;
	$data_list["my_total2"] =$my_total2;
	$data_list["my_pv1"] =$my_pv1;
	$data_list["my_pv2"] =$my_pv2;
	$data_list["mtv"]=$mtv;
	$data_list["sell_count"]=$k;
	$data_list["total_price"]=$total_price;
	$data_list["total_pv"]=$total_pv;
	$data_list["mtv_prev"]=$mtv_prev;
	$data_list["ttv"]=$ttv;
	$data_list["ttv_prev"]=$ttv_prev;
	$data_list["c_mysell"]=$c_mysell;
	$data_list["c_cosell"]=$c_cosell;
	$data_list["c_pssell"]=$c_pssell;
	$data_list["c_pscosell"]=$c_pscosell;
	
	
	echo json_encode($data_list);
	exit;


}
