<?



class CoinExchange
{

    public $src;
    public $pay;

    public function __construct($src, $pay)
    {
        $this->src = $src;
        $this->pay = $pay;
    }

    public function get_ratio_amount($src_amount, $mode = "1") {
        if ($mode == "1") {
            $ratio_src = $this->src->row['c_ratio'];
            $ratio_pay = $this->pay->row['c_ratio'];
        } else if ($mode == "-1") {
            $ratio_src = $this->pay->row['c_ratio'];
            $ratio_pay = $this->src->row['c_ratio'];
        }
        $ratio = bcdiv($ratio_src, $ratio_pay, 8);
        $pay_amount = bcmul($src_amount, $ratio, 8);
        return numberformat($pay_amount, 'money');
    } 

    public static function get_realtime_ratio($coinInfo){

        $update_time = $coinInfo->row['c_ratio_update'];
        $timestamp = strtotime("-10 minutes");  // 10 분 지났는지 체크 
        $date = date("Y-m-d H:i:s", $timestamp);
        $is_request = $date > $update_time ? 1 : 0;

        $now = date("Y-m-d H:i:s");
        if ($coinInfo->name == "ETH")  {

            if ($is_request) {
                err_log("$coinInfo->name ::: update start : $update_time");

                // $api = "https://api.upbit.com/v1/ticker?markets=USDT-ETH";
                // $res = request_curl2($api, null);
	            // $btc_balance= json_decode($res, true);
                // $btc_price = round($btc_balance[0]['trade_price'],4);
                $api = "https://api.binance.com/api/v1/ticker/price?symbol=ETHUSDT";
                $res = request_curl2($api, null);
                $result_o = json_decode($res , true);
                $price = $result_o['price'];
                if (is_empty($price)) {
                    fatal_log("failed to get ratio:$price");
                    $price = $coinInfo->row['c_ratio'];
                } else {
                    $coinInfo->updateFiled("c_ratio='$price', c_ratio_update='$now'");
                }
            } else {
                $price = $coinInfo->row['c_ratio'];
            }
            err_log(__FUNCTION__.": name:$coinInfo->name, USD:$price");
            $price = numberformat($price, 'integer', 1);
            return $price;
        }

        if ($coinInfo->name == "BTC")  {

            if ($is_request) {
                err_log("$coinInfo->name ::: update start : $update_time");

                $api = "https://api.upbit.com/v1/ticker?markets=USDT-BTC";
                $res = request_curl2($api, null);
	            $btc_balance= json_decode($res, true);
                $price = round($btc_balance[0]['trade_price'],4);
                // $api = "https://api.binance.com/api/v1/ticker/price?symbol=BTCUSDT";
                // $res = request_curl2($api, null);
                // $result_o = json_decode($res , true);
                // $price = $result_o['price'];
                if (is_empty($price)) {
                    fatal_log("failed to get ratio:$price");
                    $price = $coinInfo->row['c_ratio'];
                } else {
                    $coinInfo->updateFiled("c_ratio='$price', c_ratio_update='$now'");
                }
            } else {
                $price = $coinInfo->row['c_ratio'];
            }
            err_log(__FUNCTION__.": name:$coinInfo->name, USD:$price");
            $price = numberformat($price, 'integer', 1);
            return $price;
        }

        if ($coinInfo->name == "KRW") {
            if ($is_request) {
                /*
                $api = "https://free.currconv.com/api/v7/convert?q=KRW_USD&compact=ultra&apiKey=1e2e852884abf376f055";
                $res = request_curl2($api, null);
                $result_o = json_decode($res , true);
                $price = $result_o['KRW_USD'];
                */
                //$price = '0.00076923'; // 1300원 fix
                $price = "0.000833333"; // 1200원
                if (is_empty($price)) {
                    fatal_log("failed to get ratio:$coinInfo->name");
                    $price = $coinInfo->row['c_ratio'];
                } else {
                    $coinInfo->updateFiled("c_ratio='$price', c_ratio_update='$now'");
                }
            } else {
                $price = $coinInfo->row['c_ratio'];
            }

            err_log(__FUNCTION__.": name:$coinInfo->name, USD:$price, KRW:". numberformat(bcdiv(1, $price, 8),'money2', 1));
            return $price;
        }

        if ($coinInfo->name == "AF1") {
            /*
            $api = "https://coexstar.ph/api/common/curl_api.php?api=coin_price&market=KRW&coin=AF1&auth=6170692e616d637a65742e636f6d";
            $res = request_curl2($api, null);
            $result_o = json_decode($res , true);
            $price = $result_o['last_price'];
            */
            $price = "1"; // 1dollor
            if (is_empty($price)) {
                fatal_log("failed to get ratio:$coinInfo->name");
                $price = $coinInfo->row['c_ratio'];
            } else {
                $ex = new CoinExchange(new CoinInfo("USDT"), new CoinInfo("USDT"));
                $price = $ex->get_ratio_amount($price);
                $coinInfo->updateFiled("c_ratio='$price', c_ratio_update='$now'");
            }

            return $price;
        }

    }


