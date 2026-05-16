<?
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/php_function.php"; 
	
	
	$today = $_POST['date3'];
	$edate = date("Y-m-d", strtotime("-1 day".$today))." 23:59:59";

	$db->get("select * from calc_list where c_date='$today'and c_title='matching'", $checks, $checkn);
	
	if ( $checkn > 0)
	{
		js("alert('Already.');location.replace('main.php?menu=6&sub_menu=1');");
	
	}
	else
	{

	$s_calc = $today;


	$db->get("select c_code,c_jik,c_id from $bonus_table where c_date='$s_calc' and title_2	='CB' and c_pay_id!='injung'",$sus, $sun);


	for($i=0;$i<$sun;$i++)
	{
		$code = $sus[$i]['c_code'];
		$nvalue = $sus[$i]['c_jik'];
		$pay_id  = $sus[$i]['c_id'];

		$db->get("select C_C_CODE from $member_table where C_CODE='$code'", $custs1, $custn1);
		$c_c_code = $custs1[0]['C_C_CODE'];

		if ($c_c_code == "") break;
		if ($c_c_code != "")
			{
				
		
				$k=0;
				for($k=0;$k<100;$k++)
				{


					$db->get("select C_ID,C_JIK,C_C_CODE,C_C_CNT from $member_table where C_CODE='$c_c_code'", $custs, $custn);
					$rec_id = $custs[0]['C_ID'];
					$jik		= $custs[0]['C_JIK'];	

					if ($c_c_code == "" ) break; 

					$db->get("select sum(c_cash) as total from $sell_table where c_code='$c_c_code' and c_state='Active'", $sells, $selln);
					
					$total_cash = $sells[0]['total'] * 3;

					$db->get("select sum(sil) as total from $bonus_table where c_code='$c_c_code' and title_2!='RANK'", $sus1, $sun1);

					if ($sus1[0]['total'] >= $total_cash){ 
						$c_c_code = $custs[0]['C_C_CODE'];
						continue;

					}

					$per = 0;
					//echo $k."<br>";
					if ($k==0) $per = 0.5;
					else if ($k==1) $per = 0.3;
					else if ($k==2) $per = 0.1;
					else if ($k < 10) $per = 0.02;
					else if ($k < 20) $per = 0.01;
					else if ($k < 30) $per = 0.005;
					else if ($k < 50) $per = 0.003;
					else if ($k < 100) $per = 0.002;


					$matching_value = floor($nvalue * $per * 1000)/1000 ;

					
					if ($custs[0]['C_C_CNT'] >= 10 && $k < 100 && $jik > 3)
					{
						$sql_so = "c_code			='$c_c_code',
										c_id		='$rec_id',
										sil			='$matching_value',
										c_pay_id	='$pay_id',
										c_per		='$per',
										c_date		='$today',
										title_1		='Matching Bonus',
										title_3		='".($k+1)."',
										title_2	='MB'";
							$db->insert("su_test", $sql_so);

//echo $sql_so."---9<br>";

					}
					else if ($custs[0]['C_C_CNT'] >= 10 && $k < 50 && $jik > 2)
					{
						$sql_so = "c_code			='$c_c_code',
										c_id		='$rec_id',
										sil			='$matching_value',
										c_pay_id	='$pay_id',
										c_per		='$per',
										c_date		='$today',
										title_1		='Matching Bonus',
										title_3		='".($k+1)."',
										title_2	='MB'";
							$db->insert("su_test", $sql_so);
//echo $sql_so."---8<br>";

					}
					else if ($custs[0]['C_C_CNT'] >= 10 && $k < 30)
					{
						$sql_so = "c_code			='$c_c_code',
										c_id		='$rec_id',
										sil			='$matching_value',
										c_pay_id	='$pay_id',
										c_per		='$per',
										c_date		='$today',
										title_1		='Matching Bonus',
										title_3		='".($k+1)."',
										title_2	='MB'";
							$db->insert("su_test", $sql_so);

//echo $sql_so."---7<br>";

					}
					else if ($k < 20 && $custs[0]['C_C_CNT'] >= 7)
					{
					
					 
						$sql_so = "c_code	='$c_c_code',
										c_id	='$rec_id',
										sil		='$matching_value',
										c_pay_id='$pay_id',
										c_per	='$per',
										c_date	='$today',
										title_1	='Matching Bonus',
										title_3	='".($k+1)."',
										title_2	='MB'";
							$db->insert("su_test", $sql_so);

//echo $sql_so."---6<br>";
						
					}
					else if ($k < 10 && $custs[0]['C_C_CNT'] >= 5)
					{
					
					 
						$sql_so = "c_code	='$c_c_code',
										c_id	='$rec_id',
										sil		='$matching_value',
										c_pay_id='$pay_id',
										c_per	='$per',
										c_date	='$today',
										title_1	='Matching Bonus',
										title_3	='".($k+1)."',
										title_2	='MB'";
							$db->insert("su_test", $sql_so);

//echo $sql_so."---5<br>";
						
					}
					else if ($k < 6 && $custs[0]['C_C_CNT'] >= 4)
					{
					
					 
						$sql_so = "c_code	='$c_c_code',
										c_id	='$rec_id',
										sil		='$matching_value',
										c_pay_id='$pay_id',
										c_per	='$per',
										c_date	='$today',
										title_1	='Matching Bonus',
										title_3	='".($k+1)."',
										title_2	='MB'";
							$db->insert("su_test", $sql_so);

//echo $sql_so."---4<br>";
						
					}
					else if ($k < 3 && $custs[0]['C_C_CNT'] >= 3)
					{
					
					 
						$sql_so = "c_code	='$c_c_code',
										c_id	='$rec_id',
										sil		='$matching_value',
										c_pay_id='$pay_id',
										c_per	='$per',
										c_date	='$today',
										title_1	='Matching Bonus',
										title_3	='".($k+1)."',
										title_2	='MB'";
							$db->insert("su_test", $sql_so);
//echo $sql_so."---3<br>";

						
					}
					else if ($k < 2 && $custs[0]['C_C_CNT'] >= 2)
					{
					
					 
						$sql_so = "c_code	='$c_c_code',
										c_id	='$rec_id',
										sil		='$matching_value',
										c_pay_id='$pay_id',
										c_per	='$per',
										c_date	='$today',
										title_1	='Matching Bonus',
										title_3	='".($k+1)."',
										title_2	='MB'";
							$db->insert("su_test", $sql_so);

//echo $sql_so."---2<br>";
						
					}
					else if ($k < 1 && $custs[0]['C_C_CNT'] > 0)
					{
					
						$sql_so = "c_code	='$c_c_code',
										c_id	='$rec_id',
										sil		='$matching_value',
										c_pay_id='$pay_id',
										c_per	='$per',
										c_date	='$today',
										title_1	='Matching Bonus',
										title_3	='".($k+1)."',
										title_2	='MB'";

//echo $sql_so."---1<br>";
							$db->insert("su_test", $sql_so);
					}


					
					
					$c_c_code = $custs[0]['C_C_CODE'];
					
					if ($c_c_code == "" ) break; 
				} // if
			} // for
}// for

		$sql = "c_date	='$today',
				c_title	='matching',
				calc_date	='$edate'";
		$db->insert("calc_list", $sql);


		js("alert('정산되었습니다.');location.replace('main.php?menu=5&sub_menu=1');");

}
?>
