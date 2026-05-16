<?
	include "com.php";

	$idx = $_POST['idx'];
	$dates  = $_POST['dates'];
	$price = $_POST['price'];
	$maxAmount = $_POST['maxAmount'];
	$c_type = trim($_POST['c_type']);

	$sql = "price='$price',maxAmount='$maxAmount',c_type='$c_type' where idx='$idx'";

	$db->update("tradeInfo", $sql);



	$tools->alertJavaGo('수정을 완료하였습니다.', "main.php?menu=2&sub_menu=2&start=".$start);
?>