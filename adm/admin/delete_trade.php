<?
	include "com.php";

	$idx = $_GET[idx];


	$sql= " where idx='$idx'";
	$db->delete("tradeInfo", $sql);


	$tools->alertJavaGo('해당 트레이드를 삭제하였습니다.', 'main.php?menu=2&sub_menu=2');
?>