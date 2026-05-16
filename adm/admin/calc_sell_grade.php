<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

ini_set('memory_limit','-1');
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

	$today = $_POST['date1'];
		
		


	$pay_date = $today;


	
	
	
	$db->get("select * from calc_list where c_date='$pay_date' and c_title='daily'", $checks, $checkn);

	if($today=="0000-00-00"){
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}
	
	if ( $checkn > 0)
	{
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
	
	}
	else 
	{
	
		$days = explode("-",$today);
		// print_r($days);exit;
		$sdate1 = date("Y-m-d", strtotime("-1 day".$today))." 00:00:00";
		$edate1 = date("Y-m-d", strtotime("-1 day".$today))." 23:59:59";

		if($day[2]=="01"){
			$sdate = date("Y-m", strtotime("-1 month".$today))."-01 00:00:00";
			$edate = date("Y-m-d", strtotime("-1 day".$today))." 23:59:59";
		}else{
			$sdate = date("Y-m", strtotime("-1 day".$today))."-01 00:00:00";
			$edate = date("Y-m-d", strtotime("-1 day".$today))." 23:59:59";
		}
		

	
		
		if ($days[2] == "01"){
			$su_sdate = date("Y-m", strtotime("-3 month".$pay_date))."-01";
			$su_edate = date("Y-m", strtotime("-1 month".$pay_date))."-01";
		}else{
			$su_sdate = date("Y-m", strtotime("-2 month".$pay_date))."-01";
			$su_edate = date("Y-m", strtotime($pay_date))."-01";
		}

	

		if ($days[2] == "02")
		{			
			// echo "select * from $cust_member where C_CODE>0";exit;
			$db->get("select * from $cust_member where C_CODE>0", $rs, $rn);
			// print_r($rs);exit;
			for($i=0;$i<$rn;$i++){
				$code=$rs[$i]['C_CODE'];
				$id=$rs[$i]['C_ID'];	

			
				$db->get("select * from $userinfo where c_code='$code' and c_date='$su_edate'", $sus, $sun);
				// echo "select * from $userinfo where c_code='$code' and c_date='$su_edate'";exit;
				if($sun==0){
					$sql = "c_code		='$code',
						c_id		='$id',
						c_date			='$su_edate'";
						// echo $sql;exit;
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
			}
		}

		
		$asdate = date("Y-m")."-01 00:00:00";
		$aedate = date("Y-m-t")." 23:59:59";

	

		$db->get("select * from $cust_member where C_CODE>0", $rs, $rn);

		for($i=0;$i<$rn;$i++){
			$code=$rs[$i]['C_CODE'];
			$id=$rs[$i]['C_ID'];

			$active=0;
	
			$ssdate = date("Y-m-d", strtotime("-2 month".$sdate))." 00:00:00";
			$eedate = date("Y-m-t", strtotime($sdate))." 23:59:59";


			$db->get("select sum(c_pv) as total from $sell_table where c_code='$code' and c_state1='Active' and c_date between '$ssdate' and '$eedate'", $sells, $selln);

			if($sells[0]['total']>=30000){
				$active=1;
			}

		
			$db->get("select * from $userinfo where c_code='$code' and c_date='$su_edate'", $sus, $sun);

			if($sun==1){
				$db->get("select * from $board_type where c_code='$code'", $bs, $bn);
				$b_c_jik3 = $bs[0]["c_jik3"];
				if($b_c_jik3 == ""){
					$b_c_jik3=0;
				}

				$sql = "c_mysell=0,c_pssell=0,c_cosell=0,c_pscosell=0,c_teamsell=0,c_jik2=0,c_jik2date='0000-00-00',c_jik3='$b_c_jik3',c_jik3date='0000-00-00',c_active='$active',c_low='0'  where c_code='$code' and c_date='$su_edate'";

				//echo $sql."<br>";
				$db->update($userinfo, $sql);

				$sql = "C_ACTIVE='$active'  where C_CODE='$code'";
				$db->update($cust_member, $sql);
			}
			
		}

		$db->get("select * from $sell_table where c_state !='injung' and c_date between '$sdate' and '$edate'", $rs, $rn);
		
		// echo "select * from $sell_table where c_state !='injung' and c_date between '$sdate' and '$edate'";exit;

		for($i=0;$i<$rn;$i++)
		{
			$pv			= $rs[$i]['c_pv'];
			$code		= $rs[$i]['c_code'];
			$product		= $rs[$i]['c_product'];

			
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

		////////////////////////////////////////////////////////////////////////////////////
		// 팀실적 올리기
		////////////////////////////////////////////////////////////////////////////////////

		//1일 직급 정산
		if ($days[2] == "01"){
		
			$db->get("select * from $member_table where C_JIK2>2 and C_JIK_IN =0", $rs, $rn);

			// print_r($rs);exit;
			$totla_sum = 0;
			for($i=0;$i<$rn;$i++)
			{
				$code		= $rs[$i]['C_CODE'];
				
				$id			= $rs[$i]['C_ID'];
				$c_c_code	= $rs[$i]['C_C_CODE'];

				$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate' order by c_date desc",$cs,$cn);

				$total_my = $cs[0]['c_mysell']+$cs[0]['c_cosell']+$cs[0]['c_pssell']+$cs[0]['c_pscosell']+$cs[1]['c_mysell']+$cs[1]['c_cosell']+$cs[1]['c_pssell']+$cs[1]['c_pscosell']+$cs[2]['c_mysell']+$cs[2]['c_cosell']+$cs[2]['c_pssell']+$cs[2]['c_pscosell'];

				$total_my2 = $cs[0]['c_mysell']+$cs[1]['c_mysell']+$cs[2]['c_mysell']+$cs[0]['c_cosell']+$cs[1]['c_cosell']+$cs[2]['c_cosell'];

				$low_ttv=$total_my+$cs[0]['c_teamsell'];
				
				//멤버쉽
				$db->get("select * from $member_table where C_C_CODE='$code' and C_JIK2>0 and C_DIV=0",$cs,$cn);

				//소비자
				$db->get("select * from $member_table where C_C_CODE='$code' and C_JIK>0 and C_DIV=1",$cs1,$cn1);

				if ($cn >= 2 && $total_my >= 30000000 && $low_ttv >= 30000000)
				{

					$db->get("select * from $member_table where C_C_CODE='$code'", $lows, $lown);
					for($j=0;$j<$rn;$j++){
						$code=$lows[$j]['c_code'];
					
						//직추천 직급자 하부
						$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate'",$cs,$cn);
						$total_low[$j] = $cs[0]['c_low']+$cs[1]['c_low']+$cs[2]['c_low'];
					}

					rsort($total_low);	

					$low_acc_pv = 0;
					
					for($c=1;$c < count($total_low);$c++){
						$low_acc_pv = $low_acc_pv + $total_low[$c];
					}

					
					
					if($low_acc_pv+$total_my2>=15000000){

						$sql = "C_JIK_IN=1,c_jik3date='$today' where c_code='$code' and c_date='$su_edate'";
						$db->update($userinfo, $sql);
						
						$sql = "C_JIK_IN='1', C_JIK3_DATE='$today' where C_CODE='$code'";
						$db->update($member_table,$sql);
					}
				
				}

			}	

			$db->get("select * from $member_table where (C_JIK_IN='1' or C_JIK3 ='1')",$rs,$rn);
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

			$db->get("select * from $member_table where C_JIK2>2 and C_JIK_IN=1 and C_LOW_JIK1 >= 4", $rs, $rn);

			$totla_sum = 0;
			for($i=0;$i<$rn;$i++)
			{
				$code		= $rs[$i]['C_CODE'];
				$id			= $rs[$i]['C_ID'];

				$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate' order by c_date desc",$cs,$cn);

				$total_my = $cs[0]['c_mysell']+$cs[0]['c_cosell']+$cs[0]['c_pssell']+$cs[0]['c_pscosell']+$cs[1]['c_mysell']+$cs[1]['c_cosell']+$cs[1]['c_pssell']+$cs[1]['c_pscosell']+$cs[2]['c_mysell']+$cs[2]['c_cosell']+$cs[2]['c_pssell']+$cs[2]['c_pscosell'];

				$low_ttv=$total_my+$cs[0]['c_teamsell'];

				//if ($total_my >= 20000000 && $low_ttv >= 120000000)
				if ($low_ttv >= 120000000)
				{
					$sql = "C_JIK_IN=2,c_jik3date='$today' where c_code='$code' and c_date='$su_edate'";
					$db->update($userinfo, $sql);
					
					$sql = "C_JIK_IN='2',C_JIK3_DATE='$today' where C_CODE='$code'";
					$db->update($member_table,$sql);
				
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

			$db->get("select * from $member_table where C_JIK2 >2 and C_JIK_IN=2 and C_LOW_JIK2 >= 3", $rs, $rn);


			$totla_sum = 0;
			for($i=0;$i<$rn;$i++)
			{
				$code		= $rs[$i]['C_CODE'];
				$id			= $rs[$i]['C_ID'];

				$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate' order by c_date desc",$cs,$cn);

				$total_my = $cs[0]['c_mysell']+$cs[0]['c_cosell']+$cs[0]['c_pssell']+$cs[0]['c_pscosell']+$cs[1]['c_mysell']+$cs[1]['c_cosell']+$cs[1]['c_pssell']+$cs[1]['c_pscosell']+$cs[2]['c_mysell']+$cs[2]['c_cosell']+$cs[2]['c_pssell']+$cs[2]['c_pscosell'];

				$low_ttv=$total_my+$cs[0]['c_teamsell'];

				//if ($total_my >= 10000000 && $low_ttv >= 400000000)
				if ($low_ttv >= 400000000)
				{
					$sql = "C_JIK_IN=3,c_jik3date='$today' where c_code='$code' and c_date='$su_edate'";
					$db->update($userinfo, $sql);
					
					$sql = "C_JIK_IN='3',C_JIK3_DATE='$today' where C_CODE='$code'";
					$db->update($member_table,$sql);
				}
			}
		
		}


		### 회원 jik, jik2 정리

		$sql = "c_jik1_1count=0,c_jik1_2count=0,c_jik1_3count=0,c_jik2_1count=0,c_jik2_2count=0,c_jik2_3count=0  where  c_date='$su_edate'";
		$db->update($userinfo, $sql);
	
		$db->get("select * from $cust_member where C_SERIAL>'0'", $rs, $rn);

		for($i=0;$i<$rn;$i++)
		{
			$code=$rs[$i]['code'];
			$cjik = $rs[$i]['C_JIK'];
			$cjik2 = $rs[$i]['C_JIK2'];
			$cjik3 = $rs[$i]['C_JIK3'];

			//echo $cjik."/".$cjik2."<br>";
	
	
			$up_code = $rs[$i]['C_C_CODE'];
			
			$check_low = 1;
			

			while ($check_low) {
				$sql = '';
				$db->get("select * from $member_table where C_CODE='$up_code' ", $lows2, $lown2);

				$jik1=0;
				$jik2=0;
				$jik3=0;
				$jik21=0;
				$jik22=0;
				$jik23=0;
				if($cjik=="0"){
					$jik1=1;
				}
				if($cjik=="1"){
					$jik2=1;
				}
				if($cjik=="2"){
					$jik3=1;
				}
				if($cjik2=="1"){
					$jik21=1;
				}
				if($cjik2=="2"){
					$jik22=1;
				}
				if($cjik2=="3"){
					$jik23=1;
				}
				
				
				$sql = "c_jik1_1count=c_jik1_1count+$jik1,c_jik1_2count=c_jik1_2count+$jik2,c_jik1_3count=c_jik1_3count+$jik3,c_jik2_1count=c_jik2_1count+$jik21,c_jik2_2count=c_jik2_2count+$jik22,c_jik2_3count=c_jik2_3count+$jik23  where c_code='$up_code' and c_date='$su_edate'";

				//echo $sql."<br>";
				$db->update($userinfo, $sql);
				

				$up_code  	= $lows2[0]['C_C_CODE'];
				
				if ($up_code == "0" || $up_code =='') 
				{
					$check_low = 0; 
					break;
				}
					
			}		

		}	
		### 회원 jik, jik2 정리

	
		$db->get("select * from calc_list where c_date='$pay_date' and c_title='daily'", $checks, $checkn);
		
		$sql = "c_date	='$pay_date',
				c_title	='daily',
				calc_date	='$edate'";
		$db->insert("calc_list", $sql);
		// echo "A";
		js("alert('정산되었습니다.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}
		
?>