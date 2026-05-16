<?
	include "com.php";
	
	$pay_date = $_POST['date5'];


		
	$db->get("select * from calc_list where c_title='center' and c_date='$pay_date'", $checks, $checkn);
	
	$day_w=date('w',strtotime($pay_date));


	$sdate = date("Y-m-d", strtotime("-9 day".$pay_date))." 00:00:00"; 
	$edate = date("Y-m-d", strtotime("-3 day".$pay_date))." 23:59:59"; 



	
	if ($checkn > 0 )
	{
			js("alert('$sdate 센터수당은 정산되어 있습니다.');location.replace('main.php?menu=5&sub_menu=1');");
		
	}
	else if ($day_w !='3')
	{
			js("alert('정산일이 아닙니다.');location.replace('main.php?menu=5&sub_menu=1');");
	}
	else 
	{

		$db->get("select * from center order by idx", $rs, $rn);
	
		
		for($i=0;$i<$rn;$i++)
		{
			$jisa = $rs[$i]['c_name'];
			$id = $rs[$i]['c_charge'];
	
			$db->get("select * from $member_table where C_JISA='$jisa'", $custs, $custn);
			

			$jisa_total = 0;
			for($j=0;$j<$custn;$j++)
			{
				$code = $custs[$j]['C_CODE'];
				$db->get("select sum(c_cash) as total from $sell_table where c_code='$code' and c_date between '$sdate' and '$edate'", $sells, $selln);

				$jisa_total = $jisa_total + $sells[0]['total'];
			}

			//echo $jisa_total."<br>";

			$db->get("select * from $member_table where C_ID='$id'", $jisas, $jisan);


			if ($jisan > 0 && $jisa_total>0)
			{
				

				$jisa_value = $jisa_total * 0.03; 

				$sql = "c_code	='".$jisas[0]['C_CODE']."',
					c_date	='$pay_date',
					c_id	='$id',
					sil		='$jisa_value',
					title_1	='Center Bonus',
					title_2	='CENTER',
					c_point	='$jisa_total',
					title_3	='$jisa'";

					//echo $sql."<br>";

				$db->insert("su", $sql);	
			}
			
		}
		
		$sql = "c_date	='$pay_date',
				c_title	='center',
				calc_date	='".$sdate." ~ ".$edate."'";
		$db->insert("calc_list", $sql);
	
		js("alert('정산되었습니다.');location.replace('main.php?menu=5&sub_menu=1');");
		
	
	}
?>
