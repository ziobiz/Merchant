<? include "com.php";

	$mode	= $_POST['mode'];
	$start	= $_POST['start'];
	$idx = $_POST['sidx'];
	$ethselect = $_POST['ethselect'];
	$adminid = $_SESSION["adminid"];

			$sql = "c_txid='',c_e_date='',c_state='Request' where idx='$idx'";

			
			$db->update($with_list, $sql);

		$tools->alertJavaGo('cancel', 'main.php?menu=3&sub_menu=2');
	
?>