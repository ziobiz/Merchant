<? 
	
	$db->get("select * from $member_table where c_code='$code' order by C_SERIAL", $lows, $lown);
	$cjik3 = $lows[0]['C_JIK3'];
	
	
	
	$up_code = $lows[0]['C_C_CODE'];
	
	$check_low = 1;
	

	while ($check_low)
	{
		$sql = '';
		$db->get("select * from $member_table where C_CODE='$up_code' ", $lows2, $lown2);
		$jik2 = $lows2[0]['C_JIK2'];
		$jik3 = $lows2[0]['C_JIK3'];
		
		
		if($cjik3>0){
			break;
		}

		if ($jik2 > 0){

			if($product==0){
				//사업자몰
				$sql = "c_pssell = c_pssell + $pv  where  c_code='$up_code' and c_date='$su_edate'";
				$db->update($userinfo, $sql);	
			}else if($product==1){
				//소비자몰
				$sql = "c_pscosell = c_pscosell + $pv  where  c_code='$up_code' and c_date='$su_edate'";
				$db->update($userinfo, $sql);	
			}

			if($jik3>0){
				break;
			}
			
		}

		$up_code  	= $lows2[0]['C_C_CODE'];
 		
		if ($up_code == "0" || $up_code =='') 
		{
			$check_low = 0; 
			break;
		}
		
	}
	
	

?>