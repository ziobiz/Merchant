<?
	include "com.php";

	$idx = $_GET[iidx];

	$sql= " where idx='$idx'";
	
	$db->delete($airdrop_table, $sql);

	$tools->alertJavaGo('해당 입금내역을 삭제하였습니다.', 'main.php?menu=2&sub_menu=3');
?>