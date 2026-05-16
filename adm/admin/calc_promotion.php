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
	$pay_date =$_POST['date7'];

	$yoil = date("d",strtotime($pay_date));

	$db->get("select * from calc_list where c_date ='$pay_date' and c_title='promotion'", $checks, $checkn);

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


	$su_edate = date("Y-m", strtotime("-1 month".$pay_date))."-01";
	$su_sdate = date("Y-m", strtotime("-3 month".$pay_date))."-01";

	//C_PV_TA1 직급 빠진 산하실적  / C_PV_M4 는 3개월전 내 실적 



	
	//echo $su_sdate."/".$su_edate."<br>";
	
	$db->get("select * from $member_table  where  C_JIK2>1 and C_JIK3=0", $jiks1, $jikn1);

	for($i=0;$i<$jikn1;$i++)
	{
		$ccode	= $jiks1[$i]['C_CODE'];
		$id		= $jiks1[$i]['C_ID'];
		$jik	= $jiks1[$i]['C_JIK3'];

		$db->get("select * from $member_table where C_C_CODE='$ccode'", $rs, $rn);

		$total_low=[];
		
		for($j=0;$j<$rn;$j++){
			$code=$rs[$j]['C_CODE'];
		
			//직추천 직급자 하부
			$db->get("select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate'",$cs,$cn);
			//echo "select * from $userinfo where c_code='$code' and c_date between '$su_sdate' and '$su_edate'"."<br>";
			$total_my = $cs[0]['c_mysell']+$cs[1]['c_mysell']+$cs[2]['c_mysell'];
			$total_my = 0;
			$total_low[$j] = $total_my+$cs[0]['c_low']+$cs[1]['c_low']+$cs[2]['c_low'];
		}

		rsort($total_low);

		$low_acc_pv=0;

		for($c=1;$c < count($total_low);$c++){
			$low_acc_pv = $low_acc_pv + $total_low[$c];
		}

		$db->get("select sum(c_pv) as total from $sell_table where c_code='$ccode' and c_state !='injung'", $sells, $selln);

		//echo $ccode."<br>";
		//echo var_dump($total_low)."<br>";
		//echo $sells[0]['total']."<br>";
		//echo $low_acc_pv."<br>";

		$low_acc_pv=$low_acc_pv+$sells[0]['total'];
		//echo $low_acc_pv."<br>";

		$cash=0;
		$save=0;
		

		if($low_acc_pv>=15000000){
			$cash1=300000;
			$cash2=200000;
			$cash3=100000;

			if($cash1>0){

				$sql = "c_code		='$ccode',
						c_id		='$id',
						c_cash		='$low_acc_pv',
						sil			='$cash1',
						c_jik		='$jik',
						c_date		='$pay_date',
						title_1		='Promotion Bonus',
						title_2		='PRO',
						title_3		='3',
						c_state		='Pending'";
						//echo $sql."<br>";
				$db->insert("su",$sql);	

				$sql = "c_code		='$ccode',
						c_id		='$id',
						c_cash		='$low_acc_pv',
						sil			='$cash1',
						c_jik		='$jik',
						c_date		='$pay_date',
						title_1		='Promotion Bonus',
						title_2		='SAVE',
						title_3		='3',
						c_state		='Pending'";
						//echo $sql."<br>";
				$db->insert("su",$sql);			

			}
			if($cash2>0){

				$sql = "c_code		='$ccode',
						c_id		='$id',
						c_cash		='$low_acc_pv',
						sil			='$cash2',
						c_jik		='$jik',
						c_date		='$pay_date',
						title_1		='Promotion Bonus',
						title_2		='PRO',
						title_3		='2',
						c_state		='Pending'";
						//echo $sql."<br>";
				$db->insert("su",$sql);	

				$sql = "c_code		='$ccode',
						c_id		='$id',
						c_cash		='$low_acc_pv',
						sil			='$cash2',
						c_jik		='$jik',
						c_date		='$pay_date',
						title_1		='Promotion Bonus',
						title_2		='SAVE',
						title_3		='2',
						c_state		='Pending'";
						//echo $sql."<br>";
				$db->insert("su",$sql);				

			}
			if($cash3>0){

				$sql = "c_code		='$ccode',
						c_id		='$id',
						c_cash		='$low_acc_pv',
						sil			='$cash3',
						c_jik		='$jik',
						c_date		='$pay_date',
						title_1		='Promotion Bonus',
						title_2		='PRO',
						title_3		='1',
						c_state		='Pending'";
						//echo $sql."<br>";
				$db->insert("su",$sql);		

				$sql = "c_code		='$ccode',
						c_id		='$id',
						c_cash		='$low_acc_pv',
						sil			='$cash3',
						c_jik		='$jik',
						c_date		='$pay_date',
						title_1		='Promotion Bonus',
						title_2		='SAVE',
						title_3		='1',
						c_state		='Pending'";
						//echo $sql."<br>";
				$db->insert("su",$sql);				

			}
		}else if($low_acc_pv>=10000000){
			$cash2=200000;
			$cash3=100000;
			
			if($cash2>0){

				$sql = "c_code		='$ccode',
						c_id		='$id',
						c_cash		='$low_acc_pv',
						sil			='$cash2',
						c_jik		='$jik',
						c_date		='$pay_date',
						title_1		='Promotion Bonus',
						title_2		='PRO',
						title_3		='2',
						c_state		='Pending'";
						//echo $sql."<br>";
				$db->insert("su",$sql);		

				$sql = "c_code		='$ccode',
						c_id		='$id',
						c_cash		='$low_acc_pv',
						sil			='$cash2',
						c_jik		='$jik',
						c_date		='$pay_date',
						title_1		='Promotion Bonus',
						title_2		='SAVE',
						title_3		='2',
						c_state		='Pending'";
						//echo $sql."<br>";
				$db->insert("su",$sql);					

			}
			if($cash3>0){

				$sql = "c_code		='$ccode',
						c_id		='$id',
						c_cash		='$low_acc_pv',
						sil			='$cash3',
						c_jik		='$jik',
						c_date		='$pay_date',
						title_1		='Promotion Bonus',
						title_2		='PRO',
						title_3		='1',
						c_state		='Pending'";
						//echo $sql."<br>";
				$db->insert("su",$sql);		

				$sql = "c_code		='$ccode',
						c_id		='$id',
						c_cash		='$low_acc_pv',
						sil			='$cash3',
						c_jik		='$jik',
						c_date		='$pay_date',
						title_1		='Promotion Bonus',
						title_2		='SAVE',
						title_3		='1',
						c_state		='Pending'";
						//echo $sql."<br>";
				$db->insert("su",$sql);				

			}
		}else if($low_acc_pv>=5000000){
			$cash3=100000;

			if($cash3>0){

				$sql = "c_code		='$ccode',
						c_id		='$id',
						c_cash		='$low_acc_pv',
						sil			='$cash3',
						c_jik		='$jik',
						c_date		='$pay_date',
						title_1		='Promotion Bonus',
						title_2		='PRO',
						title_3		='1',
						c_state		='Pending'";
						//echo $sql."<br>";
				$db->insert("su",$sql);	

				$sql = "c_code		='$ccode',
						c_id		='$id',
						c_cash		='$low_acc_pv',
						sil			='$cash3',
						c_jik		='$jik',
						c_date		='$pay_date',
						title_1		='Promotion Bonus',
						title_2		='SAVE',
						title_3		='1',
						c_state		='Pending'";
						//echo $sql."<br>";
				$db->insert("su",$sql);				

			}
		}

		
		
	}

	
//exit;
	$sql = "c_date	='$pay_date',
			c_title	='promotion',
			calc_date	='".$sdate." ~ ".$edate."'";
	$db->insert("calc_list", $sql);

	js("alert('Complete.');location.replace('main.php?menu=5&sub_menu=1');");
	}

?>