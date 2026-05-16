<?
	include "com.php";	
	// error_reporting( E_ALL );
	// ini_set( "display_errors", 1 );
	
	$c_date = $_POST["c_date"];
	$c_caldate = $_POST["c_caldate"];
	$C_ID = $_POST["C_ID"];
	$buy_name = $_POST["buy_name"];
	$buy_zip = $_POST["buy_zip"];
	$buy_addr = $_POST["buy_addr"];
	$buy_addr2 = $_POST["buy_addr2"];
	$buy_tel = $_POST["buy_tel"];
	$r_name = $_POST["r_name"];
	$r_zip = $_POST["r_zip"];
	$r_addr = $_POST["r_addr"];
	$r_addr2 = $_POST["r_addr2"];
	$r_tel = $_POST["r_tel"];
	$r_msg = $_POST["r_msg"];
	$status = $_POST["status"];
	$payment_type = $_POST["payment_type"];
	$ddate = $_POST["ddate"];
	$c_delcom = $_POST["c_delcom"];
	$c_delnum	 = $_POST["c_delnum"];
	$payment_name	 = $_POST["payment_name"];
	$c_caldate	 = $_POST["c_caldate"];


/* // 누적 주문횟수 확인용. 혹시 쓸 일이 있을지 모르니 남겨두자(약간의 오동작은 있음)
	$db->get("select count(code) as ordercount from $order_list where code = '$fullcode'", $prs, $prn);
	$ordercount = $prs[0]['ordercount'];
	if($ordercount == 0) $ordernum = 1;
	else {$ordernum = $ordercount +1;}
*/
	if($c_date == "") {$c_date =date("Y-m-d H:i:s");}
	if($c_caldate == "") {$c_caldate =date("Y-m-d H:i:s");}

	$db->get("select *  from $member_table where C_ID = '$C_ID'", $custs, $custn);
	if($custn == 0)
	{
		$tools->alertJavaGo('회원 ID를 확인해주세요.', 'main.php?menu=6&sub_menu=1');
		exit;
	}
	else{
		$mem_code = $custs[0]['C_CODE'];
		$C_DIV = $custs[0]['C_DIV'];

	
	}
	$total=0;
	$count_total=0;
	$pv_total=0;
	for($i=1;$i<=10;$i++){
		$key = "pro$i";
		$count = "count$i";
		$price = "price$i";
		$pv = "pv$i";
		$$key = $_POST[$key];
		$$count = $_POST[$count];
		
		$$price = $_POST[$price];
		$$pv = $_POST[$pv];
		if($$key != ""){
			$total=$total+($$price*$$count);
			$pv_total=$pv_total+($$pv*$$count);
			$count_total=$count_total+$$count;
		}
	}
	// echo $total;exit;
	// echo $pro1;
	// echo $pro2;
	// echo $pro3;
	// exit;


	// $DB->single("select * from product_order order by idx desc",$rs,$rn);

	$db->get("ANALYZE TABLE `product_order`;",$rs,$rn);
	$db->get("SELECT AUTO_INCREMENT FROM information_schema.tables WHERE table_name = 'product_order' AND table_schema = DATABASE( ) ;",$rs,$rn);
		
	$idx = $rs[0]["AUTO_INCREMENT"];
	$order_code = "ORDER".date("Ymd")."-".$idx;
	$prev_sdate =date('Y-m-d 23:59:59', strtotime('-1 day'));
	$db->get("select * from product_order where c_date <='$prev_sdate' and c_code='$mem_code'   order by idx desc",$es,$en);
	if($en > 0){
		$c_type="upgrade";
	}else{
		$c_type="new";
	}


	$upsql = "
	
			order_code ='$order_code',
			buy_name ='$buy_name',
			buy_tel ='$buy_tel',
			buy_email ='$buy_email',
			buy_zip ='$buy_zip',
			buy_addr ='$buy_addr',
			buy_addr2 ='$buy_addr2',
			r_name ='$r_name',
			r_tel ='$r_tel',
			r_zip ='$r_zip',
			r_addr ='$r_addr',
			r_addr2 ='$r_addr2',
			r_msg ='$r_msg',
			payment_type ='$payment_type',
			c_code ='$mem_code',
			c_id ='$C_ID',
			c_date ='$c_date',
			c_caldate ='$c_caldate',
			mall_dis ='$C_DIV',
			
			c_delcom ='$c_delcom',
			c_delnum ='$c_delnum',
			c_type ='$c_type',
			status ='$status',
			pv='$pv_total',
			totalPrice='$total',
			totalJp='$total',
			count='$count_total',
			c_dis='1',
			payment_name='$payment_name'
			";
			// echo "<br>";
// echo $upsql;

		$db->insert("product_order", $upsql);
	for($i=1;$i<=10;$i++){
		$key = "pro$i";
		$count = "count$i";
		$price = "price$i";
		$pv = "pv$i";
		$code1 = "code1$i";
		$code2 = "code2$i";
		$code3 = "code3$i";
		$$key = $_POST[$key];
		$$count = $_POST[$count];
		
		$$price = $_POST[$price];
		$$pv = $_POST[$pv];
		$$code1 = $_POST[$code1];
		$$code2 = $_POST[$code2];
		$$code3 = $_POST[$code3];
		if($$key != ""){
			$total=($$price*$$count);
			$pv_total=($$pv*$$count);
			$count_total=$count_total+$$count;

			$upsql = "
			c_code ='$mem_code',
			c_id ='$C_ID',
			c_order ='$order_code',
			code ='".$$key."',
			code1 ='".$$code1."',
			code2 ='".$$code2."',
			code3 ='".$$code3."',
			price ='".$$price."',
			su ='".$$count."',
			total ='$total',
			totaljp ='$total',
			date ='$c_date',
			status ='$status',
			c_type ='$c_type',
			c_dis='1',
			mall_dis ='$C_DIV',
			pv ='".$pv_total."'";


			$db->insert("product_buy", $upsql);			
		}
	}	
// exit;
		$tools->alertJavaGo('입력되었습니다.', 'main.php?menu=6&sub_menu=1');
	
?>