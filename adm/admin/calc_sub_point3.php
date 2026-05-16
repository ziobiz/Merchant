<?
	$db->get("select * from $member_table where c_code='$code'", $lols, $loln);
	$c_c_code = $lols[0]['C_C_CODE'];
	$db->get("select * from $member_table where c_code='$c_c_code'", $lols, $loln);
	$c_c_code2 = $lols[0]['C_C_CODE'];
	$db->get("select * from $member_table where c_code='$c_c_code2'", $lols, $loln);

	while(true)
	{
		$lol_code	=	$lols[0]['C_CODE'];
		$lol_id		=	$lols[0]['C_ID'];
		$c_c_code	=	$lols[0]['C_C_CODE'];
		$lol_jik	=	$lols[0]['C_JIK2'];
		$lows		=	$lols[0]['C_PVM2'];	
		
		$per=0;

		//echo $cc_jik."<br>";
	
		if ($lol_jik > 3){
			if ($cc_jik == 2) $per = 0.4;
			else if($cc_jik == 3) $per = 0.1;
			else $per = 0.5;
			//국장 전달 200만 달성 못하면
			/*
			if ($lows < 2000000 && $cc_jik == 3 ){$per = 0;}
			else if ($lows < 2000000 && $cc_jik == 2 ){$per = 0.3;}
			else  {$per = 0.4;}
			*/
			

			if ($per > 0) {
				$sub_cash  = $pv * $per;
			
				if($sub_cash>0){
				$sql = "c_code		='$lol_code',
						c_id		='$lol_id',
						c_cash		='$pv',
						sil			='$sub_cash',
						c_jik		='$lol_jik',
						c_date		='$pay_date',
						title_1		='Cashback Bonus',
						title_2		='CB',
						c_per		='$per',
						c_pay_id	='$pay_id',
						c_state = 'pendding'";
				//echo "444--".$sql."<br>";
				$db->insert($bonus_table,$sql);	
				}
			
	
				break;
			}
		}		
	

		if ($c_c_code == "") break;
		$db->get("select * from $member_table where c_code='$c_c_code'", $lols, $loln);
	}
?>