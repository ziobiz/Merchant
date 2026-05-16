<? 
	$board_type = "board1";
	
	$db->get("select * from $board_type where c_code='$code' order by idx", $lows, $lown);
	
	
	
	$nal = $lows[0]['c_gu'];
	$up_code = $lows[0]['c_up_code'];
			

	$check_low = 1;
	

	while ($check_low)
	{
		$sql = '';
		$db->get("select * from $board_type where idx='$up_code' order by idx", $lows2, $lown2);
		


		$sql = "c_c_acc = c_c_acc + $cash where idx='$up_code'";
	
		if ($sql != "")	$db->update($board_type, $sql);

		if ($lows2[0]['c_jik'] > 0) break;

		$up_code  	= $lows2[0]['c_up_code'];
		$nal 	  	= $lows2[0]['c_gu'];
		
		
 		
		if ($up_code == "0" || $up_code =='') 
		{
			$check_low = 0; 
			break;
		}
		
	}
	
	

?>