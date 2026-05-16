<?php

date_default_timezone_set('Asia/Seoul');

define("PAGE_LIST_CNT", 20);
define("PAGE_CNT", 10);

$LOG_LEVEL = 1;

$_log_key = array_search(__FUNCTION__, array_column(debug_backtrace(), 'function'));
$LOG_TAG = basename(debug_backtrace()[$_log_key]['file']);
$COMP = "SCC";

function err_log($log_msg, $inside = false)
{
    global $LOG_LEVEL;
	global $LOG_TAG;
    global $COMP;

	if ($inside) {
		$files = array_column(debug_backtrace(), 'file');
		$arr = "";
		foreach($files as $f) {
			$base = str_replace(".php", "", basename($f));
			if (!in_array($base, ["top", "basic_class", "com", "main", "content", "com_class"]))
				$arr .= $base."|";
		}
		$LOG_TAG = $arr;
	}

	$log_msg = preg_replace('!\s+!', ' ', $log_msg);

    if ($LOG_LEVEL == 2) {
    	error_reporting(E_ALL);
        echo "$COMP [$LOG_TAG] $log_msg\n";
    } else if ($LOG_LEVEL == 1) {
    	error_reporting(E_ALL);
        error_log("$COMP [$LOG_TAG] " . $log_msg);
    } else if ($LOG_LEVEL == 0) {
    	error_reporting(0);
    }
}

function fatal_log($log_msg)
{
    global $LOG_LEVEL;
    global $LOG_TAG;
    global $COMP;
    $LOG_LEVEL = 1;

    error_log("$COMP [Fatal:$LOG_TAG] " . $log_msg);
}

