<?
include $_SERVER["DOCUMENT_ROOT"]."/include/com.php";

	$mem_id = $_SESSION['member_id'];


	$data = "deId=e7bb77ca2517821473681d3e9fe132e54c21bdff0ef170596f0414032aac3dbc&user_id=".$mem_id."&a_key=".$a_key;
	$ch = curl_init();
	curl_setopt ($ch, CURLOPT_URL, $api_balance);
	curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
	curl_setopt ($ch, CURLOPT_POST, 1);
	curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
	curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
	curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
	$result = curl_exec ($ch);
	curl_close ($ch);
	// echo $result;
	// exit;
	$cart_id = $_SESSION["member_id"];

	$json_balance = json_decode($result,true);
	$shopping_cart_cookie = json_decode($_COOKIE["shopping_cart".$cart_id],true);

	if(count($_SESSION["shopping_cart"]) == 0 && count($shopping_cart_cookie) > 0 ){

		$_SESSION["shopping_cart"]=$shopping_cart_cookie;

	}



	// print_r($_SESSION);exit;
?>

