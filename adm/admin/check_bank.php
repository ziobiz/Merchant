<?
   include "../include/com.php";
   include_once $_SERVER["DOCUMENT_ROOT"]."/verify/function.php";


		$C_BANK = htmlspecialchars(trim($_POST['C_BANK']));
		$C_BANKNUM = htmlspecialchars(trim($_POST['C_BANKNUM']));
		$C_BANKNAME = htmlspecialchars(trim($_POST['C_BANKNAME']));
		$emailveri = $_SESSION["emailveri"];
		$clientToken = getClientToken($CLIENT_ID, $CLIENT_SECRET);
		// echo "$CLIENT_ID, $PRODUCT_ID2, $clientToken, $C_BANK, $C_BANKNUM,$C_BANKNAME";
		$data = getBankData($CLIENT_ID, $PRODUCT_ID2, $clientToken, $C_BANK, $C_BANKNUM,$C_BANKNAME);
		if($data["dataBody"]["result_cd"] != "0000"){
			$result = array("result"=>"0","msg"=>"계좌정보가 확인 되지 않습니다. 다시 시도해주세요.");
			echo json_encode($result);
			exit;	
		}else{
			$result = array("result"=>"1","msg"=>"계좌인증 완료");
			echo json_encode($result);
			exit;
		}
	
		
?>