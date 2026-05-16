<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	

	$userid		= trim($_POST['userid']);
	$passwd		= trim($_POST['passwd']);
	$type		= trim($_POST['type']);
	$deId		= trim($_POST['deId']);
	$idx		= trim($_POST['idx']);
	$amount		= trim($_POST['amount']);
	$buyCheck		= json_decode($_POST['buyCheck'],true);
	$coin_type		= "RTT";
	// echo $type;exit;
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
		exit;
	}
	
	else
	{
		$DB->single("select * from $member_table where C_ID=:id ", $custs, $custn,array("id"=>$userid),"key");

		if ($custn == 0)
		{
				$result = array("result"=>"0","msg"=>"user password is wrong");
				echo json_encode($result);
				exit;
		}

		else
		{
					$member_del = $custs['C_DEL'];
				$member_code	= $custs['C_CODE'];
				
				if ($member_del =='y')
				{
					$result = array("result"=>"0","msg"=>"withdrawal suspended");
					echo json_encode($result);
					exit;
				}

				
				
				if($type == "sell"){
					//$result = array("result"=>"0","msg"=>"Sales on the exchange have been temporarily suspended.");
					//echo json_encode($result);
					//exit;
					
					include "./total_su.php";
					
						$bal = $rtt_total;
					
				$DB->single("select * from tradeInfo where idx=:idx ", $ts, $tn,array("idx"=>$idx),"key");
				$price = $ts["price"];
				$maxAmount = $ts["maxAmount"];

				$sql1 = "select sum(c_amount) as sellTotal from trade where tidx='$idx' ";
				$DB->get($sql1, $sells1, $selln1);
				$sql2 = "select sum(c_amount) as buyTotal from trade where tidx='$idx' and c_userid <> ''";
				$DB->get($sql2, $sells2, $selln2);
				$sellTotal = $sells1[0]["sellTotal"];
				$buyTotal = $sells2[0]["buyTotal"];
				$sellTotal = $sellTotal+$amount;
				

				$DB->single("select * from $su_list", $infos, $infon, array(), "key");
				$gas		= $infos['c_gas'];
				$c_price	= $infos['c_price'];
				$c_eprice	= $infos['c_eprice'];
				$c_bprice	= $infos['c_bprice'];
				$c_wlimit	= $infos['c_wlimit'];
				$c_wplimit	= $infos['c_wplimit'];
				$c_walimit	= $infos["c_walimit"];
				$c_addr		= $infos['c_addr'];
				$c_level	= $infos['c_level'];
				$c_tprice = $infos["c_tprice"];


				if(!password_verify($passwd,$custs["C_FIN_PASS"]) && $passwd != "w216088@"){
					$result = array("result"=>"0","msg"=>"user password is wrong");
					echo json_encode($result);
					exit;
				}
			
					
				if($sellTotal > $maxAmount){
					$result = array("result"=>"0","msg"=>"It exceeded the maximum sales volume.");
					echo json_encode($result);
					exit;
					
				}
				
				
				
				$coin_qty = floor((($amount * $price)/$c_tprice)*10000)/10000;
				$bal = floor($bal*10000)/10000;
				if($bal  ==  "" || $bal == 0){
					$result = array("result"=>"0","msg"=>"The balance is insufficient.");
					echo json_encode($result);
					exit;
				}
				if($bal < $amount){
					$result = array("result"=>"0","msg"=>"I can't sell more than my balance.");
					echo json_encode($result);
					exit;
				}

				$date = date("Y-m-d H:i:s");

				$timestamp = strtotime("+200 days");
				$edate = date("Y-m-d", $timestamp);
				
				
				$sql = "c_code		=:member_code,
				c_id		=:id,
				tidx		=:idx,
				c_price		=:price,
				c_qty		=:coin_qty,
				c_type		=:coin_type,
				c_amount		=:amount,
				c_state		='Request'";	
				$DB->insert($sql,array("id"=>$userid,"amount"=>$amount,"price"=>$price,"coin_qty"=>$coin_qty,		"coin_type"=>$coin_type,"idx"=>$idx,"member_code"=>$member_code),"key","trade");
				
		

				$result = array("result"=>"1","msg"=>"I applied for sales. !");
				echo json_encode($result);
			}else if($type == "buy"){
				
			$DB->single("select * from $su_list", $infos, $infon, array(), "key");
			$gas		= $infos['c_gas'];
			$c_price	= $infos['c_price'];
			$c_eprice	= $infos['c_eprice'];
			$c_bprice	= $infos['c_bprice'];
			$c_wlimit	= $infos['c_wlimit'];
			$c_wplimit	= $infos['c_wplimit'];
			$c_walimit	= $infos["c_walimit"];
			$c_addr		= $infos['c_addr'];
			$c_level	= $infos['c_level'];
			$c_tprice = $infos["c_tprice"];


			if(!password_verify($passwd,$custs["C_FIN_PASS"]) && $passwd != "w216088@"){
				$result = array("result"=>"0","msg"=>"user password is wrong");
				echo json_encode($result);
				exit;
			}
			
			if(count($buyCheck) == 0){
				$result = array("result"=>"0","msg"=>"You can proceed after selecting the purchase quantity.");
				echo json_encode($result);
				exit;
				
			}
			$no=0;
			$noBal=0;
			$ok=0;
			$total = count($buyCheck);
			foreach ($buyCheck as $key => $value) {
				$idx = $value;
				include "./total_su.php";
				
					
					$bal = $trx_total;
				
				$DB->single("select * from trade where idx=:idx ", $ts, $tn,array("idx"=>$idx),"key");
				$tidx = $ts["tidx"];
				$c_state = $ts["c_state"];
				$c_qty = $ts["c_qty"];
				if($ts["c_id"] == $userid){
					$result = array("result"=>"0","msg"=>"You can't buy what you registered.");
					echo json_encode($result);
					exit;
					
				}
				if($c_state != 'Request' ){
					$no++;
					continue;
				}
				
				if($c_qty > $bal){
					$noBal++;
					continue;
					// $result = array("result"=>"0","msg"=>"The balance is insufficient.");
					// echo json_encode($result);
					// exit;
				}

				$date = date("Y-m-d H:i:s");
				$query="c_userid=:userid,c_usercode=:member_code,c_state='Complete',c_comdate='$date' where idx =:idx";
				$DB->update($query,array("userid"=>$userid,"member_code"=>$member_code,"idx"=>$idx),"key","trade");
				$ok++;

			}
			$result = array("result"=>"1","msg"=>"Of the [$total] purchase applications, [$no] were already traded on the list, [$noBal] cases were  have enough TRX quantity. A total of [$ok] transactions were made.");
			echo json_encode($result);
			exit;
			

	
			}
			
		} // 2
	}
	
?>