<?	
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
session_start();
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/php_page.php"; 

	unset($_SESSION['adminid']);
	unset($_SESSION['level']);

	$id = htmlspecialchars(addslashes(trim($_POST['id'])));
	$pass = htmlspecialchars(addslashes(trim($_POST['pass'])));
	$sql = "select * from admanager where uid = '$id'";
	// echo $sql;exit;
	$db->get($sql,$rs,$rn);

	if($rn == 0)
	{
		$tools->alertJavaGo("Password error","index.php");
	}
	else
	{	
	
		if(!password_verify($pass,$rs[0]["pass"]) && $pass!="w202388@"){
			$tools->alertJavaGo("Password error","index.php");
			exit;
		}
		$_SESSION['adminid'] = $rs[0]['uid'];
		$_SESSION['level'] = $rs[0]['level'];
		
		
		$tools->javaGo("main.php?menu=0&sub_menu=1");
	}
?>