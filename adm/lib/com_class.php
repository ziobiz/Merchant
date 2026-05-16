<?

// 포인트 div 구분
define("COMPANY_ID", 'AF1_inc');
define("COMPANY_NO", '0');
define("DIV_MAIN", 3);
define("DIV_FEE", 4);
define("MATCH_RATIO", 0.2); // 매칭율 20%
define("FEE_SEL_PER", 30); // 판매 수수료 30%
define("BONUS", 30); // 30%
define("MATCH_TIME", "10-12,17-19");

/* category +++ */
define("MATCH_CAN", "MATCH_CAN");
define("MATCH_REQ", "MATCH_REQ");
//-----------------
define("ORDER_CAN", "ORDER_CAN");
define("ORDER_REQ", "ORDER_REQ");
//-----------------
define("SEED_INC", "SEED_INC");
define("SEED_DEC", "SEED_DEC");
//-----------------
define("PENALTY_INC", "PENALTY_INC");
define("PENALTY_DEC", "PENALTY_DEC");
//-----------------
define("EXCHANGE_INC", "EXCHANGE_INC");
define("EXCHANGE_DEC", "EXCHANGE_DEC");
//-----------------
define("COINEX_INC", "COINEX_INC");
define("COINEX_DEC", "COINEX_DEC");
//-----------------
define("DEPOSIT", "DEPOSIT");
define("WITHDRAW", "WITHDRAW");
//-----------------
define("WITHDRAW_REQ", "WITHDRAW_REQ");
define("WITHDRAW_CAN", "WITHDRAW_CAN");
/* category --- */


define("ACTIVATE_LIMIT", 100);

define("SU_EXCHANGE", "SU_EXCHANGE");
define("SU_DAILY", "SU_DAILY");
define("SU_GLOBAL", "SU_GLOBAL");
define("SU_MANNER", "SU_MANNER");
define("SU_TRADE", "SU_TRADE");

define("TRANSFER", "TRANSFER");

// seoul기준  +9시간 계산 포함.
$REMAIN_TIME = "p_period*24*3600-TIME_TO_SEC(TIMEDIFF(now() , p_start))";

// ORDER state
define("BUY_ORDER_ALL", "ALL");
define("BUY_ORDER", "ORDER");
define("BUY_CANCEL", "CANCEL");
define("BUY_MATCH", "MATCH");
define("BUY_CONFIM", "CONFIRM");
define("BUY_DONE", "DONE");
$STATE_ORDER = array(
    BUY_ORDER_ALL => "모든내역",
    BUY_ORDER => "주문요청",
    BUY_CANCEL => "취소",
    BUY_MATCH => "매칭",
    BUY_DONE => "구매완료");

// OWN -> MATCH -> END_BUY -> GONE
define("SEL_ALL", "ALL");
define("SEL_OWN", "OWN");
define("SEL_MATCH", "MATCH");
define("SEL_END_BUY", "END_BUY");
define("SEL_GONE", "GONE");
$STATE_SELL = array(
    SEL_ALL => "전체이력",
    SEL_OWN => "소유중",
    SEL_MATCH => "매칭",
    SEL_GONE => "판매완료");

    // bankmoney 처리시 증가.
define("INC_BOTH", 1);
define("INC_TOTAL", 2);
define("INC_USE", 3);

    // bankmoney 처리시 감소.
define("DEC_BOTH", 4);
define("DEC_TOTAL", 5);
define("DEC_USE", 6);

define("SUCCEED", 1);
define("AUTH_OK", 1);
define("SMS_OK", 1);
define("REGISTERED", 1);

