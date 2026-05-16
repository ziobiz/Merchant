<?
	include "com.php";

	
	$idx = $_GET['idx'];

	

	$date  = date("Y-m-d H:i:s");


	
	$sql = "c_edate='$date',c_state='Cancel' where idx='$idx'";


	$db->update("money_upgrade", $sql);	
		
	$tools->alertJavaGo('Complete.', "main.php?menu=2&sub_menu=3&start=".$start);
?>