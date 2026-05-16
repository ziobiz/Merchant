<?

			
			$db->get("select * from $sell_table where c_code='$member_code' order by idx desc limit 0,1", $ethprices, $ethpricen);
			$gday_1 = strtotime($ethprices[0]['c_date']);
			$gday_2 = strtotime(date("Y-m-d H:i:s"));

			$interval = floor(($gday_2 - $gday_1)/60);

	

			if($interval<241){
				$ethprice=$ethprices[0]['c_ethprice'];
				
			}else{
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
				$ethprice = round($ethprice ,2);
			}

			$ethprice  = round($ethprice ,2);


			if($ethprice>0){

			

			$usd_amount=$balance_eth*$ethprice;
			
			$data = "path=".$custs[0]['C_ETH_PATH']."&password=".$member_id.$eth_key."&toaddress=".$master_wallet."&amount=".$real_amount;

			$ch = curl_init();
			curl_setopt ($ch, CURLOPT_URL, $eth_send);
			curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
			curl_setopt ($ch, CURLOPT_POST, 1);
			curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
			curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
			curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
			$result = curl_exec ($ch);
			curl_close ($ch);

			$charge_eth = json_decode($result,true);

			$balance_eth = $balance_eth *10000;
			$balance_eth = floor($balance_eth) / 10000;

			if ($charge_eth['txhash'] != "")
			{
				$date = date("Y-m-d H:i:s");

				$sql = "c_date	='$date',
						c_code	='$member_code',
						c_qty	='$balance_eth',
						c_type	='eth',
						c_usd	='$usd_amount',
						c_price	='$ethprice',
						c_txid	='".$charge_eth['txhash']."'";
		
				$db->insert($charge_list, $sql);
			}

		}

?>