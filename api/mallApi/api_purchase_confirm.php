<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");


	$deId		= $_POST['deId'];
	$userid		= $_POST['userid'];
	
	$txid		= trim($_POST['txid']);



	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	
	else
	{
		$DB->single("select * from $member_table where C_ID=:id", $custs, $custn,array("id"=>$userid),"key");

		if ($custn == 0)
		{
				$result = array("result"=>"0","msg"=>"user password is wrong");
				echo json_encode($result);
				exit;
		}

		else
		{

				$member_code	= $custs['C_CODE'];
				
				
				$DB->get("select * from $sell_table  where c_txid like :txid",$moneys_all,$moneyn_all,array("txid"=>"%$txid%"),"key");

				if($moneyn_all>0){
					$result = array("result"=>"0","msg"=>"Txid Already used");
					echo json_encode($result);
					exit;
				}

				$DB->get("select * from $charge_list where c_txid like :txid",$chars_all,$charn_all,array("txid"=>"%$txid%"),"key");

				if($charn_all>0){
					$result = array("result"=>"0","msg"=>"Txid Already used");
					echo json_encode($result);
					exit;
				}

				
				
				$DB->single("select * from $sell_table  where c_code = :code and c_state1='Request' limit 1"  ,$moneys_all,$moneyn_all,array("code"=>$member_code),"key");

				$cidx=$moneys_all['idx'];
				$ceth=$moneys_all['c_bit'];
				
				$c_txid=$moneys_all['c_txid'];
				if($cidx == ""){
					$result = array("result"=>"0","msg"=>"ERROR");
					echo json_encode($result);
					exit;
				}
				if($c_txid!="" && $ceth>0){
					$result = array("result"=>"0","msg"=>"Txid Already used");
					echo json_encode($result);
					exit;
				}

				
				$eth_wallet = "0xd0cc1e6c51e1c0cfbf4ad99a67333d4c49a48e13";

				

				$DB->single("select * from $sell_table where c_block_num!='' order by idx desc limit 0,1", $rs, $rn,array(),"key");
				if($rs['c_block_num']==""){
					$last_bl_num = 0;
				}else{
					$last_bl_num = $rs['c_block_num'] - 100000;
				}
				$DB->single("select * from $su_list", $infos, $infon,array(),"key");
				$c_addr = strtolower($infos['c_addr']);
		

				$url="https://api.etherscan.io/api?module=account&action=txlist&address=$c_addr&startblock=$last_bl_num&endblock=99999999&sort=asc&apikey=KNX9S52IN7U5TSJ48H343S87SMI9Y9USAV";
				$ch = curl_init();
				curl_setopt ($ch, CURLOPT_URL, $url);
				curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
				curl_setopt ($ch, CURLOPT_POST, 1);
				curl_setopt ($ch, CURLOPT_POSTFIELDS, '');
				curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
				curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
				$result = curl_exec ($ch);
				// echo $result;exit;
				curl_close ($ch);

				$json_data = json_decode($result, true);					
				
				$count	= count($json_data['result']);
			
				
				
				$coin_check = "no";			
				for($i=0;$i<$count;$i++)
				{
					
					// echo $json_data[result][$i][hash]." == ".$txid." && ".$json_data[result][$i][to]."==".$c_addr." && ".$json_data[result][$i][confirmations]." > ".$json_data['result'][$i]['value']/1000000000000000000;
					// echo "<br>";
					
					
					if ($json_data['result'][$i]['hash'] == $txid && $json_data['result'][$i]['to']==$c_addr && $json_data['result'][$i]['confirmations'] > 0)
					{
						// echo "Ddd";
						// continue;
						$bl_num = $json_data['result'][$i]['blockNumber'];
						$qty	= $json_data['result'][$i]['value'] / 1000000000000000000;	
							
						
					
						//$qty=floor($qty*10000)/10000;

						$qty=round($qty,4);

						if($ceth<=$qty){	
							$date = date("Y-m-d H:i:s");
							$edate=date("Y-m-d H:i:s",strtotime("+330 day"));

							
							$sql = "c_date		=:date,
									c_edate =:edate,
									c_txid		=:txid,
									c_block_num		=:bl_num,
									c_state1		='Active',
									c_eth = :qty where idx=:cidx and c_code=:member_code";
							
							$DB->update($sql,array("date"=>$date,"edate"=>$edate,"txid"=>$txid,"bl_num"=>$bl_num,"qty"=>$qty,"cidx"=>$cidx,	"member_code"=>$member_code),"key",$sell_table );

							$jik_sql1 = "C_Edate=:edate where C_CODE=:member_code";
							$DB->update($jik_sql1,array("edate"=>$edate,	"member_code"=>$member_code),"key",$member_table);
							
							
							
						}else{
							
							$sql = "c_txid		=:txid,
							c_block_num		=:bl_num,
							c_state1		='Request',
							c_eth = :qty  where idx=:cidx and c_code=:member_code";

							$DB->update($sql,array("txid"=>$txid,"bl_num"=>$bl_num,"qty"=>$qty,"cidx"=>$cidx,"member_code"=>$member_code),"key",$sell_table );
							

							
						}
						$coin_check = "yes";			
						break;

					}					
				}					

				if($coin_check=="no"){

					/*
					주소변경 할때 임시 txid저장
					*/
					$sql = "c_txid		=:txid,
							c_block_num		=:bl_num,
							c_state1		='Request',
							c_eth = :qty  where idx=:cidx and c_code=:member_code";

					$DB->update($sql,array("txid"=>$txid,"bl_num"=>$bl_num,"qty"=>$qty,"cidx"=>$cidx,"member_code"=>$member_code),"key",$sell_table );
					

					$result = array("result"=>"0","msg"=>"packagebuy fail");
					echo json_encode($result);
					exit;
				}else{

					$DB->single("select sum(c_cash) as total from $sell_table  where c_code = :code and c_state1='Active' order by c_cash desc"  ,$moneys_all,$moneyn_all,array("code"=>$member_code),"key");
					$cash = $moneys_all['total'];
	
					if($cash >= "100000") $type="8";
					else if($cash >= "60000") $type="7";
					else if($cash >= "20000") $type="6";
					else if($cash >= "10000") $type="5";
					else if($cash >= "7000") $type="4";
					else if($cash >= "3000") $type="3";
					else if($cash >= "1000") $type="2";
					else if($cash >= "300") $type="1";
	
					
					
					$jik_sql1 = "C_JIK=:type where C_CODE=:code";
					$DB->update( $jik_sql1,array("type"=>$type,"code"=>$member_code),"key",$member_table);
	
					$jik_sql1 = "c_level=:type where c_code=:code";
					//$DB->update( $jik_sql1,array("type"=>$type,"code"=>$member_code),"key",$board_type);

					$result = array("result"=>"1","msg"=>"Purchase Complete");
					echo json_encode($result);
				}
			
		} // 2
	} //1
?>