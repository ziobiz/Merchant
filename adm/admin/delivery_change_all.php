<?

include "com.php";

$idx     = $_GET["idx"];
$type    = $_GET["type"];
$p_total = $_POST["p_total"];
$print = $_POST["print"];
$status = $_POST["status"];

if(count($print) == 0 ){
    if ($type == 1) {
        $tools->alertJavaGo('수정할 내역을 체크해주세요.', 'main.php?menu=6&sub_menu=1&status='.$status);
    } else {
        $tools->alertJavaGo('수정할 내역을 체크해주세요.', 'main.php?menu=6&sub_menu=2&status='.$status);
    }

    exit;
}

foreach ($print as $key => $value) {

// for ($i = $p_total; $i >=0; $i--) {
    $p_idx = $value;
    // $p_idx      = $_POST["p_idx$i"];
    $p_status   = $_POST["status$p_idx"];
    $old_status = $_POST["old_status$p_idx"];
    $order_code = $_POST["order_code$p_idx"];
    $c_delnum   = $_POST["c_delnum$p_idx"];
    $c_delcom   = $_POST["c_delcom$p_idx"];


	$sql_pr = "select * from product_order where idx = '$p_idx'";
    $db->get($sql_pr, $rs, $rn);
    $order_code = $rs[0]["order_code"];
	$member_code = $rs[0]["c_code"];
	$payment_type = $rs[0]["payment_type"];
	$check_text = $rs[0]["check_text"];

	if($payment_type ==5 && $p_status == "결제완료" && $old_status != $p_status){
		$nowDate = date("Y-m-d H:i:s");
		$addQuery="c_date='$nowDate',";
	}
		$check_date = date("Y-m-d H:i:s");
		$check_text=$check_text."[결제종류 : ".$payment_type." 결제상태 :".$p_status." 이전결제상태 : ".$old_status." 날짜 : ".$check_date." ]";



    $upsql      = "status ='$p_status',
		c_delnum='$c_delnum',
		check_text='$check_text',
		$addQuery
		c_delcom='$c_delcom'

			where idx	='$p_idx'";
    // echo $upsql;exit;
    $db->update("product_order", $upsql);



	$member_id = $rs[0]["c_id"];
    $sql_pr = "select * from $member_table where C_CODE = '$member_code'";
    $db->get($sql_pr, $js, $jn);
	$user_jik = $js[0]["C_JIK2"];

    $upsql = "status ='$p_status'
					where c_order	='$order_code'";
    $db->update("product_buy", $upsql);

    if ($old_status != $p_status) {
        if ($p_status == "결제완료") {

            $c_caldate=date("Y-m-d H:i:s");
            $upsql = "c_caldate ='$c_caldate'

            where idx	='$p_idx'";
            // echo $upsql;exit;
            $db->update("product_order", $upsql);

            $db->get("select * from money_upgrade where c_order='$order_code'     order by idx desc", $prs, $prn);
            if ($prn == 0) {
                $db->get("select * from product_order where order_code='$order_code'     order by idx desc", $prs, $prn);
                $c_date = $prs[0]["c_date"];
                $c_caldate = $prs[0]["c_caldate"];
				$payment_type = $prs[0]["payment_type"];
				$c_product = $prs[0]["mall_dis"];
				$order_usercode = $prs[0]["c_code"];

				if($payment_type ==5 && $p_status == "결제완료" && $old_status != $p_status){
					$nowDate = date("Y-m-d H:i:s");
					$c_date=$nowDate;
				}


                if($c_caldate != $c_date){
                    $date = $c_caldate;
                }else{
                    $date = $c_date;
                }

				$db->get("select * from $sell_table where c_code='$order_usercode'     order by idx desc", $sss, $ssn);
				if ($ssn == 0) {
				 $c_state = "new";
				} else {
				 $c_state = "upgrade";
				}

				if($payment_type!="4"){
					$db->get("select * from product_buy where c_order='$order_code'     order by idx desc", $pps, $ppn);
					foreach ($pps as $key => $value) {
						$cash    = $value["total"];
						$code    = $value["c_code"];
						$user_id = $value["c_id"];
						$pv      = $value["pv"];
						$c_idx      = $value["idx"];
						$c_code1      = $value["code1"];
						$product_code = $value["code"];
						$product_su = $value["su"];


						$sql = "jaego=jaego-$product_su where code='$product_code'";

						$db->update("product", $sql);



						$sql     = "c_cash		='$cash',
							c_code		='$code',
							c_id		='$user_id',
							c_date		='$c_date',
							c_state		='$c_state',
							c_state1	='Active',
							c_price		='1',
							c_bit		='$cash',
							c_type		='$btype',
							c_pv		='$pv',
							c_qty		='$cash',
							c_type2		='KRW',
							c_edate='$date',
							c_order='$order_code',
							c_idx='$c_idx',
							c_code1='$c_code1',
							c_product='$c_product',
							c_div='5',
							c_dis		='1'";

						$db->insert($sell_table, $sql);
					}
                }
            }
        }
    }

	// $db->get("select * from $member_table where C_CODE='$member_code'   ", $mems, $memn);
	// $now_jik = $mems[0]["C_JIK2"];
	// $CHK = $mems[0]["C_CODE"];
	// $db->get("select sum(c_pv) as total from $sell_table  where c_code = '$member_code' and c_state1='Active'"  ,$ms,$mn);
	// $cjik=0;
	// if($ms[0]['total']>0){
	// 	$cjik=1;
	// 	if($now_jik == 0 && $CHK != ""){
	// 		$addQuery=",C_JIK2='1',JIK2_CHN='eee'";
	// 	}
	// }


	// // exit;
	// $sql = "C_JIK='$cjik'$addQuery where C_CODE='$member_code'";

	// $db->update($member_table, $sql);




	// $upsql      = "C_JIK2 ='$C_JIK2',C_JIK='2'  where c_code	='$member_code'";
	// $db->update($member_table, $upsql);
	$start_day = date("Y-m-01");
	$end_day = date("Y-m-t");
	$db->get("select * from $userinfo where (c_date >='$start_day' and c_date <='$end_day') and c_code='$member_code'",$rs,$rn);

	if($rn >0){
	// $sql = "c_jik2 = '$C_JIK2',c_jik2date='$start_day'  where  c_code='$member_code' and (c_date >='$start_day' and c_date <='$end_day')";
	// $db->update($userinfo, $sql);
	}else{
		$sql     = "
		c_code		='$member_code',
		c_id		='$member_id',
		c_date		='$start_day'
		";
		$db->insert($userinfo, $sql);
	}
}


// exit;
if ($type == 1) {
    $tools->alertJavaGo('배송정보 수정 하였습니다.', 'main.php?menu=6&sub_menu=1&status='.$status);
} else {
    $tools->alertJavaGo('배송정보 수정 하였습니다.', 'main.php?menu=6&sub_menu=2&status='.$status);
}
