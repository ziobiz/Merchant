<?
	include('com.php');

$id = trim($_REQUEST['uid']);     

	$ahsql = "select * from cust_member where C_ID = '$id'";
	$db->get($ahsql,$ahrs,$ahrn);



	if($ahrn > 0 ){
		echo("0");
	}else{
		echo("1");
	}

?>
