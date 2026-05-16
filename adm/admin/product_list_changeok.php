<?

	include "com.php";

	$idx = htmlspecialchars(addslashes(trim($_POST['idx'])));
	$c_date = htmlspecialchars(addslashes(trim($_POST['c_date'])));
	$c_caldate = htmlspecialchars(addslashes(trim($_POST['c_caldate'])));
	$c_id = htmlspecialchars(addslashes(trim($_POST['c_id'])));
	$c_usepoint = htmlspecialchars(addslashes(trim($_POST['c_usepoint'])));
	$buy_name = htmlspecialchars(addslashes(trim($_POST['buy_name'])));
	$buy_zip = htmlspecialchars(addslashes(trim($_POST['buy_zip'])));
	$buy_addr = htmlspecialchars(addslashes(trim($_POST['buy_addr'])));
	$buy_addr2 = htmlspecialchars(addslashes(trim($_POST['buy_addr2'])));
	$buy_tel = htmlspecialchars(addslashes(trim($_POST['buy_tel'])));
	$r_zip = htmlspecialchars(addslashes(trim($_POST['r_zip'])));
	$r_addr = htmlspecialchars(addslashes(trim($_POST['r_addr'])));
	$r_addr2 = htmlspecialchars(addslashes(trim($_POST['r_addr2'])));
	$r_tel = htmlspecialchars(addslashes(trim($_POST['r_tel'])));
	$r_msg = htmlspecialchars(addslashes(trim($_POST['r_msg'])));
	$old_status = htmlspecialchars(addslashes(trim($_POST['old_status'])));
	$status = htmlspecialchars(addslashes(trim($_POST['status'])));
	$c_card = htmlspecialchars(addslashes(trim($_POST['c_card'])));
	$c_year = htmlspecialchars(addslashes(trim($_POST['c_year'])));
	$c_month = htmlspecialchars(addslashes(trim($_POST['c_month'])));
	$c_mon = htmlspecialchars(addslashes(trim($_POST['c_mon'])));
	$c_birth = htmlspecialchars(addslashes(trim($_POST['c_birth'])));
	$v_bank = htmlspecialchars(addslashes(trim($_POST['v_bank'])));
	$v_type = htmlspecialchars(addslashes(trim($_POST['v_type'])));
	$p_total = htmlspecialchars(addslashes(trim($_POST['p_total'])));
	$ddate = htmlspecialchars(addslashes(trim($_POST['ddate'])));
	$c_delcom = htmlspecialchars(addslashes(trim($_POST['c_delcom'])));
	$c_delnum = htmlspecialchars(addslashes(trim($_POST['c_delnum'])));
	$order_code = htmlspecialchars(addslashes(trim($_POST['order_code'])));
	$payment_type = htmlspecialchars(addslashes(trim($_POST['payment_type'])));
	$payment_name = htmlspecialchars(addslashes(trim($_POST['payment_name'])));
	$v_type = htmlspecialchars(addslashes(trim($_POST['v_type'])));
	$v_type2 = htmlspecialchars(addslashes(trim($_POST['v_type2'])));
	$v_tel = htmlspecialchars(addslashes(trim($_POST['v_tel'])));
	$check_text = $_POST['check_text'];



	if($old_status != "배송완료" && $status == "배송완료"){
		$ddate= date("Y-m-d H:i:s");
		$ddate="ddate='$ddate',";
	}else{
		$ddate="";
	}

	if($payment_type ==1){
		$addQuery="c_card='$c_card',
		c_year='$c_year',
		c_month='$c_month',
		c_mon='$c_mon',
		c_birth='$c_birth',
		";
	}else if($payment_type ==2){
		$addQuery="v_bank='$v_bank',
		v_type='$v_type',

		";


	}else if($payment_type ==3){
		$addQuery="";
	}else if($payment_type ==4){
		$addQuery="";
	}else if($payment_type ==5 && $status == "결제완료" && $old_status != $status){
		$nowDate = date("Y-m-d H:i:s");
		$addQuery="c_date='$nowDate',";
	}

	$check_date = date("Y-m-d H:i:s");
	$check_text=$check_text."[결제종류 : ".$payment_type." 결제상태 :".$status." 이전결제상태 : ".$old_status." 날짜 : ".$check_date." ]";

/*
	// 얘는 누적 주문건수 확인용. 근데 상품코드를 건드리지 않았는데 건수가 올라간다. 추후 수정 필요(배송목록도 마찬가지 적용)
	$db->get("select count(code) as ordercount from $order_list where code = '$fullcode'", $prs, $prn);
	$ordercount = $prs[0]['ordercount'];
	if($ordercount == 0) $ordernum = 1;
	else {$ordernum = $ordercount +1;}
*/


