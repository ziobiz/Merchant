<?php



$ROOT = $_SERVER['DOCUMENT_ROOT'];

include_once("$ROOT/lib/config.php");
include_once("$ROOT/admin/deposit/basic_class.php");
//include_once("$ROOT/lib/basic_class.php");
include_once("$ROOT/lib/common.php");
include_once("$ROOT/lib/php_page.php");
include_once("$ROOT/lib/php_function.php");

include_once("./com_class.php");
include_once("./wallet.php");


$LOG_LEVEL = 1;
$LOG_TAG = "[MCON] ".basename(__FILE__);

$allkeys = array();
// for only one user;
if (isset($_REQUEST["user_id"])) {
    $user_id = $_REQUEST["user_id"];
    $allkeys = [$user_id];
} else {
    fatal_log("invalid param : user id is empty");
    return;
} 

$c_coin = $_REQUEST["c_coin"];
if (is_empty($c_coin)) {
    fatal_log("invalid param : c_coin is empty");
    return;
}

$txid = isset($_REQUEST["txid"]) ? $_REQUEST["txid"] : "";
$wallet_file = isset($_REQUEST["wallet"]) ? $_REQUEST["wallet"] : "";

if (is_empty($txid)) {
    fatal_log("invalid param : txid is empty");
    return;
}

$coinInfo = new CoinInfo($c_coin);

$num_user = count($allkeys);
$signdate = time();

if ($coinInfo->name == "ETH") {
    // 입금 테이블 확인 
    $query = "SELECT * FROM ud_user_wallet_tx WHERE  TX LIKE '%$txid%' ";
    $db->get($query, $rs, $rn);
    err_log("ETH - count:$rn <--------- $txid");
    if ($rn > 0) {
        fatal_log(__FUNCTION__.":ETH - alread deposit [ $txid ]");
        exit;
    } 

    $date = date("Y-m-d H:i:s");
    $q1 = "TX = '$txid', TX_DATETIME = '$date', WID='$user_id', WADDRESS='$wallet_file' ";
    $db->insert('ud_user_wallet_tx', $q1);
}

err_log("========= start $coinInfo->name deposit , count($num_user), suspend:$coinInfo->suspend_yn");
for ($i = 0; $i < $num_user; $i++) {
    $userid = $user_id;
    $userInfo = UserInfo::makeWithId($userid);
    $userno = $userInfo->no;
    $wallet = $userInfo->row['C_ETH_PATH'];

    $c_div = $coinInfo->no;
    $c_coin = $coinInfo->name;
    $c_title = $coinInfo->name;
    $c_type = $coinInfo->type;
    $suspend_yn = $coinInfo->suspend_yn;
    if (($suspend_yn == "1" || $suspend_yn == "3") ) { // suspend 상태이고, 
            continue;
    }



    $walletapi = WalletAPI::make($c_type, $c_coin);
    if (is_empty($walletapi)) {
        fatal_log($c_coin."invalid wallet type: $c_type, name:$c_coin");
        exit;
    }

    $r_code = $walletapi->getBalance($c_coin, $userInfo->getAccount($c_type, $c_coin));

    // 여기서 에러 나면 바로 exit 됨.
    if ($r_code == ERR_INVALID_PARAM)  {
        continue;
    }
    wallet_result_check($c_coin, $r_code);
    $balance = $walletapi->getResult();

    if ($balance <= 0 || $balance < $coinInfo->limit_in) {
        if ($balance > 0)
            err_log("========= DEPOSIT_LIMIT coin:$coinInfo->name , user:$userid balance:$balance, limitin:$coinInfo->limit_in)");
        else 
            err_log("========= DEPOSIT_CONFILICT coin:$coinInfo->name , user:$userid balance:$balance, legacy:$legacy)");
        continue;
    }


    $LOG_LEVEL = 1;
    err_log($c_coin.":----------deposit process($userid:$balance) ------------");

    
    $master_wallet = $master_path;

    //err_log($c_coin.":master==>".var_export($master_wallet, true));
    if (is_empty($master_wallet)){
        fatal_log("failed to find master wallet - $c_coin");
        exit;
    }

    // 입금 처리. 
    try {
        err_log("deposit ----------- process $c_coin, $balance, =====================");
        
        $api = "http://127.0.0.1/admin/deposit/charge_eth.php";
        $param = "balance=$balance&userid=$userid&userno=$userno&wallet=$wallet";
        $ch = WalletAPI::make_curl($api, $param);
        err_log("charge_eth ETH: curl '$api' -d '$param'");
    
        $results = curl_exec($ch);
        if ($results === false) {
            fatal_log("charge_eth :code:".curl_error($ch).">  curl '$api' ");
            $r_code = ERR_NETWORK;
        } else {
            $r_code = SUCCEED;

            //$ret = json_decode($results, true);
            //$ret_code = $ret['result'];

            $q1 = "STATUS = '1', BALANCE='$balance' WHERE TX = '$txid'";
            $db->update('ud_user_wallet_tx', $q1);
        }

    } catch (Exception $e) {
        $s = $e->getMessage() . ' (code:' . $e->getCode() . ')';
        fatal_log($c_coin.":$s");
    }

    err_log($c_coin.":----------deposit done($userid:$balance) ------------");
    $LOG_LEVEL = 0;
} 

err_log("========= end $coinInfo->name deposit , count($num_user)");
?>

