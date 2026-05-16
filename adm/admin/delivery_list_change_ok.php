<?
	include "com.php";	

	$idx = htmlspecialchars(addslashes(trim($_POST['idx'])));
	$c_date = htmlspecialchars(addslashes(trim($_POST['c_date'])));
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
	}

/*
	// 얘는 누적 주문건수 확인용. 근데 상품코드를 건드리지 않았는데 건수가 올라간다. 추후 수정 필요(배송목록도 마찬가지 적용)
	$db->get("select count(code) as ordercount from $order_list where code = '$fullcode'", $prs, $prn);
	$ordercount = $prs[0]['ordercount'];
	if($ordercount == 0) $ordernum = 1;
	else {$ordernum = $ordercount +1;}
*/


	$up_date=date("Y-m-d H:i:s");
	$upsql = "c_usepoint ='$c_usepoint',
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
		}
		$tools->alertJavaGo('수정되었습니다.', 'main.php?menu=6&sub_menu=2&in_menu=2&idx='.$idx);
	}
?>