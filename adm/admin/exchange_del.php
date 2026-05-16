<? 
//error_reporting( E_ALL );
//ini_set( "display_errors", 1 );

include "com.php";

	$mode	= $_POST['mode'];
	$start	= $_POST['start'];
	$idx = $_REQUEST['sidx'];
	$ethselect = $_POST['ethselect'];

	$txid = $_POST['txid_c'];



			

		$date = date("Y-m-d H:i:s");

		$sql = " where idx='$idx'";
		
		$db->delete("exchange", $sql);

		js("alert('삭제되었습니다');location.replace('main.php?menu=2&sub_menu=2&start=$start&ethselect_pr=$ethselect')");
			

?>