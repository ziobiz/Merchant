<?
	include "com.php";
	$sdate = $_POST['date']." 00:00:00";
	$edate = $_POST['date']." 23:59:00";

	$db->get("select * from center order by idx", $centers, $centern);
	
	$db->get("select * from money_upgrade where c_date between '$sdate' and '$edate'", $moneys, $moneyn);
	
	$date = $_POST['date']." 23:59:00";

	for ($c=0;$c< $centern; $c++)
	{
		$name = $centers[$c][name];
		$total_center = 0;
		for ($i=0;$i<$moneyn;$i++)
		{
			$code = $moneys[$i][c_code];
			$db->get("select * from cust_member where C_CODE='$code'", $custs, $custn);
			
			if ($custs[0][C_JISA] == $name)
			{
				$total_center = $total_center+ $moneys[$i][c_cash];
			}	
		}
		
		echo $total_center." / ".$name."<br>";
		if ($total_center > 0){
			$center_su = $total_center * 0.05;
			
			$cust_id =  $centers[$c][c_charge];
			
			if ($cust_id != "")
			{
			$db->get("select * from cust_member where C_ID='$cust_id'", $jisas, $jisan);
			
			$sql = "c_code	='".$jisas[0][C_CODE]."',
					c_id	='".$jisas[0][C_ID]."',
					sil		='$center_su',
					c_date	='$date',
					c_type = 'payment',
					title_1	='Master Code',
					title_2	='CT'";
					
			$db->insert('su', $sql);
			}
		}
	}


	$sql = "c_date	='$date',
			c_title	='Center',
			calc_date	='".$sdate." ~ ".$edate."'";
	$db->insert("calc_list", $sql);

	js("alert('정산되었습니다.');location.replace('main.php?menu=6&sub_menu=1');");

?>