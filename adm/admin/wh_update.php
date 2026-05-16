<?
	include "com.php";
	
	

	$datas = explode(",", $_POST['ch_data']);
	

	$date = date("Y-m-d H:i:s");
	$time = date("H:i:s");
	for($i=0;$i<count($datas); $i++)
	{
	
		$idx = $datas[$i];
		
		if ($idx == "") continue;
		
		$sql = "c_state = 'Complete', c_e_date = '$date' where idx='$idx'";
		


		$db->update($coin_sell_list, $sql);
		
	}
	
	
		$tools->alertJavaGo('Complete.', 'main.php?menu=8&sub_menu=1');
?>

