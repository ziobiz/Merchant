<?
	include "com.php";
	
	
	$amount = $_POST['btc_amount'];
	$address =  trim($_POST['btc_addr']);



				   
	$ch = curl_init();
	curl_setopt ($ch, CURLOPT_URL, $send_api);
	curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
	curl_setopt ($ch, CURLOPT_POST, 1);
	curl_setopt ($ch, CURLOPT_POSTFIELDS, "deId=".$api_btc_key."&bitAccount=".$master_account."&sendAddress=$address&sendBtc=".$amount);
	curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
	curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
	$result = curl_exec($ch);
	curl_close ($ch);
						


	$json_o = json_decode($result, true);	

	 if ($json_o['result'] != "1")
	 {
			$tools->alertJavaGo("not enough btc","main.php?menu=4&sub_menu=3");	
	 }
	 else
	 {
		js("alert('update.');location.replace('main.php?menu=4&sub_menu=3');");
	 }

?>