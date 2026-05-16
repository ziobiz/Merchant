<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	

	$userid		= trim($_POST['userid']);
	$passwd		= trim($_POST['passwd']);
	$stype		= trim($_POST['stype']);
	$deId		= trim($_POST['deId']);
	$h_id		= trim($_POST['h_id']);
	$coin_type		= trim($_POST['coin_type']);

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

				$member_code	= $custs['C_CODE'];
				include "./total_su.php";


				if($coin_type=="RTT"){
					$price=$custs['C_CAMPPRICE'];
					$bal = $rtt_total;
				}
				if(!password_verify($passwd,$custs["C_FIN_PASS"])){
					$result = array("result"=>"0","msg"=>"user password is wrong");
					echo json_encode($result);
					exit;
				}

				$DB->single("select * from $sell_table  where c_code = :code and c_state1='Request'"  ,$moneys_all,$moneyn_all,array("code"=>$member_code),"key");

				if($moneyn_all>0){
					$result = array("result"=>"0","msg"=>"I already have a product that I have applied for.");
					echo json_encode($result);
					exit;
				}
				$DB->single("select * from $sell_table  where c_code = :code and c_state1='Active'"  ,$moneys_all,$moneyn_all,array("code"=>$member_code),"key");

				if($moneyn_all>0){
					$state="upgrade";
				}else{
					$state="new";
					// $DB->single("select * from $board_type  where c_id = :id ", $h_s, $h_n, array("id" => $h_id));
					// if ($h_n == 0) {
					// 	$result = array("result" => "0", "msg" => "Sponsor ID does not exist.");
					// 	echo json_encode($result);
					// 	exit;
					// }
					
		
					// $board_up_idx = $h_s['idx'];		
					// $DB->get("select * from $board_type where c_up_code=:board_up_idx ", $nals, $naln, array("board_up_idx" => $board_up_idx), "key");
					// if ($naln > 1) {
					// 	$result = array("result" => "0", "msg" => "Sponsor is wrong");
					// 	echo json_encode($result);
					// 	exit;
					// }					
				}
				
				
				// $user_amount = $amount_array[$custs["C_JIK"]];
				$user_amount=0;
				$amount = $amount_array[$stype] - $my_volume;


				if ($my_volume >= 50000)
				{
					$amount  = 50000 ;
					$state="upgrade";
				}
				$pv = $amount;
				

				if($custs["C_JIK"] != 0){
					// if($custs["C_JIK"] >=$stype){
					// 	$result = array("result"=>"0","msg"=>"Please choose a different product");
					// 	echo json_encode($result);
					// 	exit;
					// }
				}

				
				
				
				$coin_qty = floor(($amount / $price)*10000)/10000;
				$bal = floor($bal*10000)/10000;
				if($bal  ==  "" || $bal == 0){
					$result = array("result"=>"0","msg"=>"The balance is insufficient.");
					echo json_encode($result);
					exit;
				}
				if($bal < $coin_qty){
					$result = array("result"=>"0","msg"=>"The balance is insufficient.");
					echo json_encode($result);
					exit;
				}

				$date = date("Y-m-d H:i:s");

				$timestamp = strtotime("+200 days");
				$edate = date("Y-m-d", $timestamp);
				
				
				$sql = "c_code		='$member_code',
				c_id		='$userid',
				c_date		='$date',
				c_cash		='$amount',
				c_pv		='$pv',
				c_price		='$price',
				c_bit		='$coin_qty',
				c_type2		='$coin_type',
				c_type		='$stype',
				c_state		='$state',
				c_state1	='Active',
				c_edate		='$edate',
				c_dis		='0'";	
				$DB->insert($sql,array("id"=>$userid,"date"=>$date,"amount"=>$amount,"pv"=>$pv,"price"=>$price,"coin_qty"=>$coin_qty,		"coin_type"=>$coin_type,"stype"=>$stype,"state"=>$state,"edate"=>$edate),"key",$sell_table);
				
					
				if ($state == "new") {

					// $DB->single("select * from $board_type where c_id=:id", $hs, $hn, array("id" => $h_id), "key");
	
					// $board_up_idx = $hs['idx'];
					// $c_h_code = $hs['c_code'];
					// $DB->single("select * from $board_type where c_up_code=:board_up_idx ", $nals, $naln, array("board_up_idx" => $board_up_idx), "key");
					// if ($naln > 1) {
					// 	$result = array("result" => "0", "msg" => "Sponsor is wrong");
					// 	echo json_encode($result);
					// 	exit;
					// }
					// $code = $member_code;
					// $c_id = $userid;
					// $btype = $stype;
					// include "board_add.php";
				}
			}

				$DB->single("select * from $member_table where C_CODE=:code", $custss, $custnn,array("code"=>$member_code),"key");
				$c_c_code = $custss['C_C_CODE'];

				$DB->single("select * from $sell_table where c_code=:code and c_state!='injung' and c_state1='Active'", $sells, $selln,array("code"=>$member_code),"key");

				if($selln==1){
				$sql = "C_C_CNT = C_C_CNT +1  where C_CODE=:code";
				$DB->update( $sql,array("code"=>$c_c_code),"key",$member_table);
				
				}



				$DB->single("select sum(c_cash) as total from $sell_table  where c_code = :code and c_state1='Active' order by c_cash desc"  ,$moneys_all,$moneyn_all,array("code"=>$member_code),"key");
				$cash = $moneys_all['total'];

				foreach ($amount_array as $key => $value) {
					if($cash >= $value){
						$type = $key;
					}
				}

				
				$jik_sql1 = "C_JIK=:type where C_CODE=:code";
				$DB->update( $jik_sql1,array("type"=>$type,"code"=>$member_code),"key",$member_table);

				// $jik_sql1 = "c_level=:type where c_code=:code";
				//$DB->update( $jik_sql1,array("type"=>$type,"code"=>$member_code),"key",$board_type);

				$result = array("result"=>"1","msg"=>"Purchase Active !");
				echo json_encode($result);
			
		} // 2
	
?>