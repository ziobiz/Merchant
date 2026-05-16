<?
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/php_function.php"; 
	
	$ip = $_SERVER['REMOTE_ADDR'];


	if($ip!="220.123.234.23" && $ip!="16.162.61.56"){

		$request_uri = $_SERVER['REQUEST_URI'];
		$history="history";
		$sql = "c_ip	='$ip',
		c_date	='".date("Y-m-d H:i:s")."',
		c_id	='auto',
		c_url	='1234567890'";
		$db->insert($history, $sql);
		exit;
	}
	
	
	$pay_date = date("Y-m-d");

	$sdate = date("Y-m-d", strtotime("-1 day".$pay_date))." 00:00:00";
	$edate = date("Y-m-d", strtotime("-1 day".$pay_date))." 23:59:59";


	if($pay_date=="0000-00-00"){
		//js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}

	$db->get("select * from calc_list where c_date ='$pay_date' and c_title='Recommend'", $checks, $checkn);
	
	if ( $checkn > 0)
	{
		//js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
	
	}
	else 
	{



		$db->get("select * from $su_list", $infos, $infon);

		$rtt_price=$infos[0]['c_price'];
		
		$s_calc = $pay_date;
		$db->get("select * from $sell_table where c_state1='Active' and c_state!='injung' and c_date between '$sdate' and '$edate'", $sus, $sun);


		for($i=0;$i<$sun;$i++)
		{
			$code = $sus[$i]['c_code'];
			$cash = $sus[$i]['c_cash'];
			$pay_id  = $sus[$i]['c_id'];
			$pv = $sus[$i]['c_cash'];

			$db->get("select C_C_CODE from $member_table where C_CODE='$code'", $custs1, $custn1);
			$c_c_code = $custs1[0]['C_C_CODE'];

			if ($c_c_code != "")
			{

				$db->get("select C_ID,C_JIK,C_C_CODE,C_C_CNT from $member_table where C_CODE='$c_c_code'", $custs, $custn);
				$su_id = $custs[0]['C_ID'];
				$jik		= $custs[0]['C_JIK'];
				$c_cnt = $custs[0]['C_C_CNT'];

				if ($c_c_code == "" ) break; 

				$db->get("select sum(c_cash) as total from $sell_table where c_code='$c_c_code' and c_state1='Active'", $sells, $selln);

				if ($sells[0]['total'] == 0){ 
					$c_c_code = $custs[0]['C_C_CODE'];
					continue;

				}
				
				
				$per=0.1;
				
				
				$matching_value = floor(($pv*$per/$rtt_price)*1000000)/1000000;


				
				$real_value=$matching_value;
			
				
				

					//1
				
					$sql = "c_code		='$c_c_code',
							c_id		='$su_id',
							c_cash      ='$pv',
							c_point		='$matching_value',
							sil			='$real_value',
							c_per		='$per',
							c_date		='$pay_date',
							c_pay_id	='$pay_id',
							title_1		='Recommend Bonus',
							title_2		='DB',
							title_3		='1'";
					//echo $sql."--1<br>";
					$db->insert("su",$sql);	

					


							
			}
		}
		

	
	$sql = "c_date	='$pay_date',
			c_title	='Recommend',
			calc_date	='".$sdate." ~ ".$edate."'";
	$db->insert("calc_list", $sql);

	//js("alert('Complete.');location.replace('main.php?menu=5&sub_menu=1');");
	}
	
	
?>