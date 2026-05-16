<?


			$ROOT = $_SERVER['DOCUMENT_ROOT'];

			include_once("$ROOT/lib/config.php");
			include_once("$ROOT/admin/deposit/basic_class.php");
			//include_once("$ROOT/lib/basic_class.php");
			include_once("$ROOT/lib/common.php");
			include_once("$ROOT/lib/php_page.php");
			include_once("$ROOT/lib/php_function.php");
			include_once("./com_class.php");

			$LOG_LEVEL = 1;
			$LOG_TAG = "[MCON] ".basename(__FILE__);
			
			$balance_eth = $_REQUEST["balance"];
			$member_id = strtolower($_REQUEST["userid"]);
			$member_code = $_REQUEST["userno"];
			$wallet_file = $_REQUEST["wallet"];
			if ($balance_eth == "") {
				fatal_log("invalid param : balance_eth is empty");
				echo "invalid param : c_coin is empty";
				return;
			}
			$real_amount = $balance_eth - 0.02;

			err_log(" input id:$member_id, no:$member_code wallet:$wallet_file, balance_eth :$balance_eth, real:$real_amount");

			/***************************
			 * *************************
			 * 이하 기존로직 
			 * balance_eth : 입금된 eth?
			 * real_amount :   balance_eth - 0.02
			 * *************************
			***************************/

			
			$db->get("select * from $sell_table where c_code='$member_code' and c_state='Request' order by idx desc limit 0,1", $ethprices, $ethpricen);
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
				$res = "";

				$eth_o = json_decode($res , true);
				$ethprice = $eth_o['price'];
				$ethprice = $ethprice;
			}

			

			$charge_list = "charge_list";
			if($ethprice<'0' || $ethprice==''){
				$db->get("select * from $charge_list order by idx desc", $ethprices1, $ethpricen1);
				$ethprice=$ethprices1[0]['c_price'];
			}
			
			$ethprice  = $ethprice;

			
			if($real_amount>0.02){

			$usd_amount=$balance_eth*$ethprice;		
			
				$data = "path=".$wallet_file."&password=".$member_id.$eth_key."&toaddress=".$master_wallet."&amount=".$real_amount;

				err_log($LOG_TAG."api ====> curl '$eth_send'  -d '$data'");
				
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
				
				//$charge_eth = array("txhash" => "0xXXXXXXXXXXXXXXXXXXXXXXXXXX=>$balance_eth");

				$balance_eth = $balance_eth *10000;
				$balance_eth = floor($balance_eth) / 10000;

				$txhash = $charge_eth['txhash'];
				if ($charge_eth['txhash'] != "")
				{
					$date = date("Y-m-d H:i:s");

					$sql = "c_date	='$date',
							c_code	='$member_code',
							c_qty	='$balance_eth',
							c_type	='eth',
							c_usd	='$usd_amount',
							c_price	='$ethprice',
							c_txid	='$txhash'";
			
					
					$db->insert($charge_list, $sql);
				}else{
					$date = date("Y-m-d H:i:s");

					$sql = "c_date	='$date',
							c_code	='$member_code',
							c_qty	='$balance_eth',
							c_type	='eth',
							c_usd	='0',
							c_price	='$ethprice',
							c_txid	='$txhash'";
			
					
					$db->insert($charge_list, $sql);
				}
			}

				
			


			//매출 업데이트 처리
			$sql = "select * from $sell_table where c_code='$member_code' and c_state='Request' order by idx desc";
			$db->get($sql, $mines, $minen);
				
			//2시간 이내 조건			
			$gday_1 = strtotime($mines[0]['c_date']);
			$gday_2 = strtotime(date("Y-m-d H:i:s"));

			$interval = floor(($gday_2 - $gday_1)/60);

			if($interval<241){

				
				$date21 = "2020-07-13 23:59:59";

				$date22 = date("Y-m-d", strtotime("-2 day"))." 23:59:59";

				$db->get("select sum(sil) as total from $bonus_table where c_code='$member_code'", $totalbonuss2, $totalbonusn2);

				//출금
				$db->get("select sum(c_total) as total from $with_list where c_code='$member_code'", $withs, $withn);	


				$db->get("select sum(c_usd) as total from $charge_list where c_code='$member_code'", $charges, $chargen);
				
				$db->get("select sum(c_cash) as total from $sell_table where c_code='$member_code' and (c_state='Active' or c_state='Refund')", $sells, $selln);

				$dis_money=$totalbonuss2[0]['total']-$withs[0]['total'];

				
				if($dis_money<0){
					$EMONEY_Product=$charges[0]['total']-$sells[0]['total']+$totalbonuss2[0]['total']-$withs[0]['total'];
				}else{
					$EMONEY_Product=$charges[0]['total']-$sells[0]['total'];
				}
				//$EMONEY_Product=$charges[0]['total']-$sells[0]['total'];

			

				if ($mines[0]['c_cash'] <= $EMONEY_Product)
				{
					$idx=$mines[0]['idx'];
					//매출업데이트
					$sql = "c_state='Active' where idx='$idx'";
					$db->update($sell_table, $sql);
				}
			}

?>