<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 

	
	$deId		= $_POST['deId'];
	$userid		= $_POST['userid'];
	$dep		= $_POST['dep'];


	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
		
		$DB->get("select * from $member_table where C_CODE='$userid'", $rs, $rn);


		$i = 0;
		$maketree = array();
		$textdata = array();
		$mymm_code = "";


	$DB->get("select sum(c_pv) as total from $sell_table where c_code='".$rs[0]['C_CODE']."'", $sells, $selln);

		$s_total = $sells[0]['total'];
		

		$DB->get("select sum(c_pv) as c_pv,c_date from $sell_table where c_code='".$rs[0]['C_CODE']."' group by c_order order by idx desc limit 1", $ss, $nn);

		$last_pv = $ss[0]['c_pv'];
		$last_date = $ss[0]['c_date'];

		// $maketree2[0] = $rs[0]['C_CODE'].",".$rs[0]['C_ID'].",".$rs[0]['C_C_CODE'].",$s_total,0,".$rs[0]['C_SERIAL'].",".$rs[0]['C_DATE'].",".$rs[0]['C_NAME'].",".$rs[0]['C_JIK'].",".$rs[0]['C_JIK2'].",0";
		$maketree2[0] =$rs[0];
		$maketree2[0]["s_total"] =$s_total;
		$maketree2[0]["last_pv"] =$last_pv;
		$maketree2[0]["last_date"] =substr($last_date,0,10);
		$maketree2[0]["leg_step"] =0;
		$maketree2[0]["three_month"] =0;  //최근 3개월 팀산하


		$pos = count($maketree2);
		$cnt = count($maketree2);
		$check_cnt = 0;
		$grade = 0;
		for ($j=0;$j<$cnt;$j++)
		{
			
			$temp = $maketree2[$j];
			
			$my_idx= $temp["C_CODE"];
			$leg_step = $temp["leg_step"] + 1;
			if ($my_idx != "")
			{
			
			$DB->get("select * from $member_table where C_C_CODE='$my_idx' and C_JIK3 ='0'",$updatas, $updatan);


				for ($ii=0;$ii<$updatan;$ii++)
				{

					$DB->get("select sum(c_pv) as total from $sell_table where c_code='".$updatas[$ii]['C_CODE']."'", $sells, $selln);

					$s_total = $sells[0]['total'];

					$DB->get("select sum(c_pv) as c_pv,c_date from $sell_table where c_code='".$updatas[$ii]['C_CODE']."' group by c_order order by idx desc limit 1", $ss, $nn);

					$last_pv = $ss[0]['c_pv'];
					$last_date = $ss[0]['c_date'];
					
					// $maketree2 [$pos] = $updatas[$ii]['C_CODE'].",".$updatas[$ii]['C_ID'].",".$updatas[$ii]['C_C_CODE'].",".$s_total.",0,".$updatas[$ii]['C_SERIAL'].",".$updatas[$ii]['C_DATE'].",".$updatas[$ii]['C_NAME'].",".$updatas[$ii]['C_JIK'].",".$updatas[$ii]['C_JIK2'].",".$leg_step;
					$maketree2[$pos] =$updatas[$ii];
					$maketree2[$pos]["s_total"] =$s_total;
					$maketree2[$pos]["last_pv"] =$last_pv;
					$maketree2[$pos]["last_date"] =substr($last_date,0,10);
					$maketree2[$pos]["three_month"] =0;
					

	
					$pos++;	
			
				}
			}

			$cnt = count($maketree2);
			if ($leg_step == $dep) break;
		}

		echo json_encode($maketree2);
		

	}


?>