    public function rexchange($userInfo, $to_amount)
    {
        // 3. src, pay 와 비율 로 pay 수량 계산.
        $pay_amount = $this->get_ratio_amount($to_amount, "-1");
        err_log("rexchange+++: $to_amount ?? $pay_amount");
        $this->exchange($userInfo, $pay_amount);
    }

    public function exchange($userInfo, $src_amount)
    {

        global $db;
        global $exchange_tb;
        global $member_table;

        $db->transaction($userInfo->id, "coin.exchange");
        try {
            // 1. user 의  src 잔고 확인
            $userBank = new UserBank($userInfo);

            // 2. src_amount 보다 많은가?
            $ba_src = $userBank->get_balance($this->src->no);
            if ($ba_src->rest < $src_amount) {
                fatal_log("NOT_ENOUGH_COIN - $ba_src->rest : $src_amount");
                throw new Exception("NOT_ENOUGH_COIN", NOT_ENOUGH_COIN);
            }

            $ba_pay = $userBank->get_balance($this->pay->no);

            // ex : cwc 1 -> mkey : 4  cwc.ratio/mkey.ratio  = 4 // ex : cwc 10 * 4 = 40

            // 3. src, pay 와 비율 로 pay 수량 계산.
            $pay_amount = $this->get_ratio_amount($src_amount);

            err_log("----$src_amount, $ratio, $pay_amount");
            $src_fmt = numberformat($src_amount, "money", 4);
            $pay_fmt = numberformat($pay_amount, "money", 4);

	        $date = date("Y-m-d H:i:s");
            $sql = "c_div			=$ba_src->no,
                    c_pay			=$ba_pay->no,
                    c_userno		='$userInfo->no',
                    c_id			='$userInfo->id',
                    c_exchange		='$src_fmt',
                    c_payment		='$pay_fmt',
                    c_signdate		='$date',
                    c_category			='EXCHANGE',
                    c_ratio     ='$ratio_src/$ratio_pay'";

            $ret = $db->insert($exchange_tb, $sql);
            if (!$ret) {
                throw new Exception("FAIL_INSERT_EXCHANGE", FAIL_INSERT_EXCHANGE);
            }

            $ref = $db->last_insert_id();

            // 4. src 줄이고, pay 수량 늘리고,
            UserBank::dec(DEC_TOTAL, $userInfo, $ba_src->no, $src_fmt, COINEX_DEC, $ref);
            UserBank::inc(INC_TOTAL, $userInfo, $ba_pay->no, $pay_fmt, COINEX_INC, $ref);


            /*
            if ($this->pay->no == DIV_FEE) { // 교환 수당처리.
                $userInfo->findParents($rs, $rn);
                for ($i = 0 ; $i <$rn ; $i++) {
                    if ($i == 0) continue;
                    if ($i == 1) {   // 1대 10%
                        $userno = $rs[$i]['member_id'];
                        $userid = $rs[$i]['member_name'];
                        $total = $pay_fmt;
                        $sudang = bcmul($pay_fmt, 0.1, 8);
    			        $ref = SuDang::add($userno, $userid, "0", $total, $sudang, $per, date("Y-m-d"), SU_EXCHANGE);
                        UserBank::add_sudang($userno, $userid, DIV_FEE, $sudang, SU_EXCHANGE, $ref);
                    } else if ($i == 2) {  // 2대 7%
                        $userno = $rs[$i]['member_id'];
                        $userid = $rs[$i]['member_name'];
                        $total = $pay_fmt;
                        $sudang = bcmul($pay_fmt, 0.07, 8);
    			        $ref = SuDang::add($userno, $userid, "0", $total, $sudang, $per, date("Y-m-d"), SU_EXCHANGE);
                        UserBank::add_sudang($userno, $userid, DIV_FEE, $sudang, SU_EXCHANGE, $ref);
                    } else {
                        break;
                    }
                }
            }
            */


            $db->commit();

            return 0;
        } catch (Exception $e) {
            $db->rollback();
            fatal_log(__FUNCTION__ . ":" . $e->getCode() . ":" . $e->getMessage());
            throw new Exception($e->getMessage(), $e->getCode());
        }
    }

}



