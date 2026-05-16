<?
	include "com.php";
	
	
	$amount = $_POST['hntc_amount'];
	$address =  trim($_POST['hntc_addr']);
	$url="https://api.etherscan.io/api?module=gastracker&action=gasoracle&apikey=QDKDPPQD8V9DWA58UBD8HY19NJ7S2KX9NU";
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
			curl_setopt($ch, CURLOPT_TIMEOUT, 5);
			curl_setopt($ch, CURLOPT_REFERER, $url);
			curl_setopt($ch, CURLOPT_USERAGENT, $agent);
			curl_setopt ($ch, CURLOPT_SSL_VERIFYHOST, 0); 
			curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 0);

			$res = curl_exec($ch);
			curl_close($ch);

			$gasprice= json_decode($res, true);


			$gas_price=$gasprice['result']['FastGasPrice'];

			if($gas_price>0){

				$sql = "c_gas='$gas_price' where idx='1'";

				$db->update($su_list, $sql);

			}

			$db->get("select * from $su_list", $infos, $infon);

			$gas=$infos[0]['c_gas'];
				   
	$data = "path=".$master_path."&password=".$master_password.$eth_key."&toaddress=".$address."&amount=".$amount."&token=".$hntc_contract."&gas=".$gas;


	$ch = curl_init();
	curl_setopt ($ch, CURLOPT_URL, $hntc_send);
	curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
	curl_setopt ($ch, CURLOPT_POST, 1);
	curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
	curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
	curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
	$result = curl_exec ($ch);
	curl_close ($ch);

	$charge_eth = json_decode($result,true);



	if ($charge_eth['txhash'] == "" || $charge_eth['txhash'] == "0")
	{
		$tools->alertJavaGo("fail","main.php?menu=4&sub_menu=3");	
	}
	else
	{
		js("alert('complete.');location.replace('main.php?menu=4&sub_menu=3');");
	}

?>