$up_date=date("Y-m-d H:i:s");
	$upsql = "
				c_date ='$c_date',
				c_caldate ='$c_caldate',
				buy_name ='$buy_name',
				buy_zip ='$buy_zip',
				buy_addr ='$buy_addr',
				buy_addr2 ='$buy_addr2',
				buy_tel ='$buy_tel',
				r_zip ='$r_zip',
				r_addr ='$r_addr',
				r_addr2 ='$r_addr2',
				r_tel ='$r_tel',
				c_delcom ='$c_delcom',
				c_delnum ='$c_delnum',
				up_date ='$up_date',
				check_text='$check_text',
				payment_name ='$payment_name',
				v_type ='$v_type',
				v_type2 ='$v_type2',
				v_tel ='$v_tel',
				$addQuery
				$ddate
				r_msg ='$r_msg'

				where idx	='$idx'";



	if ($db->update("product_order", $upsql)){
		// echo $p_total;exit;
		for($i=0; $i<$p_total; $i++){
			$p_idx = $_POST["p_idx$i"];
			// echo $p_idx;exit;
			$p_status = $_POST["status$p_idx"];
			$upsql = "status ='$p_status'

				where idx	='$p_idx'";
				$db->update("product_buy", $upsql);
		}

		if($old_status != $status){
			$upsql = "status ='$status'

			where idx	='$idx'";
			$db->update("product_order", $upsql);

			$upsql = "status ='$status'

			where c_order	='$order_code'";
			$db->update("product_buy", $upsql);
			if($status == "결제완료" && $payment_type != '4'){
				$c_caldate=date("Y-m-d H:i:s");
				$upsql = "c_caldate ='$c_caldate'

				where idx	='$idx'";
				$db->update("product_order", $upsql);


				$db->get("select * from money_upgrade where c_order='$order_code'     order by idx desc", $prs, $prn);
				if($prn == 0){
					$db->get("select * from product_order where order_code='$order_code'     order by idx desc", $prs, $prn);
					$c_date = $prs[0]["c_date"];
					$c_caldate = $prs[0]["c_caldate"];
					$c_product = $prs[0]["mall_dis"];
					$order_usercode = $prs[0]["c_code"];

					if($payment_type ==5 && $status == "결제완료" && $old_status != $status){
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

					$db->get("select * from product_buy where c_order='$order_code'     order by idx desc", $pps, $ppn);
					foreach ($pps as $key => $value) {
						$cash = $value["total"];
						$code = $value["c_code"];
						$user_id = $value["c_id"];
						$pv = $value["pv"];
						$c_idx = $value["idx"];
						$c_code1 = $value["code1"];
						$product_code = $value["code"];
						$product_su = $value["su"];


						$sql = "jaego=jaego-$product_su where code='$product_code'";

						$db->update("product", $sql);


						$sql = "c_cash		='$cash',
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
						c_div='4',
						c_dis		='1'";



						$db->insert($sell_table, $sql);
					}
				}

			}
		}

		$db->get("select * from $member_table where C_ID='$c_id'", $custs, $custn);

		$code=$custs[0]['C_CODE'];
		$member_code=$custs[0]['C_CODE'];
		$member_id=$custs[0]['C_ID'];
		$user_jik=$custs[0]['C_JIK2'];


        $db->get("select * from $member_table where C_CODE='$member_code'   ", $mems, $memn);
        $now_jik = $mems[0]["C_JIK2"];
        $db->get("select sum(c_pv) as total from $sell_table  where c_code = '$member_code' and c_state1='Active'"  ,$ms,$mn);
        $cjik=0;
		$pv_total = $ms[0]['total'];
        if($ms[0]['total']>0){
            $cjik=1;
            if($now_jik == 0){
			$addQuery2=",C_JIK2='1',JIK2_CHN='fff',C_JIK_DATE='$c_date',C_PV='$pv_total'";
			 }
        }

        // exit;
        $sql = "C_JIK='$cjik'$addQuery2 where C_CODE='$member_code'";

        $db->update($member_table, $sql);

        $start_day = date("Y-m-01");
        $end_day = date("Y-m-t");
        $db->get("select * from $userinfo where (c_date >='$start_day' and c_date <='$end_day') and c_code='$member_code'",$rs,$rn);

        if($rn >0){
        //$sql = "c_jik2 = '$C_JIK2',c_jik2date='$start_day'  where  c_code='$member_code' and (c_date >='$start_day' and c_date <='$end_day')";
        // echo $sql;exit;
       // $db->update($userinfo, $sql);
        }else{
            $sql     = "
            c_code		='$member_code',
            c_id		='$member_id',
            c_date		='$start_day'
            ";
            $db->insert($userinfo, $sql);
        }


		$tools->alertJavaGo('수정되었습니다.', 'main.php?menu=6&sub_menu=1&in_menu=2&idx='.$idx);
	}
?>