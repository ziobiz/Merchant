<?
	include "com.php";

	$idx = $_POST['sidx'];

	$sql= " where idx='$idx'";
	$db->delete($p2p, $sql);

	$tools->alertJavaGo('해당 이체내역을 삭제하였습니다.', 'main.php?menu=3&sub_menu=5');
?>