<? 
	
	$db->get("select * from $member_table where c_code='$code' order by C_SERIAL", $lows, $lown);
	
	
	
	$up_code = $lows[0]['C_C_CODE'];
	
	$check_low = 1;
	

	while ($check_low)
	{
		$sql = '';
		$db->get("select * from $member_table where C_CODE='$up_code' ", $lows2, $lown2);
		$jik = $lows2[0]['C_JIK2'];
		
		if ($jik > 0){
			$sql = "C_PV_T1 = C_PV_T1 - $pv  where C_CODE='$up_code'";
			$db->update($member_table, $sql);	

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