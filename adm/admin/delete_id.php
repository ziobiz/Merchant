<?
	include "com.php";	
	
	$idx = $_GET['idx'];
	
	$sql = "where idx='$idx'";
	
	$db->delete("admanager", $sql);
	
	$tools->alertJavaGo('삭제되었습니다.', 'main.php?menu=4&sub_menu=1');

?>