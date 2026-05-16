<?
	
	include "com.php";
	
	$mode = $_REQUEST[mode];
	$start = $_REQUEST[start];
	$serial = $_REQUEST[sidx];
	$memo = $_REQUEST[memo];
	$check = $_REQUEST[check];
	$date = date("Y-m-d");
	$time = date("H:m:s");

	if($mode == "update")
	{
		$sql = "update payout_member set C_PROCESS = 'Complete', C_CHECK = '$check', C_E_DATE = '$date',C_E_TIME='$time', MEMO = '$memo' where SERIAL = '$serial'";
		$db->result($sql);
		js("alert('입력되었습니다');location.replace('main.php?menu=3&sub_menu=1&start=$start')");
	}
	else if($mode == "delete")
	{
		$sql = "delete from payout_member where SERIAL = '$serial'";
		$db->result($sql);
		js("alert('삭제되었습니다');location.replace('main.php?menu=3&sub_menu=1&start=$start')");
	}
?>