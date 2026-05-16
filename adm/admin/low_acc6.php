<? 
	
	$db->get("select * from $member_table where c_code='$code' order by C_SERIAL", $lows, $lown);
	
	
	
	$up_code = $lows[0]['C_C_CODE'];
	
	$check_low = 1;
	

	while ($check_low)
	{
		$sql = '';
		$db->get("select * from $member_table where C_CODE='$up_code' ", $lows2, $lown2);
		$jik = $lows2[0]['C_JIK2'];
		
		$low_acc_pv = 0;

		if ($jik == 1 && $total_my >= 50000000) $low_acc_pv = 50000000 * 0.4;
		else if ($jik == 2 && $total_my >= 200000000)	$low_acc_pv = 200000000 * 0.4;
		else if ($jik == 3 && $total_my >= 500000000)	$low_acc_pv = 500000000 * 0.4;
		else if ($jik == 4 && $total_my >= 1000000000)	$low_acc_pv = 1000000000 * 0.4;

	
		if ($low_acc_pv == 0 && $jik > 0) $low_acc_pv = $low_acc_total;

		$low_acc_pv=$low_acc_pv+$lows2[0][$c_pv_ta1]+$lows2[0][$c_pv_ta2]+$lows2[0][$c_pv_ta3]+$lows2[0][$c_pv_m1]+$lows2[0][$c_pv_m2]+$lows2[0][$c_pv_m3];

			if ($low_acc_pv > 0 && $jik > 0){
			$sql = "$c_pv_t = $c_pv_t + $low_acc_pv  where C_CODE='$up_code'";
			$db->update($membemr_table, $sql);	

			break;
			}

		

		$up_code  	= $lows2[0]['C_C_CODE'];
		$jik		= $lows2[0]['C_JIK2'];
 		
		if ($up_code == "0" || $up_code =='') 
		{
			$check_low = 0; 
			break;
		}
		
	}
	
	

?>