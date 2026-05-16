<?

date_default_timezone_set("Asia/Seoul");

include "../lib/basic_class.php";
include "../lib/config.php";
include "../lib/common.php";
include "../lib/com_class.php";
include "../lib/com_action.php";
include "../lib/php_page.php";
include "../lib/php_function.php";
include "../lib/wallet.php";

$LOG_LEVEL = 1;

$date = date("Y-m-d H:i:s");

try {

	$db->get("select * from $with_list where c_pending = 0 and c_state = 'Request' order by idx asc limit 1", $datas, $datan);


    for ($i = 0; $i < $datan; $i++) {
        
        $idx = $datas[$i]['idx'];
        $code = $datas[$i]['c_code'];
        $toAddr = $datas[$i]['c_addr'];
        $c_id = $datas[$i]['c_id'];
        $c_total = $datas[$i]['c_total']; // 출금 금액 액.
        $c_amount = $datas[$i]['c_amount'];  // 요청수량 , 
        $c_qty = $datas[$i]['c_qty'];  // 수수료뺀 보낼수량.
        $c_type = $datas[$i]['c_type'];  // wrd, btc  
        $fee = $datas[$i]['c_fee'];   // 수수료 :  c_qty + c_fee = c_amount;

        $userInfo = UserInfo::makeWithNo($code);


        err_log("========= withdraw_auto+++($idx) type:$c_type");

        // marking auto withdraw
        $db->update($with_list, "c_pending='-1' where idx='$idx'");

        if ($c_type == "hp") { 
            $walletapi = WalletAPI::make(2, $COIN_NAME);
            $c_coin = $hntc_contract;
        } else if ($c_type == "eth") {
            $walletapi = WalletAPI::make(1, "ETH");
            $c_coin = "ETH";
        } else { 
            continue;
        }

        if (!$walletapi->isValidAddress($toAddr)) {
            $db->update($with_list, "c_pending='2' where idx='$idx'");
            fatal_log("PENDING2  - invalid address ($idx) - $toAddr");
            continue;
        }

        /*
		if($c_type=="eth"){
			$data = "path=".$master_path."&password=".$master_password.$eth_key."&toaddress=".$toAddr."&amount=".$c_qty;
            $result = request_curl2($eth_send, $data);
		}else{	 // hp
			$data = "path=".$master_path."&password=".$master_password.$eth_key."&toaddress=".$toAddr."&amount=".$c_qty."&token=".$hntc_contract;
            $result = request_curl2($hntc_send, $data);
		}

		$json_o = json_decode($result, true);
		$txid = $json_o['txhash'];

		if ($txid == "" || $txid == "0") {
            $db->update($with_list, "c_pending='5' where idx='$idx'");
            fatal_log("PENDING5 - fail to send ($idx)- $c_coin::sendto , id:$userInfo->id, c_qty:$c_qty, txid:$txid");
            continue;
        }

        $date = date("Y-m-d H:i:s");
        $sql = "c_txid='".$txid."',c_e_date='$date',c_state='Complete' where idx='$idx'";
        $db->update($with_list, $sql);
        */

        // 2. 마스터 -> toaddr : c_total 만큼 toAddr send
        // check balance

        $r_code = $walletapi->getBalance($hntc_contract, $master_path);
        if ($r_code == ERR_INVALID_PARAM)  {
            fatal_log("failed to get balance, code : $r_code");
            continue;
        }
        $balance = $walletapi->getResult();
        if ($c_qty > $balance) {
            $db->update($with_list, "c_pending='4' where idx='$idx'");
            fatal_log("PENDING4 - fail to send, not enough balance ($idx)- $c_coin::sendto , id:$userInfo->id, c_qty:$c_qty, balance:$balance");
            continue;
        }


        $r_code = $walletapi->sendTo($hntc_contract, $master_path, $master_password.$eth_key, $toAddr, $c_qty, "0");
        err_log("2. c_total clear. ($idx) c_qty:$c_qty, $COIN_NAME::sendTo , id:$userInfo->id, ret:$r_code");
        if ($r_code < 0) {
            $db->update($with_list, "c_pending='5' where idx='$idx'");
            fatal_log("PENDING5 - fail to send ($idx)- $c_coin::sendto , id:$userInfo->id, c_qty:$c_qty, ret:$r_code");
            continue;
        }


        $txid = $walletapi->getResult();
        $sql = "c_txid='$txid',c_e_date='$date',c_state='Complete' where idx='$idx'";
        $db->update($with_list, $sql);
        err_log("========= withdraw_auto---($idx)  total:$c_total, txid:$txid");

    }

} catch (Exception $e) {

    fatal_log(" withdraw failed : idx: $idx, code:" . $e->getCode() . "msg:" . $e->getMessage());

}
