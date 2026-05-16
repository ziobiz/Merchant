<?
	$check_same_jik = 0;
	$db->get("select * from $member_table where c_code='$c_c_code'", $lols, $loln);
	while(true)
	{
		$lol_code	=	$lols[0]['C_CODE'];
		$lol_id		=	$lols[0]['C_ID'];
		$c_c_code	=	$lols[0]['C_C_CODE'];
		$lol_jik2	=	$lols[0]['C_JIK'];

		if ($lols[0]['C_JIK'] == "5")
		{
			$sub_cash = $value * 0.02;
			$db->get("select sum(c_cash) as total from $sell_table where c_code='$lol_code'", $sells, $selln);
		
				$total_cash = $sells[0]['total'] * 3;

				$db->get("select sum(sil) as total from $bonus_table where c_code='$lol_code'", $sus, $sun);
				if ($sus[0]['total'] < $total_cash){
			$sql = "c_code		='$lol_code',
					c_id		='$lol_id',
					sil			='$sub_cash',
					c_jik		='$lol_jik2',
					c_pay_id	='$pay_id',
					c_date		='$today',
					title_1		='RANK Bonus',
					title_2		='RANK',
					c_point		='$value'";
			$db->insert("su",$sql);	
				}
			break;
		}

	

		if ($c_c_code == "") break;
		$db->get("select * from $member_table where c_code='$c_c_code'", $lols, $loln);
	}
?>