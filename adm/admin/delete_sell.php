<?
	include "com.php";

	$idx = $_GET[idx];

	$db->get("select * from money_upgrade where idx='$idx'", $boards, $boardn);
	$code = $boards[0]['c_code'];
	$idx		= $boards[0]['idx'];
	$pv			= $boards[0]['c_pv'];
	$code		= $boards[0]['c_code'];
	$id			= $boards[0]['c_id'];







	

	$sql= " where idx='$idx'";
	$db->delete("money_upgrade", $sql);


	$tools->alertJavaGo('해당 매출을 삭제하였습니다.', 'main.php?menu=2&sub_menu=1');
?>