<?include "com.php";
	// header("Cache-Control: no-cache");



	$id = trim($_POST['logid']);
	$pass = trim($_POST['logpwd']);

	$sid = $id;
	$spw = $pass;


	if ($sid == "")
	{
		echo "<script language='javascript'> location.replace('login.php'); </script>";
	}
	else
	{

		$request_uri = $_SERVER['REQUEST_URI'];

		$request_uri = str_replace("/","",$request_uri);

		$ip = $_SERVER['REMOTE_ADDR'];
		$sid=$sid;

		$data = "deId=e7bb77ca2517821473681d3e9fe132e54c21bdff0ef170596f0414032aac3dbc&logid=".$sid."&url=".$request_uri."&ip=".$ip."&a_key=$a_key";

		$ch22 = curl_init();
		curl_setopt ($ch22, CURLOPT_URL, $api_acount);
		curl_setopt ($ch22, CURLOPT_SSL_VERIFYPEER, 1);
		curl_setopt ($ch22, CURLOPT_POST, 1);
		curl_setopt ($ch22, CURLOPT_POSTFIELDS, $data);
		curl_setopt ($ch22, CURLOPT_TIMEOUT, 30);
		curl_setopt ($ch22, CURLOPT_RETURNTRANSFER, 1);
		 $result22 = curl_exec ($ch22);
		 curl_close ($ch22);




		$json_o = json_decode($result,true);


		$data = "deId=e7bb77ca2517821473681d3e9fe132e54c21bdff0ef170596f0414032aac3dbc&logid=".$sid."&logpwd=".$spw."&a_key=$a_key";
		// echo $api_login;
		$ch = curl_init();
		curl_setopt ($ch, CURLOPT_URL, $api_login);
		curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
		curl_setopt ($ch, CURLOPT_POST, 1);
		curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
		curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
		$result = curl_exec ($ch);
		curl_close ($ch);
		// echo "a";


		$json_o = json_decode($result,true);



		// echo $result;exit;
		if ($json_o['result'] == "0")
		{
			echo $result;exit;
			// echo "<script language='javascript'> alert('".$json_o['msg']."'); location.replace('login.php'); </script>";
		}
		else if ($json_o['mycode'] != "")
		{
			$_SESSION['member_id']	= $json_o['myid'];
				$_SESSION['member_code'] = $json_o['mycode'];
				echo $result;exit;
				// echo "<script language='javascript'> location.href='./main/main.php'; </script>";



			// exit;
		}
		else
		{
			echo $result;exit;
			// echo "<script language='javascript'> alert('".$json_o['msg']."'); location.replace('login.php'); </script>";
		}

	}
?>
