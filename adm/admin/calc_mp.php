<?
	include "com.php";
	
	$pay_date =$_POST['date2'];

	$sdate = date("Y-m-d", strtotime("-1 day".$pay_date))." 00:00:00";
	$edate = date("Y-m-d", strtotime("-1 day".$pay_date))." 23:59:59";

	$sdate1 = date("Y-m-d", strtotime("-3 month".$pay_date))." 00:00:00";


	$db->get("select * from calc_list where c_date ='$pay_date' and c_title='MP'", $checks, $checkn);
	
	if ( $checkn > 0)
	{
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
	
	}
	else 
	{

	
	//레벨초기화
	$db->get("select * from $member_table where C_JIK=3", $jiks, $jikn);
		for ($i=0;$i<$jikn;$i++)
		{
			$code	= $jiks[$i]['C_CODE'];
			$db->get("select sum(c_cash) as total from $sell_table  where c_code = '$code'"  ,$moneys_all,$moneyn_all);


			if($moneys_all[0]['total'] >= "20000000") $type="3";
			else if($moneys_all[0]['total'] >= "3000000") $type="2";
			else if($moneys_all[0]['total'] >= "500000") $type="1";

			
			//레벨업데이트
			$sql = "C_JIK='$type' where C_CODE='$code'";
			$db->update($member_table, $sql);
		}
	


	
	//최근 3개월누적
	$sql = "C_C_MON = 0 where C_CODE>0";
	$db->update($member_table, $sql);

	$db->get("select * from $member_table where C_JIK=2", $jiks, $jikn);
	
		for ($i=0;$i<$jikn;$i++)
		{
			$c_code	= $jiks[$i]['C_CODE'];
			$db->get("select * from $member_table where c_c_code='$code' ", $lows, $lown);

			for($j=0;$j<$lown;$j++){
				$code=$lows[$j]['C_CODE'];
				$db->get("select sum(c_cash) as total from $sell_table where c_code='$code' and c_date between '$sdate1' and '$edate' and c_state !='injung'", $sells, $selln);
				$cash=$sells[0]['total'];

				if($cash>0){
					$sql = "C_C_MON = C_C_MON + $cash where C_CODE='$c_c_code'";
					$db->update($member_table, $sql);	
				}
			}

		}

	$db->get("select * from $member_table where C_C_MON >= 30000000 and C_JIK=2", $jik1s, $jik1n);
	
		for ($i=0;$i<$jik1n;$i++)
		{
			$code	= $jik1s[$i]['C_CODE'];
			$jik	= $jik1s[$i]['C_JIK'];
			$low	= $jik1s[$i]['C_C_MON'];

			if($jik=="2" && $low>='30000000'){			
				$sql = "C_JIK='3' where c_code='$code'";
				$db->update($member_table, $sql);
			}

		}


	



	$sql = "c_date	='$pay_date',
			c_title	='MP',
			calc_date	='".$sdate1." ~ ".$edate."'";
	$db->insert("calc_list", $sql);

	js("alert('Complete.');location.replace('main.php?menu=5&sub_menu=1');");
	}
	
?>