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
	
	
	$today = date("Y-m-d");
	$sdate = "2021-06-01 00:00:00";

	$s_calc = date("Y-m-d", strtotime("-1 day".$today))." 00:00:00"; 
	$edate = date("Y-m-d", strtotime("-1 day".$today))." 23:59:59";

	$pay_date = $today;

	
	$db->get("select * from calc_list where c_date='$pay_date' and c_title='daily'", $checks, $checkn);

	if($today=="0000-00-00"){
		//js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}
	
	if ( $checkn > 0)
	{
		//js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	
	}
	else
	{		
		$db->get("select * from $su_list", $infos, $infon);

		$rtt_price=$infos[0]['c_price'];
		
		$db->get("select * from $sell_table where c_state !='injung' and c_state1='Active' and c_date between '$sdate' and '$edate' and c_count<200", $rs, $rn);


		for($i=0;$i<$rn;$i++)
		{
			$pv			= $rs[$i]['c_cash'];
			$code		= $rs[$i]['c_code'];
			$id			= $rs[$i]['c_id'];
			$count		= $rs[$i]['c_count'] +1;
			$idx		= $rs[$i]['idx'];
			$pay_id		= $rs[$i]['c_id'];	

			$per=0.005;
			
			
			
			

			$nvalue = floor(($pv*$per/$rtt_price)*1000000)/1000000;

		
			
			if ($nvalue > 0)
			{

				$db->get("select * from $bonus_table where c_code='$code' and title_2='CB' and c_date='$pay_date' and c_point='$idx'",$sus, $sun);
				
				if($sun==0){
				$sql = "c_code		='$code',
					c_id		='$id',
					c_cash      ='$pv',
					sil			='$nvalue',
					c_date		='$pay_date',
					title_1		='Daily Bonus',
					c_jik		='$rtt_price',
					c_per		='$per',
					title_3		='$count',
					title_2		='CB',
					c_point		='$idx',
					c_pay_id    =''";	
				
				$db->insert("su",$sql);
				$sql = "c_count = $count where idx='$idx'";
				$db->update($sell_table, $sql);
				}


			}
		}		

				

		$db->get("select * from calc_list where c_date='$pay_date' and c_title='daily'", $checks, $checkn);
		if($checkn==0){
		$sql = "c_date	='$pay_date',
				c_title	='daily',
				calc_date	='$edate'";
		$db->insert("calc_list", $sql);
		}


		//js("alert('정산되었습니다.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}
?>