<?
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 	

	$userid		= preg_replace("/[ #\&\+\-%=\/\\\:;,\.'\"\^`~\_|\!\?\*$#<>()\[\]\{\}]/i", "",$_POST['userid']);
	$passwd		= $_POST['passwd'];
	$price		= $_POST['price'];
	$deId		= $_POST['deId'];
	$type		= $_POST['types'];
	$txid		= preg_replace("/[ #\&\+\-%=\/\\\:;,\.'\"\^`~\_|\!\?\*$#<>()\[\]\{\}]/i", "",$_POST['txid']);
	$coin_type		= $_POST['coin_type'];

	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{

		
		$DB->get("select * from $member_table where C_ID='$userid' and C_FIN_PASS='$passwd'", $custs, $custn);
		$jik			= $custs[0]['C_JIK'];
		$member_code	= $custs[0]['C_CODE'];

		

		if ($custn == 0)
		{
				$result = array("result"=>"0","msg"=>"user password is wrong");
				echo json_encode($result);
		}
		else if ($jik >= $type)
		{
		
				$result = array("result"=>"0","msg"=>"Please choose another package");
				echo json_encode($result);
		}
		else
		{
				$DB->get("select * from $sell_table  where c_txid like '%$txid%'",$moneys_all,$moneyn_all);

				if($moneyn_all>0){
					$result = array("result"=>"0","msg"=>"Txid Already used");
					echo json_encode($result);
					exit;
				}

				$DB->get("select * from $charge_list  where c_txid like '%$txid%'",$chars_all,$charn_all);

				if($charn_all>0){
					$result = array("result"=>"0","msg"=>"Txid Already used");
					echo json_encode($result);
					exit;
				}

				
				$DB->get("select * from $sell_table  where c_code = '$member_code' and c_state1='Request'"  ,$moneys_all,$moneyn_all);


				if($moneyn_all>0){
					$result = array("result"=>"0","msg"=>"Package Request");
					echo json_encode($result);
					exit;
				}				


				$DB->get("select sum(c_cash) as total from $sell_table where c_code = '$member_code' and c_state1='Active'"  ,$moneys,$moneyn);

				$amount = 0;

				if ($type == "1") $amount = 300-$moneys[0]['total'];
				if ($type == "2") $amount = 1000-$moneys[0]['total'];
				if ($type == "3") $amount = 3000-$moneys[0]['total'];
				if ($type == "4") $amount = 5000-$moneys[0]['total'];
				if ($type == "5") $amount = 10000-$moneys[0]['total'];
				if ($type == "6") $amount = 30000-$moneys[0]['total'];
				if ($type == "7") $amount = 50000-$moneys[0]['total'];
			
				$pv = $amount;


				if($coin_type=="pando"){
					$coin_qty = floor(($amount / $price)*100)/100;
				}else{
					$coin_qty = floor(($amount / $price)*10000)/10000;
				}

				$date = date("Y-m-d H:i:s");				
				$state="upgrade";

				$DB->get("select * from $su_list", $rs, $rn);
				$eth_wallet = strtolower($rs[0]['c_addr']);
				$pando_wallet = strtolower($rs[0]['c_pandoaddrs']);
				

				

				//판도매출
				if($coin_type=="pando"){

				
					$DB->get("select * from $sell_table where c_type2='pando' and c_block_num!='' order by idx desc limit 0,1", $rs, $rn);
					if($rs[0]['c_block_num']==""){
						$last_bl_num = 0;
					}else{
						$last_bl_num = $rs[0]['c_block_num'] - 100000;
					}

			
					$url="https://api.etherscan.io/api?module=account&action=tokentx&contractaddress=$hntc_contract&address=$pando_wallet&startblock=$last_bl_num&endblock=99999999&sort=asc&apikey=JXTPW2QGQN5HK7NG3WVVIMY85E27GEXNAU";
					$ch = curl_init();
					curl_setopt ($ch, CURLOPT_URL, $url);
					curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
					curl_setopt ($ch, CURLOPT_POST, 1);
					curl_setopt ($ch, CURLOPT_POSTFIELDS, '');
					curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
					curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
					$result1 = curl_exec ($ch);
					curl_close ($ch);

					$json_data1 = json_decode($result1, true);					
					
					$count	= count($json_data1['result']);
				
					
					$coin_check = "no";			
					for($i=0;$i<$count;$i++)
					{
						// && $json_data1['result'][$i]['confirmations'] > 0
						if ($json_data1['result'][$i]['hash'] == $txid && $json_data1['result'][$i]['to']==$pando_wallet)
						{
							
							$bl_num = $json_data1['result'][$i]['blockNumber'];

							$qty	= $json_data1['result'][$i]['value'] / 1000000000000000000;
						

							$qty=floor($qty*10000)/10000;

							if($coin_qty<=$qty){
					
							$edate = date("Y-m-d", strtotime("365 day"));

							$sql = "c_code		='$member_code',
							c_id		='$userid',
							c_date		='$date',
							c_cash		='$amount',
							c_pv		='$pv',
							c_price		='$price',
							c_bit		='$coin_qty',
							c_type2		='$coin_type',
							c_type		='$type',
							c_state		='$state',
							c_state1	='Active',
							c_txid		='$txid',
							c_dis		='0',
							c_block_num='$bl_num',
							c_edate='$edate'";		
							$DB->insert($sell_table, $sql);

							
					
							$jik_sql1 = "C_Edate='$edate' where C_CODE='$member_code'";
							//$DB->update($member_table, $jik_sql1);


							$coin_check = "yes";			
							break;
							}
						}					
					}

					if($coin_check=="no"){
						$sql = "c_code		='$member_code',
							c_id		='$userid',
							c_date		='$date',
							c_cash		='$amount',
							c_pv		='$pv',
							c_price		='$price',
							c_bit		='$coin_qty',
							c_type2		='$coin_type',
							c_type		='$type',
							c_state		='$state',
							c_state1	='Request',
							c_txid		='$txid',
							c_dis		='0'";	
							$DB->insert($sell_table, $sql);
					}
				//이더매출
				}else if($coin_type=="eth"){
					$DB->get("select * from $sell_table where c_type2='eth' and c_block_num!='' order by idx desc limit 0,1", $rs, $rn);
					if($rs[0]['c_block_num']==""){
						$last_bl_num = 0;
					}else{
						$last_bl_num = $rs[0]['c_block_num'] - 100000;
					}

					$url="https://api.etherscan.io/api?module=account&action=txlist&address=$eth_wallet&startblock=$last_bl_num&endblock=99999999&sort=asc&apikey=JXTPW2QGQN5HK7NG3WVVIMY85E27GEXNAU";
					$ch = curl_init();
					curl_setopt ($ch, CURLOPT_URL, $url);
					curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
					curl_setopt ($ch, CURLOPT_POST, 1);
					curl_setopt ($ch, CURLOPT_POSTFIELDS, '');
					curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
					curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
					$result = curl_exec ($ch);
					curl_close ($ch);

					$json_data = json_decode($result, true);					
					
					$count	= count($json_data['result']);
				
					
					$coin_check = "no";			
					for($i=0;$i<$count;$i++)
					{
						// && $json_data['result'][$i]['confirmations'] > 0
						if ($json_data['result'][$i]['hash'] == $txid && $json_data['result'][$i]['to']==$eth_wallet)
						{
							
							$bl_num = $json_data['result'][$i]['blockNumber'];

							$qty	= $json_data['result'][$i]['value'] / 1000000000000000000;
						

							$qty=floor($qty*10000)/10000;
							if($coin_qty<=$qty){
					
							$edate = date("Y-m-d", strtotime("365 day"));

							$sql = "c_code		='$member_code',
							c_id		='$userid',
							c_date		='$date',
							c_cash		='$amount',
							c_pv		='$pv',
							c_price		='$price',
							c_bit		='$coin_qty',
							c_type2		='$coin_type',
							c_type		='$type',
							c_state		='$state',
							c_state1	='Active',
							c_txid		='$txid',
							c_dis		='0',
							c_block_num='$bl_num',
							c_edate='$edate'";	
							$DB->insert($sell_table, $sql);

							
					
							$jik_sql1 = "C_Edate='$edate' where C_CODE='$member_code'";
							//$DB->update($member_table, $jik_sql1);							


							$coin_check = "yes";			
							break;
							}
						}					
					}

					if($coin_check=="no"){
						$sql = "c_code		='$member_code',
							c_id		='$userid',
							c_date		='$date',
							c_cash		='$amount',
							c_pv		='$pv',
							c_price		='$price',
							c_bit		='$coin_qty',
							c_type2		='$coin_type',
							c_type		='$type',
							c_state		='$state',
							c_state1	='Request',
							c_txid		='$txid',
							c_dis		='0'";	
							$DB->insert($sell_table, $sql);
					}

				}else{
					$result = array("result"=>"0","msg"=>"packagebuy fail");
					echo json_encode($result);
					exit;
				}



				$DB->get("select * from $member_table where C_CODE='$member_code'", $custss, $custnn);
				$c_c_code = $custss[0]['C_C_CODE'];
				
				$DB->get("select * from $sell_table where c_code = '$member_code' and c_state!='injung' and c_state1='Active'" ,$moneys_all1,$moneyn_all1);

				if($moneyn_all1==1){
					$sql = "C_C_CNT = C_C_CNT+1  where C_CODE='$c_c_code'";
					$DB->update($member_table, $sql);
				}


				$DB->get("select sum(c_cash) as c_cash from $sell_table  where c_code = '$member_code' and c_state1='Active' "  ,$moneys_all,$moneyn_all);
				$cash = $moneys_all[0]['c_cash'];

				if($cash >= "50000") $type="7";
				else if($cash >= "30000") $type="6";
				else if($cash >= "10000") $type="5";
				else if($cash >= "5000") $type="4";
				else if($cash >= "3000") $type="3";
				else if($cash >= "1000") $type="2";
				else if($cash >= "300") $type="1";

				$jik_sql1 = "C_JIK='$type' where C_CODE='$member_code'";
				$DB->update($member_table, $jik_sql1);

	


				$result = array("result"=>"1","msg"=>"Complete");
				echo json_encode($result);
			
					 
				
				
		
		} // 2
	} //1

?>