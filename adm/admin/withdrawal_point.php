<? include "com.php";
	

	
	$mode	= $_POST['mode'];
	$start	= $_POST['start'];
	$serial = $_POST['sidx'];

	


	$db->get("select * from $point_list where idx='$serial'", $datas, $datan);
	
	$mid = $datas[0]['m_id'];
	$card_num = $datas[0]['c_card'];
	$amount = $datas[0]['c_amount'];
	//$fee = $datas[0]['c_fee'];
	//$krw = $datas[0]['c_krw'];
	

	$api_charge2="http://app.maccppoint.com/api/app/member_addpoint.php";

	//$db->get("select * from $su_list", $infos, $infon);
	//$krw = $infos[0]['c_krw'];
	//$fee	= ($amount * 0.05) * 10000;
	//$fee	= floor($fee) / 10000;
	//$real_qty = ($amount - $fee) * $krw;

	$data = "api_key=hnF!gR5T3*3D7@aR&mem_id=".$mid."&card_num=".$card_num."&amount=".$amount."&reqIp=52.74.171.221&use_type=up";



	$ch = curl_init();
	curl_setopt ($ch, CURLOPT_URL, $api_charge2);
	curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
	curl_setopt ($ch, CURLOPT_POST, 1);
	curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
	curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
	curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
	$result = curl_exec ($ch);
	curl_close ($ch);

	$json_p = json_decode($result,true);

	$point_msg=$json_p['msg'];
	$point_result=$json_p['result'];

	if($point_result=="ok"){
			
			$sql = "c_result='Complete' where idx='$serial'";
			$db->update($point_list, $sql);
			js("alert('complete.');location.replace('main.php?menu=3&sub_menu=5&start=$start')");

	}else{

		js("alert('fail.');location.replace('main.php?menu=3&sub_menu=5&start=$start')");
	}
	
?>