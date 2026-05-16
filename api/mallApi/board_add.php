<?

	$DB->single("select * from $board_type where idx=:board_up_idx ", $nals, $naln,array("board_up_idx"=>$board_up_idx),"key");
	
	$nal = $nals['c_nal'] +1;
	if ($low_rec_check == "y"){
	
		$DB->update("c_nal=:nal  where idx=:board_up_idx",array("nal"=>$nal,"board_up_idx"=>$board_up_idx),"key",$board_type);
	}
	else
	{
        
		$DB->update("c_nal=:nal  where idx=:board_up_idx",array("nal"=>$nal,"board_up_idx"=>$board_up_idx),"key",$board_type);
	}

	
    $date = date("Y-m-d H:i:s");
	$cust_add1 = "c_code=:code,c_id=:id, c_date=:date, c_up_code=:board_up_idx, c_gu=:nal,c_nal='0',c_level=:btype";
	$DB->insert($cust_add1,array("code"=>$code,"id"=>$c_id,"date"=>$date,"board_up_idx"=>$board_up_idx,"nal"=>$nal,"btype"=>$btype),"key",$board_type);

?>