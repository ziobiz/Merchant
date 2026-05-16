<?
	include "com.php";	
	
	$idx = $_GET[idxs];
	
	$sql = "where idx='$idx'";
	
	$db->delete("center", $sql);
	
	$tools->alertJavaGo('삭제되었습니다.', 'main.php?menu=4&sub_menu=4');

?>