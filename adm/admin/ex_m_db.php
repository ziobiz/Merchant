<?
	include "com.php";
	
	
	$idx = $_POST['sidx'];
	
	$sql = "where idx='$idx'";
	$db->delete($lanx_ex_diot, $sql);
	
	echo("<script>alert('삭제되었습니다.');location.replace('main.php?menu=4&sub_menu=4')</script>");
?>