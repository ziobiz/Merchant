<?
	$db->get("select * from $member_table where c_code='$code'", $lols, $loln);
	$c_c_code = $lols[0]['C_C_CODE'];
	$db->get("select * from $member_table where c_code='$c_c_code'", $lols, $loln);

	while(true)
	{
		$lol_code	=	$lols[0]['C_CODE'];
		$lol_id		=	$lols[0]['C_ID'];
		$c_c_code	=	$lols[0]['C_C_CODE'];
		$lol_jik	=	$lols[0]['C_JIK2'];
		$lows		=	$lols[0]['C_PVM2'];
		

		if ($lol_jik == 1)
		{
			$sub_cash  = $pv * 0.05;
			
			if($sub_cash>0){
				$sql = "c_code		='$lol_code',
						c_id		='$lol_id',
						sil			='$sub_cash',
						c_jik		='$lol_jik',
						c_date		='$pay_date',
						title_1		='SAVE Bonus',
						title_2		='SAVE',
						c_pay_id	='$pay_id',
						c_state = 'pendding'";
				$db->insert($bonus_table,$sql);	
			}
			
			$pay_rank = $lol_jik;
	
			break;

		}
		 else if ($lol_jik == 2)
		{
			$sub_cash  = $pv * 0.1;
			
			if($sub_cash>0){
				$sql = "c_code		='$lol_code',
						c_id		='$lol_id',
						sil			='$sub_cash',
						c_jik		='$lol_jik',
						c_date		='$pay_date',
						title_1		='Cashback Bonus',
						title_2		='CB',
						c_pay_id	='$pay_id',
						c_state = 'pendding'";
				$db->insert($bonus_table,$sql);	
			}
				$pay_rank = $lol_jik;
	
			break;

		}
		else  if ($lol_jik == 3)
		{
			$sub_cash  = $pv * 0.4;
			
			if($sub_cash>0){
				$sql = "c_code		='$lol_code',
						c_id		='$lol_id',
						sil			='$sub_cash',
						c_jik		='$lol_jik',
						c_date		='$pay_date',
						title_1		='Cashback Bonus',
						title_2		='CB',
						c_pay_id	='$pay_id',
						c_state = 'pendding'";
				$db->insert($bonus_table,$sql);	
			}
			
			$pay_rank = $lol_jik;
			break;
		}

		else if ($lol_jik == 4 || $lol_jik == 5 || $lol_jik == 6)
		{
			$per = 0.5;

			//국장 전달 200만 달성 못하면
			//if ($lows < 2000000 && $my_jik == 4){ $per = 0.1; }
			
			
			$sub_cash  = $pv * $per;
			if($sub_cash>0){
			$sql = "c_code		='$lol_code',
					c_id		='$lol_id',
					sil			='$sub_cash',
					c_jik		='$lol_jik',
					c_date		='$pay_date',
					title_1		='Cashback Bonus',
					title_2		='CB',
					c_pay_id	='$pay_id',
					c_state = 'pendding'";

			$db->insert($bonus_table,$sql);	
			}
	
			$pay_rank = $lol_jik;	
			break;
		}

		$db->get("select * from $member_table where c_code='$c_c_code'", $lols, $loln);

		$c_c_code	=	$lols[0]['C_C_CODE'];
		if ($c_c_code == "") break;
	}
?>