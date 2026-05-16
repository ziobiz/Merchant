<?
	include "com.php";	
	
	$idx = $_GET["idx"];
	
	$sql = "where idx='$idx'";
	
	$db->delete("auctionList", $sql);
	
	$tools->alertJavaGo('삭제되었습니다.', 'main.php?menu=7&sub_menu=2');

?>