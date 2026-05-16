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

$c_coin = $_REQUEST["c_coin"];
if (is_empty($c_coin)) {
    fatal_log("invalid param : c_coin is empty");
    echo "invalid param : c_coin is empty";
    return;
}

$coinInfo = new CoinInfo($c_coin);
$signdate = time();

$c_no = $coinInfo->no;
//1. wallet 서버로  getDepositList() 를 호출
//2. account list 를 받으면 , 해당 user 에게 recive_coin 호출. 

if ($c_no != COIN_ETH) {
    fatal_log("[$c_coin] Not eth, : $c_no, name:$c_coin");
    exit;
}

if ($c_no == COIN_ETH) {  //eth 계열 : 입금 리스트를 가져온다. 
    $name = "ETH";  
    $lasttx = is_empty($coinInfo->lasttx) ? "lasttx" : $coinInfo->lasttx;

    $api = "http://$WALLET_API_URL/txInfo?hash=$lasttx";

    $ch = WalletAPI::make_curl($api, NULL);
    err_log("getDepositList :$name: curl '$api'");

    $results = curl_exec($ch);
    if ($results === false) {
        fatal_log("getDepositList:code:".curl_error($ch).">  curl '$api' ");
        $r_code = ERR_NETWORK;
    } else {
        $r_code = SUCCEED;
    }

    wallet_result_check($c_coin, $r_code);


}

if ($r_code == ERR_INVALID_PARAM )  {
    fatal_log("$r_code: ERR_INVALID_PARAM:".__LINE__);
    exit;
}

err_log("[$c_coin]=>result:$results");
$array_result = json_decode($results, true);

//var_export($array_result, true);


$accoutList = $array_result["list"];

// accountList 에 아이디가 여러번 중복되어 있을때 처리? 

/*******************/
$checked_account = array();
foreach($accoutList as $item) {
    $LOG_LEVEL = 1;

    $coin_name = $item["type"];

    $user_id = UserInfo::getIdFromWallet(COIN_ETH, $c_coin, $item["wallet"]);

    err_log("[$c_coin] =>DEPOSITV2 type:".$item["type"]." id:$user_id, wallet:".$item["wallet"].", hash:".$item["txid"]);
    if (!is_empty($user_id)) {
        $userInfo = UserInfo::makeWithId($user_id);

        $suspend_yn = $coinInfo->suspend_yn;
        if (($suspend_yn == "1" || $suspend_yn == "3")) { // suspend 상태이고, 일반 유저 이면, 입금금지.
            err_log("suspended -----------:$user_id");
            continue;
        }

        // ETH , token => $coin_name , YOC => $c_coin;

        $txid = $item["txid"];
        $wallet = $item["wallet"];
        $api = "http://127.0.0.1/admin/deposit/recive_coin.php?c_coin=$coin_name&user_id=$user_id&txid=$txid&wallet=$wallet";
        $param = NULL;
        $ch = WalletAPI::make_curl($api, $param);
        err_log("[$c_coin:$coin_name] DEPOSITV3: curl '$api'");
        $result = curl_exec($ch);
        if ($result === false) {
            fatal_log("recive_coin : ".curl_errno($ch).":".curl_error($ch));
            return;
        }

    } else {
        err_log("[$c_coin:$coin_name] =>skip -parse warning: coin:$coin_name, userid:empty, wallet:".$item["wallet"]);
    }
    $LOG_LEVEL = 0;
}
/*******************/

$lasttx = $array_result["blocknum"];
$coinInfo->setLastTx($lasttx);

$done = date("Y/m/d H:i:s");
err_log("[$c_coin] $done========= end deposit ");
echo("[$c_coin] $done========= end deposit ");
?>