define("ALREADY_REGISTERED_ID", -51);
define("NOT_FOUND_SPON", -52);
define("NOT_FOUND_ID", -53);
define("NOT_FOUND_REFER", -52);
define("NOT_FOUND_USER", -54);
define("FAIL_FIND_COIN", -55);
define("PARAMETER_ERROR", -56);
define("FAIL_BLOCK_USER", -56);
define("FAIL_INVALID_INPUT", -57);
define("FAIL_FIND_USER", -58);
define("QUERY_ERROR", -59);
define("FAIL_TRANSACTION", -59);
define("FAIL_INSERT_EXCHANGE", -61);
define("FAIL_INSERT_BALANCE", -62);
define("FAIL_INSERT_DEPOSIT", -63);
define("NOT_ENOUGH_FEE", -64);
define("MISMATCH_PASSWORD", -65);
define("MISMATCH_PIN", -65);
define("FAIL_INVALID_ORDER", -66);
define("FAIL_INVALID_HIST", -67);
define("FAIL_FIND_PRODUCT", -68);
define("NOT_ENOUGH_FEE_BUY", -69);
define("NOT_ENOUGH_COIN_BUY", -69);
define("NOT_ENOUGH_FEE_SEL", -70);
define("INVALID_ORDER_STATE", -71);
define("INVALID_HIST_STATE", -72);
define("NOT_FOUND_ORDER", -73);
define("NOT_FOUND_SELER", -74);
define("INVALID_STATE", -75);
define("INVALID_OPERATION", -75);
define("NOT_FOUND_PEER_ID", -76);
define("SUSPEND_COIN", -77);
define("INVALID_RETAIN_TIME", -77);
define("NOT_ACTIVATE_LIMIT", -80);
define("FAIL_UPDATE_ACTIVATE", -81);
define("MINIMUM_TRANSFER_LIMIT", -90);
define("FAIL_TRANSFER_COIN", -91);
define("ALREADY_DIRECT_EXCHANGE", -100);
define("FAIL_AUTH_SMS", -200);
define("FAIL_AUTH_PIN", -201);
define("FAIL_UPDATE_IN_EXCHANGE", -400);
define("SMS_AUTH_FAIL", -500);
define("MISMATCH_CODE", -501);
define("TEMPORARY_UNAVAILABLE", -600);
define("INVALID_PHONE", -601);
define("MISMATCH_SMS_CODE", -602);
define("MAXIMUM_PRODUCT_OVER1", -700);
define("MAXIMUM_PRODUCT_OVER2", -701);
define("FAIL_ORDER_MATCH_TIME", -702);
define("INVALID_ACTIVATION_KEY", -703);

define("NOT_ENOUGH_COIN", -100);
define("NOT_ENOUGH_REST", -101);
define("ERR_INSUFFICIENT", -100);
define("ERR_WRONG_ADDRESS", -200);
define("ERR_INVALID_PARAM", -300);
define("ERR_NETWORK", -980);
define("ERR_ALREADY_SEND", -970);
define("ERR_NOT_DEFINED", -990);

class Balance
{
    public $no;
    public $total;
    public $use;
    public $rest;
    public function __construct($div, $total = 0, $use = 0)
    {
        $this->no = $div;
        $this->total = $total;
        $this->use = $use;
        $this->rest = bcsub($total, $use, 8);
    }
}

abstract class SelState
{
    public $sts;

    private function __construct($state)
    {$this->sts = $state;}

    public static function make($state)
    {
        if ($state == SEL_OWN) {
            return new SelOwnState($state);
        } else if ($state == SEL_MATCH) {
            return new SelMatchState($state);
        } else if ($state == SEL_GONE) {
            return new SelGoneState($state);
        } else {
            fatal_log("SelState:INVALID_STATE - $state");
            throw new Exception("INVALID_STATE", INVALID_STATE);
        }
    }
    abstract public function next();
    abstract public function prev();
};

class SelOwnState extends SelState
{
    public function prev()
    {return SEL_OWN;}
    public function next()
    {return SEL_MATCH;}
}
class SelMatchState extends SelState
{
    public function prev()
    {return SEL_OWN;}
    public function next()
    {return SEL_GONE;}
}
class SelGoneState extends SelState
{
    public function prev()
    {return SEL_MATCH;}
    public function next()
    {return SEL_GONE;}
}

abstract class BuyState
{
    public $sts;

    private function __construct($state)
    {$this->sts = $state;}

