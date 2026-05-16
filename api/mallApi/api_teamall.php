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

	$DB->single("select * from $member_table where C_C_CODE=:member_code and C_JIK3+0>0 ", $js, $jn, array("member_code" => $member_code), "key");


	$start = $date."-01";
	$end = date("Y-m-t",strtotime($start));
	$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date limit 1",$uuus1, $un1);
	
	$start = date("Y-m-01", strtotime($date."-01"." -0 month"));
	$end = date("Y-m-t", strtotime($date."-01"." -0 month"));
	$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date limit 1",$uuus2, $un2);
	// echo "select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date limit 1";
	
	$start = date("Y-m-01", strtotime($date."-01"." -1 month"));
	$end = date("Y-m-t", strtotime($date."-01"." -1 month"));
	$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date limit 1",$uuus3, $un3);
	$start = date("Y-m-01", strtotime($date."-01"." -2 month"));
	$end = date("Y-m-t", strtotime($date."-01"." -2 month"));
	$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date limit 1",$uuus4, $un4);

	$mtv =
	+$uuus2["c_mysell"]+$uuus2["c_cosell"]+$uuus2["c_pssell"]+$uuus2["c_pscosell"]+$uuus3["c_mysell"]+$uuus3["c_cosell"]+$uuus3["c_pssell"]+$uuus3["c_pscosell"]+$uuus4["c_mysell"]+$uuus4["c_cosell"]+$uuus4["c_pssell"]+$uuus4["c_pscosell"];
	
					
	$c_teamsell = $uuus2["c_teamsell"]+$uuus3["c_teamsell"]+$uuus4["c_teamsell"];
	$ttv = $mtv+$uuus2["c_teamsell"]+$uuus3["c_teamsell"]+$uuus4["c_teamsell"];
	


	$start = $date."-01 00:00:00";
	$start = date("Y-m-01 23:59:59",strtotime($start." -1 month"));
	$end = date("Y-m-t 23:59:59");
	$addQuery = " c_code =:code";
	$sql      = "select * from product_order where $addQuery and (c_date >='$start' and c_date <='$end')    order by idx desc";
	
	
	$DB->get($sql, $sells, $selln, array("code" => $member_code), "key");
	$k=0;
	$total_price=0;
	$total_pv=0;
	foreach ($sells as $key => $value) {
		$order_code = $value["order_code"];
		$sql      = "select * from product_buy where   c_order='$order_code' order by idx desc";
		$DB->get($sql, $sss, $sssn, array("code" => $member_code), "key");
		foreach ($sss as $key2 => $value2) {
			if ($value["status"] !="주문취소" && $value["status"] !="전체반품" && $value["status"] !="일부반품") {
			$total_price=$total_price+$value2['total'];
			$total_pv=$total_pv+$value2['pv'];
			}
			$code=  $value2['code'];
			$sql = "select * from product where code=:code  order by idx desc";
			$DB->get($sql, $ss2, $ssn2, array("code" => $code), "key");
			$data_list["list"][$k]=$value2;
			$data_list["list"][$k]["pr_img"] = $ss2[0]["pr_img"];
			$data_list["list"][$k]["pname"]  = $ss2[0]["pname"];
			$data_list["list"][$k]["cont"]   = $ss2[0]["cont"];                
		  $k++;
		}
	}

	
	$DB->get("select * from $board_type where c_code='$member_code'", $rs, $rn);
	$my_idx=$rs[0]["idx"];
	$DB->get("select * from board1 where c_up_code='$my_idx'",$updatas, $updatan);
				
			$input_leg = $leg+ 1;
	$pos=0;
			for ($ii=0;$ii<$updatan;$ii++)
			{

				
				$DB->get("select * from $member_table where C_CODE='".$updatas[$ii]['c_code']."'", $custs, $custn);
				$dates = explode(" ", $custs[0]['C_DATE']);
				$member_code = $custs[0]['C_CODE'];
				$member_id = $custs[0]['C_ID'];
				$member_name = $custs[0]['C_NAME'];
				$jik3 = $custs[0]['C_JIK3'];
				

				
		
				$date = date("Y-m");
				$start = date("Y-m-01");
				$end = date("Y-m-t");
				$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date desc limit 1",$uuus1, $un1);
				$jik3_ = "jik3_".$uuus1["c_jik3"];
				$jik3=$uuus1["c_jik3"];
				$$jik3_++;



				$start = date("Y-m-01", strtotime($date."-01"." -0 month"));
				$end = date("Y-m-t", strtotime($date."-01"." -0 month"));
				$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date desc limit 1",$uuus2, $un2);



				// echo "select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date limit 1";
				$jik3_prev = "jik3_prev".$uuus2["c_jik3"];
				$$jik3_prev++;

				$start = date("Y-m-01", strtotime($date."-01"." -1 month"));
				$end = date("Y-m-t", strtotime($date."-0$"." -1 month"));
				$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date desc limit 1",$uuus3, $un3);
				$start = date("Y-m-01", strtotime($date."-01"." -2 month"));
				$end = date("Y-m-t", strtotime($date."-01"." -2 month"));
				$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date desc limit 1",$uuus4, $un4);


				$mtv_t = $uuus2["c_mysell"]+$uuus2["c_cosell"]+$uuus2["c_pssell"]+$uuus2["c_pscosell"]+$uuus3["c_mysell"]+$uuus3["c_cosell"]+$uuus3["c_pssell"]+$uuus3["c_pscosell"]+$uuus4["c_mysell"]+$uuus4["c_cosell"]+$uuus4["c_pssell"]+$uuus4["c_pscosell"]
				;
				$ttv_t = $mtv_t+$uuus2["c_teamsell"]+$uuus3["c_teamsell"]+$uuus4["c_teamsell"];

			
			


				$team=$uuus1["c_teamsell"];


				$code = $updatas[$ii]['c_code'];
				$DB->get("select sum(c_cash) as ctotal from $sell_table where c_code='$code'  and c_state!='injung'",$repqtys,$repqtyn);
				$DB->get("select sum(c_pv) as c_pv,c_date from $sell_table where c_code='".$custs[0]['C_CODE']."' group by c_order order by idx desc limit 1", $ss, $nn);
				$maketree2 [$pos] = $updatas[$ii]['idx'].",".$updatas[$ii]['c_code'].",".$updatas[$ii]['c_id'].",".$updatas[$ii]['c_up_code'].",".$dates[0].",".$custs[0]['C_NAME'].",".$updatas[$ii]['c_level'].",".$repqtys[0]['ttotal'].",".$custs[0]['C_JIK2'].",".$custs[0]["C_JIK3"].",".$ss[0]["c_pv"].",".$ss[0]["c_date"].",".$custs[0]["C_HAND"].",".$team;
				$pos++;	


			
				$mtv_t =  $uuus1["c_mysell"]+$uuus1["c_cosell"]+$uuus1["c_pssell"]+$uuus1["c_pscosell"];
				$ttv_t = $mtv_t+$uuus1["c_teamsell"];

				$mtv_prev =  $uuus2["c_mysell"]+$uuus2["c_cosell"]+$uuus2["c_pssell"]+$uuus2["c_pscosell"]+$uuus3["c_mysell"]+$uuus3["c_cosell"]+$uuus3["c_pssell"]+$uuus3["c_pscosell"];
				$ttv_prev = $mtv_prev+$uuus2["c_teamsell"]+$uuus3["c_teamsell"];
				


				
				
					$start = date("Y-m-01", strtotime($date." -2 month"));
					// $end =  date("Y-m-t", strtotime($start));
					$end =  date("Y-m-t", strtotime($date." -1 month"));
					$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') ", $rs, $rb, array("code"=>$member_code), "key");

					$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') group by c_order", $rs2, $rb2, array("code"=>$member_code), "key");


					$start = date("Y-m-01");
					// $end =  date("Y-m-t", strtotime($start));
					$end =  date("Y-m-t");
					$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') ", $nows, $nown, array("code"=>$member_code), "key");

					$DB->single("select count(*) as count,sum(c_cash) as total,sum(c_pv) as pv from $sell_table where c_code =:code and c_state<>'injung'  and ( c_date>='$start' and c_date <='$end') group by c_order ", $nows2, $nown2, array("code"=>$member_code), "key");
				
				$data_list["tree_list"][$pos]["count"]=$rb2;
				$data_list["tree_list"][$pos]["total"]=$rs["total"];
				$data_list["tree_list"][$pos]["pv"]=$rs["pv"];

				$data_list["tree_list"][$pos]["now_count"]=$nown2;
				$data_list["tree_list"][$pos]["now_total"]=$nows["total"];
				$data_list["tree_list"][$pos]["now_pv"]=$nows["pv"];

				$data_list["tree_list"][$pos]["id"]=$member_id;
				$data_list["tree_list"][$pos]["name"]=$member_name;
				$data_list["tree_list"][$pos]["jik_prev"]=$uuus2["c_jik3"];
				$data_list["tree_list"][$pos]["ttv_prev"]=$ttv_prev;
				$data_list["tree_list"][$pos]["jik"]=$uuus1["c_jik3"];
				$data_list["tree_list"][$pos]["ttv"]=$ttv_t;
			
				$pos++;
			}

	$data_list["mtv"]=$mtv;
	$data_list["c_teamsell"]=$c_teamsell;
	$data_list["ttv"]=$ttv;
	$data_list["sell_count"]=$k;
	$data_list["total_price"]=$total_price;
	$data_list["total_pv"]=$total_pv;
	$data_list["mtv_prev"]=$mtv_prev;
	
	$data_list["ttv_prev"]=$ttv_prev;
	$data_list["c_mysell"]=$c_mysell;
	$data_list["c_cosell"]=$c_cosell;
	$data_list["c_pssell"]=$c_pssell;
	$data_list["c_pscosell"]=$c_pscosell;
	$data_list["jn"]=$jn;
	
	
	echo json_encode($data_list);
	exit;


}
