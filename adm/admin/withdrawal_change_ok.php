<?
	include "com.php";

	$idx = $_POST['idx'];
	$type2 = $_POST['types'];
	$date  = $_POST['dates'];
	$state = $_POST['ststus'];
	$cash = trim($_POST['cash']);

	if($cash == "500") {$type="1";}
	if($cash == "1000") {$type="2";}
	if($cash == "5000") {$type="3";}
	if($cash == "10000") {$type="4";}
	if($cash == "50000") {$type="5";}
	if($cash == "100000") {$type="6";}

	$sql = "c_cash='$cash',c_type='$type',c_date='$date',c_state='$state',c_type2='$type2' where idx='$idx'";
	$db->update($sell_table, $sql);

	$tools->alertJavaGo('수정을 완료하였습니다.', "main.php?menu=3&sub_menu=1&start=".$start);
?>