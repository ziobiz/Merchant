<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 

	
	$deId		= $_POST['deId'];
	$userid		= $_POST['userid'];

	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{


		$DB->get("select * from $member_table where C_ID='$userid'", $custs, $custn);
		
		$code = $custs[0]['C_CODE'];

		
		$DB->get("select * from $board_type where c_code='$code'", $rs, $rn);
		
		
		$maketree = array();

		$dates = explode(" ", $custs[0]['C_DATE']);
		
		$DB->get("select sum(c_cash) as ctotal from $sell_table where c_code='$code' and c_state!='addsell' ",$repqtys,$repqtyn);


		$DB->get("select sum(c_pv) as c_pv,c_date from $sell_table where c_code='".$custs[0]['C_CODE']."'  group by c_order order by idx desc limit 1", $ss, $nn);

		$start = date("Y-m-01");
		$end = date("Y-m-t");
		$DB->single("select * from $userinfo where c_code='".$custs[0]['C_CODE']."' and (c_date >='$start' and c_date <='$end') order by c_date limit 1",$uuus1, $un1);
		$team=$uuus1["c_teamsell"];


		$maketree2[0] = $rs[0]['idx'].",".$rs[0]['c_code'].",".$rs[0]['c_id'].",".$rs[0]['c_up_code'].",".$dates[0].",".$custs[0]['C_NAME'].",".$rs[0]['c_level'].",".$repqtys[0]['ttotal'].",".$custs[0]['C_JIK2'].",".$custs[0]["C_JIK3"].",".$ss[0]["c_pv"].",".$ss[0]["c_date"].",".$custs[0]["C_HAND"].",".$team;
		
		$pos = count($maketree2);
		$cnt = count($maketree2);
		$check_cnt = 0;
		$grade = 0;


		$jik3_prev1=0;
		$jik3_prev2=0;
		$jik3_prev3=0;
		$jik3_1=0;
		$jik3_2=0;
		$jik3_3=0;
		$jik3_active1=0;
		$jik3_active2=0;
		$jik3_active3=0;
		$kk=0;
		for ($j=0;$j<$cnt;$j++)
		{
			
			$temp = explode(",",$maketree2[$j]);
			
			$my_idx	= $temp[0];
			$leg	= $temp[7];

			if ($my_idx != "")
			{
			
			$DB->get("select * from board1 where c_up_code='$my_idx'",$updatas, $updatan);
				
			$input_leg = $leg+ 1;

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

				$start = date("Y-m-01", strtotime($date."-01"." -1 month"));
				$end = date("Y-m-t", strtotime($date."-01"." -1 month"));
				$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date desc limit 1",$uuus2, $un2);
				// echo "select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date limit 1";
				$jik3_prev = "jik3_prev".$uuus2["c_jik3"];
				$$jik3_prev++;


				$start = date("Y-m-01", strtotime($date."-01"." -2 month"));
				$end = date("Y-m-t", strtotime($date."-01"." -2 month"));
				$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date desc limit 1",$uuus3, $un3);
				$start = date("Y-m-01", strtotime($date."-01"." -3 month"));
				$end = date("Y-m-t", strtotime($date."-01"." -3 month"));
				$DB->single("select * from $userinfo where c_code='$member_code' and (c_date >='$start' and c_date <='$end') order by c_date desc limit 1",$uuus4, $un4);


				$mtv = $uuus2["c_mysell"]+$uuus2["c_cosell"]+$uuus2["c_pssell"]+$uuus2["c_pscosell"]+$uuus3["c_mysell"]+$uuus3["c_cosell"]+$uuus3["c_pssell"]+$uuus3["c_pscosell"]+$uuus4["c_mysell"]+$uuus4["c_cosell"]+$uuus4["c_pssell"]+$uuus4["c_pscosell"]
				;
				$ttv = $mtv+$uuus2["c_teamsell"]+$uuus3["c_teamsell"]+$uuus4["c_teamsell"];

				if($jik_grade[$jik3] <= $ttv){
					$active = "yes";
					$user_active++;
					$user_star=$user_star+$jik3;
					$user_all++;
					$j_active="jik3_active".$jik3;
					$$j_active++;
				}else{
					$active ="no";
					$user_all++;
				}
				$jik3=$jik3_array[$jik3];
				if($jik3 == 0 || $jik3 == ""){
					$user_active--;
					$active="no";
					$jik3="";
				}

			


				$team=$uuus1["c_teamsell"];


				$code = $updatas[$ii]['c_code'];
				$DB->get("select sum(c_cash) as ctotal from $sell_table where c_code='$code'  and c_state!='injung'",$repqtys,$repqtyn);
				$DB->get("select sum(c_pv) as c_pv,c_date from $sell_table where c_code='".$custs[0]['C_CODE']."' group by c_order order by idx desc limit 1", $ss, $nn);
				$maketree2 [$pos] = $updatas[$ii]['idx'].",".$updatas[$ii]['c_code'].",".$updatas[$ii]['c_id'].",".$updatas[$ii]['c_up_code'].",".$dates[0].",".$custs[0]['C_NAME'].",".$updatas[$ii]['c_level'].",".$repqtys[0]['ttotal'].",".$custs[0]['C_JIK2'].",".$custs[0]["C_JIK3"].",".$ss[0]["c_pv"].",".$ss[0]["c_date"].",".$custs[0]["C_HAND"].",".$team;
				$pos++;	


			
				$mtv =  $uuus1["c_mysell"]+$uuus1["c_cosell"]+$uuus1["c_pssell"]+$uuus1["c_pscosell"];
				$ttv = $mtv+$uuus1["c_teamsell"];

				$mtv_prev =  $uuus2["c_mysell"]+$uuus2["c_cosell"]+$uuus2["c_pssell"]+$uuus2["c_pscosell"]+$uuus3["c_mysell"]+$uuus3["c_cosell"]+$uuus3["c_pssell"]+$uuus3["c_pscosell"];
				$ttv_prev = $mtv_prev+$uuus2["c_teamsell"]+$uuus3["c_teamsell"];
				
				$data_list["list"][$pos]["id"]=$member_id;
				$data_list["list"][$pos]["name"]=$member_name;
				$data_list["list"][$pos]["jik_prev"]=$uuus2["c_jik3"];
				$data_list["list"][$pos]["ttv_prev"]=$ttv_prev;
				$data_list["list"][$pos]["jik"]=$uuus1["c_jik3"];
				$data_list["list"][$pos]["ttv"]=$ttv;
			
				
			}




			}
			$cnt = count($maketree2);
			
		}
		$cnt = count($maketree2);
		$data_list["jik3_prev1"]=$jik3_prev1;
		$data_list["jik3_prev2"]=$jik3_prev2;
		$data_list["jik3_prev3"]=$jik3_prev3;
		$data_list["jik3_1"]=$jik3_1;
		$data_list["jik3_2"]=$jik3_2;
		$data_list["jik3_3"]=$jik3_3;
		$data_list["jik3_active1"]=$jik3_active1;
		$data_list["jik3_active2"]=$jik3_active2;
		$data_list["jik3_active3"]=$jik3_active3;
		$data_list["cnt"]=$cnt;
		// print_r($maketree2);
		echo json_encode($data_list);
		exit;


	}


?>