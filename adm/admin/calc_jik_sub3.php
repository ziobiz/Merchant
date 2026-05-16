<?
	$check_same_jik = 0;
	$db->get("select * from $board_type where idx='$up_code'", $lols, $loln);
	while(true)
	{
		$lol_code	=	$lols[0]['c_code'];
		$lol_id		=	$lols[0]['c_id'];
		$up_code	=	$lols[0]['c_up_code'];
		$lol_jik2	=	$lols[0]['c_jik'];

		if($jik==$lols[0]['c_jik']){
			$sub_cash = $sub_cash*0.2;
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

		}else{

			if ($lols[0]['c_jik'] == "3")
			{
				$sub_cash = $value * 0.03;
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
				include "calc_jik_sub4.php";
				break;
			}
			else if ($lols[0]['c_jik'] == "4")
			{
				$sub_cash = $value * 0.03;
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
				include "calc_jik_sub5.php";
				break;
			}	
		}

		if ($up_code == "") break;
		$db->get("select * from $board_type where idx='$up_code'", $lols, $loln);
	}
?>