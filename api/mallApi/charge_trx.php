<?


			$data = "fromaddress=".$custs['C_TRX']."&pr_key=".$custs['C_TRX_PK']."&toaddress=".$masterTronAd."&amount=".$real_amount;
			
	
    
			$ch = curl_init();
			curl_setopt ($ch, CURLOPT_URL, $tron_send);
			curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
			curl_setopt ($ch, CURLOPT_POST, 1);
			curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
			curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
			curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
			$result = curl_exec ($ch);
			
			curl_close ($ch);
		
			$balance_eth=floor(($balance_eth-$minus)*10000)/10000;
			$charge_eth = json_decode($result,true);
			
			if ($charge_eth['txid'] != "")
			{
				$date = date("Y-m-d H:i:s");

				$sql = "c_date	='$date',
						c_code	='$member_code',
						c_qty	='".($balance_eth)."',
						c_type	='trx',
						c_txid	='".$charge_eth['txid']."',
						c_state='1'";
				
				$DB->insert($sql,array(),"key",$charge_list);
			}

?>