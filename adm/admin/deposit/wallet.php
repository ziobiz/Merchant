<?php

function wallet_result_check($c_coin, $result)
{
    if ($result < 0) {
        if ($result == ERR_INSUFFICIENT) {
            echo "<script>alert('$c_coin 코인수량이 부족 합니다.');</script>";
            echo "<script>history.back();</script>";
            exit;
        } else if ($result == ERR_ALREADY_SEND) {
            echo "<script>alert('$c_coin 이미 전송중입니다.');</script>";
            echo "<script>history.back();</script>";
            exit;
        } else if ($result == ERR_INVALID_PARAM) {
            echo "<script>alert('$c_coin 파라메터가 부족합니다.');</script>";
            echo "<script>history.back();</script>";
            exit;
        } else if ($result == ERR_NETWORK) {
            echo "<script>alert('$c_coin 네트워크 에러 입니다.');</script>";
            echo "<script>history.back();</script>";
            exit;
        } else {
            echo "<script>alert('$c_coin 전송실패 하였습니다.');</script>";
            echo "<script>history.back();</script>";
            exit;
        }
    }

}
function wallet_result_check2($c_coin, $result)
{
    $rtn_msg = "";
    if ($result < 0) {
        if ($result == ERR_INSUFFICIENT) {
            $rtn_msg = '$c_coin 코인수량이 부족 합니다.';
        } else if ($result == ERR_ALREADY_SEND) {
            $rtn_msg = '$c_coin 이미 전송중입니다.';
        } else if ($result == ERR_INVALID_PARAM) {
            $rtn_msg = '$c_coin 파라메터가 부족합니다.';
        } else if ($result == ERR_NETWORK) {
            $rtn_msg = '$c_coin 네트워크 에러 입니다.';
        } else {
            $rtn_msg = '$c_coin 전송실패 하였습니다.';
        }
    }

    return $rtn_msg;
}
abstract class WalletAPI
{
    public $result;
    public $c_coin;
    public $c_type;

    public function __construct($c_type, $c_coin) {
        $this->c_type = $c_type;
        $this->c_coin = $c_coin;
    }

    public static function make($c_type, $c_coin){
        if ($c_type == COIN_ETH) {
            return new EtherCoin($c_type, $c_coin);
        } 
        return NULL;
    }

    abstract public function createWallet($password);
    abstract public function getWallet($userInfo);
    abstract public function getWalletFromAccount($account);
    abstract public function getBalance($coin_title, $address);
    abstract public function getDepositList($coin_title, $lasttx);
    abstract public function sendTo($coin_title, $from, $password, $to, $amount, $tag);
    abstract public function moveTo($coin_title, $from, $password, $to, $amount);
    abstract public function getResult();
    abstract public function isValidAddress($address);

    public static function make_curl($api, $param) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
        if ($param == NULL) {
            curl_setopt($ch, CURLOPT_POST, 0);
        } else {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $param);
        }
        curl_setopt($ch, CURLOPT_FAILONERROR, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        return $ch;
    }

}


class EtherCoin extends WalletAPI {
    public function isValidAddress($address) {
        if (!preg_match('/^(0x)?[0-9a-f]{40}$/i',strtolower($address))) {
            return "0";
        } else {
            return "1";
        }
    }

    public function createWallet($password) {
        global $WALLET_API_URL;

        $name = $this->c_coin; 
        $api = "http://$WALLET_API_URL/createWallet?password=$password";
        $ch = parent::make_curl($api, NULL);
        err_log(__FUNCTION__.":$name: curl '$api'");
        $result = curl_exec($ch);
        if ($result === false) {
            fatal_log(__FUNCTION__.":code:".curl_error($ch).">  curl '$api' ");
            return ERR_NETWORK;
        }
        err_log(__FUNCTION__.":$name===>$result");
        $res = json_decode($result, true);
        $this->result = $res;
        return SUCCEED;
    }
    public function getWallet($userInfo) {
        $address_file = $userInfo->getAccount($this->c_type, $this->c_coin);
        if (is_empty($address_file)) {
            $r_code = $this->createWallet($userInfo->getPassword($this->c_coin));
            wallet_result_check($this->c_coin, $r_code);

            $res = $this->getResult();
            $address_file = $res["file"];
            $q = "C_ETH = '$address_file'";
            $userInfo->updateFiled($q);
        }

        return $this->getWalletFromAccount($address_file);
    }

