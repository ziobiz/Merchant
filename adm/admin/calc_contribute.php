<?
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/php_function.php"; 
	
	$pay_date =$_POST['date4'];

	$yoil = date("d",strtotime($pay_date));

	if ($yoil != "20")
	{
		js("alert('정산일이 아닙니다.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}
	else
	{

	if($pay_date=="0000-00-00"){
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}	


	$sdate_s = date("Y-m", strtotime("-1 month".$pay_date))."-01 00:00:00";
	$edate_e = date("Y-m-t", strtotime("-1 month".$pay_date))."- 23:59:59";;

	//C_PV_TA1 직급 빠진 산하실적  / C_PV_M4 는 3개월전 내 실적 

	$db->get("select * from $bonus_table  where title_2='TB' and c_date between '$sdate' and '$edate' group by c_code ", $rs, $rn);
	

	for($i=0;$i<$rn;$i++)
	{
		$code		= $rs[$i]['c_code'];
		$pay_id		= $rs[$i]['c_id'];	
	
		$db->get("select sum(sil) as total from $bonus_table where c_code='$code' and title_2='TB' and c_date between '$sdate' and '$edate'",$sus,$sun);

		$su_total = $sus[0]['total'];

		$db->get("select * from $board_type where C_CODE='$code'",$cs,$cn);

		$c_c_code = $cs[0]['c_up_code'];
		$db->get("select * from $board_type where idx='$c_c_code'",$cs,$cn);
		$jik		= $cs[0]['c_jik2'];
		$leg1_code  = $cs[0]['c_code'];	
		$c_c_code2	= $cs[0]['c_up_code'];
		$su_id		= $cs[0]['c_id'];
		

		// C_PV_TA1 : 직급빠진 내 산하실적 , C_PV_T1 는 직급자 40% 실적, C_PV_M2 : 내실적

		//전체팀식적
		$db->get("select * from $member_table where C_CODE='$leg1_code'",$custs,$custn);	
		$total = $custs[0]['C_PV_T1'] + $custs[0]['C_PV_T2'] + $custs[0]['C_PV_T3'] +$custs[0]['C_PV_TA1']+$custs[0]['C_PV_TA2']+$custs[0]['C_PV_TA3']+$custs[0]['C_PV_M4']+$custs[0]['C_PV_M3']+$custs[0]['C_PV_M2'];


		if ($leg1_code != "" && $jik > 0 && $total>=50000000){
			// 1 대 100%
			$value = $su_total * 1;
			$sql = "c_code	='$leg1_code',
					c_id	='$su_id',
					c_date	='$pay_date',
					sil		='$value',
					title_1	='Education Bonus',
					title_2	='EB',
					c_pay_id	='$pay_id',
					c_state		='Pending'";
			
			$db->insert("su", $sql);	
		}


		if ($c_c_code2 != "")
		{
			$db->get("select * from $board_type where idx='$c_c_code2'",$cs,$cn);
			$jik		= $cs[0]['c_jik2'];
			$c_c_code3	= $cs[0]['c_up_code'];
			$leg1_code2  = $cs[0]['c_code'];	

			$su_id		= $cs[0]['c_id'];

			$db->get("select * from $member_table where C_CODE='$leg1_code2'",$custs,$custn);	
			$total = $custs[0]['C_PV_T1'] + $custs[0]['C_PV_T2'] + $custs[0]['C_PV_T3'] +$custs[0]['C_PV_TA1']+$custs[0]['C_PV_TA2']+$custs[0]['C_PV_TA3']+$custs[0]['C_PV_M4']+$custs[0]['C_PV_M3']+$custs[0]['C_PV_M2'];


			if ($leg1_code2 != "" && $jik > 1 && $total>=200000000 ){
				// 1 대 100%
				$value = $su_total * 0.5;
				$sql = "c_code	='$leg1_code2',
						c_id	='$su_id',
						c_date	='$pay_date',
						sil		='$value',
						title_1	='Education Bonus',
						title_2	='EB',
						c_pay_id	='$pay_id',
						c_state		='Pending'";

				$db->insert("su", $sql);	
			}

		}


			if ($c_c_code3 != ""){
	
			$db->get("select * from $board_type where idx='$c_c_code3'",$cs,$cn);
			$jik		= $cs[0]['c_jik2'];
			$su_id		= $cs[0]['c_id'];
			$leg1_code3  = $cs[0]['c_code'];	


			$db->get("select * from $member_table where C_CODE='$leg1_code3'",$custs,$custn);	
			$total = $custs[0]['C_PV_T1'] + $custs[0]['C_PV_T2'] + $custs[0]['C_PV_T3'] +$custs[0]['C_PV_TA1']+$custs[0]['C_PV_TA2']+$custs[0]['C_PV_TA3']+$custs[0]['C_PV_M4']+$custs[0]['C_PV_M3']+$custs[0]['C_PV_M2'];


				if ($leg1_code3 != "" && $jik > 2 && $total>=500000000 ){
					// 1 대 100%
					$value = $su_total * 0.3;
					$sql = "c_code	='$leg1_code3',
							c_id	='$su_id',
							c_date	='$pay_date',
							sil		='$value',
							title_1	='Education Bonus',
							title_2	='EB',
							c_pay_id	='$pay_id',
							c_state		='Pending'";
					
					$db->insert("su", $sql);	
				}
			}


	}


	

	$sql = "c_date	='$pay_date',
			c_title	='contribute',
			calc_date	='".$sdate." ~ ".$edate."'";
	$db->insert("calc_list", $sql);

	js("alert('Complete.');location.replace('main.php?menu=5&sub_menu=1');");
	}

?>