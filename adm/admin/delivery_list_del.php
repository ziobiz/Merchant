<?
	include "com.php";	

	$idx = $_GET[idx];

	$sql= " where idx='$idx'";
	$db->delete($order_list, $sql);
	
	$tools->alertJavaGo('취소하였습니다.', 'main.php?menu=5&sub_menu=2');
?>