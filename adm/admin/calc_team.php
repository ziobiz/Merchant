<?
include "com.php";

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

	
	$today = $_POST['date3'];
	$pay_date=$today;
	$db->get("select * from calc_list where c_date ='$today' and c_title='Team'", $checks, $checkn);

	$yoil = date("d",strtotime($pay_date));
	
	if ( $checkn > 0)
	{
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
	
	}else if ($yoil != "15")
	{
		js("alert('it is not a day.');location.replace('main.php?menu=5&sub_menu=1');");
	
	}
	else 
	{

		
	
		$sdate = date("Y-m", strtotime("-1 month".$pay_date))."-01 00:00:00";
		$edate = date("Y-m-t", strtotime("-1 month".$pay_date))." 23:59:59";
		


		$su_edate = date("Y-m", strtotime("-1 month".$pay_date))."-01";
		$su_sdate = date("Y-m", strtotime("-3 month".$pay_date))."-01";
		
		
		if ($yoil == "15")
		{			
				
			$db->get("select * from $cust_member where C_CODE>0", $rs, $rn);

			for($i=0;$i<$rn;$i++){
				$code=$rs[$i]['C_CODE'];
				$id=$rs[$i]['C_ID'];	

			
				$db->get("select * from $userinfo where c_code='$code' and c_date='$su_edate'", $sus, $sun);

				if($sun==0){
					$sql = "c_code		='$code',
						c_id		='$id',
						c_date			='$su_edate'";
					$db->insert($userinfo,$sql);	
					
				}else{
					$db->get("select * from $board_type where c_code='$code'", $bs, $bn);
					$b_c_jik3 = $bs[0]["c_jik3"];
					if($b_c_jik3 == ""){
						$b_c_jik3=0;
					}
					$sql = "c_mysell=0,c_pssell=0,c_cosell=0,c_pscosell=0,c_teamsell=0,c_jik2=0,c_jik2date='0000-00-00',c_jik3='$b_c_jik3',c_jik3date='0000-00-00',c_active='0',c_low='0'  where c_code='$code' and c_date='$su_edate'";
					$db->update($userinfo, $sql);
				}

				$sql= " where c_date='$pay_date' and (title_2='SB' or title_2='ROL' or title_2='RANK')";
				//$db->delete($bonus_table, $sql);
			}
		}

		
		$active_sdate=date("Y-m-d", strtotime("-1 month".$sdate))." 00:00:00";
		$active_edate=date("Y-m-t", strtotime($sdate))." 23:59:59";
		
		//직급자 뺀 하부실적 
		$db->get("select * from $sell_table where  c_state !='injung' and c_date between '$sdate' and '$edate'", $rs, $rn);


		for($i=0;$i<$rn;$i++)
		{
			$pv			= $rs[$i]['c_pv'];
			$code		= $rs[$i]['c_code'];
			$product		= $rs[$i]['c_product'];


			$db->get("select sum(c_pv) as total from $sell_table where c_code='$code' and c_state1='Active' and c_product='0' and c_date between '$active_sdate' and '$active_edate'", $sells, $selln);

			if($sells[0]['total']>=30000){
				$active=1;
			}

			if($product=="0"){
				$sql = "c_active=1  where  c_code='$code' and c_date='$su_edate'";
				$db->update($userinfo, $sql);
				
			}

			
			$sql = "c_mysell = c_mysell + $pv  where  c_code='$code' and c_date='$su_edate'";
			$db->update($userinfo, $sql);	
		
			//직급자 뺀 하부실적
			include "low_acc_jik_s.php";

			//전체 하부실적
			include "low_acc_jik.php";

			$sql = "c_low = c_low + $pv  where  c_code='$code' and c_date='$su_edate'";
			$db->update($userinfo, $sql);
		}			

		

		////////////////////////////////////////////////////////////////////////////////////
		// 팀실적 올리기
		////////////////////////////////////////////////////////////////////////////////////


		$db->get("select * from $board_type where idx>'0'", $boards,$boardn);


		for($i=0;$i<$boardn;$i++)
		{
			$up_code = $boards[$i]['idx'];
			$up_user_code = $boards[$i]['c_code'];
			$jik	=$boards[$i]['c_jik3'];
			$db->get("select * from $board_type where c_up_code='$up_code'", $rs, $rn);

			$total_low=[];

			for($j=0;$j<$rn;$j++){
				$code=$rs[$j]['c_code'];
			
				//직추천 직급자 하부
				$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate'",$cs,$cn);
				$total_low[$j] = $cs[0]['c_low']+$cs[1]['c_low']+$cs[2]['c_low'];
			}

			rsort($total_low);

			
			$low_acc_pv = 0;
			
			$low_ttv=$total_low[0];

			$low_acc_pv=$low_ttv;
			
			if ($jik == 1 && $low_ttv >= 30000000) {
				$low_acc_pv = 30000000 * 0.5;
			} else if ($jik == 2 && $low_ttv >= 120000000) {
				$low_acc_pv = 120000000 * 0.5;
			} else if ($jik == 3 && $low_ttv >= 400000000) {
				$low_acc_pv = 400000000 * 0.5;
			}
			
			for($c=1;$c < count($total_low);$c++){
				$low_acc_pv = $low_acc_pv + $total_low[$c];
			}

			if($low_acc_pv>0){
				$sql = "c_teamsell = $low_acc_pv where c_code='$up_user_code' and c_date='$su_edate'";
				$db->update($userinfo, $sql);
			}
		
		}

		/*
		$db->get("select * from $board_type where c_jik3 >0 group by c_dep order by c_dep desc",$rs,$rn);

		for($i=0;$i<$rn;$i++)
		{
			$dep = $rs[$i]['c_dep'];
			
			$db->get("select * from $board_type where c_dep='$dep'", $bs,$bn);


			for($j=0;$j<$bn;$j++)
			{
				$code = $bs[$j]['c_code'];
				
				$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate'",$cs,$cn);

				$total_my = $cs[0]['c_mysell']+$cs[0]['c_cosell']+$cs[0]['c_pssell']+$cs[0]['c_pscosell']+$cs[1]['c_mysell']+$cs[1]['c_cosell']+$cs[1]['c_pssell']+$cs[1]['c_pscosell']+$cs[2]['c_mysell']+$cs[2]['c_cosell']+$cs[2]['c_pssell']+$cs[2]['c_pscosell'];

				$low_ttv=$total_my+$cs[0]['c_teamsell']+$cs[1]['c_teamsell']+$cs[2]['c_teamsell'];

				

				include "low_acc3_s.php";
			
			}


		}	
		*/

		////////////////////////////////////////////////////////////////////////////////////
		// 팀실적 올리기
		////////////////////////////////////////////////////////////////////////////////////

		$db->get("select * from $member_table where C_JIK2>0", $rs, $rn);

		// print_r($rs);exit;
		$totla_sum = 0;
		for($i=0;$i<$rn;$i++)
		{
			$code		= $rs[$i]['C_CODE'];
			
			$id			= $rs[$i]['C_ID'];
			$c_c_code	= $rs[$i]['C_C_CODE'];

			$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate' order by c_date desc",$cs,$cn);
			// echo "select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate'";
			// echo "<br>";
			$total_my = $cs[0]['c_mysell']+$cs[0]['c_cosell']+$cs[0]['c_pssell']+$cs[0]['c_pscosell']+$cs[1]['c_mysell']+$cs[1]['c_cosell']+$cs[1]['c_pssell']+$cs[1]['c_pscosell']+$cs[2]['c_mysell']+$cs[2]['c_cosell']+$cs[2]['c_pssell']+$cs[2]['c_pscosell'];

			$low_ttv=$total_my+$cs[0]['c_teamsell'];

			
			$sql = "C_PV_T1='$total_my', C_PV_TA1='$low_ttv' where C_CODE='$code'";
			// echo $sql;
			// echo "<br>";
			$db->update($member_table,$sql);

		}
		// exit;

	
		
		$sql = "C_JIK_IN='0',c_jik3date='$today' where c_code>'0' and c_date='$su_edate'";
		$db->update($userinfo, $sql);
		
		$sql = "C_JIK_IN='0',C_JIK3_DATE='$today' where C_CODE>'0'";
		$db->update($member_table,$sql);

		/*

		$db->get("select * from $member_table where C_JIK2>1 and C_JIK3 =0", $rs, $rn);

		// print_r($rs);exit;
		$totla_sum = 0;
		for($i=0;$i<$rn;$i++)
		{
			$code		= $rs[$i]['C_CODE'];
			
			$id			= $rs[$i]['C_ID'];
			$c_c_code	= $rs[$i]['C_C_CODE'];
			

			$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate' order by c_date desc",$cs,$cn);

			$total_my = $cs[0]['c_mysell']+$cs[0]['c_cosell']+$cs[0]['c_pssell']+$cs[0]['c_pscosell']+$cs[1]['c_mysell']+$cs[1]['c_cosell']+$cs[1]['c_pssell']+$cs[1]['c_pscosell']+$cs[2]['c_mysell']+$cs[2]['c_cosell']+$cs[2]['c_pssell']+$cs[2]['c_pscosell'];

			$low_ttv=$total_my+$cs[0]['c_teamsell'];
			
			//멤버쉽
			$db->get("select * from $member_table where C_C_CODE='$code' and C_JIK2>0 and C_DIV=0",$cs,$cn);

			//소비자
			$db->get("select * from $member_table where C_C_CODE='$code' and C_JIK>0 and C_DIV=1",$cs1,$cn1);
			
			if ($cn >= 5 && $total_my >= 30000000 && $low_ttv >= 30000000)
			{
				
				$sql = "c_jik3=1,c_jik3date='$today' where c_code='$code' and c_date='$su_edate'";
				$db->update($userinfo, $sql);
				
				$sql = "C_JIK3='1', C_JIK3_DATE='$today' where C_CODE='$code'";
				$db->update($member_table,$sql);
				
				$jik = 1;
				if ($c_c_code != "")
				{
					
					$db->get("select * from $board_type where c_code='$c_c_code'",$ccs,$ccn);
					$c_id=$id;
					if ($ccn > 0) {
						$board_up_idx = $ccs[0]['idx'];
						$dep = $ccs[0]['c_dep'];
						
						$input_dep = $dep +1;
						include "board_add.php";
					}
					else {
					
						include "find_cc_board.php";
						$db->get("select * from $board_type where idx='$board_up_idx'",$ccs,$ccn);
						$dep = $ccs[0]['c_dep'];
						$input_dep = $dep +1;

						include "board_add.php";
					}
				}
			
			
			}

		}	
		

		$db->get("select * from $member_table where C_JIK3='1'",$rs,$rn);
		$fields = "C_LOW_JIK1";
		

		$sql = "$fields = 0  where C_CODE>0";
		$db->update($member_table, $sql);

		for($i=0;$i<$rn;$i++)
		{
			$code		= $rs[$i]['C_CODE'];
			$id			= $rs[$i]['C_ID'];
			$c_c_code	= $rs[$i]['C_C_CODE'];


			include "low_acc_jik4.php";
		}

		$db->get("select * from $member_table where C_JIK2>2 and C_JIK3 < 2 and C_LOW_JIK1 >= 4", $rs, $rn);

		$totla_sum = 0;
		for($i=0;$i<$rn;$i++)
		{
			$code		= $rs[$i]['C_CODE'];
			$id			= $rs[$i]['C_ID'];

			$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate' order by c_date desc",$cs,$cn);

			$total_my = $cs[0]['c_mysell']+$cs[0]['c_cosell']+$cs[0]['c_pssell']+$cs[0]['c_pscosell']+$cs[1]['c_mysell']+$cs[1]['c_cosell']+$cs[1]['c_pssell']+$cs[1]['c_pscosell']+$cs[2]['c_mysell']+$cs[2]['c_cosell']+$cs[2]['c_pssell']+$cs[2]['c_pscosell'];

			$low_ttv=$total_my+$cs[0]['c_teamsell'];

			if ($total_my >= 20000000 && $low_ttv >= 120000000)
			{
				$sql = "c_jik3=2,c_jik3date='$today' where c_code='$code' and c_date='$su_edate'";
				$db->update($userinfo, $sql);
				
				$sql = "C_JIK3='2',C_JIK3_DATE='$today' where C_CODE='$code'";
				$db->update($member_table,$sql);
			
				$sql = "C_JIK3='2' where C_CODE='$code'";
				$db->update($board_type,$sql);
			}
		}


		$db->get("select * from $member_table where C_JIK3='2'",$rs,$rn);
		$fields = "C_LOW_JIK2";

		$sql = "$fields = 0  where C_CODE>0";
		$db->update($member_table, $sql);

		for($i=0;$i<$rn;$i++)
		{
			$code		= $rs[$i]['C_CODE'];
			$id			= $rs[$i]['C_ID'];
			$c_c_code	= $rs[$i]['C_C_CODE'];


			include "low_acc_jik4.php";
		}

		$db->get("select * from $member_table where C_JIK2 >2 and C_JIK3=2 and C_LOW_JIK2 >= 3", $rs, $rn);


		$totla_sum = 0;
		for($i=0;$i<$rn;$i++)
		{
			$code		= $rs[$i]['C_CODE'];
			$id			= $rs[$i]['C_ID'];

			$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate' order by c_date desc",$cs,$cn);

			$total_my = $cs[0]['c_mysell']+$cs[0]['c_cosell']+$cs[0]['c_pssell']+$cs[0]['c_pscosell']+$cs[1]['c_mysell']+$cs[1]['c_cosell']+$cs[1]['c_pssell']+$cs[1]['c_pscosell']+$cs[2]['c_mysell']+$cs[2]['c_cosell']+$cs[2]['c_pssell']+$cs[2]['c_pscosell'];

			$low_ttv=$total_my+$cs[0]['c_teamsell'];

			if ($total_my >= 10000000 && $low_ttv >= 400000000)
			{
				$sql = "c_jik3=3,c_jik3date='$today' where c_code='$code' and c_date='$su_edate'";
				$db->update($userinfo, $sql);
				
				$sql = "C_JIK3='3',C_JIK3_DATE='$today' where C_CODE='$code'";
				$db->update($member_table,$sql);
			
				$sql = "C_JIK3='3' where C_CODE='$code'";
				$db->update($board_type,$sql);
			}
		}

		*/


	$sql = "c_date	='$today',
			c_title	='Team',
			calc_date	='".$sdate." ~ ".$edate."'";
	$db->insert("calc_list", $sql);
	
	js("alert('정산되었습니다.');location.replace('main.php?menu=5&sub_menu=1');");

	}
?>