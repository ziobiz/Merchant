<?
 
	
	$member_id		= strtolower($_GET['id']);
	


	

		$db->get("select * from $member_table where C_ID='$member_id'", $custs, $custn);
		


			$member_code	= $custs[0]['C_CODE'];
			$del			= $custs[0]['C_DEL'];
			$level			= $custs[0]['C_JIK'];
			$name			= $custs[0]['C_NAME'];
			$country		= $custs[0]['c_country_num'];
			$hand			= $custs[0]['C_HAND'];
			$c_c_code		= $custs[0]['C_C_CODE'];
			$soda			= $custs[0]['C_SODA'];
			$berry			= $custs[0]['C_BERRY'];
			$email			= $custs[0]['C_EMAIL'];
			$ethaddr		= $custs[0]['C_ETH'];
			$otp_code		= $custs[0]['C_OTP'];			
		
		
			if ($custs[0]['C_ETH'] != "" )
			{

				
				$data = "address=".$custs[0]['C_ETH'];

					
				$ch = curl_init();
				curl_setopt ($ch, CURLOPT_URL, $eth_balance);
				curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
				curl_setopt ($ch, CURLOPT_POST, 1);
				curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
				curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
				curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
				$result = curl_exec ($ch);
				curl_close ($ch);

				$eth_balance = json_decode($result,true);

				$balance_eth = $eth_balance['result'] / 1000000000000000000;

				$db->get("select * from $charge_list where c_code='$member_code' order by idx desc limit 0,1", $charsgs, $chargn);


				if ($chargn == 0) $gday1 = strtotime(date("Y-m-d H:i:s"));
				else $gday1 = strtotime($charsgs[0]['c_date']);

				$gday2 = strtotime(date("Y-m-d H:i:s"));


				$interval = ($gday2 - $gday1) / 60;
				
				if ($balance_eth > 0.02 && $interval >= 25)
				{
					$real_amount = $balance_eth - 0.02;

					//echo $real_amount;

					include "charge_eth.php";
				}
				else if ($chargn == 0)
				{
					$real_amount = $balance_eth - 0.02;

					//echo $real_amount;

					include "charge_eth.php";
				
				}
				

			}
			
	js("alert('complete.');location.replace('main.php?menu=1&sub_menu=1');");
?>