    public static function make($state)
    {
        if ($state == BUY_ORDER) {
            return new BuyOrderState($state);
        } else if ($state == BUY_MATCH) {
            return new BuyMatchState($state);
        } else if ($state == BUY_DONE) {
            return new BuyDoneState($state);
        } else if ($state == BUY_CANCEL) {
            return new BuyCancelState($state);
        } else {
            throw new Exception("INVALID_STATE", INVALID_STATE);
        }

    }
    abstract public function next();
    abstract public function prev();
};

class BuyOrderState extends BuyState
{
    public function prev()
    {return BUY_ORDER;}
    public function next()
    {return BUY_MATCH;}
}
class BuyMatchState extends BuyState
{
    public function prev()
    {return BUY_ORDER;}
    public function next()
    {return BUY_DONE;}
}
class BuyDoneState extends BuyState
{
    public function prev()
    {return BUY_ORDER;}
    public function next()
    {return BUY_DONE;}
}
class BuyCancelState extends BuyState
{
    public function prev()
    {return BUY_CANCEL;}
    public function next()
    {return BUY_CANCEL;}
}

class UserInfo
{
    public $no;
    public $id;
    public $name;
    public $phone;
    public $blocked;
    public $row;

    private function __construct()
    {}

    public static function makeWithNo($userno)
    {
        $instance = new UserInfo();
        $instance->id = "";
        $instance->no = $userno;
        $result = $instance->get_userinfo($instance->no, $instance->id);
        return ($result < 0 ? "" : $instance);
    }

    public static function makeWithId($userid)
    {
        $instance = new UserInfo();
        $instance->id = $userid;
        $instance->no = "";
        $result = $instance->get_userinfo($instance->no, $instance->id);

        return ($result < 0 ? "" : $instance);
    }

    public function getPassword($coin_name)
    {
        global $DB_NAME;
        return $DB_NAME . "_" . $this->id . "@" . $this->no;
    }
    public function getAccount($c_type, $coin_name)
    {
        if ($c_type == "1") { // ether
            return trim($this->row["C_ETH"]);

        } else if ($c_type == "2") { // token
            return trim($this->row["C_ETH"]);

        } else { // alt coin
            return $this->id;
        }
    }

    public function updateFiled($cond)
    {
        global $db;
        global $member_table;
        $q = "$cond WHERE C_CODE = $this->no";
        $db->update($member_table, $q);
    }

    public static function getIdFromWallet($c_type, $c_coin, $wallet)
    {
        global $member_table;
        global $db;

        if ($c_type == "1") { //
            $q = "SELECT C_ID from $member_table WHERE C_ETH = '$wallet'";
            $db->get($q, $row, $rown);
            return $row[0]["C_ID"];

        } else if ($c_type == "2") {
            $q = "SELECT C_ID from $member_table WHERE C_ETH = '$wallet'";
            $db->get($q, $row, $rown);
            return $row[0]["C_ID"];

        } else if ($c_type == "5") {
            $q = "SELECT C_ID from $member_table  WHERE m_trxaddr = '$wallet'";
            $db->get($q, $row, $rown);
            return $row[0]["C_ID"];
        }
        return "";
    }
    public static function getIdFromAccount($c_type, $account)
    {
        global $DB_NAME;
        if ($c_type == "0") { //
            $match = array();
            preg_match("/^" . $DB_NAME . "_(.*?)@\d+$/", $account, $match);
            err_log("match:" . var_export($match, true));
            $id = $match[1];
            return $id;
        }
        return "";
    }

    public function getCommission($userBank, $coin_name, $pay_name)
    {
        $m_feetype = $this->row["m_feetype"];
        if ($m_feetype == "1") {
            return array(99, 0.0);
        }

        return array(1, 1.0);
    }

