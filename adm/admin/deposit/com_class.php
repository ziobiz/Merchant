<?


define("SUCCEED", 1);

define("NOT_ENOUGH_COIN", -100);
define("NOT_ENOUGH_REST", -101);
define("ERR_INSUFFICIENT", -100);
define("ERR_WRONG_ADDRESS", -200);
define("ERR_INVALID_PARAM", -300);
define("ERR_NETWORK", -980);
define("ERR_ALREADY_SEND", -970);
define("ERR_NOT_DEFINED", -990);


define("COIN_ETH", 1);
define("COIN_TOK", 2);

$WALLET_API_URL = "10.0.25.87:40510";
$coin_tb = "c_setup";

//$LOG_LEVEL = 1;

//$_log_key = array_search(__FUNCTION__, array_column(debug_backtrace(), 'function'));
//$LOG_TAG = basename(debug_backtrace()[$_log_key]['file']);

function err_log($log_msg, $inside = false)
{
    global $LOG_LEVEL;
	global $LOG_TAG;
	
	if ($inside) {
		$files = array_column(debug_backtrace(), 'file');
		$arr = "";
		foreach($files as $f) {
			$base = str_replace(".php", "", basename($f));
			if (!in_array($base, ["top", "basic_class", "com"]))
				$arr .= $base."|";
		}
		$LOG_TAG = $arr;
	}

	$log_msg = preg_replace('!\s+!', ' ', $log_msg);

    if ($LOG_LEVEL == 2) {
    	error_reporting(E_ALL);
        echo "[$LOG_TAG] $log_msg\n";
    } else if ($LOG_LEVEL == 1) {
    	error_reporting(E_ALL);
        error_log("[$LOG_TAG] " . $log_msg);
    } else if ($LOG_LEVEL == 0) {
    	error_reporting(0);
    }
}

function is_set(&$v, $default = "") {
	return isset($v) ? $v : $default;
}

function fatal_log($log_msg)
{
    global $LOG_LEVEL;
    global $LOG_TAG;
    $LOG_LEVEL = 1;

    error_log("[Fatal:$LOG_TAG] " . $log_msg);
}

function is_empty($var)
{
	if ($var == "" || $var == null || !isset($var)) {
		return true;
	}
	return false;
}

function startsWith($haystack, $needle)
{
     $length = strlen($needle);
     return (substr($haystack, 0, $length) === $needle);
}

function endsWith($haystack, $needle)
{
    $length = strlen($needle);
    if ($length == 0) {
        return true;
    }

    return (substr($haystack, -$length) === $needle);
}

class UserInfo
{
    public $no;
    public $id;
    public $name;
    public $phone;
    public $row;

    private function __construct() { }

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

    public function getPassword($coin_name) {
        global $eth_key; // _eth
        err_log("getPassword==> id:$this->id , key:$eth_key");
        return $this->id.$eth_key;
    }
    public function getAccount($c_type, $coin_name) {
        if ($c_type == COIN_ETH) { // ether
            return trim($this->row["C_ETH_PATH"]);
        }
        return null;
    }


    public static function getIdFromWallet($c_type, $c_coin, $wallet) {
        global $member_table;
        global $db;

        if ($c_type == COIN_ETH) { // 
            $q = "SELECT C_ID from $member_table WHERE C_ETH_PATH = '$wallet'";
            $db->get($q, $row, $rown);
            return $row[0]["C_ID"];
        }
        return "";
    }
    
    private function get_userinfo($userno, $userid)
    {
        global $member_table;
        global $db;

        if (is_empty($userno) && is_empty($userid)) {
            fatal_log(__FUNCTION__.":PARAMETER_ERROR : no:$userno, id:$userid");
            throw new Exception("PARAMETER_ERROR", PARAMETER_ERROR);
        }

        if (!is_empty($userno)) {
            $q = "SELECT * FROM $member_table WHERE C_CODE='$userno'";
        } else if (!is_empty($userid)) {
            $q = "SELECT * FROM $member_table WHERE C_ID='$userid'";
        } 

        $db->get($q, $row, $rown);
        if (is_empty($row)) {
            fatal_log(__FUNCTION__.":NOT_FOUND_USER : no:$userno, id:$userid");
            throw new Exception("NOT_FOUND_USER", NOT_FOUND_USER);
        }

        //err_log("===> get user:".var_export($row, true));

        $this->id = $row[0]["C_ID"];
        $this->no = $row[0]["C_CODE"];
        $this->name = $row[0]["C_NAME"];
        $this->phone = $row[0]["C_HAND"];

        foreach($row[0] as $key => $value) { $this->row[$key] = $value; }

        return true;
    }
    public function updateFiled($cond) {
        global $db;
        global $member_table;
        $q = "$cond WHERE C_CODE = $this->no";
        $db->update($member_table ,$q);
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

    public function __construct($coin) // c_no , or c_coin , name
    {
        if (is_empty($coin)) {
            fatal_log(__CLASS__.__FUNCTION__ . ":FAIL_FIND_COIN:".var_export($coin, true));
            throw new Exception("FAIL_FIND_COIN", FAIL_FIND_COIN);
        }
        $this->get_coininfo($coin);
    }

    public function get_coininfo($coin)
    {
        global $db;
        global $coin_tb;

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

        foreach($row[0] as $key => $value) { $this->row[$key] = $value; }

    }

    public function setLastTx($txid) {
        global $coin_tb;
        global $db;

        $sql ="c_lasttx = '$txid' WHERE c_no = $this->no";
        return $db->update($coin_tb, $sql);
    }

}



?>