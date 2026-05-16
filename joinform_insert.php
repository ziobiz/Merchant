<?	include "com.php";

// phpinfo();exit;
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );


	$div = htmlspecialchars(addslashes($_POST["div"]));
	$recom01 = htmlspecialchars(addslashes($_POST["recom01"]));
	$C_ANAME = htmlspecialchars(addslashes($_POST["C_ANAME"]));
	$C_ATEL = htmlspecialchars(addslashes($_POST["C_ATEL"]));
	$C_ADIV = htmlspecialchars(addslashes($_POST["C_ADIV"]));
	$C_AREG = htmlspecialchars(addslashes($_POST["C_AREG"]));
	$C_ZIP = htmlspecialchars(addslashes($_POST["C_ZIP"]));
	$C_ADDR = htmlspecialchars(addslashes($_POST["C_ADDR"]));
	$C_ADDR2 = htmlspecialchars(addslashes($_POST["C_ADDR2"]));
	$C_NAME = htmlspecialchars(addslashes($_POST["C_NAME"]));
	$C_HAND = htmlspecialchars(addslashes($_POST["C_HAND"]));
	$C_ID = htmlspecialchars(addslashes($_POST["C_ID"]));
	$C_PASS = htmlspecialchars(addslashes($_POST["C_PASS"]));
	$C_PASS2 = htmlspecialchars(addslashes($_POST["C_PASS2"]));
	$C_BANK = htmlspecialchars(addslashes($_POST["C_BANK"]));
	$C_BANKNUM = htmlspecialchars(addslashes($_POST["C_BANKNUM"]));
	$C_BANKNAME = htmlspecialchars(addslashes($_POST["C_BANKNAME"]));
	$C_PRODUCT = htmlspecialchars(addslashes($_POST["C_PRODUCT"]));
	$C_C_CODE = htmlspecialchars(addslashes($_POST["C_C_CODE"]));
	$c_agree1 = htmlspecialchars(addslashes($_POST["c_agree1"]));
	$c_agree2 = htmlspecialchars(addslashes($_POST["c_agree2"]));



	/*
	if(!password_verify($certi_input,$certi_code)){
		// $result = array("result"=>"0","msg"=>"Please check the authentication number.");
		// echo json_encode($result);
		// exit;

	}
	*/


	$request_uri = $_SERVER['REQUEST_URI'];
	$request_uri = str_replace("/","",$request_uri);
	$ip = $_SERVER['REMOTE_ADDR'];
	$sid=$c_id;

	$data = "deId=e7bb77ca2517821473681d3e9fe132e54c21bdff0ef170596f0414032aac3dbc&logid=".$sid."&url=".$request_uri."&ip=".$ip;

	$ch22 = curl_init();
	curl_setopt ($ch22, CURLOPT_URL, $api_acount);
	curl_setopt ($ch22, CURLOPT_SSL_VERIFYPEER, 1);
	curl_setopt ($ch22, CURLOPT_POST, 1);
	curl_setopt ($ch22, CURLOPT_POSTFIELDS, $data);
	curl_setopt ($ch22, CURLOPT_TIMEOUT, 30);
	curl_setopt ($ch22, CURLOPT_RETURNTRANSFER, 1);
	$result22 = curl_exec ($ch22);
	curl_close ($ch22);
	// echo $result22;
	// echo $api_signup;exit;
	$data = "deId=e7bb77ca2517821473681d3e9fe132e54c21bdff0ef170596f0414032aac3dbc&div=$div&recom01=$recom01&C_ANAME=$C_ANAME&C_ATEL=$C_ATEL&C_ADIV=$C_ADIV&C_AREG=$C_AREG&C_ZIP=$C_ZIP&C_ADDR=$C_ADDR&C_ADDR2=$C_ADDR2&C_NAME=$C_NAME&C_HAND=$C_HAND&C_ID=$C_ID&C_PASS=$C_PASS&C_PASS2=$C_PASS2&C_BANK=$C_BANK&C_BANKNUM=$C_BANKNUM&C_BANKNAME=$C_BANKNAME&C_PRODUCT=$C_PRODUCT&C_C_CODE=$C_C_CODE&c_agree1=$c_agree1&c_agree2=$c_agree2";

	// echo $data;exit;
	$ch = curl_init();
	curl_setopt ($ch, CURLOPT_URL, $api_signup);
	curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
	curl_setopt ($ch, CURLOPT_POST, 1);
	curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
	curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
	curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
	$result = curl_exec ($ch);

	// $error_msg = curl_error($ch);
	curl_close ($ch);


	$json_o = json_decode($result,true);

		$_SESSION['member_id']	= $json_o['c_id'];
		$_SESSION['member_code'] = $json_o['code'];
		$_SESSION["user_type"] =1;


	echo $result;
	exit;


	//echo "<script language='javascript'> alert('".$json_o['msg']."'); location.replace('login.php'); </script>";
?>