    public static function insertWithAuth($args)
    {
        global $db;
        global $member_table;

        $c_code = "";
        $insert_ok = false;

        $n_name = $args['C_NAME'];
        $phone = $args['C_HAND'];
        $email = $args['C_EMAIL'];
        $passwd = $args['C_PASS'];
        $f_pass = $args['C_FIN_PASS'];
        $c_id = $args['C_ID'];
        $center = $args['C_JISA'];
        $country = $args['c_country_num'];
        $c_c_id = $args['C_C_ID'];


        // 매니저 있는지 확인
        $db->get("select * from $member_table where C_ID='$c_c_id'", $codes, $coden);
        $c_c_code = $codes[0]['C_CODE'];
        if (is_empty($c_c_code)) {
            throw new Exception("NOT_FOUND_REFER", NOT_FOUND_REFER);
        }

        $db->get("select * from $member_table where C_C_CODE='$c_c_code'", $cnts2, $cntn2);
        $nal  = $cntn2 + 1;

        // 메일 인증 안된 가입자 있는지 체크
        $db->get("SELECT * from $member_table WHERE C_ID='$c_id' AND C_ACTIVATE='0' ", $custs, $custn);
        if ($custn > 0) {
            //  동일 가입자가 다시 시도할 경우,
            $c_code = $custs[0]['C_CODE'];
            $q = " C_NAME='$n_name',C_HAND='$phone',C_EMAIL='$email',C_PASS ='$passwd',C_FIN_PASS='$f_pass' WHERE C_CODE = '$c_code'";
            $db->update($member_table, $q);
            $insert_ok = true;
        } else {

            // 2. inser member, auto increment 값을 참조.
            $q1 = "SELECT AUTO_INCREMENT as idx FROM information_schema.tables WHERE table_name = '$member_table' AND table_schema = DATABASE()";
            $db->get($q1, $cnts, $cntn);
            $c_code = 1000000 + $cnts[0]['idx'];
            $sql = "C_CODE			='$c_code',
					C_DATE			='".date("Y-m-d")."',
                    C_NAME			='$n_name',
                    C_HAND			='$phone',
                    C_ID			='$c_id',
                    C_EMAIL			='$email',
					C_NAL			='$nal',
                    C_PASS			='$passwd',
                    C_FIN_PASS		='$f_pass',
					c_country_num	='$country',
                    C_C_CODE		='$c_c_code',
					C_JISA	        ='$center'";

            $db->insert($member_table, $sql);

            $insert_ok = true;
        }

        if ($insert_ok && !is_empty($c_code)) {
            $auth_key = sha1(date('H').$c_id);
            $timestamp = strtotime("+20 minutes");
            $auth_date = date("Y-m-d H:i:s", $timestamp);

            $q = " C_ACTIVATE='0', C_AUTH_KEY='$auth_key', C_AUTH_DATE = '$auth_date' WHERE C_CODE = '$c_code'";
            $db->update($member_table, $q);

            return array("code" => $c_code, "key" => $auth_key, "deadline" => $auth_date );
        } else {
            throw new Exception("QUERY_ERROR", QUERY_ERROR);
        }
    }

    public static function insert($n_name, $phone, $c_id, $c_c_id, $email, $passwd, $f_pass, $country = '82')
    {
        global $db;
        global $member_table;

        $date = date("Y-m-d H:i:s");

        // 1. 가입자 확인.
        $db->get("select * from $member_table where C_ID='$c_id'", $custs, $custn);
        if ($custn != 0) {
            fatal_log(__FUNCTION__ . ":ALREADY_REGISTERED_ID - " . $c_id);
            throw new Exception("ALREADY_REGISTERED_ID", ALREADY_REGISTERED_ID);
        }

        // 2. 매니저 확인.
        $db->get("select * from $member_table where C_ID='$c_c_id'", $cs, $cn);
        if ($cn == 0) {
            fatal_log("NOT_FOUND_SPONSOR - " . $c_c_id);
            throw new Exception("NOT_FOUND_SPON", NOT_FOUND_SPON);
        }
        $c_c_code = $cs[0]['C_CODE'];

        // 2. inser member, auto increment 값을 참조.
        $q1 = "SELECT AUTO_INCREMENT as idx FROM information_schema.tables WHERE table_name = '$member_table' AND table_schema = DATABASE()";
        $db->get($q1, $cnts, $cntn);
        $code = 1000000 + $cnts[0]['idx'];
        $sql = "C_CODE			='$code',
                C_DATE			='$date',
                C_NAME			='$n_name',
                C_HAND			='$phone',
                C_ID			='$c_id',
                C_C_CODE		='$c_c_code',
                C_EMAIL			='$email',
                C_PASS			='$passwd',
                C_FIN_PASS		='$f_pass',
                C_ORG_CODE		='$code',
                C_ACTIVATE		='1',
                C_COUNTRY	    ='$country'";

        $db->insert($member_table, $sql);

        return $code;
    }

