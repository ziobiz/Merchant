<? 
	
	$db->get("select * from $member_table where c_code='$code'", $lows, $lown);
	
	
	
    $up_code = $lows[0]['C_C_CODE'];

    $check_low = 1;
    

    while ($check_low)
    {
        $sql = '';
        $db->get("select * from $member_table where C_CODE='$up_code' ", $lows2, $lown2);
        

            $sql = "C_ALL_IM = C_ALL_IM + $pv  where C_CODE='$up_code'";
            $db->update($member_table, $sql);	


        $up_code  	= $lows2[0]['C_C_CODE'];
        
        
        if ($up_code == "0" || $up_code =='') 
        {
            $check_low = 0; 
            break;
        }
        
    }
	
	
	

?>