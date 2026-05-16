<meta charset="utf-8">
<?
	include "com.php";
	
	$idx = $_GET['idx'];
	$start = $_GET[start];

	$sql = "where idx='$idx'";

	$db->delete($qna_list,$sql);

	$tools->alertJavaGo('삭제되었습니다.', 'main.php?menu=1&sub_menu=2');
?>