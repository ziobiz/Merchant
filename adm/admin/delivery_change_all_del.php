<?
	include "com.php";
    // error_reporting( E_ALL );
    // ini_set( "display_errors", 1 );

	$print = $_REQUEST["print"];

    // error_reporting( E_ALL );
    // ini_set( "display_errors", 1 );

    foreach ($print as $key => $value) {
        $idx = $value;

        $sql_pr = "select * from product_order where idx = '$idx'";
        // echo $sql_pr;exit;
        $db->get($sql_pr,$rs,$rn);
        $order_code = $rs[0]["order_code"];
        $member_code = $rs[0]["c_code"];
        $member_id = $rs[0]["c_id"];
        $sql_pr = "select * from $member_table where C_CODE = '$member_code'";
        $db->get($sql_pr, $js, $jn);
        $user_jik = $js[0]["C_JIK2"];


        $del_sql="INSERT INTO product_order_del (idx, order_code, buy_name, buy_tel, buy_email, buy_zip, buy_addr, buy_addr2, r_name, r_tel, r_zip, r_addr, r_addr2, r_msg, payment_type, payment_name, c_usepoint, c_card, c_year, c_month, c_mon, c_birth, c_pass, v_bank, v_type, v_tel, c_code, c_id, c_date, c_edate, c_status, c_delcom, c_delnum, c_delstatus, c_usercode, c_userid, totalPrice, totalJp, count, status, ddate, c_type, c_charge, a_key, pv, Moid, up_date, ORDER_ID, SERVICE_CODE, ORDER_DATE, tid, RES_RESPONSE_MESSAGE, RES_TRANSACTION_ID, RES_CARD_COMPANY_CODE, RES_PIN_NUMBER, usepoint, c_caldate, c_dis, in_name, RES_DETAIL_RESPONSE_CODE, RES_QUOTA, mall_dis, del_type)
        SELECT idx, order_code, buy_name, buy_tel, buy_email, buy_zip, buy_addr, buy_addr2, r_name, r_tel, r_zip, r_addr, r_addr2, r_msg, payment_type, payment_name, c_usepoint, c_card, c_year, c_month, c_mon, c_birth, c_pass, v_bank, v_type, v_tel, c_code, c_id, c_date, c_edate, c_status, c_delcom, c_delnum, c_delstatus, c_usercode, c_userid, totalPrice, totalJp, count, status, ddate, c_type, c_charge, a_key, pv, Moid, up_date, ORDER_ID, SERVICE_CODE, ORDER_DATE, tid, RES_RESPONSE_MESSAGE, RES_TRANSACTION_ID, RES_CARD_COMPANY_CODE, RES_PIN_NUMBER, usepoint, c_caldate, c_dis, in_name, RES_DETAIL_RESPONSE_CODE, RES_QUOTA, mall_dis, '관리자삭제' FROM product_order where idx='$idx';";
        // echo $del_sql;
        $db->result($del_sql);


        $del_sql="INSERT INTO product_buy_del (idx, c_id, c_code, c_order, code, code1, code2, code3, price, total, totaljp, su, prices, optVal1, optVal2, optVal3, point, date, edate, status, c_usercode, c_userid, ddate, c_type, c_div, a_key, pv, c_dis, mall_dis, point_use,del_type)
        SELECT idx, c_id, c_code, c_order, code, code1, code2, code3, price, total, totaljp, su, prices, optVal1, optVal2, optVal3, point, date, edate, status, c_usercode, c_userid, ddate, c_type, c_div, a_key, pv, c_dis, mall_dis, point_use,'관리자삭제' FROM product_buy where c_order='$order_code';";
        $db->result($del_sql);

        $sql= " where idx='$idx'";
        $db->delete("product_order", $sql);

        $sql= " where c_order='$order_code'";
        $db->delete("product_buy", $sql);



        $db->get("select * from $member_table where C_CODE='$member_code'   ", $mems, $memn);
        $now_jik = $mems[0]["C_JIK2"];
        $db->get("select sum(c_pv) as total from $sell_table  where c_code = '$member_code' and c_state1='Active'"  ,$ms,$mn);
        $cjik=0;
        if($ms[0]['total']>0){
            $cjik=1;
            if($now_jik == 0){
                $addQuery=",C_JIK2='1',JIK2_CHN='ddd'";
            }
        }

        // exit;
        $sql = "C_JIK='$cjik'$addQuery where C_CODE='$member_code'";

        $db->update($member_table, $sql);
        $start_day = date("Y-m-01");
        $end_day = date("Y-m-t");
        $db->get("select * from $userinfo where (c_date >='$start_day' and c_date <='$end_day') and c_code='$member_code'",$rs,$rn);

        if($rn >0){
        // $sql = "c_jik2 = '$C_JIK2',c_jik2date='$start_day'  where  c_code='$member_code' and (c_date >='$start_day' and c_date <='$end_day')"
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


	$tools->alertJavaGo('삭제하였습니다.', 'main.php?menu=6&sub_menu=1');
?>