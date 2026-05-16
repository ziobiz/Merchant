<?
	include "com.php";



	$user_id	= $_POST['user_id'];
	$amount		=  trim($_POST['amount']);
	$status		= $_POST['status'];
	$status1	= $_POST['status1'];

	$cointype	= $_POST['coin_type'];






	$db->get("select * from $member_table where C_ID='$user_id'", $rs, $rn);

	if ($rn ==0)
	{js("alert('회원ID를 확인하세요.');location.replace('main.php?menu=2&sub_menu=1');");}
	else
	{
		$code = $rs[0]['C_CODE'];
		$user_jik = $rs[0]['C_JIK2'];
		$date = $_POST['bdate'];
		$c_c_code = $rs[0]['C_C_CODE'];

		$db->get("select * from $sell_table where c_id='$user_id' ", $sells, $selln);
		if($selln>0 && $status == "new" ){
			js("alert('재구매로 진행해주세요');location.replace('main.php?menu=2&sub_menu=1');");
			exit;
		}



		$cash = $amount;
		$pv=$amount;


		$edate = date("Y-m-d", strtotime("+2230 day".$date));


			//매출등록
			$sql = "c_cash		='$cash',
					c_code		='$code',
					c_id		='$user_id',
					c_date		='$date',
					c_state		='$status',
					c_state1	='$status1',
					c_price		='$price',
					c_bit		='$eth_qty',
					c_type		='$btype',
					c_pv		='$pv',
					c_qty		='$amount',
					c_type2		='KRW',
					c_edate='$edate',
					c_dis		='1'";



			$db->insert($sell_table, $sql);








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

        $db->get("select * from $member_table where C_CODE='$code'   ", $mems, $memn);
        $now_jik = $mems[0]["C_JIK2"];
        $db->get("select sum(c_pv) as total from $sell_table  where c_code = '$code' and c_state1='Active'"  ,$ms,$mn);
        $cjik=0;
        if($ms[0]['total']>0){
            $cjik=1;
            if($now_jik == 0){
                $addQuery=",C_JIK2='1',JIK2_CHN='hhh'";
            }
        }

        // exit;
        $sql = "C_JIK='$cjik'$addQuery where C_CODE='$code'";

        $db->update($member_table, $sql);



		js("alert('매출 등록을 완료하였습니다.');location.replace('main.php?menu=2&sub_menu=1');");
	}
?>