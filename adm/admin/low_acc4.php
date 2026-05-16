<? 
	
	$db->get("select * from $member_table where c_code='$code' order by idx", $lows, $lown);
	
	
	
	$up_code = $lows[0]['C_C_CODE'];
	
	$check_low = 1;
	

	while ($check_low)
	{
		$sql = '';
		$db->get("select * from $member_table where C_CODE='$up_code' ", $lows2, $lown2);
		$jik = $lows2[0]['C_JIK2'];
		
		if ($jik > 0){
			$sql = "C_PV_MONTH = C_PV_MONTH + $pv  where idx='$up_code'";
			$db->update($board_type, $sql);	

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