class CoinTransfer
{
    public $coin;

    public function __construct($coinInfo)
    {
        if (is_object($coinInfo)) {
            $this->coin = $coinInfo;
        } else {
            $this->coin = new CoinInfo($coinInfo);
        }
    }

    /* 개인간 코인 전송 */
    public function transfer($fromInfo, $toInfo, $amount) {
        // 최소 잔고는 activate limit 보다 커야 된다. 100 + 100 최소 200
        global $db;
        global $with_list;

        $db->transaction($fromInfo->id, "coin.transfer");
        try {
            // 1. user 의  src 잔고 확인
            $fromBank = new UserBank($fromInfo);

            $ba = $fromBank->get_balance($this->coin->no);
            if ($ba->rest < $amount) {
                fatal_log("NOT_ENOUGH_REST:" . __LINE__);
                throw new Exception("NOT_ENOUGH_REST", NOT_ENOUGH_REST);
            }


            // t_type 0 : 입금, 1:출금 2:이체
            $date = date("Y-m-d H:i:s");
            $sql = "t_div			=$ba->no,
                    t_userno			='$fromInfo->no',
                    t_username			='$fromInfo->name',
                    t_id			='$fromInfo->id',
                    t_ordermost			='$amount',
                    t_type		        ='2',
                    t_check		        ='1',
                    t_cont			    ='$toInfo->id',
                    t_fees			    ='0',
                    t_duedate			='$date',
                    t_pending			='-1'";

            $ret = $db->insert($with_list, $sql);
            if (!$ret) {
                fatal_log("FAIL_INSERT_DEPOSIT:" . __LINE__);
                throw new Exception("FAIL_INSERT_DEPOSIT", FAIL_INSERT_DEPOSIT);
            }

            $ref_idx = $db->last_insert_id();

            // 2. 발신자 잔고 감소.
            UserBank::dec(DEC_TOTAL, $fromInfo, $this->coin->no, $amount, TRANSFER, $ref_idx);

            // 3. 수신자 잔고 증가.
            UserBank::inc(INC_TOTAL, $toInfo, $this->coin->no, $amount, TRANSFER, $ref_idx);

            $db->commit();

            return 0;
        } catch (Exception $e) {
            $db->rollback();
            fatal_log(__FUNCTION__ . ":" . $e->getCode() . ":" . $e->getMessage());
            throw new Exception($e->getMessage(), $e->getCode());
        }

    }

    public function deposit($userInfo, $amount, $cause)
    {
        global $db;
        global $with_list;

        $db->transaction($userInfo->id, "coin.deposit");
        try {
            // 1. user 의  src 잔고 확인
            $userBank = new UserBank($userInfo);

            $ba = $userBank->get_balance($this->coin->no);


            $date = date("Y-m-d H:i:s");
            $sql = "t_div			=$ba->no,
                    t_userno			='$userInfo->no',
                    t_username			='$userInfo->name',
                    t_id			='$userInfo->id',
                    t_ordermost			='$amount',
                    t_type		        ='0',
                    t_check		        ='1',
                    t_cont			    ='$cause',
                    t_fees			    ='0',
                    t_duedate			='$date',
                    t_pending			='-1'";

            $ret = $db->insert($with_list, $sql);
            if (!$ret) {
                fatal_log("FAIL_INSERT_DEPOSIT:" . __LINE__);
                throw new Exception("FAIL_INSERT_DEPOSIT", FAIL_INSERT_DEPOSIT);
            }

            // 2. 잔고 증가.
            $ref = $db->last_insert_id();
            UserBank::inc(INC_TOTAL, $userInfo, $this->coin->no, $amount, DEPOSIT, $ref);


            $db->commit();

            return 0;
        } catch (Exception $e) {
            $db->rollback();
            fatal_log(__FUNCTION__ . ":" . $e->getCode() . ":" . $e->getMessage());
            throw new Exception($e->getMessage(), $e->getCode());
        }
    }

