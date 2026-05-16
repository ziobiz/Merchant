<? 
	
	$db->get("select * from $member_table where c_code='$code' ", $lows1, $lown1);
	
	
	
	$up_code2 = $lows1[0]['C_C_CODE'];
	
	$check_low1 = 1;
	

	while ($check_low1)
	{
		$sql = '';
		$db->get("select * from $member_table where C_CODE='$up_code2' ", $lows3, $lown3);
		$jik = $lows3[0]['C_JIK2'];


		if ($jik > 3){		
			$sql = "C_M_LOW = C_M_LOW + $pv  where  c_code='$up_code2'";
			//echo $sql."<br>";
			$db->update($member_table, $sql);		
			break;
		}
		

		$up_code2  	= $lows3[0]['C_C_CODE'];

 		
		if ($up_code2 == "0" || $up_code2 =='') 
		{
			$check_low1 = 0; 
			break;
		}
		
	}
	
	

?>