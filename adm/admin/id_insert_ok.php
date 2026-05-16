<?
	include "com.php";
	$pass = password_hash(trim($_POST[pwd]),PASSWORD_DEFAULT);
	$upsql = "uid='$_POST[id]', pass='$pass',date='$_POST[date]',name='$_POST[name]', tel='$_POST[tel]',hand='$_POST[hand]',level='$_POST[level]'";
	
	$sql = "select * from admanager where uid = '$_POST[id]'";
	$db->get($sql,$rs,$rn);
	
	if ($rn > 0 )
	{
		$tools->alertJavaGo('ID가 이미 사용되고 있습니다..', 'main.php?menu=4&sub_menu=1');
		Exit;
	}
	else{

		if ($db->insert('admanager', $upsql))
		{
			$tools->alertJavaGo('등록되었습니다.', 'main.php?menu=4&sub_menu=1');
		}
	}
?>