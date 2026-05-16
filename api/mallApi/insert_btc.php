<?
$date = date("Y-m-d H:i:s");

					

	

			$ch = curl_init();
			curl_setopt ($ch, CURLOPT_URL, $move_api);
			curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
			curl_setopt ($ch, CURLOPT_POST, 1);
			curl_setopt ($ch, CURLOPT_POSTFIELDS, 'deId='.$api_btc_key.'&bitAccount='.$member_id."&sendAccount=".$master_account."&sendBtc=".$bch_o['bitcoin']['bitbalance']);
			curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
			curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
			$result = curl_exec ($ch);
			curl_close ($ch);
			
			$json_o = json_decode($result, true);

		 if ($json_o['result'] != "1")
		 {
			
		 }
		 else
		 {
			 $date = date("Y-m-d H:i:s");

				


			$DB->insert("c_date=:date,c_code=:member_code,c_qty =:balance_btc,c_type='btc',c_state ='1'",
			array("date"=>$date,"member_code"=>$member_code,"balance_btc"=>$balance_btc),"key",$charge_list);

			 
			
			
		
		 }

		 ?>