function is_empty($var)
{
	//if ($var == "" || $var == null || !isset($var) || empty((array) $var)) {
	if ($var == "" || $var == null || !isset($var)) {
		return true;
	}

	return false;
}
function conv2doller($amount) {
	$amount = str_replace(",", "", $amount);
	return $amount/1200;
}
function mdir($path) {
	$temp = explode("/", $path);
	return $temp[sizeof($temp)-1];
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


function numberformat($number, $format, $decimals = 4)
{
    if (!is_numeric($number)) {
        return $number;
    }
    $numbers = explode(".", $number, 8);

    $num1 = $numbers[0];
    $num2 = count($numbers) == 2 ? $numbers[1] : "";

    $len1 = strlen($num1);
    $len2 = strlen($num2);

    if ($format == "money") {
        $number = number_format($number, $decimals, '.', '');
        if ($decimals != 0) {
            $number = rtrim($number, 0);
            $number = rtrim($number, '.');
        }
    } else if ($format == "integer") {

        $number = number_format($number, $decimals, '.', '');
        $number = rtrim($number, 0);
        $number = rtrim($number, '.');

    } else if ($format == "money2") {

        $small_dicimal = 1;
        if ($len1 > 1) { // 100자리 이상이면, 500000000.02 =소수점 버림.
            $number = number_format($number, $small_dicimal, '.', ',');
            $number = rtrim($number, 0);
            $number = rtrim($number, '.');
            //if (substr($number, -1) == ".") { $number .= "0"; }
        } else if ($len1 == 1) {
            $number = number_format($number, $decimals, '.', ',');
            if ($decimals != 0) {
                $number = rtrim($number, 0);
                $number = rtrim($number, '.');
            }
        }
    } else if ($format == "money3") {
        $number = number_format($number, $decimals, '.', ',');
        if ($decimals != 0) {
            $number = rtrim($number, 0);
            $number = rtrim($number, '.');
	}
    }
    return $number;
}


function conver_to_float($number) {
    $ret = sprintf('%.8f', $number);
    $ret = rtrim($ret, 0);
    $ret= rtrim($ret, '.');
    return $ret;
}

function sqlfilter($str1) {
	$str = addslashes($str1);
	$strdata ="'&\&\"&\&(&)&#&>&<&*/&/*&\&;&|&--&=&[&]&,";
	$search = explode("&",$strdata);
	for($i=0;$i<count($search);$i++){
		$str = str_replace($search[$i],"",$str);
	}

	if ($str1 != $str) {
		err_log(__FUNCTION__.":check in:$str1, out:$str");
	}
	return $str;
	// 안 걸러지는 문자 : `~!@$^*-_ }{:/?.
}

function sqlfilterId($str) {
	$str = addslashes($str);
	$strdata ="'&\&\"&\&(&)&#&>&<&=&*/&/*&+&\&%&;&|&--&=&[&]&,";
	$search = explode("&",$strdata);
	for($i=0;$i<count($search);$i++){
		$str = str_replace($search[$i],"",$str);
	}
	return $str;
	// 안 걸러지는 문자 : `~!@$%^*-_ }{:/?.

}

function myfilter($data) {

	$pairs = explode("&", $data);

	$result = array();
	foreach ( $pairs as $pair) {
		$out = explode("=", $pair);
		if (count($out) != 2) continue;
		$result[$out[0]] = trim(sqlfilter($out[1]));
	}

	$filterd = "";
	foreach ($result as $key => $value) {
		$filterd .= $key."=".$value."&";
	}

	return $filterd;
}


function sql_escape($arrays) {
   global $dbconn;

   foreach($arrays as $key=>$value){
	   $arrays[$key] = sqlfilter($value);
      $arrays[$key] = mysqli_real_escape_string($dbconn, $value);
   }
   return $arrays;
}

function request_curl($api, $data) {

	$pairs = explode("&", $data);

	$result = array();
	foreach ( $pairs as $pair) {
		$out = explode("=", $pair);
		$result[$out[0]] = trim(sqlfilter($out[1]));
	}

	$filterd = "";
	foreach ($result as $key => $value) {
		$filterd .= $key."=".$value."&";
	}

	$data = "deId=e7bb77ca2517821473681d3e9fe132e54c21bdff0ef170596f0414032aac3dbc&".$filterd;
	//$data = "deId=e7bb77ca2517821473681d3e9fe132e54c21bdff0ef170596f0414032aac3dbc&".$data;

	err_log("curl '$api' - d $data");
	$ch = curl_init();
	curl_setopt ($ch, CURLOPT_URL, $api);
	curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
	curl_setopt ($ch, CURLOPT_POST, 1);
	curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
	curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
	curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
	$result = curl_exec ($ch);
	curl_close ($ch);
	return $result;
}

function request_curl2($api, $data) {

	err_log("+++ curl '$api' - d $data");
	$ch = curl_init();
	$agent		= 'Mozilla/5.0 (compatible; MSIE 9.0; Windows NT 6.0; Trident/5.0)';
	if (is_empty($data)) {
		curl_setopt($ch, CURLOPT_URL, $api);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
		curl_setopt($ch, CURLOPT_TIMEOUT, 5);
		curl_setopt($ch, CURLOPT_REFERER, $api);
		curl_setopt($ch, CURLOPT_USERAGENT, $agent);
		curl_setopt ($ch, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 0);
	} else {
		curl_setopt ($ch, CURLOPT_URL, $api);
		curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
		curl_setopt ($ch, CURLOPT_POST, 1);
		curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
		curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
	}

	$result = curl_exec ($ch);
	curl_close ($ch);
	err_log("--- curl :$result");
	return $result;
}


function echo_system_error($result) {
	if ( isset(json_decode($result,true)['result'])) {
		err_log("result:$result");
		echo $result;
		exit;
	} else {
		fatal_log("SYSTEM_ERROR - result:$result");
		echo json_encode(array("result" => "-99", "msg" => "SYSTEM_ERROR"));
		exit;
	}
}

function echo_check_valid_api($deId, $store_key) {
	if ($deId != $store_key) {
		/*
		fatal_log("Not allowed api call - deId:$deId");
		$result = array("result" => "-98", "msg" => "PARAMETER_ERROR");
		echo json_encode($result);
		exit;
		*/
	}
}

function is_set(&$v, $default = "") {
	return isset($v) ? trim($v) : $default;
}


function convert_page_query($query, $page_list, $page) {
	$offset = ($page-1)*$page_list;
	$query_ex = "$query LIMIT $offset,$page_list";
	//err_log("get_page:".$query_ex);
	return $query_ex;
}

function gettime_from_sec($seconds, $limit = 's')
{
    $h = sprintf("%02d", intval($seconds) / 3600);
    $tmp = $seconds % 3600;
	$m = sprintf("%02d", $tmp / 60);
	$s = sprintf("%02d", $tmp % 60);
	if ($h < 0) $h = '00';
	if ($m < 0) $m = '00';
	if ($s < 0) $s = '00';

	if ($limit == 'h') return "$h";
	if ($limit == 'm') return "$h:$m";
	if ($limit == 's') return "$h:$m:$s";

    return $h.':'.$m.':'.$s;
}



class dbConnect {
	var $db_host, $db_name, $db_user, $db_pwd, $db_conn;
	var $transaction_started;
	var $gubun;

	function dbConnect ( $db_host, $db_name, $db_user, $db_pwd) {
		$this->db_host		= $db_host;
		$this->db_name		= $db_name;
		$this->db_user		= $db_user;
		$this->db_pwd		= $db_pwd;

		$this->transaction_started = 0;
		// echo $db_pwd;
		$this->db_conn = @mysqli_connect( $this->db_host, $this->db_user, $this->db_pwd) or die("Will not connect to the database.");
		mysqli_set_charset($this->db_conn,"utf8");
		@mysqli_select_db( $this->db_conn, $this->db_name );
		mysqli_query($this->db_conn, "SET group_concat_max_len = 4096");
	}


  function MakeMemberCode($table){
	$sql		= "select * from $table order by C_CODE asc";
	$result		= mysqli_result($sql);
	$count		= mysqli_num_rows($result);

	$last_code = mysqli_result($result,$count-1,"C_CODE");
	$make_code = $last_code + 1;

	return $make_code;
  }


	function exist_table($table_name)
	{
	  $result = mysqli_query("SHOW TABLES LIKE '$table_name'");
	  $row = mysqli_fetch_array($result, mysqli_NUM);
	  if($row == false)return false;
	  return true;
	}

  function MakeSellCode(){
	$sql		= "select * from money_upgrade order by c_sell_code desc";
	$result		= $this->result($sql);
	$count		= mysqli_num_rows($result);


	$make_code = $count + 1;


	return $make_code;
  }

function get_count($query) {
	$q = "SELECT COUNT(*) FROM ($query) R1";
	err_log($q, true);
	$rs1 = mysqli_query($this->db_conn, $q) or die (mysqli_error($this->db_conn));
	$row = mysqli_fetch_array($rs1);
	return $row[0];
}

function GetTotalCnt($table)
{
	  $sql                = "Select * from $table";
	  $result			  =$this->result($sql);
	  $count			     = mysqli_num_rows($result);

	  return $count;
}

	function get($q, &$rs, &$rn)
	{
		$rs=NULL;
		$rn=0;

		err_log($q, true);

		mysqli_set_charset($this->db_conn, "utf8");
		$rs1 = mysqli_query($this->db_conn, $q) or die (mysqli_error($this->db_conn));
		$rn = mysqli_num_rows($rs1);
		while ($row=mysqli_fetch_array($rs1))
			$rs[] = $row;

	}

  function GetSerial($table)
  {
  	$sql 				= "select * from $table ";
	$result			  	= $this->result($sql);
	$count			    = mysqli_num_rows($result);

	return $count;
  }

  function getHCode($table, $where)
  {
  	$sql 				= "select * from $table $where";
	$result			  	= $this->result($sql);
	$row			    = @mysqli_fetch_row($result);

	$cnt = $row[24];
	if ($cnt == 1)
	{
		return $row[12];
	}
	else
	{
		return $row[0];
	}
  }
 function GetData($table, $field, $where){
	  $sql                = "Select * from $table $where";
	  $result			  =$this->result($sql);
	  $row			     = @mysqli_fetch_row($result);
	  return $row[$field];


}

  function getCode($table, $where){
	  $sql                = "Select * from $table $where";
	  $result			  =$this->result($sql);
	  $row			     = @mysqli_fetch_row($result);
	  return $row[0];
  }

	function result ( $sql ) {
		$sql				= trim( $sql );
		err_log($sql, true);
		$result			= @mysqli_query($this->db_conn, $sql);
		if ($result != true) {
			fatal_log(mysqli_error($this->db_conn));
			throw new Exception("QUERY_ERROR", QUERY_ERROR);
		}
		return $result;
	}

	function select ( $table, $where, $field = "*" ) {
		$sql				= "Select $field from $table $where";
		$result			= $this->result( $sql );
		return $result;
	}

	function object ( $table, $where, $field = "*" ) {
		$sql				= "Select $field from $table $where";
		$result			= $this->result( $sql );
		$row			= @mysqli_fetch_object($result);
		return $row;
	}

	function row ( $table, $where, $field = "*" ) {
		$sql				= "Select $field from $table $where";
		$result			= $this->result( $sql );
		$row			= @mysqli_fetch_row($result);
		return $row;
	}

	function sum ( $table, $where, $field = "*" ) {
		$sql				= "Select sum($field) from $table $where";
		$result			= $this->result( $sql );
		$row			=  @mysqli_fetch_row($result);
		if( $row[0] ) { return $row[0]; } else { return 0;}
	}

	function cnt ( $table, $where) {
		$sql				= "Select count(C_ID) from $table $where";
		$result			= $this->result( $sql );
		$row			=  @mysqli_fetch_row($result);
		if( $row[0] ) { return $row[0]; } else { return 0;}
	}

	function insert ( $table, $data ) {
		$sql				= "insert into $table set $data";
		// echo $sql;
		if($this->result( $sql )) { return true; } else {
			throw new Exception("QUERY_ERROR", QUERY_ERROR);
			return false;
		}
	}

	function last_insert_id() {
		$sql = "SELECT LAST_INSERT_ID()";
		$result			= $this->result( $sql );
		$row			=  @mysqli_fetch_row($result);
		if( $row[0] ) { return $row[0]; } else { return 0;}
	}

	function update ( $table, $data ) {
		$sql				= "update $table set $data";
		// echo $sql;
		// echo "<br>";
		if($this->result( $sql )) {
			return true;
		} else {
			throw new Exception("QUERY_ERROR", QUERY_ERROR);
			return false;
		}
	}

	function delete ( $table, $data ) {
		$sql				= "delete from $table $data";
		if($this->result( $sql )) { return true; } else {
			throw new Exception("QUERY_ERROR", QUERY_ERROR);
			return false;
		}
	}

	function dropTable ( $data ) {
		$sql				= "drop table $data";
		if($this->result( $sql )) { return true; } else { return false; }
	}

	function createTable ( $data ) {
		$sql				= "create table $data";
		if($this->result( $sql )) { return true; } else { return false; }
	}

	function stripSlash ( $str ) {
		$str				= trim( $str );
		$str				= stripslashes( $str );
		return $str;
	}

	function addSlash ( $str ) {
		$str				= trim( $str );
		$str				= addslashes( $str );
		if(empty( $str )) {
			$str			= "NULL";
		}
		return $str;
	}

	function transaction($id, $gubun) {

		$this->transaction_started++;
		if ($this->transaction_started > 1) {
			return true;
		}
		$this->gubun = $gubun;
		/*
		err_log("transaction++++ gubun:$gubun");
		mysqli_query($this->db_conn, "START TRANSACTION");

		$sql = "INSERT INTO exchange_all(userid, gubun) VALUES ('$id', '$gubun'); ";
		if($this->result( $sql )) { return true; } else { return false; }
		*/
	}

	function commit() {
		$this->transaction_started--;
		if ($this->transaction_started > 0) {
			return;
		}
		/*
		err_log("transaction--- gubun:$this->gubun");
		mysqli_query($this->db_conn, "COMMIT");
		*/
	}

	function rollback() {
		$this->transaction_started--;
		if ($this->transaction_started > 0) {
			return;
		}
		/*
		err_log("transaction--- gubun:$this->gubun");
		mysqli_query($this->db_conn, "ROLLBACK");
		*/
	}
}

class tools {

	// 엔코드
	function encode($data) {
		return base64_encode($data)."||";
	}

	// 디코드
	function decode($data){
		$vars=explode("&",base64_decode(str_replace("||","",$data)));
		$vars_num=count($vars);
		for($i=0;$i<$vars_num;$i++) {
			$elements=explode("=",$vars[$i]);
			$var[$elements[0]]=$elements[1];
		}
		return $var;
	}

	// 엔코드(URL)
	function url_encode($data) {
		return urlencode($data)."||";
	}

	// 디코드(URL)
	function url_decode($data){
		$vars=explode("&",urldecode(str_replace("||","",$data)));
		$vars_num=count($vars);
		for($i=0;$i<$vars_num;$i++) {
			$elements=explode("=",$vars[$i]);
			$var[$elements[0]]=$elements[1];
		}
		return $var;
	}

	// 문자열 자르는 부분
	function strCut($str, $len) {
		if ($len >= strlen($str)) return $str;
		$klen = $len - 1;
		while(ord($str[$klen]) & 0x80) $klen--;
		return substr($str, 0, $len - (($len + $klen + 1) % 2)) ."..";
	}

	// HTML 출력
	function strHtml($str) {
		$str = trim($str);
		$str = stripslashes($str);
		return $str;
	}

	// 문자열 HTML BR 형태 출력
	function strHtmlBr($str) {
		$str = trim($str);
		$str = stripslashes($str);
		$str = str_replace("\n","<br>", $str);
		return $str;
	}

	// 문자열 TEXT 형태 출력
	function strHtmlNo($str) {
		$str = trim($str);
		$str = htmlspecialchars($str);
		$str = stripslashes($str);
		$str = str_replace("\n","<br>", $str);
		return $str;
	}

	// 문자열 TEXT 형태 출력
	function strHtmlNoBr($str) {
		$str = trim($str);
		$str = htmlspecialchars($str);
		$str = stripslashes($str);
		return $str;
	}

	// 날자출력 형태
	function strDateCut($str, $chk = 1) {
		if( $chk==1 ) {
			$year	=	substr($str,0,4);
			$mon	=	substr($str,5,2);
			$day	=	substr($str,8,2);
			$str	=	$year."/".$mon."/".$day;
		} else if( $chk==2 ) {
			$year	=	substr($str,0,4);
			$mon	=	substr($str,5,2);
			$day	=	substr($str,8,2);
			$time	=	substr($str,11,2);
			$minu	=	substr($str,14,2);
			$str	=	$year."/".$mon."/".$day." ".$time.":".$minu;
		} else if( $chk==3 ) {
			$year	=	substr($str,0,4);
			$mon	=	substr($str,5,2);
			$day	=	substr($str,8,2);
			$str	=	$year."-".$mon."-".$day;
		} else if( $chk==4 ) {
			$year	=	substr($str,0,4);
			$mon	=	substr($str,5,2);
			$day	=	substr($str,8,2);
			$time	=	substr($str,11,2);
			$minu	=	substr($str,14,2);
			$str	=	$year."-".$mon."-".$day." ".$time.":".$minu;
		} else if( $chk==5 ) {
			$year	=	substr($str,0,4);
			$mon	=	substr($str,5,2);
			$day	=	substr($str,8,2);
			$str	=	$year."년 ".$mon."월 ".$day."일";
		} else if( $chk==6) {
			$year	=	substr($str,0,4);
			$mon	=	substr($str,5,2);
			$day	=	substr($str,8,2);
			$time	=	substr($str,11,2);
			$minu	=	substr($str,14,2);
			$str	=	$year."년 ".$mon."월 ".$day."일 ".$time."시 ".$minu."분";
		}
		return $str;
	}

	// 숫자로 된 값을 요일로 변환한다. (0:월요일, 1:화요일, 6:일요일)
	function strDateWeek($chk) {
		if( $chk==0 ) {
			$str="월요일";
		} else if( $chk==1 ) {
			$str="화요일";
		} else if( $chk==2 ) {
			$str="수요일";
		} else if( $chk==3 ) {
			$str="목요일";
		} else if( $chk==4 ) {
			$str="금요일";
		} else if( $chk==5 ) {
			$str="토요일";
		} else if( $chk==6) {
			$str="일요일";
		}
		return $str;
	}

	# E-MAIL 주소가 정확한 것인지 검사하는 함수
	#
	# eregi - 정규 표현식을 이용한 검사 (대소문자 무시)
	#         http://www.php.net/manual/function.eregi.php
	# gethostbynamel - 호스트 이름으로 ip 를 얻어옴
	#          http://www.php.net/manual/function.gethostbynamel.php
	# checkdnsrr - 인터넷 호스트 네임이나 IP 어드레스에 대응되는 DNS 레코드를 체크함
	#          http://www.php.net/manual/function.checkdnsrr.php
	function chkMail($email,$hchk=0) {
		$url = trim($email);
		if($hchk) {
			$host = explode("@",$url);
			if(eregi("^[\xA1-\xFEa-z0-9_-]+@[\xA1-\xFEa-z0-9_-]+\.[a-z0-9._-]+$", $url)) {
				if(checkdnsrr($host[1],"MX") || gethostbynamel($host[1])) return $url;  else return false;
			}
		} else {
			if(eregi("^[\xA1-\xFEa-z0-9_-]+@[\xA1-\xFEa-z0-9_-]+\.[a-z0-9._-]+$", $url)) return $url;  else return false;
		}
	}
	// 주민등록번호진위여부 확인 함수
	function chkJumin($resno1,$resno2) {
		$resno = $resno1.$resno2;
		$len = strlen($resno);
		if ($len <> 13) return false;
		if (!ereg('^[[:digit:]]{6}[1-4][[:digit:]]{6}$', $resno)) return false;
		$birthYear = ('2' >= $resno[6]) ? '19' : '20';
		$birthYear += substr($resno, 0, 2);
		$birthMonth = substr($resno, 2, 2);
		$birthDate = substr($resno, 4, 2);
		if (!checkdate($birthMonth, $birthDate, $birthYear)) return false;
		for ($i = 0; $i < 13; $i++) $buf[$i] = (int) $resno[$i];
		$multipliers = array(2,3,4,5,6,7,8,9,2,3,4,5);
		for ($i = $sum = 0; $i < 12; $i++) $sum += ($buf[$i] *= $multipliers[$i]);
		if ((11 - ($sum % 11)) % 10 != $buf[12]) return false;
		return true;
	}

	// 사업자등록번호 체크 함수
	function chkCompany($reginum) {
		$weight = '137137135';
		$len = strlen($reginum);
		$sum = 0;
		if ($len <> 10) return false;
		for ($i = 0; $i < 9; $i++) $sum = $sum + (substr($reginum,$i,1)*substr($weight,$i,1));
		$sum = $sum + ((substr($reginum,8,1)*5)/10);
		$rst = $sum%10;
		if ($rst == 0) $result = 0;
		else $result = 10 - $rst;
		$saub = substr($reginum,9,1);
		if ($result <> $saub) return false;
		return true;
	}

	# 문자열에 한글이 포함되어 있는지 검사하는 함수
	function chkHan($str) {
		# 특정 문자가 한글의 범위내(0xA1A1 - 0xFEFE)에 있는지 검사
		$strCnt=0;
		while( strlen($str) >= $strCnt) {
			$char = ord($str[$strCnt]);
			if($char >= 0xa1 && $char <= 0xfe) return true;
			$strCnt++;
		}
	}

	// 문자열 체크(숫자)
	function chkDigit($str) {
		if(ereg("^[1-9]+[0-9]*$",$str))  return true;
		else return false;
	}

	// 문자열 체크(알파)
	function chkAlpha($str) {
		if(ereg("^[a-zA-Z]+[a-zA-Z]*$",$str))  return true;
		else return false;
	}

	// 문자열 체크(알파+숫자)
	function chkAlnum($str) {
		if(ereg("^[1-9a-zA-Z]+[0-9a-zA-Z]*$",$str))  return true;
		else return false;
	}

	// 문자열 체크(알파+숫자+특수문자)
	function chkAlnumAll($str) {
		if(ereg("^[1-9a-zA-Z_-]+[0-9a-zA-Z_-]*$",$str))  return true;
		else return false;
	}

	// 메세지 출력
	function msg($msg) {
		echo "<script language='javascript'> alert('$msg'); </script>";
	}

	// 메세지 출력후 BACK
	function errMsg($msg) {
		echo "<script language='javascript'> alert('$msg'); history.back(); </script>";
		exit();
	}

	// 메세지 출력후 이동하는 자바스크립트
	function alertJavaGo($msg,$url) {
		echo "<script language='javascript'> alert('$msg'); location.replace('$url'); </script>";
		exit();
	}

	// 메세지 출력후 이동하는 메타테그
	function alertMetaGo($msg,$url) {
		echo "<script language='javascript'> alert('$msg'); </script>";
		echo "<meta http-equiv='refresh' content='0;url=$url'>";
		exit();
	}

	// 메타태그로 바로 가기
	function metaGo($url) {
		echo "<meta http-equiv='refresh' content='0;url=$url'>";
		exit();
	}

	// 자바스크립트로 바로 가기
	function javaGo($url) {
		echo "<script language='javascript'> location.href='$url'; </script>";
		exit();
	}

	// 창을 닫기
	function winClose() {
		echo "<script language='javascript'> window.close(); </script>";
		exit();
	}

	// 메세지 출력후 창을 닫기
	function msgClose($msg) {
		echo "<script language='javascript'> alert('$msg'); window.close(); </script>";
		exit();
	}


	// 창을 닫고 가는 함수
	function javaGoClose($url) {
		echo "<script language='javascript'> opener.location.replace('$url'); self.close(); </script>";
		exit();
	}

	// 프레임으로 된 경우 상위 프레임으로 가는 함수
	function javaGoTop($url) {
		echo "<script language='javascript'> parent.frames.top.location.replace('$url'); </script>";
		exit();
	}

}
?>