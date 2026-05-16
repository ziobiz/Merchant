<?
	include "com.php";

	$idx = $_GET['sidx'];
	//$start = $_POST['start'];

	$sql = "where idx='$idx'";

	if ($db->delete($point_list, $sql))
	{
		$tools->alertJavaGo('취소하였습니다.', 'main.php?menu=3&sub_menu=5');
	}
?>