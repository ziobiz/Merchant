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
	$db->get("select * from calc_list where c_date ='$today' and c_title='Rank'", $checks, $checkn);

	if($pay_date=="0000-00-00"){
		//js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}

	if ( $checkn > 0)
	{
		//js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");

	}

	else
	{



		$sdate = date("Y-m-d", strtotime("-1 day".$today))." 00:00:00";
		$edate = date("Y-m-d", strtotime("-1 day".$today))." 23:59:59";


		$db->get("select c_code,c_cash from $sell_table where c_state !='injung' and c_state1='Active' and c_date between '$sdate' and '$edate'", $rs, $rn);


		for($i=0;$i<$rn;$i++)
		{
			$code		= $rs[$i]['c_code'];
			$cash		= $rs[$i]['c_cash'];

			$db->get("select C_C_CODE from $member_table where C_CODE='$code'", $custss, $custnn);
			$c_c_code = $custss[0]['C_C_CODE'];

			$sql = "C_C_LOW = C_C_LOW+ $cash where C_CODE='$c_c_code'";
			//echo $sql."<br>";
			$db->update($member_table, $sql);
		}


		$db->get("select * from $su_list", $infos, $infon);

		$rtt_price=$infos[0]['c_price'];


		//1레벨
		$db->get("select * from $member_table where C_JIK=0", $rs, $rn);
		for($i=0;$i<$rn;$i++)
		{
			$code = $rs[$i]['C_CODE'];
			$lows = $rs[$i]['C_C_LOW'];
			$cnt = $rs[$i]['C_CNT'];
			$jik = $rs[$i]['C_JIK'];

			if ($lows >= 50000)
			{
				$sql = "C_JIK2='1',C_JDATE='$today',JIK2_CHN='aaa' where C_CODE='$code'";
				$db->update($member_table, $sql);
			}
		}

		//2레벨
		$sql = "C_1=0,C_2=0,C_3=0,C_4=0,C_5=0,C_6=0,C_7=0,C_8=0,C_9=0,C_10=0,C_11=0,C_12=0,C_13=0,C_14=0,C_15=0,C_16=0,C_17=0,C_18=0,C_19=0,C_20=0,C_21=0,C_22=0,C_23=0,C_24=0,C_25=0";
		$db->update($member_table, $sql);

		$db->get("select * from $member_table where C_JIK2 >= 1", $rs, $rn);
		for($i=0;$i<$rn;$i++)
		{
			$code	= $rs[$i]['C_CODE'];
			include "low_acc_jik2.php";
		}

		$db->get("select C_CODE,C_1,C_2,C_3,C_4,C_5,C_6,C_7,C_8,C_9,C_10,C_11,C_12,C_13,C_14,C_15,C_16,C_17,C_18,C_19,C_20,C_21,C_22,C_23,C_24,C_25 from $member_table where C_JIK2<2", $rs, $rn);
		for($i=0;$i<$rn;$i++)
		{

			$line_cnt       = $rs[$i]['C_1'] + $rs[$i]['C_2'] + $rs[$i]['C_3'] + $rs[$i]['C_4'] + $rs[$i]['C_5'] + $rs[$i]['C_6'] + $rs[$i]['C_7'] + $rs[$i]['C_8'] + $rs[$i]['C_9']+ $rs[$i]['C_10'] + $rs[$i]['C_11']+ $rs[$i]['C_12']+ $rs[$i]['C_13']+ $rs[$i]['C_14']+ $rs[$i]['C_15']+ $rs[$i]['C_16'] + $rs[$i]['C_17']+ $rs[$i]['C_18']+ $rs[$i]['C_19']+ $rs[$i]['C_20']+ $rs[$i]['C_21']+ $rs[$i]['C_22']+ $rs[$i]['C_23']+ $rs[$i]['C_24']+ $rs[$i]['C_25'];
			$code = $rs[$i]['C_CODE'];


			$sql =  "";

			if ($line_cnt>1) $sql = "C_JIK2='2',C_JDATE='$today' where C_CODE='$code'";

			if ($sql != "")	$db->update($member_table, $sql);
		}

		//3레벨
		$sql = "C_1=0,C_2=0,C_3=0,C_4=0,C_5=0,C_6=0,C_7=0,C_8=0,C_9=0,C_10=0,C_11=0,C_12=0,C_13=0,C_14=0,C_15=0,C_16=0,C_17=0,C_18=0,C_19=0,C_20=0,C_21=0,C_22=0,C_23=0,C_24=0,C_25=0";
		$db->update($member_table, $sql);

		$db->get("select * from $member_table where C_JIK2 >= 2", $rs, $rn);
		for($i=0;$i<$rn;$i++)
		{
			$code	= $rs[$i]['C_CODE'];
			include "low_acc_jik2.php";
		}

		$db->get("select C_CODE,C_1,C_2,C_3,C_4,C_5,C_6,C_7,C_8,C_9,C_10,C_11,C_12,C_13,C_14,C_15,C_16,C_17,C_18,C_19,C_20,C_21,C_22,C_23,C_24,C_25 from $member_table where C_JIK2<2", $rs, $rn);
		for($i=0;$i<$rn;$i++)
		{

			$line_cnt       = $rs[$i]['C_1'] + $rs[$i]['C_2'] + $rs[$i]['C_3'] + $rs[$i]['C_4'] + $rs[$i]['C_5'] + $rs[$i]['C_6'] + $rs[$i]['C_7'] + $rs[$i]['C_8'] + $rs[$i]['C_9']+ $rs[$i]['C_10'] + $rs[$i]['C_11']+ $rs[$i]['C_12']+ $rs[$i]['C_13']+ $rs[$i]['C_14']+ $rs[$i]['C_15']+ $rs[$i]['C_16'] + $rs[$i]['C_17']+ $rs[$i]['C_18']+ $rs[$i]['C_19']+ $rs[$i]['C_20']+ $rs[$i]['C_21']+ $rs[$i]['C_22']+ $rs[$i]['C_23']+ $rs[$i]['C_24']+ $rs[$i]['C_25'];
			$code = $rs[$i]['C_CODE'];


			$sql =  "";

			if ($line_cnt>2) $sql = "C_JIK2='3',C_JDATE='$today' where C_CODE='$code'";

			if ($sql != "")	$db->update($member_table, $sql);
		}

		//4레벨
		$sql = "C_1=0,C_2=0,C_3=0,C_4=0,C_5=0,C_6=0,C_7=0,C_8=0,C_9=0,C_10=0,C_11=0,C_12=0,C_13=0,C_14=0,C_15=0,C_16=0,C_17=0,C_18=0,C_19=0,C_20=0,C_21=0,C_22=0,C_23=0,C_24=0,C_25=0";
		$db->update($member_table, $sql);

		$db->get("select * from $member_table where C_JIK2 >= 2", $rs, $rn);
		for($i=0;$i<$rn;$i++)
		{
			$code	= $rs[$i]['C_CODE'];
			include "low_acc_jik2.php";
		}

		$db->get("select C_CODE,C_1,C_2,C_3,C_4,C_5,C_6,C_7,C_8,C_9,C_10,C_11,C_12,C_13,C_14,C_15,C_16,C_17,C_18,C_19,C_20,C_21,C_22,C_23,C_24,C_25 from $member_table where C_JIK2<2", $rs, $rn);
		for($i=0;$i<$rn;$i++)
		{

			$line_cnt       = $rs[$i]['C_1'] + $rs[$i]['C_2'] + $rs[$i]['C_3'] + $rs[$i]['C_4'] + $rs[$i]['C_5'] + $rs[$i]['C_6'] + $rs[$i]['C_7'] + $rs[$i]['C_8'] + $rs[$i]['C_9']+ $rs[$i]['C_10'] + $rs[$i]['C_11']+ $rs[$i]['C_12']+ $rs[$i]['C_13']+ $rs[$i]['C_14']+ $rs[$i]['C_15']+ $rs[$i]['C_16'] + $rs[$i]['C_17']+ $rs[$i]['C_18']+ $rs[$i]['C_19']+ $rs[$i]['C_20']+ $rs[$i]['C_21']+ $rs[$i]['C_22']+ $rs[$i]['C_23']+ $rs[$i]['C_24']+ $rs[$i]['C_25'];
			$code = $rs[$i]['C_CODE'];


			$sql =  "";

			if ($line_cnt>3) $sql = "C_JIK2='4',C_JDATE='$today' where C_CODE='$code'";

			if ($sql != "")	$db->update($member_table, $sql);
		}

		//5레벨
		$sql = "C_1=0,C_2=0,C_3=0,C_4=0,C_5=0,C_6=0,C_7=0,C_8=0,C_9=0,C_10=0,C_11=0,C_12=0,C_13=0,C_14=0,C_15=0,C_16=0,C_17=0,C_18=0,C_19=0,C_20=0,C_21=0,C_22=0,C_23=0,C_24=0,C_25=0";
		$db->update($member_table, $sql);

		$db->get("select * from $member_table where C_JIK2 >= 4", $rs, $rn);
		for($i=0;$i<$rn;$i++)
		{
			$code	= $rs[$i]['C_CODE'];
			include "low_acc_jik2.php";
		}

		$db->get("select C_CODE,C_1,C_2,C_3,C_4,C_5,C_6,C_7,C_8,C_9,C_10,C_11,C_12,C_13,C_14,C_15,C_16,C_17,C_18,C_19,C_20,C_21,C_22,C_23,C_24,C_25 from $member_table where C_JIK2<2", $rs, $rn);
		for($i=0;$i<$rn;$i++)
		{

			$line_cnt       = $rs[$i]['C_1'] + $rs[$i]['C_2'] + $rs[$i]['C_3'] + $rs[$i]['C_4'] + $rs[$i]['C_5'] + $rs[$i]['C_6'] + $rs[$i]['C_7'] + $rs[$i]['C_8'] + $rs[$i]['C_9']+ $rs[$i]['C_10'] + $rs[$i]['C_11']+ $rs[$i]['C_12']+ $rs[$i]['C_13']+ $rs[$i]['C_14']+ $rs[$i]['C_15']+ $rs[$i]['C_16'] + $rs[$i]['C_17']+ $rs[$i]['C_18']+ $rs[$i]['C_19']+ $rs[$i]['C_20']+ $rs[$i]['C_21']+ $rs[$i]['C_22']+ $rs[$i]['C_23']+ $rs[$i]['C_24']+ $rs[$i]['C_25'];
			$code = $rs[$i]['C_CODE'];


			$sql =  "";

			if ($line_cnt>4) $sql = "C_JIK2='5',C_JDATE='$today' where C_CODE='$code'";

			if ($sql != "")	$db->update($member_table, $sql);
		}










	$sql = "c_date	='$today',
			c_title	='Rank',
			calc_date	='".$sdate." ~ ".$edate."'";
	$db->insert("calc_list", $sql);

	//js("alert('정산되었습니다.');location.replace('main.php?menu=5&sub_menu=1');");

	}
?>