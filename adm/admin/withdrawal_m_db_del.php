<?
	
	include "com.php";
	
	$mode = $_REQUEST[mode];
	$start = $_REQUEST[start];
	$serial = $_REQUEST[sidx];
	$memo = $_REQUEST[memo];
	$check = $_REQUEST[check];
	$date = date("Y-m-d");
	$time = date("H:m:s");

		$sql = "delete from kang_point where idx = '$serial'";
		$db->result($sql);
		js("alert('삭제되었습니다');location.replace('main.php?menu=4&sub_menu=4&start=$start')");
?>