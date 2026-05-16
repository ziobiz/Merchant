<?
 //error_reporting( E_ALL );
 // ini_set( "display_errors", 1 );

	include "com.php";

	$pay_date	= $_POST['date4'];

	$yoil = date("d",strtotime($pay_date));




	$db->get("select * from calc_list where c_date ='$pay_date' and c_title='with'", $checks, $checkn);


	if ($yoil != "11"){
		js("alert('it is not a day.');location.replace('main.php?menu=5&sub_menu=1');");

	}
	else
	{

	if($pay_date=="0000-00-00"){
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}


	$db->get("select *,sum(sil) as total from $bonus_table where c_date <='$pay_date' and c_state='pendding' and title_2 <> 'SAVE' group by c_code", $rs, $rn);

	if ($rn ==0)
	{
		js("alert('pendding 상태인 수당이 없습니다');location.replace('main.php?menu=5&sub_menu=1');");
	}
	else
	{
		foreach ($rs as $key => $value) {
			// print_r($value);exit;
			$code = $value['c_code'];



			$db->get("select * from $member_table where C_CODE='$code'", $ms, $mn);
			if($ms[0]["C_BANK"] == ""){
				continue;
			}


			$db->get("select sum(sil) as total from $bonus_table where c_code='$code' and c_date <='$pay_date' and c_state='pendding' and title_2<>'CB' and title_2<>'SAVE'", $sus1, $sun1);

			$date22 = date("Y-m", strtotime("-1 day".$pay_date))."-01";

			$db->get("select sum(sil) as total from $bonus_table where c_code='$code' and c_date <='$date22' and c_state='pendding' and title_2='CB'", $sus2, $sun2);

			$val=floor($sus1[0]['total']+$sus2[0]['total']);


			$user_id = $value['c_id'];
			$date = date("Y-m-d H:i:s");
			//$val  = $value["total"];
			$bank=$ms[0]["C_BANK"];
			$banknum=$ms[0]["C_BANKNUM"];
			$bankname=$ms[0]["C_BANKNAME"];
			if($val == "" || $val == 0) continue;


			if($ms[0]["C_JIK2"]>3){
				$per=0.083;
			}else{
				$per=0.033;
			}
			$per=0.033;

			$fee		= floor($val * $per);
			$real_total	= floor($val - $fee);

				$sql = "c_date		='$pay_date',
				c_code		='$code',
				c_id		='$user_id',
				c_qty		='$val',
				c_addr		='$addr',
				c_fee		='$fee',
				c_total		='$real_total',
				c_amount	='$val',
				c_state		='Request',
				c_eth_price = '1',
				c_type='KRW',
				c_bank='$bank',
				c_banknum='$banknum',
				c_bankname='$bankname'
				";

				//echo $sql."<br>";
				$db->insert($with_list, $sql);

			$sql = "c_state='Active'  where c_code='$code' and c_date <='$pay_date' and c_state='pendding' and title_2<>'CB' and title_2<>'SAVE'";
			$db->update($bonus_table, $sql);

			$sql = "c_state='Active'  where c_code='$code' and c_date <='$date22' and c_state='pendding' and title_2='CB'";
			$db->update($bonus_table, $sql);
		}



	$sql = "c_date	='$pay_date',
				c_title	='with',
				calc_date	='$pay_date'";
		$db->insert("calc_list", $sql);

		js("alert('출금정산을 완료 했습니다');location.replace('main.php?menu=5&sub_menu=1');");
	}
}
?>