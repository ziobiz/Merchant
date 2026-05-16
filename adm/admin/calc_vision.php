<?
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/php_function.php";
	//$test_type =1;
	if($test_type=="1"){
		$member_table = "cust_member_debug";
		$cust_member = "cust_member_debug";
		$userinfo= "userinfo_debug";
		$sell_table="money_upgrade_debug";
		$board_type="board1_debug";
	}else{
		$member_table=$member_table;
		$cust_member=$cust_member;
		$userinfo=$userinfo;
		$sell_table=$sell_table;
		$board_type=$board_type;
	}
	$pay_date =$_POST['date5'];

	$yoil = date("d",strtotime($pay_date));

	$db->get("select * from calc_list where c_date ='$pay_date' and c_title='vision'", $checks, $checkn);

	if ( $checkn > 0)
	{
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");

	}else if ($yoil != "15")
	{
		js("alert('it is not a day.');location.replace('main.php?menu=5&sub_menu=1');");

	}
	else
	{

	if($pay_date=="0000-00-00"){
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}


	$sdate_s = date("Y-m", strtotime("-1 month".$pay_date))."-01 00:00:00";
	$edate_e = date("Y-m-t", strtotime("-1 month".$pay_date))."- 23:59:59";

	//C_PV_TA1 직급 빠진 산하실적  / C_PV_M4 는 3개월전 내 실적

	$su_edate = date("Y-m", strtotime($sdate_s))."-01";


	$sql = "C_ACTIVE=0 where C_CODE>0";
	$db->update($member_table, $sql);

	$db->get("select * from $userinfo where c_date='$su_edate'", $rs, $rn);


	for($i=0;$i<$rn;$i++)
	{
		$c_active			= $rs[$i]['c_active'];
		$c_code		= $rs[$i]['c_code'];
		$product		= $rs[$i]['c_product'];


		$sql = "C_ACTIVE='$c_active'  where C_CODE='$c_code'";
		//echo $sql."<br>";
		$db->update($member_table, $sql);


	}


	//$db->get("select * from $member_table  where (C_ID='4everih') or (C_PV_T1 >= 30000000 and C_PV_TA1 >= 30000000 and C_JIK3 =1 and C_ACTIVE>0)", $jiks1, $jikn1);
	//$db->get("select * from $member_table  where (C_ID='jazzssj' or C_ID='bigboss' or C_ID='boss2') or (C_PV_T1 >= 20000000 and C_PV_TA1 >= 120000000 and C_JIK3 =2 and C_ACTIVE>0)", $jiks2, $jikn2);
	//$db->get("select * from $member_table  where (C_ID='Icopay ' or C_ID='crysbean') or (C_PV_T1 >= 10000000 and C_PV_TA1 >= 400000000 and C_JIK3 =3 and C_ACTIVE>0)", $jiks3, $jikn3);

	$db->get("select * from $member_table  where C_PV_TA1 >= 30000000 and C_JIK3 =1 and C_ACTIVE>0", $jiks1, $jikn1);
	$db->get("select * from $member_table  where (C_ID='jazzssj' or C_ID='bigboss' or C_ID='boss2') or (C_PV_TA1 >= 120000000 and C_JIK3 =2 and C_ACTIVE>0)", $jiks2, $jikn2);
	$db->get("select * from $member_table  where (C_ID='Icopay ' or C_ID='crysbean') or (C_PV_TA1 >= 400000000 and C_JIK3 =3 and C_ACTIVE>0)", $jiks3, $jikn3);

	//$db->get("select * from $member_table  where C_JIK3 =1 and C_ACTIVE>0", $jiks1, $jikn1);
	//$db->get("select * from $member_table  where  C_JIK3 =2 and C_ACTIVE>0", $jiks2, $jikn2);
	//$db->get("select * from $member_table  where  C_JIK3 =3 and C_ACTIVE>0", $jiks3, $jikn3);


	$jik_cnt1 = $jikn1 + $jikn2 + $jikn3;
	$jik_cnt2 = $jikn2 + $jikn3;
	$jik_cnt3 = $jikn3;

	//echo $jikn1."/".$jikn2."/".$jikn3."<br>";


	$db->get("select sum(c_pv) as total from $sell_table where  c_state !='injung' and c_date between '$sdate_s' and '$edate_e' and c_product='0'", $rs, $rn);

	$total_cash1 = $rs[0]['total'] * 0.04;

	$db->get("select sum(c_pv) as total from $sell_table where  c_state !='injung' and c_date between '$sdate_s' and '$edate_e' and c_product='1'", $rs1, $rn1);

	$total_cash2 = $rs1[0]['total'] * 0.02;

	$total_cash=$total_cash1+$total_cash2;

	$value_jik1 = 0;
	$value_jik2 = 0;
	$value_jik3 = 0;

	if ($jikn1 >0) $value_jik1 = ($total_cash * 0.6)  / $jik_cnt1;
	if ($jikn2 >0) $value_jik2 = ($total_cash * 0.3)  / $jik_cnt2;
	if ($jikn3 >0) $value_jik3 = ($total_cash * 0.1) / $jik_cnt3;
	$value_jik1 = floor($value_jik1);
	$value_jik2 = floor($value_jik2);
	$value_jik3 = floor($value_jik3);

	if ($value_jik1 > 0){
		for($i=0;$i<$jikn1;$i++)
		{
			$code	= $jiks1[$i]['C_CODE'];
			$id		= $jiks1[$i]['C_ID'];
			$jik	= $jiks1[$i]['C_JIK3'];

			$sql = "c_code		='$code',
					c_id		='$id',
					c_cash			='$total_cash',
					sil			='$value_jik1',
					c_jik		='$jik',
					c_date		='$pay_date',
					title_1		='vision Bonus',
					title_2		='RANK',
					title_3		='1',
				c_state		='Pending'";
				 //echo $sql;
				 //echo "<br>";
			$db->insert("su",$sql);
		}

		for($i=0;$i<$jikn2;$i++)
		{
			$code	= $jiks2[$i]['C_CODE'];
			$id		= $jiks2[$i]['C_ID'];
			$jik	= $jiks2[$i]['C_JIK3'];

					$sql = "c_code		='$code',
							c_id		='$id',
							c_cash			='$total_cash',
							sil			='$value_jik1',
							c_jik		='$jik',
							c_date		='$pay_date',
							title_1		='vision Bonus',
							title_2		='RANK',
							title_3		='1',
						c_state		='Pending'";
				//echo $sql;
				 //echo "<br>";
			$db->insert("su",$sql);
		}

		for($i=0;$i<$jikn3;$i++)
		{
			$code	= $jiks3[$i]['C_CODE'];
			$id		= $jiks3[$i]['C_ID'];
			$jik	= $jiks3[$i]['C_JIK3'];


					$sql = "c_code		='$code',
							c_id		='$id',
							c_cash			='$total_cash',
							sil			='$value_jik1',
							c_jik		='$jik',
							c_date		='$pay_date',
							title_1		='vision Bonus',
							title_2		='RANK',
							title_3		='1',
						c_state		='Pending'";
				//echo $sql;
				 //echo "<br>";
			$db->insert("su",$sql);

		}
	}


	if ($value_jik2 > 0){
		for($i=0;$i<$jikn2;$i++)
		{
			$code	= $jiks2[$i]['C_CODE'];
			$id		= $jiks2[$i]['C_ID'];
			$jik	= $jiks2[$i]['C_JIK3'];

					$sql = "c_code		='$code',
							c_id		='$id',
							c_cash			='$total_cash',
							sil			='$value_jik2',
							c_jik		='$jik',
							c_date		='$pay_date',
							title_1		='vision Bonus',
							title_2		='RANK',
							title_3		='2',
						c_state		='Pending'";
				//echo $sql;
				 //echo "<br>";
			$db->insert("su",$sql);
		}

		for($i=0;$i<$jikn3;$i++)
		{
			$code	= $jiks3[$i]['C_CODE'];
			$id		= $jiks3[$i]['C_ID'];
			$jik	= $jiks3[$i]['C_JIK3'];


					$sql = "c_code		='$code',
							c_id		='$id',
							c_cash			='$total_cash',
							sil			='$value_jik2',
							c_jik		='$jik',
							c_date		='$pay_date',
							title_1		='vision Bonus',
							title_2		='RANK',
							title_3		='2',
						c_state		='Pending'";
				//echo $sql;
				 //echo "<br>";
			$db->insert("su",$sql);

		}
	}

	if ($value_jik3 > 0){

		for($i=0;$i<$jikn3;$i++)
		{
			$code	= $jiks3[$i]['C_CODE'];
			$id		= $jiks3[$i]['C_ID'];
			$jik	= $jiks3[$i]['C_JIK3'];


					$sql = "c_code		='$code',
							c_id		='$id',
							c_cash			='$total_cash',
							sil			='$value_jik3',
							c_jik		='$jik',
							c_date		='$pay_date',
							title_1		='vision Bonus',
							title_2		='RANK',
							title_3		='3',
						c_state		='Pending'";
				//echo $sql;
				 //echo "<br>";
			$db->insert("su",$sql);

		}
	}



	$sql = "c_date	='$pay_date',
			c_title	='vision',
			calc_date	='".$sdate." ~ ".$edate."'";
	$db->insert("calc_list", $sql);

	js("alert('Complete.');location.replace('main.php?menu=5&sub_menu=1');");
	}

?>