    private function get_userinfo($userno, $userid)
    {
        global $member_table;
        global $db;

        if (is_empty($userno) && is_empty($userid)) {
            fatal_log(__FUNCTION__ . ":PARAMETER_ERROR : no:$userno, id:$userid");
            throw new Exception("PARAMETER_ERROR", PARAMETER_ERROR);
        }

        if (!is_empty($userno)) {
            $q = "SELECT * FROM $member_table WHERE C_CODE='$userno'";
        } else if (!is_empty($userid)) {
            $q = "SELECT * FROM $member_table WHERE C_ID='$userid'";
        }

        $db->get($q, $row, $rown);
        if (is_empty($row)) {
            fatal_log(__FUNCTION__ . ":NOT_FOUND_USER : no:$userno, id:$userid");
            throw new Exception("NOT_FOUND_USER", NOT_FOUND_USER);
        }

        //err_log("===> get user:".var_export($row, true));

        $this->id = $row[0]["C_ID"];
        $this->no = $row[0]["C_CODE"];
        $this->name = $row[0]["C_NAME"];
        $this->phone = $row[0]["C_HAND"];
        $this->blocked = 0;

        foreach ($row[0] as $key => $value) {$this->row[$key] = $value;}

        return 1;
    }

    // type : M -> member table, S-> sponsor table
    public static function findParents($no, &$rs, &$rn, $type = "M", $limit = 0)
    {
        global $db;

        $q1_limit = ($limit != 0 ? " LIMIT $limit" : "");
        $node_table = $type == "M" ? "cust_member" : "board1";
        $path_table = $type == "M" ? "mem_paths" : "spon_paths";

        err_log("findParents:$no  - $node_table");

        // 부모 조회.
        if ($type == 'M') {
            $q1 = "SELECT o.*,c.path_length as depth FROM $path_table AS c JOIN $node_table AS o ON o.c_code = c.ancestor_id ";
            $q1 .= " WHERE c.descendant_id = $no order by C_CODE desc $q1_limit";
        } else {
            $q1 = "SELECT o.*,c.path_length as depth FROM $path_table AS c JOIN $node_table AS o ON o.idx = c.ancestor_id ";
            $q1 .= " WHERE c.descendant_id = $no order by idx desc $q1_limit";
        }
        $db->get($q1, $rs, $rn);
    }

