<?
include "com.php";
//error_reporting( E_ALL );
//ini_set( "display_errors", 1 );



	$today = $_POST['date1'];
	$pay_date=$today;
	$db->get("select * from calc_list where c_date ='$today' and c_title='Rank'", $checks, $checkn);



	if ( $checkn > 0)
	{
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");

	}
	else
	{

		$cnt_sdate = date("Y-m-d", strtotime("-3 month".$pay_date))." 00:00:00";
		$cnt_edate = date("Y-m-d", strtotime("-1 month".$pay_date))." 23:59:59";

		$cnt6_sdate = date("Y-m-d", strtotime("-6 month".$pay_date))." 00:00:00";
		$cnt6_edate = date("Y-m-d", strtotime("-1 month".$pay_date))." 23:59:59";

		$cnt_edate_jik  = date("Y-m-d", strtotime("-1 month".$pay_date));

		//$sdate = date("Y-m-d", strtotime("-15 day".$pay_date))." 00:00:00";
		//$edate = date("Y-m-d", strtotime("-15 day".$pay_date))." 23:59:59";

		$sdate = date("Y-m-d", strtotime("-1 day".$pay_date))." 00:00:00";
		$edate = date("Y-m-d", strtotime("-1 day".$pay_date))." 23:59:59";

		//1,3직급
		$db->get("select * from $sell_table where c_date between '$sdate' and '$edate'",$rs,$rn);
		for ($i=0;$i<$rn;$i++)
		{
			$code	= $rs[$i]['c_code'];
			$pv		= $rs[$i]['c_pv'];
			$date	= $rs[$i]['c_date'];

			$sql = "C_PV = C_PV + $pv where C_CODE='$code'";
			$db->update($member_table,$sql);

			include "low_acc7.php";

			$db->get("select * from $member_table where C_CODE='$code'",$custs,$custn);
			$c_jik2 = $custs[0]['C_JIK2'];

			if($c_jik2==0){
				$sql = "C_JIK_DATE='$today',C_JIK2='1',JIK2_CHN='bbb' where C_CODE='$code'";
				$db->update($member_table, $sql);
			}


			$db->get("select sum(c_pv) as total from $sell_table where c_code='$code' and c_date between '$sdate' and '$edate'",$cs,$cn);


			if($cs[0]['total']>=2000000 && $c_jik2<4){
				$sql = "C_JIK_DATE='$today', C_JIK2='3' where C_CODE='$code'";
				$db->update($member_table,$sql);
			}
		}

		//2직급
		$sql = "C_JIK2='2',C_JIK_DATE='$today' where C_PV >= 900000 and C_JIK2 < 2";
		$db->update($member_table, $sql);


		$sql = "C_JIK_CNT=0,C_JIK_CNT3=0,C_JIK_CNT4=0,C_JIK_CNT5=0 where C_CODE > 0";
		$db->update($member_table, $sql);


		//3직급
		$db->get("select * from $member_table where C_JIK_DATE between '$cnt_sdate' and '$cnt_edate' and C_JIK2 > 1", $sus, $sun);


		for ($i=0;$i<$sun;$i++) {

		$code = $sus[$i]['C_CODE'];

			$db->get("select * from $member_table where C_CODE='$code'",$cs,$cn);
			$c_c_code = $cs[0]['C_C_CODE'];

			$db->get("select * from $member_table where C_CODE='$c_c_code'",$cs,$cn);

			if ($cs[0]['C_JIK2']  < 3 && $c_c_code != "")
			{
				$sql = "C_JIK_CNT = C_JIK_CNT + 1 where C_CODE='$c_c_code'";
				$db->update($member_table, $sql);
			}
		}


		$sql = "C_JIK2=3,C_JIK_DATE='$today' where C_JIK2=2 and C_JIK_CNT >= 4";
		$db->update($member_table,$sql);




		$db->get("select * from $member_table where C_JIK2=2",$rs,$rn);
		for ($i=0;$i<$rn;$i++) {
			$code = $rs[$i]['C_CODE'];
			$db->get("select sum(c_pv) as total from $sell_table where c_code='$code' and c_date between '$cnt6_sdate' and '$cnt6_edate'",$cs,$cn);
			$pv_total=$cs[0]['total'];

			if ($pv_total >= 4000000)
			{
				$sql = "C_JIK2=3,C_JIK_DATE='$today' where C_CODE='$code'";
				$db->update($member_table,$sql);
			}

		}

		//4직급
		$db->get("select * from $member_table where C_JIK2>'2'",$rs,$rn);
		for ($i=0;$i<$rn;$i++) {
			$c_c_code = $rs[$i]['C_C_CODE'];
			$sql = "C_JIK_CNT3 = C_JIK_CNT3 + 1 where C_CODE='$c_c_code'";
			$db->update($member_table,$sql);
		}

		$db->get("select * from $member_table where C_JIK_CNT3 >= 5 and C_JIK2=3",$rs,$rn);
		for ($i=0;$i<$rn;$i++) {
			$code = $rs[$i]['C_CODE'];
			$pv_total = $rs[$i]['C_PVM5'] +$rs[$i]['C_PVM4'] +$rs[$i]['C_PVM3'] +$rs[$i]['C_PVM2'];

			if ($pv_total >= 30000000)
			{
				$sql = "C_JIK2=4,C_JIK_DATE='$today' where C_CODE='$code'";
				$db->update($member_table,$sql);
			}

		}



		$db->get("select * from $member_table where C_JIK>3",$rs,$rn);
		for ($i=0;$i<$rn;$i++) {
			$c_c_code = $rs[$i]['C_C_CODE'];
			$sql = "C_JIK_CNT4 = C_JIK_CNT4 + 1 where C_CODE='$c_c_code'";
			$db->update($member_table, $sql);
		}

		$sql = "C_JIK2=5,C_JIK_DATE='$today' where C_JIK2=4 and C_JIK_CNT4 >= 10";
		$db->update($member_table,$sql);


		$db->get("select * from $member_table where C_JIK>4",$rs,$rn);
		for ($i=0;$i<$rn;$i++) {
			$c_c_code = $rs[$i]['C_C_CODE'];
			$sql = "C_JIK_CNT5 = C_JIK_CNT5 + 1 where C_CODE='$c_c_code'";
			$db->update($member_table, $sql);
		}

		$sql = "C_JIK2=6,C_JIK_DATE='$today' where C_JIK2=5 and C_JIK_CNT5 >= 3";
		$db->update($member_table,$sql);


	$sql = "c_date	='$today',
			c_title	='Rank',
			calc_date	='".$sdate." ~ ".$edate."'";
	$db->insert("calc_list", $sql);

	js("alert('정산되었습니다.');location.replace('main.php?menu=5&sub_menu=1');");

	}
?>