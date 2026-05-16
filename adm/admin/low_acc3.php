<? 
	
	$db->get("select * from $member_table where c_code='$code' order by C_SERIAL", $lows, $lown);
	
	
	
	$up_code = $lows[0]['C_C_CODE'];
	
	$check_low = 1;
	

	while ($check_low) {
		$sql = '';
		$db->get("select * from $member_table where C_CODE='$up_code' ", $lows2, $lown2);
		$jik = $lows2[0]['C_JIK3'];

		$low_acc_pv = 0;

		if ($jik == 1 && $low_ttv >= 30000000) {
			$low_acc_pv = 50000000 * 0.5;
		} else if ($jik == 2 && $low_ttv >= 200000000) {
			$low_acc_pv = 200000000 * 0.5;
		} else if ($jik == 3 && $low_ttv >= 500000000) {
			$low_acc_pv = 500000000 * 0.5;
		}


		if ($low_acc_pv == 0 && $jik > 0) {
			$low_acc_pv = $low_ttv;
		}

		$low_acc_pv=$low_acc_pv;

		if ($low_acc_pv > 0 && $jik > 0) {
			$sql = "c_teamsell = c_teamsell + $low_acc_pv where c_code='$up_code' and c_date='$su_edate'";
			$db->update($userinfo, $sql);

			break;
		}


			$up_code  	= $lows2[0]['C_C_CODE'];
			$jik		= $lows2[0]['C_JIK3'];
			
			if ($up_code == "0" || $up_code =='') 
			{
				$check_low = 0; 
				break;
			}
			
		}
	
	

?>