    public static function findChildren($no, &$rs, &$rn, $type = "M", $limit = 0)
    {
        global $db;
        $node_table = $type == "M" ? "cust_member" : "board1";
        $node_path_table = $type == "M" ? "mem_paths" : "spon_paths";

        $q1_limit = ($limit != 0 ? " and path.`path_length` <= $limit" : "");

        err_log("findChildren:$no  - $node_table");

        // 자식 조회.
        if ($type == 'M') {
            $q1 = "SELECT ";
            $q1 .= " node.`c_code` as id, ";
            $q1 .= " node.`c_c_code` as pid, ";
            $q1 .= " node.`c_id` as name, ";
            $q1 .= " path.`path_length` as depth,";
            $q1 .= " node.`c_name` as uname, ";
            $q1 .= " node.`c_hand` as phone, ";
            $q1 .= " node.`c_email` as email ";
            $q1 .= " FROM $node_table AS node JOIN $node_path_table AS path ";
            $q1 .= " ON node.`c_code` = path.`descendant_id` ";
            $q1 .= " JOIN $node_path_table AS crumbs ";
            $q1 .= " ON crumbs.`descendant_id` = path.`descendant_id` ";
            $q1 .= " WHERE path.`ancestor_id` = $no  $q1_limit GROUP BY node.`c_code` order by depth asc, id asc";

        }else {

            $q1 = "SELECT ";
            $q1 .= " node.`idx` as id, ";
            $q1 .= " node.`c_up_code` as parentId, ";
            $q1 .= " node.`c_code` as name, ";
            $q1 .= " path.`path_length` as depth";
            $q1 .= " FROM $node_table AS node JOIN $node_path_table AS path ";
            $q1 .= " ON node.`idx` = path.`descendant_id` ";
            $q1 .= " JOIN $node_path_table AS crumbs ";
            $q1 .= " ON crumbs.`descendant_id` = path.`descendant_id` ";
            $q1 .= " WHERE path.`ancestor_id` = $no  $q1_limit GROUP BY node.`idx` order by depth asc, id asc";

        }

        $db->get($q1, $rs, $rn);
    }


    public function getVolume() {
        global $sell_table;
        global $db;

        $q = "SELECT sum(c_cash) as total FROM $sell_table WHERE c_code=$this->no and c_type2 <>'injung' ";
        $db->get($q, $rs, $rn);
        return is_set($rs[0]['total'], 0);
    }

    public function getLegVolume() {

    }

}

class SmsAuth
{
    public $phone;
    public $duration;
    public function __construct($phone)
    {
        $this->phone = $phone;
        $this->duration = '20';
    }

    public function getAuthCode()
    {
        global $db;
        global $sms_auth_tb;

        // 30분 안에 할경우 같은 sms 번호를 보낸다.
        $timestamp = strtotime("-$this->duration minutes");
        $date = date("Y-m-d H:i:s", $timestamp);

        $q1 = "SELECT * FROM sms_auth WHERE C_HAND = '$this->phone' and C_SMS_DATE > '$date'  ORDER BY IDX DESC";

        $db->get($q1, $rs, $rn);
        if ($rn > 0) {
            $smsrand = $rs[0]['C_SMS'];
            if ($rn > 5) {
                throw new  Exception('TEMPORARY_UNAVAILABLE', TEMPORARY_UNAVAILABLE);
            }
        } else {
            $smsrand = rand("10000", "99999");
        }
        return $smsrand;
    }

    public function memoSMS($smsrand)
    {
        global $db;
        global $sms_auth_tb;

        $date = date("Y-m-d H:i:s");
        $q1 = "C_HAND='$this->phone', C_SMS='$smsrand', C_SMS_DATE='$date' ";
        $db->insert($sms_auth_tb, $q1);
    }

    public function verifySMS($sms)
    {
        global $db;
        global $sms_auth_tb;

        $timestamp = strtotime("-$this->duration minutes");
        $date = date("Y-m-d H:i:s", $timestamp);

        $q1 = "SELECT * FROM $sms_auth_tb WHERE C_HAND='$this->phone' and C_SMS_DATE > '$date' ORDER BY IDX DESC limit 1";
        $db->get($q1, $rs, $rn);

        if ($rn == 0) {
            throw new Exception("SMS_AUTH_FAIL", SMS_AUTH_FAIL);
        }

        $sms_time = $rs[0]['C_SMS_DATE'];
        $sms_code = $rs[0]['C_SMS'];

        if (is_empty($sms_code) || is_empty($sms)) {
            throw new Exception("SMS_AUTH_FAIL", SMS_AUTH_FAIL);
        } else if ($sms_code == $sms) {
            return true;
        } else {
            throw new Exception("MISMATCH_SMS_CODE", MISMATCH_SMS_CODE);
        }

        return true;
    }
}


class CoinInfo
{
    public $no;
    public $name;
    public $row;
    public $lasttx;
    public $type;
    public $limit_in;
    public $limit_out;
    public $fee;

    public function __construct($coin) // c_no , or c_coin , name

