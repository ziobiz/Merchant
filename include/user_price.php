<? 	include "../include/com.php";

	$data = "deId=e7bb77ca2517821473681d3e9fe132e54c21bdff0ef170596f0414032aac3dbc&user_id=".$_SESSION['member_id']."&a_key=".$a_key;

	// $ch = curl_init();
	// curl_setopt ($ch, CURLOPT_URL, $api_user_price);
	// curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
	// curl_setopt ($ch, CURLOPT_POST, 1);
	// curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
	// curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
	// curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
	// $result = curl_exec ($ch);
	// echo $result;
	curl_close ($ch);

	$json_userprice = json_decode($result,true);

?>