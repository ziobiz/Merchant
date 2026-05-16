<?
	include "com.php";

	$sql = "select * from admanager where idx='$_POST[idx]'";
	$tel = htmlspecialchars(addslashes($_POST["tel"]));
	$hand = htmlspecialchars(addslashes($_POST["hand"]));
	// $hand =$_POST["hand"];
	
	$db->get($sql,$rs,$rn);
	
	$pass = password_hash(trim($_POST[pwd]),PASSWORD_DEFAULT);
	$upsql = "pass='$pass',date='$_POST[date]',name='$_POST[name]', tel='$tel',  hand='$hand',level='$_POST[level]' where idx='$_POST[idx]'";
	// echo $upsql;exit;
	$db->update('admanager', $upsql);
	
	$tools->alertJavaGo('수정되었습니다', 'main.php?menu=4&sub_menu=1');
?>