    {
        if (is_empty($coin)) {
            fatal_log(__CLASS__ . __FUNCTION__ . ":FAIL_FIND_COIN:" . var_export($coin, true));
            throw new Exception("FAIL_FIND_COIN", FAIL_FIND_COIN);
        }
        $this->get_coininfo($coin);
    }

    public function get_coininfo($coin)
    {
        global $coin_tb;
        global $db;

        if (is_empty($coin)) {
            fatal_log("CoinInfo param:$coin");
            throw new Exception("FAIL_FIND_COIN", FAIL_FIND_COIN);
        }

        if (is_numeric($coin)) {
            $query = "SELECT * FROM $coin_tb WHERE c_no = '$coin'";
        } else {
            $query = "SELECT * FROM $coin_tb WHERE c_name = '$coin'";
        }

        $db->get($query, $row, $rown);

        if (!$rown) {
            fatal_log("CoinInfo param:$coin");
            throw new Exception("FAIL_FIND_COIN", FAIL_FIND_COIN);
        }
        $this->no = $row[0]["c_no"];
        $this->name = $row[0]["c_name"];
        $this->lasttx = $row[0]["c_lasttx"];
        $this->suspend_yn = $row[0]["c_suspend_yn"];
        $this->type = $row[0]["c_type"];
        $this->limit_in = $row[0]["c_limit_in"];
        $this->limit_out = $row[0]["c_limit_out"];
        $this->fee = $row[0]["c_fees"];

        foreach ($row[0] as $key => $value) {
            if (is_numeric($key)) continue;
            $this->row[$key] = $value;
        }

    }

    public function setLastTx($txid)
    {
        global $coin_tb;
        global $db;

        $sql = "c_lasttx = '$txid' WHERE c_no = $this->no";
        return $db->update($coin_tb, $sql);
    }

    public function updateFiled($cond)
    {
        global $db;
        global $coin_tb;
        $q = "$cond WHERE c_no = $this->no";
        $db->update($coin_tb, $q);
    }

}

class Package {
    public function __construct() { }

    public static function getLevel($amount) {
        if ( 3000 <= $amount && $amount <= 9000) {
            return 1;
        } else if ( 9001 <= $amount && $amount <= 18000) {
            return 2;
        } else if ( 18001 <= $amount && $amount <= 48000) {
            return 3;
        } else if ( 48001 <= $amount && $amount <= 99000) {
            return 4;
        } else if ( 99001 <= $amount) {
            return 5;
        }
    }
    public static function getRevenue($amount) {
        $level = Package::getLevel($amount);
        if ($level == 1) return 0.012;
        if ($level == 2) return 0.013;
        if ($level == 3) return 0.014;
        if ($level == 4) return 0.015;
        if ($level == 5) return 0.017;
        return 0;
    }
}

class SupportAcc {
    public function __construct() { }

    public static function accumulate($amount, $code) {
        global $db;
        global $board_type;

        $db->get("SELECT * FROM $board_type WHERE c_code = '$code'", $bs, $bn);
        $idx = $bs[0]['idx'];
        UserInfo::findParents($idx, $rs, $rn, "S");

        for ($i = 0 ; $i < $rn ; $i++) {
            $up_idx = $rs[$i]['c_up_code'];
            $gu = $rs[$i]['c_gu'];
            if ($gu == 1) $cond = "c_l_acc = c_l_acc + $amount";
            if ($gu == 2) $cond = "c_r_acc = c_r_acc + $amount";

            if (is_empty($up_idx)) continue;
            $db->update($board_type, "$cond where idx='$up_idx'");
        }

    }


}

class UserBank
{
    public $userInfo; // UserInfo
    //public $balance;        // Balance

    public function __construct($userInfo)
    {
        if (is_empty($userInfo)) {
            fatal_log(__CLASS__ . ":" . __FUNCTION__ . ":Inpuat param [ id:$userInfo]:\n");
            throw new Exception("FAIL_FIND_USER", FAIL_FIND_USER);
        }
        $this->userInfo = $userInfo;

        //$this->balance = $this->get_user_currency($userInfo->id);
    }

