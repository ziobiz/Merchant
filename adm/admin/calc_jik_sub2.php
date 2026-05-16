<?
	$check_same_jik = 0;
	$db->get("select * from $member_table where c_code='$c_c_code'", $lols, $loln);
	while(true)
	{
		$lol_code	=	$lols[0]['C_CODE'];
		$lol_id		=	$lols[0]['C_ID'];
		$c_c_code	=	$lols[0]['C_C_CODE'];
		$lol_jik	=	$lols[0]['C_JIK'];

		if ($lol_jik>1)
		{
			$sub_cash = $values1 * 0.02;
			$sql = "c_code		='$lol_code',
					c_id		='$lol_id',
					sil			='$sub_cash',
					c_jik		='$lol_jik2',
					c_pay_id	='$pay_id',
					c_date		='$pay_date',
					title_1		='Incentive Bonus',
					title_2		='INCEN',
					c_point		='$values1'";
			$db->insert("su",$sql);	
			

			break;
						
		}
	

		if ($c_c_code == "") break;
		$db->get("select * from $member_table where c_code='$c_c_code'", $lols, $loln);
	}
?>