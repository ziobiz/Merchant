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
				$DB->single("select * from $userinfo where c_code='".$updatas[$ii]['c_code']."' and (c_date >='$start' and c_date <='$end') order by c_date limit 1",$uuus1, $un1);
				$team=$uuus1["c_teamsell"];


				$code = $updatas[$ii]['c_code'];
				$DB->get("select sum(c_cash) as ctotal from $sell_table where c_code='$code'  and c_state!='injung'",$repqtys,$repqtyn);
				$DB->get("select sum(c_pv) as c_pv,c_date from $sell_table where c_code='".$custs[0]['C_CODE']."' group by c_order order by idx desc limit 1", $ss, $nn);
				$maketree2 [$pos] = $updatas[$ii]['idx'].",".$updatas[$ii]['c_code'].",".$updatas[$ii]['c_id'].",".$updatas[$ii]['c_up_code'].",".$dates[0].",".$custs[0]['C_NAME'].",".$updatas[$ii]['c_level'].",".$repqtys[0]['ttotal'].",".$custs[0]['C_JIK2'].",".$custs[0]["C_JIK3"].",".$ss[0]["c_pv"].",".$ss[0]["c_date"].",".$custs[0]["C_HAND"].",".$team;
				$pos++;	
			
		
			}




			}
			$cnt = count($maketree2);
			
		}
		// print_r($maketree2);
		echo json_encode($maketree2);


	}


?>