    public function getWalletFromAccount($address_file) {
        $rets = explode("--",$address_file);
        $address = "0x".str_replace(".json", "", $rets[2]);
        return $address;
    }

    public function getDepositList($coin_title, $lasttx) { 
        global $WALLET_API_URL;
        $name = $this->c_coin;

        $api = "http://$WALLET_API_URL/txInfo?hash=$lasttx";
        $ch = parent::make_curl($api, NULL);
        err_log(__FUNCTION__.":$name: curl '$api'");

        $result = curl_exec($ch);
        if ($result === false) {
            fatal_log(__FUNCTION__.":code:".curl_error($ch).">  curl '$api' ");
            return ERR_NETWORK;
        }
        // eth, token 모두 가져 온다. 
        // 

        $this->result = $result;
        return SUCCEED;
    }

    public function getBalance($coin_title, $address_file) {
        global $WALLET_API_URL;

        if (is_empty($address_file)) {
            err_log(__FUNCTION__.":ERR_INVALID_PARAM address:$address_file");
            return ERR_INVALID_PARAM;
        }

        $rets = explode("--",$address_file);
        $address = "0x".str_replace(".json", "", $rets[2]);
        $name = $this->c_coin;
        $api = "http://$WALLET_API_URL/accountInfo?address=$address";
        $ch = parent::make_curl($api, NULL);
        err_log(__FUNCTION__.":$name: curl '$api'");
        $result = curl_exec($ch);
        if ($result === false) {
            fatal_log(__FUNCTION__.":code:".curl_error($ch).">  curl '$api' ");
            return ERR_NETWORK;
        }
        err_log(__FUNCTION__.":$coin_title===>$result");
        $res = json_decode($result, true);
        $this->result = $res["result"] / 1000000000000000000;
        return SUCCEED;
    }
    public function moveTo($coin_title, $from_file, $password, $to, $amount) {
        return $this->sendTo($coin_title, $from_file, $password, $to, $amount, "");
    }
    
    public function sendTo($coin_title, $from_file, $password, $to, $amount, $tag) {

        global $WALLET_API_URL;
        global $charge_list;
        global $db;

        if (is_empty($from_file) || is_empty($password) || is_empty($to) ) {
            fatal_log("===> ERR_INVALID_PARAM sendTo: from:$from_file, pwd:$password, to:$to, amount:$amount");
            return ERR_INVALID_PARAM;
        }

        //$from = "UTC--2018-09-06T07-41-45.175000000Z--8ace55c23dacd6f8045c8d0e0cbd6051a0da1c0b.json"; // master
        if (startsWith($to, "UTC")) {
            $rets = explode("--",$to);
            $toaddress = "0x".str_replace(".json", "", $rets[2]);
        } else {
            $toaddress = $to;
        }

        $name = $this->c_coin;
        if ($amount == "-1") {
            $api = "http://$WALLET_API_URL/sendAll?path=$from_file&password=$password&toaddress=$toaddress&amount=0&gas=30";
        } else {
            $api = "http://$WALLET_API_URL/sendETH?path=$from_file&password=$password&toaddress=$toaddress&amount=$amount&gas=30";
        }
        $ch = parent::make_curl($api, NULL);
        err_log(__FUNCTION__.": curl '$api'");
        $result = curl_exec($ch);
        if ($result === false) {
            fatal_log(__FUNCTION__.":code:".curl_error($ch).">  curl '$api' ");
            return ERR_NETWORK;
        }
        err_log("sendETH:$coin_title===>$result");

        $res = json_decode($result, true);
        $txhash = $res['txhash'];
        $status = $res['status'];
        if ($res['txhash'] == "0") {
            fatal_log("sendTo:$name - faile to send *$result*");
            if ($status == "insufficent") {
                return ERR_INSUFFICIENT;
            } else {
                return ERR_NOT_DEFINED;
            }
        }


        // txhash 중복인지 확인 필요.$t
        // 출금 테이블 확인 
        $query = "SELECT * FROM $charge_list WHERE c_txid LIKE '%$txhash%' ";
        $db->get($query, $rs, $rn);
        if ($rn > 0) {
            fatal_log(__FUNCTION__.":ETH - alread send *$result*");
            return ERR_ALREADY_SEND;
        }

        $this->result = $txhash;

        return SUCCEED;
    }

    public function getResult()
    {
        return $this->result;
    }
}



