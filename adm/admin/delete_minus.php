<?
	include "com.php";	
	
	$idx = $_GET['idx'];
	
	$sql = "where idx='$idx'";
	
	$db->delete("su", $sql);
	
	$tools->alertJavaGo('삭제되었습니다.', 'main.php?menu=5&sub_menu=3');

?>