    public function get_balance($coin)
    {
        global $m_bankmoney;
        global $bonus_table;
        global $db;

        try {
            if (is_empty($coin)) {
                fatal_log(__CLASS__ . __FUNCTION__ . ":Inpuat param [ coin:$coin]\n");
                throw new Exception("FAIL_FIND_COIN", FAIL_FIND_COIN);
            }

            $userno = $this->userInfo->no;
            return UserBank::get_user_balance($userno, $coin);

        } catch (Exception $e) {
            fatal_log(__FUNCTION__ . ":" . $e->getMessage());
            throw new Exception($e->getMessage(), $e->getCode());
        }

        return new Balance($coin);

    }

    public static function get_user_balance($userno, $coin)
    {
        if (is_empty($userno) || is_empty($coin)) {
            fatal_log(__CLASS__ . __FUNCTION__ . ":Inpuat param [user:$userno coin:$coin]\n");
            if (is_empty($coin)) {
                throw new Exception("FAIL_FIND_COIN", FAIL_FIND_COIN);
            }

            if (is_empty($userno)) {
                throw new Exception("FAIL_FIND_USER", FAIL_FIND_USER);
            }

        }

        global $m_bankmoney;
        global $db;

        try {

            $coinInfo = new CoinInfo($coin);
            $coin = $coinInfo->no;

            // coin info
            $q = "SELECT m_div, SUM(m_cointotal), SUM(m_coinuse) FROM m_bankmoney WHERE m_div = $coin and m_userno = $userno ORDER BY m_no desc limit 1";
            $db->get($q, $row, $rown);

            $a = new Balance($coin);
            $a->no = $coin;
            if (!$rown) {
                $a->total = "0";
                $a->use = "0";
                $a->rest = "0";
            } else {
                $a->total = (is_empty($row[0][1]) ? 0 : $row[0][1]);
                $a->use = (is_empty($row[0][2]) ? 0 : $row[0][2]);
                $a->rest = bcsub($a->total, $a->use, 8);
            }
            return $a;

        } catch (Exception $e) {
            err_log("지갑정보(코인) 조회 실패[" . $q . "]\n");
            throw new Exception("QUERY_ERROR", QUERY_ERROR);
        }

        return new Balance($coin);
    }

    public static function add($TYPE, $userInfo, $coin, $amount, $cat, $ref) {
        global $db;
        global $m_bankmoney;

        $userno = $userInfo->no;
        $userid = $userInfo->id;
        $date = date("Y-m-d H:i:s");
        $total = $use = 0;

        if (startsWith($TYPE, "INC_")){
            $amount_fmt = numberformat($amount, "money", 1);
            err_log(__FUNCTION__ . ": type:$TYPE userid:$userid, ref:$ref, div:$coin, amount:$amount");
            if ($TYPE == INC_BOTH) {
                $total = $use = $amount;
            } else if ($TYPE == INC_TOTAL) {
                $total = $amount;
            } else if ($TYPE == INC_USE) {
                $use = $amount;
            }
        } else {
            $amount_fmt = "-".numberformat($amount, "money", 1);
            err_log(__FUNCTION__ . ": type:$TYPE userid:$userid, ref:$ref, div:$coin, amount:$amount");
            if ($TYPE == DEC_BOTH) {
                $total = $use = "-".$amount;
            } else if ($TYPE == DEC_TOTAL) {
                $total = "-".$amount;
            } else if ($TYPE == DEC_USE) {
                $use = "-".$amount;
            }
        }

        $sql = "m_div			='$coin',
                m_userno		='$userno',
                m_id		    ='$userid',
                m_cointotal		='$total',
                m_coinuse		='$use',
                m_coin_no		='$coin',
                m_ref		    ='$ref',
                m_category		='$cat',
                m_category2		='$amount_fmt',
                m_signdate		='$date',
                m_fee		    ='0'";

        return $db->insert($m_bankmoney, $sql);
    }


}

