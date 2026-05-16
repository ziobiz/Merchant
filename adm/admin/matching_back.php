<?
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/php_function.php"; 
	
	
	$today = $_POST['date3'];
	$edate = date("Y-m-d", strtotime("-1 day".$today))." 23:59:59";

	$db->get("select * from calc_list where c_date='$today'and c_title='matching'", $checks, $checkn);
	

	$s_calc = '2020-07-19';


	$db->get("select * from $bonus_table where c_date='$s_calc' and title_2	='CB' and c_pay_id!='injung'",$sus, $sun);



	for($i=0;$i<$sun;$i++)
	{
		$code = $sus[$i]['c_code'];
		$nvalue = $sus[$i]['sil'];
		$pay_id  = $sus[$i]['c_id'];

		$db->get("select * from $member_table where C_CODE='$code'", $custs, $custn);
		$c_c_code = $custs[0]['C_C_CODE'];

		echo $c_c_code."<br>";

		if ($c_c_code == "") break;
		if ($c_c_code != "")
			{
				
		
				$k=0;
				for($k=0;$k<100;$k++)
				{

				echo $k."<br>";
					if ($c_c_code == "" ) break; 
					$db->get("select * from $member_table where C_CODE='$c_c_code'", $custs, $custn);
					$rec_id = $custs[0]['C_ID'];
					$jik		= $custs[0]['C_JIK'];	

					

					$db->get("select sum(c_cash) as total from $sell_table where c_code='$c_c_code' and c_state='Active'", $sells, $selln);
					
					$total_cash = $sells[0]['total'] * 3;

					$db->get("select sum(sil) as total from $bonus_table where c_code='$c_c_code' and title_2!='RANK'", $suss, $susn);

					echo "select sum(sil) as total from $bonus_table where c_code='$c_c_code' and title_2!='RANK'";
					
					echo "sdlfj".$suss[0]['total']."<br>";					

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

					
					

					
					
					$c_c_code = $custs[0]['C_C_CODE'];

					//echo $c_c_code."<br>";
					
					if ($c_c_code == "" ) break; 
				} // for
			} // if
		}

		$sql = "c_date	='$today',
				c_title	='matching',
				calc_date	='$edate'";
		//$db->insert("calc_list", $sql);


		//js("alert('정산되었습니다.');location.replace('main.php?menu=5&sub_menu=1');");


?>
