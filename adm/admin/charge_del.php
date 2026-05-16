<?
	include "com.php";	
	
	$idx = $_GET['idx'];
	
	$sql = "where idx='$idx'";
	
	$db->delete("charge_list", $sql);
	
	$tools->alertJavaGo('삭제되었습니다.', 'main.php?menu=3&sub_menu=3');

?>