    public function withdraw($userInfo, $address, $amount)
    {
        // 수수료 차감. rest 값과 amount 값 비교, 
        // 출금 최소 수량 보다 커야 할것.
        // c_transfer 에, amount 와 fee 동록, 
        // 출금 승인하면, amount 만큼 차감하고, 실제 출금은 amount - fee 만큼 출금 

        global $db;
        global $with_list;

        $db->transaction($userInfo->id, "coin.withdraw");
        try {
            // 1. user 의  src 잔고 확인
            $userBank = new UserBank($userInfo);
            $ba = $userBank->get_balance($this->coin->no);

            if ($ba->rest < $amount) {
                fatal_log("NOT_ENOUGH_REST: amount: $amout, rest: $ba->rest" . __LINE__);
                throw new Exception("NOT_ENOUGH_REST", NOT_ENOUGH_REST);
            }

            $fee = bcmul($amount, $this->coin->fee/100, 8); // fee : 1% 퍼센트
            $date = date("Y-m-d H:i:s");
            $sql = "t_div			=$ba->no,
                    t_userno		='$userInfo->no',
                    t_username		='$userInfo->name',
                    t_id			='$userInfo->id',
                    t_ordermost	    ='$amount',
                    t_address		='$address',
                    t_signdate		='$date',
                    t_type		    ='1',
                    t_fees			='$fee'";

            $ret = $db->insert($with_list, $sql);
            if (!$ret) {
                fatal_log("FAIL_INSERT_DEPOSIT:" . __LINE__);
                throw new Exception("FAIL_INSERT_DEPOSIT", FAIL_INSERT_DEPOSIT);
            }

            // 2. use 증가.
            $ref = $db->last_insert_id();
            UserBank::inc(INC_USE, $userInfo, $this->coin->no, $amount, WITHDRAW_REQ, $ref);


            $db->commit();

            return 0;
        } catch (Exception $e) {
            $db->rollback();
            fatal_log(__FUNCTION__ . ":" . $e->getCode() . ":" . $e->getMessage());
            throw new Exception($e->getMessage(), $e->getCode());
        }

    }

    public static function withdraw_done($idx)
    {

    }
    public static function withdraw_cancel($idx)
    {
        // 출금 승인하면, amount 만큼 차감하고, 실제 출금은 amount - fee 만큼 출금 

        global $db;
        global $with_list;

        $db->transaction($idx, "CoinTransfer.".__FUNCTION__);
        try {

            $q1 = "SELECT * FROM $with_list WHERE t_no = $idx";
            $db->get($q1, $rs, $rn);
            if ($rn == 0) {
                throw new Exception("NOT_FOUND_ORDER", NOT_FOUND_ORDER);
            }
            if ($rs[0]['t_check'] == 1) {
                fatal_log("already processed:$idx");
                throw new Exception("INVALID_STATE", INVALID_STATE);
            }
            if ($rs[0]['t_delete'] == 1) {
                fatal_log("already deleted:$idx");
                throw new Exception("INVALID_STATE", INVALID_STATE);
            }

            $userInfo = UserInfo::makeWithNo($rs[0]['t_userno']);
            $coinInfo = new CoinInfo($rs[0]['t_div']);
		    $amount = $rs[0]['t_ordermost'];

            // 1. user 의  src 잔고 확인
            $userBank = new UserBank($userInfo);
            $ba = $userBank->get_balance($coinInfo->no);


            // 2. use 감소.
            $ref = $rs[0]['t_no'];
            UserBank::dec(DEC_USE, $userInfo, $coinInfo->no, $amount, WITHDRAW_CAN, $ref);


            // 3. withdraw 처리.
            $date = date("Y-m-d H:i:s");
            $q = "t_check=1,t_delete = 1,t_duedate='$date' WHERE t_no = $idx";
            $ret = $db->update($with_list, $q);
            if (!$ret) {
                fatal_log("QUERY_ERROR:" . __LINE__);
                throw new Exception("QUERY_ERROR", QUERY_ERROR);
            }


            $db->commit();

            return 0;
        } catch (Exception $e) {
            $db->rollback();
            fatal_log(__FUNCTION__ . ":" . $e->getCode() . ":" . $e->getMessage());
            throw new Exception($e->getMessage(), $e->getCode());
        }

    }

}

