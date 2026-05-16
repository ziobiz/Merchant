<?

	$cust_add1 = "c_code='$code',c_id='$c_id', c_date='$today', c_up_code='$board_up_idx',c_jik3='$jik',c_dep='$input_dep'";
	// echo $cust_add1;echo "<br>";
	$db->insert($board_type, $cust_add1);
		
?>