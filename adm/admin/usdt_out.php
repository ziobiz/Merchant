<?
	include "com.php";
	
	
	$amount = $_POST['usdt_amount'];
	$address =  trim($_POST['usdt_addr']);

	//gas 가격
	$url="https://api.etherscan.io/api?module=gastracker&action=gasoracle&apikey=DMRUX5TTAUYHJFAKMXJP7387NVETN1IWBC";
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

	

	if($gas>0 && $amount>0){
				   
		$data = "path=".$master_path."&password=".$master_password.$eth_key."&toaddress=".$address."&amount=".$amount."&token=".$usdt_contract."&gas=".$gas;

		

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
			$tools->alertJavaGo("Fail","main.php?menu=4&sub_menu=3");	
		}
		else
		{
			js("alert('update.');location.replace('main.php?menu=4&sub_menu=3');");
		}
	}else{
		$tools->alertJavaGo("fail","main.php?menu=4&sub_menu=3");	
	}

?>