class WithDraw
{
    public $row;

    private function __construct() { 
        $this->row = array();    
    }

    public static function makeWithNo($t_no)
    {
        $instance = new WithDraw();
        $instance->get_withdraw($t_no);
        return $instance;
    }
    public static function makeWithRow($row)
    {
        $instance = new WithDraw();
        $instance->row = $row;
        return $instance;
    }

    private function get_withdraw($t_no)
    {
        global $with_list;

        if (is_empty($t_no)) {
            err_log(__FUNCTION__.": empty id");
            return -1;
        }

        $query = "SELECT * FROM $with_list WHERE t_no=?";
        $pdo_in[] = $t_no;

        try {
            $stmt = pdo_excute(__FUNCTION__, $query, $pdo_in);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            foreach($row as $key => $value) {
                $this->row[$key] = $row[$key];
            }
            //err_log("===> get:".var_export($this->row, true));
            return 0;
        } catch (PDOException $e) {
            err_log(__FUNCTION__.":".$e->getMessage());
            return -2;
        }
    }

    public function cancel($userInfo, $c_coin) {
        $t_division = $this->row["t_division"];
        $t_no = $this->row["t_no"];
        $t_ordermost = $this->row["t_ordermost"];
        //$t_fees = $this->row["t_fees"].$c_coin;
        $t_fees = "0";

		$userBank =new UserBank($userInfo);
		$balance = $userBank->get_user_bank($t_division);

        //$amount = bcadd($t_ordermost, $t_fees, 8);
        $amount = $t_ordermost;
		$increase = "-".$amount.$c_coin;
		$balance->use = bcsub($balance->use, $amount, 8);
		$balance->rest = bcsub($balance->total, $balance->use, 8);

		$balance = UserBank::insert_bankmoney($userInfo, $balance, $t_division, $t_no, "withcacel", $increase, $t_fees);

        $this->update();
    }
    public function transmit($userInfo, $t_ordermost, $t_fees, $c_name) {

        global $signdate;

        $table_point = "coin_point";

        $t_division = $this->row["t_division"];
        $t_userno = $this->row["t_userno"];
        $t_id = $this->row["t_id"];
        $t_no = $this->row["t_no"];
        $c_ip = $userInfo->ip;

        $amount = $t_ordermost + 0;
        $c_exchange = "0".$c_name;
        $c_payment = "-".$amount.$c_name;
        $t_fees = "-".$t_fees.$c_name;
        $c_category = "reqorder";
        $c_category2 = $c_name." WithDraw";


        $query = "INSERT INTO $table_point";
        $query .= "(c_no,c_div,c_userno,c_id,c_exchange,c_payment,c_category,c_category2,c_ip,c_return,c_no1,c_no2,c_signdate)";
        $query .= "VALUES";
        $query .= "('',?,?,?,?,?,?,?,?,?,?,?,?)";
        $pdo_in = [$t_division,$t_userno,$t_id,$c_exchange, $c_payment,
                    $c_category,$c_category2,$c_ip,$amount,$t_no, $t_no,$signdate];

        pdo_excute("insert_coinpoint", $query, $pdo_in);

        // bankmoney 정산. 
        $userBank =new UserBank($userInfo);
        $balance = $userBank->get_user_bank($t_division);

        $balance->total = bcsub($balance->total, $amount, 8);
        $balance->total = $balance->total < 0 ? 0 : $balance->total;
        $balance->use = bcsub($balance->use, $amount, 8);
        $balance->use= $balance->use < 0 ? 0 : $balance->use;
        $balance->rest = bcsub($balance->total, $balance->use, 8);

        $balance = UserBank::insert_bankmoney($userInfo, $balance, $t_division, $t_no, "withdraw", $c_payment, $t_fees);


        $this->update();
    }
    public function update() {

        global $with_list;

        $query = "UPDATE $with_list SET ";

        $pk = "t_no";
        $num = count($this->row);
        foreach($this->row as $key => $value) { 
            //err_log("$key===>".$value);
            if ($key == $pk) {
                continue;
            }
            $query .= "$key = '$value'";
            $num--;
            if ($num > 1) {
                $query .= ",";
            }
        }
        $query .= " WHERE $pk=?";

        $t_no = $this->row[$pk];
        pdo_excute(__FUNCTION__, $query, [$t_no]);
    }

}






 ?>