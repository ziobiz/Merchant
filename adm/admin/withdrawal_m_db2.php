<? include "com.php";
	
	$mode	= $_POST['mode'];
	$start	= $_POST['start'];
	$serial = $_POST['sidx'];
	
	

 if($mode == "2")
	{
			$date = date("Y-m-d H:i:s");
		
			$sql = "c_state = 'Cancel', c_e_date = '$date' where idx='$serial'";
			echo $sql;
			exit;
			$db->update($with_list, $sql);
	}
	$tools->alertJavaGo('cancel', 'main.php?menu=8&sub_menu=1');
?>