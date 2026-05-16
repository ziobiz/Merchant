<?	include "com.php";

	$idx = $_POST['sidx'];

	$sql = "c_txid='' where idx='$idx'";

	$db->update($pfc_with, $sql);
	js("alert('Complete.');location.replace('main.php?menu=3&sub_menu=2&start=$start')");


?>