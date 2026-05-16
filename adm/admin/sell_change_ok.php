<?
	include "com.php";

	$idx = $_POST['idx'];
	$date  = $_POST['dates'];
	$state = $_POST['ststus'];
	$state1 = $_POST['status1'];
	$old_state1 = $_POST['old_state1'];
	$amount = trim($_POST['amount']);
	$cash = trim($_POST['cash']);
	$cointype = $_POST['coin_type'];
	$txid = $_POST['txid'];


	$db->get("select * from $sell_table where idx='$idx'" ,$moneys_all1,$moneyn_all1);
	$c_code=$moneys_all1[0]['c_code'];

	$cash = $cash;
	$pv=$amount;




	$sql = "c_cash='$cash',c_pv='$pv',c_bit='$cash',c_date='$date',c_state='$state',c_type2='$cointype',c_type		='$btype',c_state1='$state1',c_qty='$amount' where idx='$idx'";


	$db->update($sell_table, $sql);


		if($state1=="Active"){
			$edate = date("Y-m-d", strtotime("+2230 day".$date));

			$jik_sql = "c_edate='$edate' where idx='$idx'";
			$db->update($sell_table, $jik_sql);

			$jik_sql1 = "C_Edate='$edate' where C_CODE='$c_code'";
			$db->update($member_table, $jik_sql1);
		}


	$code=$moneys_all1[0]['c_code'];
	$db->get("select * from $member_table where C_CODE='$code'", $js, $jn);
	$user_jik = $js[0]["C_JIK2"];


	if($old_state1!="Active"){

		$db->get("select * from $member_table where C_CODE='$c_code'", $custss, $custnn);
		$c_c_code = $custss[0]["C_C_CODE"];
		$db->get("select * from $sell_table where c_code = '$code' and c_state!='injung' and c_state1='Active'" ,$moneys_all1,$moneyn_all1);

		if($moneyn_all1==1){
			$sql = "C_C_CNT = C_C_CNT+1  where C_CODE='$c_c_code'";
			$db->update($member_table, $sql);

			$db->get("select C_ID,C_C_CODE,C_C_CNT from $member_table where C_CODE='$c_c_code'", $custs1, $custn1);
			$c_c_code2		= $custs1[0]['C_C_CODE'];
			if($c_c_code2!=""){
				$sql = "C_C_CNT2 = C_C_CNT2+1  where C_CODE='$c_c_code2'";
				$db->update($member_table, $sql);
			}
		}
	}


        $db->get("select * from $member_table where C_CODE='$code'   ", $mems, $memn);
        $now_jik = $mems[0]["C_JIK2"];
        $db->get("select sum(c_pv) as total from $sell_table  where c_code = '$code' and c_state1='Active'"  ,$ms,$mn);
        $cjik=0;
        if($ms[0]['total']>0){
            $cjik=1;
            if($now_jik == 0){
                $addQuery=",C_JIK2='1',JIK2_CHN='iii'";
            }
        }

        // exit;
        $sql = "C_JIK='$cjik'$addQuery where C_CODE='$code'";

        $db->update($member_table, $sql);




	$tools->alertJavaGo('수정을 완료하였습니다.', "main.php?menu=2&sub_menu=1&start=".$start);
?>