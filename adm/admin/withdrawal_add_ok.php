<?
	include "com.php";

	$user_id	= $_POST['user_id'];
	$total	= $_POST['total'];
	$status		= $_POST['status'];
	$addr		= $_POST['addr'];

	 $db->get("select * from $su_list", $rrs, $rrn); 
	 $wfee = $rrs[0]['c_wfee'];

	$db->get("select * from $member_table where C_ID='$user_id'", $rs, $rn);

	if ($rn ==0)
	{js("alert('회원ID를 확인하세요.');location.replace('main.php?menu=3&sub_menu=1');");}
	else
	{
		$code = $rs[0]['C_CODE'];
		$date = $_POST['bdate'];
		$c_e_date="";

		

		$fee		= $total * $wfee / 100;
		$real_total	= $total + $fee;

		
			$api		= "https://global-openapi.bithumb.pro/openapi/v1/spot/ticker?symbol=AOA-USDT";
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $api);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
			curl_setopt($ch, CURLOPT_TIMEOUT, 5);
			curl_setopt($ch, CURLOPT_REFERER, $api);
			curl_setopt($ch, CURLOPT_USERAGENT, "");
			$res = curl_exec($ch);
			curl_close($ch);

			$aoa_o = json_decode($res , true);
			$aoaprice = $aoa_o[data][0][c];

			$sendBtc=floor($total/$aoaprice*100000000)/100000000;

			$c_e_date=$date;
		

		//매출등록
		$sql = "c_date		='$date',
				c_code		='$code',
				c_id		='$user_id',
				c_qty		='$sendBtc',
				c_addr		='$addr',
				c_fee		='$fee',
				c_total		='$real_total',
				c_state		='$status',
				c_price = '$aoaprice',
				c_type='aoa',
				c_e_date='$c_e_date'";

				//echo $sql;
			

		$db->insert($with_list, $sql);

		js("alert('출금 등록을 완료하였습니다.');location.replace('main.php?menu=3&sub_menu=1');");
	}
?>