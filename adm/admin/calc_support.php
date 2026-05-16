<?

	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/php_function.php";
	//$test_type =1;
	if($test_type=="1"){
		$member_table = "cust_member_debug";
		$cust_member = "cust_member_debug";
		$userinfo= "userinfo_debug";
		$sell_table="money_upgrade_debug";
		$board_type="board1_debug";
	}else{
		$member_table=$member_table;
		$cust_member=$cust_member;
		$userinfo=$userinfo;
		$sell_table=$sell_table;
		$board_type=$board_type;
	}
	$pay_date =$_POST['date4'];



	$yoil = date("d",strtotime($pay_date));

	$db->get("select * from calc_list where c_date ='$pay_date' and c_title='Support'", $checks, $checkn);


	if ( $checkn > 0)
	{
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");

	}else if ($yoil != "15")
	{
		js("alert('it is not a day.');location.replace('main.php?menu=5&sub_menu=1');");

	}
	else
	{


		if($pay_date=="0000-00-00"){
			js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
			exit;
		}

		$sdate = date("Y-m", strtotime("-1 month".$pay_date))."-01 00:00:00";
		$edate = date("Y-m-t", strtotime("-1 month".$pay_date))." 23:59:59";

		$su_edate = date("Y-m", strtotime("-1 month".$pay_date))."-01";
		$su_sdate = date("Y-m", strtotime("-3 month".$pay_date))."-01";

		$sql = "C_C_LOW = 0  where C_CODE>0";
		$db->update($member_table, $sql);


		$db->get("select * from $sell_table where c_state !='injung' and c_date between '$sdate' and '$edate'", $rs, $rn);


		for($i=0;$i<$rn;$i++)
		{
			$pv			= $rs[$i]['c_pv'];
			$code		= $rs[$i]['c_code'];



			$db->get("select * from $member_table where c_code='$code' order by C_SERIAL", $lows, $lown);



			$jik3_u = $lows[0]['C_JIK3'];
			$up_code = $lows[0]['C_C_CODE'];

			$check_low = 1;

			if($jik3_u >0 ){
				continue;
			}

			while ($check_low)
			{

				$sql = '';
				$db->get("select * from $member_table where C_CODE='$up_code' ", $lows2, $lown2);
				$jik = $lows2[0]['C_JIK3'];

				if ($jik > 0){

					$sql = "C_C_LOW = C_C_LOW + $pv  where  C_CODE='$up_code'";
					$db->update($member_table, $sql);

					break;

				}

				$up_code  	= $lows2[0]['C_C_CODE'];

				if ($up_code == "0" || $up_code =='')
				{
					$check_low = 0;
					break;
				}
			}
		}

		$db->get("select * from $member_table  where C_C_LOW >0 and C_JIK3 > 0 ", $rs, $rn);


		for($i=0;$i<$rn;$i++)
		{
			$code		= $rs[$i]['C_CODE'];
			$c_id		= $rs[$i]['C_ID'];
			$low_acc	= $rs[$i]['C_C_LOW'];
			$jik		= $rs[$i]['C_JIK3'];
			$pay_id		= $rs[$i]['C_ID'];
			$pv_ta		= $rs[$i]['C_PV_TA1'];

			$per2="0.08";
			$values = floor($low_acc * $per2);




			//echo $code."/".$c_id."/".$jik."/".$su_active."<br>";

			$su_active=0; //수당받을 자격

			$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate' order by c_date desc", $sus, $sun);

			$total_my = $sus[0]['c_mysell']+$sus[0]['c_cosell']+$sus[0]['c_pssell']+$sus[0]['c_pscosell']+$sus[1]['c_mysell']+$sus[1]['c_cosell']+$sus[1]['c_pssell']+$sus[1]['c_pscosell']+$sus[2]['c_mysell']+$sus[2]['c_cosell']+$sus[2]['c_pssell']+$sus[2]['c_pscosell'];

			$low_ttv=$total_my+$sus[0]['c_teamsell'];


			 /*
			 if($jik=="1" && $total_my>=30000000 && $low_ttv>=30000000 && $sus[0]['c_active']==1){
				$su_active=1;

			 }else if($jik=="2" && $total_my>=20000000 && $low_ttv>=120000000 && $sus[0]['c_active']==1){
				$su_active=1;

			 }else if($jik=="3" && $total_my>=10000000 && $low_ttv>=400000000 && $sus[0]['c_active']==1){
				$su_active=1;

			 }
			 */

			 if($jik=="1" && $low_ttv>=30000000 && $sus[0]['c_active']==1){
				$su_active=1;

			 }else if($jik=="2" && $low_ttv>=120000000 && $sus[0]['c_active']==1){
				$su_active=1;

			 }else if($jik=="3" && $low_ttv>=400000000 && $sus[0]['c_active']==1){
				$su_active=1;

			 }



			if($c_id=='Icopay ' or $c_id=='crysbean' or $c_id=='jazzssj' or $c_id=='bigboss' or $c_id=='boss2'){
				$su_active=1;
			}



			 /*
			if( $sus[0]['c_active']==1){
				$su_active=1;

			}else if( $sus[0]['c_active']==1){
				$su_active=1;

			}else if( $sus[0]['c_active']==1){
				$su_active=1;

			}
			*/

			if($su_active==0){


				$check_low = 1;

				$db->get("select * from $board_type where c_code='$code'", $boards, $boadn);
				$lol_up_code = $boards[0]['c_up_code'];

				while ($check_low)
				{
					$sql = '';
					$db->get("select * from $board_type where idx='$lol_up_code' ", $lows2, $lown2);

					$code=$lows2[0]['c_code'];
					$c_id=$lows2[0]['c_id'];
					$jik=$lows2[0]['c_jik3'];

					$su_active=0; //수당받을 자격

					$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate' order by c_date desc", $sus, $sun);
					$total_my = $sus[0]['c_mysell']+$sus[0]['c_cosell']+$sus[0]['c_pssell']+$sus[0]['c_pscosell']+$sus[1]['c_mysell']+$sus[1]['c_cosell']+$sus[1]['c_pssell']+$sus[1]['c_pscosell']+$sus[2]['c_mysell']+$sus[2]['c_cosell']+$sus[2]['c_pssell']+$sus[2]['c_pscosell'];

					$low_ttv=$total_my+$sus[0]['c_teamsell'];



					 /*
					 if($jik=="1" && $total_my>=30000000 && $low_ttv>=30000000 && $sus[0]['c_active']==1){
						$su_active=1;

					 }else if($jik=="2" && $total_my>=20000000 && $low_ttv>=120000000 && $sus[0]['c_active']==1){
						$su_active=1;

					 }else if($jik=="3" && $total_my>=10000000 && $low_ttv>=400000000 && $sus[0]['c_active']==1){
						$su_active=1;

					 }
					 */

					 if($jik=="1" && $low_ttv>=30000000 && $sus[0]['c_active']==1){
						$su_active=1;

					 }else if($jik=="2" && $low_ttv>=120000000 && $sus[0]['c_active']==1){
						$su_active=1;

					 }else if($jik=="3" && $low_ttv>=400000000 && $sus[0]['c_active']==1){
						$su_active=1;

					 }



					if($c_id=='Icopay ' or $c_id=='crysbean' or $c_id=='jazzssj' or $c_id=='bigboss' or $c_id=='boss2'){
						 $su_active=1;
					 }





					/*
					if($sus[0]['c_active']==1){

						$su_active=1;
					}else if($sus[0]['c_active']==1){
						$su_active=1;

					}else if($sus[0]['c_active']==1){
						$su_active=1;

					}
					*/

					if($su_active==1){
						break;
					}

					$lol_up_code  	= $lows2[0]['c_up_code'];

					if ($lol_up_code == "0" || $lol_up_code =='')
					{
						$check_low = 0;
						break;
					}
				}
			}

			//echo $code."/".$c_id."/".$jik."/".$su_active."<br>";

			if($values>0){
				$sql = "c_code		='$code',
					c_id		='$c_id',
					c_cash		='$low_acc',
					sil			='$values',
					c_date		='$pay_date',
					title_1		='Team Bonus',
					title_2		='SB',
					c_per		='$per2',
					c_state		='Pending'";
				$db->insert("su",$sql);
				// echo $sql;
				 //echo "<br>";
				include "lol_su.php";
			}


		}



		$sql = "c_date	='$pay_date',
				c_title	='Support',
				calc_date	='".$sdate." ~ ".$edate."'";
		$db->insert("calc_list", $sql);

		js("alert('Complete.');location.replace('main.php?menu=5&sub_menu=1');");
	}

?>