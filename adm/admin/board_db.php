<meta charset="utf-8">
<?
	include "com.php";
	
	$idx = $_GET['idx'];
	$start = $_GET["start"];
	$menu = $_GET["menu"];
	$sub_menu = $_GET["sub_menu"];

	$sql = "where idx='$idx'";



	$db->delete("$notice",$sql);

	$tools->alertJavaGo('삭제되었습니다.', 'main.php?menu='.$menu.'&sub_menu='.$sub_menu);
?>