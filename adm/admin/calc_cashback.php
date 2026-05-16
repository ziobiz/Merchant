<?
	include "com.php"; 
	

	$today = $_POST['date1'];
	$sdate = "2022-08-01 00:00:00";


	$sdate1 = date("Y-m-d", strtotime("-1 day".$today))." 00:00:00";

	$edate = date("Y-m-d", strtotime("-1 day".$today))." 23:59:59";

	$pay_date = $today;



	
	$db->get("select * from calc_list where c_date='$pay_date' and c_title='daily'", $checks, $checkn);

	if($today=="0000-00-00"){
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}
	

	if ( $checkn > 0)
	{
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	
	}
	else
	{		
		

		$db->get("select * from $sell_table where c_state !='injung' and c_state1='Active' and c_date between '$sdate1' and '$edate'", $rs, $rn);


		for($i=0;$i<$rn;$i++)
		{
			$pv			= $rs[$i]['c_pv'];
			$code		= $rs[$i]['c_code'];
			$id			= $rs[$i]['c_id'];
			$qty		= $rs[$i]['c_qty'];
			$idx			= $rs[$i]['idx'];

			$value=$qty*1000;

			if($value>0){

				$sql = "c_code		='$code',
						c_id		='$id',
						c_cash      ='$pv',
						sil			='$value',
						c_date		='$pay_date',
						title_1		='MTV Bonus',
						title_2		='DB',
						c_point		='$idx'";	

				//echo $sql."<br>";
					
				$db->insert("su",$sql);
			}
		}
		
		$db->get("select * from $sell_table where c_state !='injung' and c_state1='Active' and c_date between '$sdate' and '$edate'", $rs, $rn);


		for($i=0;$i<$rn;$i++)
		{
			$pv			= $rs[$i]['c_pv'];
			$code		= $rs[$i]['c_code'];
			$id			= $rs[$i]['c_id'];
			$count		= $rs[$i]['c_count']+1;
			$idx			= $rs[$i]['idx'];

			$value=0;

			$value1=$pv*0.04/30;
			$value2=$pv*0.03/30;

			$value1=floor($value1*100)/100;
			$value2=floor($value2*100)/100;


			$db->get("select C_C_CODE from $member_table where C_CODE='$code'", $custs1, $custn1);
			$c_c_code1 = $custs1[0]['C_C_CODE'];
	

					
			if ($c_c_code1 != "")
			{

				$db->get("select C_ID,C_JIK,C_C_CODE,C_C_CNT from $member_table where C_CODE='$c_c_code1'", $custs11, $custn11);
				$su_id = $custs11[0]['C_ID'];
				$jik		= $custs11[0]['C_JIK'];
				$c_cnt = $custs11[0]['C_C_CNT'];

				$db->get("select sum(c_cash) as total from $sell_table  where c_code = '$c_c_code1' and c_state1='Active'"  ,$sells,$selln);

				if($value1>0 && $sells[0]['total']>0){

					$sql = "c_code		='$c_c_code1',
						c_id		='$su_id',
						c_cash      ='$pv',
						sil			='$value1 ',
						c_date		='$pay_date',
						title_1		='Daily1 Bonus',
						c_pay_id		='$id',
						title_3		='$count',
						title_2		='CB',
						c_point		='$idx'";
					//echo $sql."<br>";
					
					$db->insert("su",$sql);
					$sql = "c_count = $count where idx='$idx'";
					$db->update($sell_table, $sql);
			

				}
			}
			
			$db->get("select C_C_CODE from $member_table where C_CODE='$c_c_code1' and C_C_CNT>19", $custs2, $custn2);
			$c_c_code2 = $custs2[0]['C_C_CODE'];


					
			if ($c_c_code2 != "")
			{

				$db->get("select C_ID,C_JIK,C_C_CODE,C_C_CNT from $member_table where C_CODE='$c_c_code2'", $custs22, $custn22);
				$su_id = $custs22[0]['C_ID'];
				$jik		= $custs22[0]['C_JIK'];
				$c_cnt = $custs22[0]['C_C_CNT'];

				$db->get("select sum(c_cash) as total from $sell_table  where c_code = '$c_c_code2' and c_state1='Active'"  ,$sells,$selln);

				if($value2>0 && $sells[0]['total']>0){

					$sql = "c_code		='$c_c_code2',
						c_id		='$su_id',
						c_cash      ='$pv',
						sil			='$value2 ',
						c_date		='$pay_date',
						title_1		='Daily2 Bonus',
						c_pay_id		='$id',
						title_3		='$count',
						title_2		='CB',
						c_point		='$idx'";	
					
					$db->insert("su",$sql);
					//echo $sql."<br>";

					$sql = "c_count = $count where idx='$idx'";
					$db->update($sell_table, $sql);
			

				}
			}	
		}

		
//exit;
		$db->get("select * from calc_list where c_date='$pay_date' and c_title='daily'", $checks, $checkn);
		if($checkn==0){
		$sql = "c_date	='$pay_date',
				c_title	='daily',
				calc_date	='$edate'";
		$db->insert("calc_list", $sql);
		}


		js("alert('정산되었습니다.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}
?>