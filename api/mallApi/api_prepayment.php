<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	

	$userid		= trim($_POST['userid']);
	
	$deId		= trim(htmlspecialchars($_POST['deId']));
	$amount = htmlspecialchars(addslashes(trim($_POST["amount"])));
	$c_card1 = htmlspecialchars(addslashes(trim($_POST["c_card1"])));
	$c_year = htmlspecialchars(addslashes(trim($_POST["c_year"])));
	$c_mon = htmlspecialchars(addslashes(trim($_POST["c_mon"])));
	$c_month = htmlspecialchars(addslashes(trim($_POST["c_month"])));
	$c_birth = htmlspecialchars(addslashes(trim($_POST["c_birth"])));
	$c_pass = htmlspecialchars(addslashes(trim($_POST["c_pass"])));
	$type = htmlspecialchars(addslashes(trim($_POST["type"])));
	$c_card = htmlspecialchars(addslashes(trim($_POST["c_card"])));
	$c_transactionId = htmlspecialchars(addslashes(trim($_POST["c_transactionId"])));
	$c_authNumber = htmlspecialchars(addslashes(trim($_POST["c_authNumber"])));
	$c_orderNumber = htmlspecialchars(addslashes(trim($_POST["c_orderNumber"])));
	$type = trim(htmlspecialchars($_POST["type"]));
	$a_key = trim(htmlspecialchars($_POST["a_key"]));
	
	
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
		exit;
	}
	
	else
	{
		$DB->single("select * from $member_table where C_ID=:id   ", $custs, $custn,array("id"=>$userid),"key");

		if ($custn == 0 && $user_code == "")
		{
				$result = array("result"=>"0","msg"=>"다시 시도 해주세요.");
				echo json_encode($result);
				exit;
		}

		else
		{
				$member_code	= $custs['C_CODE'];
				$hand	= $custs['C_HAND'];
				$name	= $custs['C_NAME'];
				$email	= $custs['C_EMAIL'];
				$c_code=$member_code;
				$c_id=$member_code;
			if($type =="pay"){
				$storeId="jinbiom";
				$storeKey="98c3004151ba4ab69dd5dfe71253d06e";
				$orderNumber=$member_code.rand(10000000,99999999).substr($hand,-4);
				$signature="$storeId|$orderNumber|$amount|$storeKey|".date("YmdHis");
				$signature=hash("sha256", $signature);
				
				$body_data = array(
					"orderNumber" => $orderNumber,
					"cardNo" => $c_card,
					"expireMonth" => $c_month,
					"expireYear" => $c_year,
					"birthday" => $c_birth,
					"cardPw" => $c_pass,
					"amount" => $amount,
					"quota" => $c_mon,
					"itemName" => "결제",
					"userName" => $name,
					"mobileNumber" => $hand,
					"kakaoSend" => "Y",
					"userEmail" => $email,
					"signature" => $signature,
					"timestamp" => date("YmdHis"),
				);
				
				$body = json_encode($body_data);
				// echo $body;
				// exit;
				$ch22 = curl_init();
				curl_setopt ($ch22, CURLOPT_URL, "https://api.payup.co.kr/v2/api/payment/$storeId/keyin2");
				curl_setopt ($ch22, CURLOPT_SSL_VERIFYPEER, 1);
				curl_setopt($ch22, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8'));
				curl_setopt ($ch22, CURLOPT_POST, 1);
				curl_setopt ($ch22, CURLOPT_POSTFIELDS, $body);
				curl_setopt ($ch22, CURLOPT_TIMEOUT, 30);
				curl_setopt ($ch22, CURLOPT_RETURNTRANSFER, 1);
				$result22 = curl_exec ($ch22);
				// echo $result22;exit;
				$json_o = json_decode($result22,true);
				curl_close ($ch22);
		
				if($json_o["responseCode"] != "0000"){
					$result = array("result"=>"0","msg"=>"카드 결제 오류입니다.카드정보를 다시 한번 확인해주세요");
					echo json_encode($result);
					exit;
				}
				$c_transactionId = $json_o["transactionId"];
				$c_authNumber = $json_o["authNumber"];
				$c_orderNumber = $json_o["orderNumber"];
				$c_cardName = $json_o["c_cardName"];
				$c_authDateTime = $json_o["c_authDateTime"];
				if($c_transactionId == ""){
					$result = array("result"=>"0","msg"=>"결제처리가 완료되지않았습니다 관리자에게 문의해주세요");
					echo json_encode($result);
					exit;
				}
                
               
				
				$sql = "c_id=:c_id,c_code=:c_code, amount=:amount, c_card=:c_card, c_year=:c_year, c_month=:c_month, c_mon=:c_mon, c_birth=:c_birth,c_pass=:c_pass, c_txid=:c_txid, c_sign=:c_sign,c_transactionId=:c_transactionId,c_authNumber=:c_authNumber,c_orderNumber=:c_orderNumber,c_cardName=:c_cardName,c_authDateTime=:c_authDateTime";
				$DB->insert($sql,array("c_id"=>$userid,"c_code"=>$member_code,"c_card"=>$c_card,"amount"=>$amount,"c_year"=>$c_year,"c_month"=>$c_month		,"c_mon"=>$c_mon,"c_pass"=>$c_pass,"c_txid"=>$c_txid,"c_sign"=>$c_sign,"c_birth"=>$c_birth,"c_transactionId"=>$c_transactionId,"c_authNumber"=>$c_authNumber,"c_orderNumber"=>$c_orderNumber,"c_cardName"=>$c_cardName,"c_authDateTime"=>$c_authDateTime),"key","prepayment");
		
			
			
                $result = array("result"=>"1","msg"=>"선결제에 성공 하였습니다. ");
				echo json_encode($result);
				exit;				
			}else if($type =="view"){
				$order_code= htmlspecialchars(addslashes(trim($_POST["order_code"])));
				$member_code=$member_code;
				$array=array();
				
				$DB->get("select * from product_order where order_code='$order_code'    ",$rs,$rn);
				
				$array["order"] = $rs[0];

				$DB->get("select * from product_buy where c_order='$order_code'    ",$ps,$pn);
				$i=0;
				foreach ($ps as $key => $value) {
					$code=$value["code"];
					$DB->get("select * from product where code='$code'   ",$vs,$vn);
					
					$array["list"][$i]=$value;
					$array["list"][$i]["pr_img"]=$vs[0]["pr_img"];
					$array["list"][$i]["pname"]=$vs[0]["pname"];
					$i++;
				}
				$DB->get("select * from prepayment where c_order='$order_code'    ",$ps,$pn);
				$i=0;
				foreach ($ps as $key => $value) {
					$array["paylist"][$i]=$value;
					$i++;
				}
				echo json_encode($array);
				exit;



			}else{

			}
		}


			
		} // 2
	
?>