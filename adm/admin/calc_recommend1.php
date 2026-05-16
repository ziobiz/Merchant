<?

	include "com.php";
	
	$pay_date =$_POST['date8'];
	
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


	$sdate = date("Y-m-d", strtotime("-15 day".$pay_date))." 00:00:00";
	$edate = date("Y-m-d", strtotime("-15 day".$pay_date))." 23:59:59";

	$su_edate = date("Y-m", strtotime($pay_date))."-01";

	$s_calc = $pay_date;
    

	if($pay_date=="0000-00-00"){
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}

	$db->get("select * from calc_list where c_date ='$pay_date' and c_title='Retail'", $checks, $checkn);
	
	if ( $checkn > 0)
	{
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
	
	}
	else 
	{

		$db->get("select * from $sell_table where c_state1='Active' and c_state!='injung' and c_date between '$sdate' and '$edate' and c_product='1'", $sus, $sun);
  

		for ($i=0;$i<$sun;$i++) {
			$code = $sus[$i]['c_code'];
			$id	  = $sus[$i]['c_id'];
			$pay_id  = $sus[$i]['c_id'];
			$pv = $sus[$i]['c_pv'];
			$order = $sus[$i]['c_order'];
	
			$user_save=$pv*0.1;

			$db->get("select C_C_CODE,C_DIV from $member_table where C_CODE='$code'", $custs1, $custn1);
	
			$div	= $custs1[0]['C_DIV'];
	
			if ($user_save>0 && $div==1) {
				$sql = "c_code		='$code',
						c_pay_id	='$pay_id',
						c_cash		='$pv',
						c_id		='$id',
						sil			='$user_save',
						c_date		='$pay_date',
						title_1		='Save Bonus',
						title_2		='SAVE',
						title_3     ='$order',
						c_state		='Pending'";
				//echo $sql."<br>";
				$db->insert("su", $sql);			
			}
	
			
	
			$lol_up_code = $custs1[0]['C_C_CODE'];
	
		
			//echo $lol_up_code."<br>";
		
			$up_code2 = $lol_up_code;
			
			$check_low1 = 1;
			
	
			while ($check_low1)
			{
				$sql = '';
				$db->get("select * from $member_table where C_CODE='$up_code2' ", $lows3, $lown3);
				$jik = $lows3[0]['C_JIK2'];
				
				if ($jik > 0){			
					$lol_up_code=$lows3[0]['C_CODE'];	
					break;	
				}
	
				$up_code2  	= $lows3[0]['C_C_CODE'];
	
				
				if ($up_code2 == "0" || $up_code2 =='') 
				{
					$check_low1 = 0; 
					break;
				}
				
			}
	
			//echo $lol_up_code."<br>";		
			
		
			$db->get("select * from $member_table where C_CODE='$lol_up_code'", $mydatas, $mydatan);
			$su_code	= $mydatas[0]['C_CODE'];
			$su_id		= $mydatas[0]['C_ID'];
			$jik    = $mydatas[0]['C_JIK2'];
			$div	= $mydatas[0]['C_DIV'];
	
			// echo $div;
	
			$lol_cash=0;
			$lol_save=0;
			if($div==0){
				$lol_cash=$pv*0.15;
				$lol_save=$pv*0.15;
			}
	
			if ($lol_cash>0 && $jik>0 ) {

				$db->get("select * from $userinfo where c_code='$su_code' and c_date<='$su_edate' order by idx desc", $sus1, $sun1);

				if($sus1[0]['c_active']==1){
					$c_title="DB";
				}else{
					$c_title="SAVE";
				}

				$sql = "c_code		='$su_code',
						c_pay_id	='$pay_id',
						c_cash		='$pv',
						c_id		='$su_id',
						sil			='$lol_cash',
						c_date		='$pay_date',
						title_1		='Recommend Bonus',
						title_2		='$c_title',
						title_3     ='$order',
						c_state		='Pending'";
				//echo $sql."<br>";
				$db->insert("su", $sql);
			}
	
			if ($lol_save>0 && $jik>0 ) {
				$sql = "c_code		='$su_code',
						c_pay_id	='$pay_id',
						c_cash		='$pv',
						c_id		='$su_id',
						sil			='$lol_save',
						c_date		='$pay_date',
						title_1		='Save Bonus',
						title_2		='SAVE',
						title_3     ='$order',
						c_state		='Pending'";
				 //echo $sql."<br>";
				$db->insert("su", $sql);			
			}
	
	
			$db->get("select C_C_CODE from $member_table where C_CODE='$code'", $custs1, $custn1);
	
			$lol_up_code = $custs1[0]['C_C_CODE'];
			$db->get("select * from $member_table where C_CODE='$lol_up_code'", $mydatas, $mydatan);
			$su_code	= $mydatas[0]['C_CODE'];
			$su_id		= $mydatas[0]['C_ID'];
			$jik    = $mydatas[0]['C_JIK2'];
			$div	= $mydatas[0]['C_DIV'];
	
			// echo $div;
	
			$lol_cash=0;
			$lol_save=0;
			if($div==1){
				$lol_cash=0;
				$lol_save=$pv*0.1;
				$jik=1;
			
				$db->get("select * from $sell_table where c_state1='Active' and c_state!='injung' and c_code ='$su_code' ", $sess, $sesn);
				if($sesn == 0){
					$lol_cash=0;
					$lol_save=0;
					$jik=0;
				}
			}
	
	
			if ($lol_save>0 && $jik>0 ) {
				$sql = "c_code		='$su_code',
						c_pay_id	='$pay_id',
						c_cash		='$pv',
						c_id		='$su_id',
						sil			='$lol_save',
						c_date		='$pay_date',
						title_1		='Save Bonus',
						title_2		='SAVE',
						title_3     ='$order',
						c_state		='Pending'";
				 //echo $sql."<br>";
				$db->insert("su", $sql);			
			}
	
				  
			
		}

    $sql = "c_date	='$pay_date',
			c_title	='Retail',
			calc_date	='".$sdate." ~ ".$edate."'";
    $db->insert("calc_list", $sql);
// exit;
    js("alert('Complete.');location.replace('main.php?menu=5&sub_menu=1');");
}
	
?>