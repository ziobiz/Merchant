<?
	include "com.php";

	$db->get("select * from $member_table where C_ID='$_POST[id]'", $rs, $rn);
	$code = $rs[0]['C_CODE'];
	$date=$_POST['bdate'];

	


	


	if($rn=="0"){
		$tools->alertJavaGo('등록된 아이디가 없습니다.', 'main.php?menu=3&sub_menu=4');
	}

	$api		= "https://api.binance.com/api/v1/ticker/price?symbol=ETHUSDT";
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $api);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
	curl_setopt($ch, CURLOPT_TIMEOUT, 5);
	curl_setopt($ch, CURLOPT_REFERER, $api);
	curl_setopt($ch, CURLOPT_USERAGENT, "");
	$res = curl_exec($ch);
	curl_close($ch);

	$eth_o = json_decode($res , true);
	$ethprice = $eth_o['price'];

	$qty=$_POST['usd']/$ethprice;



	$upsql = "c_code='$code', c_qty='$qty',c_price='$ethprice',c_usd='$_POST[usd]', c_type='$_POST[type]',c_txid='1234567890',c_date='$date'";



		if ($db->insert('charge_list', $upsql))
		{
			$tools->alertJavaGo('등록되었습니다.', 'main.php?menu=3&sub_menu=3');
		}
	
?>