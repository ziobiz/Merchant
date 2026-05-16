<?

		$DB->single("select * from $member_table where C_CODE=:code ", $custs111, $custn111, array("code" => $member_code), "key");

		$C_SU			= $custs111['C_SU'];




		$today  = date("Y-m-d");
        $start  = date("Y-m-d", strtotime($today . " -15 day"));

		$sql_su = "select sum(sil) as total from $bonus_table where title_2='SAVE' and (c_date <='$start') and c_code =:code  and (c_type <>'minus' || isnull(c_type))  ";
        $DB->single($sql_su, $sus1, $sun1, array("code" => $member_code), "key");

		// 구매수당
		$sql_su = "select sum(sil) as total from $bonus_table where title_2='BB' and c_code =:code    ";
        $DB->single($sql_su, $sus_total1, $sus_totaln1, array("code" => $member_code), "key");

		// 기본급
		$sql_su = "select sum(sil) as total from $bonus_table where title_2='BB' and c_code =:code    ";
        $DB->single($sql_su, $sus_total2, $sus_totaln2, array("code" => $member_code), "key");

		// 성과급
		$sql_su = "select sum(sil) as total from $bonus_table where title_2='SRB' and c_code =:code    ";
        $DB->single($sql_su, $sus_total3, $sus_totaln3, array("code" => $member_code), "key");
	// print_r($sus_total3);
		// 매출수당
		$sql_su = "select sum(sil) as total from $bonus_table where title_2='SEB' and c_code =:code    ";
        $DB->single($sql_su, $sus_total4, $sus_totaln4, array("code" => $member_code), "key");

		// 기여수당
		$sql_su = "select sum(sil) as total from $bonus_table where title_2='COB' and c_code =:code    ";
        $DB->single($sql_su, $sus_total5, $sus_totaln5, array("code" => $member_code), "key");


		$total_BB = $sus_total2["total"];
		$total_SRB = $sus_total3["total"];
		$total_SEB = $sus_total4["total"];
		$total_COB = $sus_total5["total"];

	// echo $total_SRB;

		$sql_su = "select sum(sil) as total from $bonus_table where title_2='SAVE' and c_code =:code  and c_type='MINUS'  ";
        // echo $sql_su;
        $DB->single($sql_su, $sus2, $sun2, array("code" => $member_code), "key");
        $minus_point = $sus2["total"];


		// SAVE 제외
		$sql_su = "select  sum(sil) as total  from $bonus_table where c_code=:code and title_2 <>'SAVE'  ";
		$DB->single($sql_su, $sus3,$sun3,array("code"=>$member_code),"key");



		$DB->single("select sum(totalPrice+c_charge) as total,sum(pv) as pv,sum(c_usepoint) as c_usepoint from product_order where c_code = :code and (status <>'주문취소' && status <>'전체반품' && status <>'일부반품' && status <>'결제실패')  ",$ps,$pn,array("code"=>$member_code),"key");

		$DB->single("select sum(c_amount) as total from $with_list  where c_code = :code  and c_state!='Cancel' ", $withs, $withn, array("code" => $member_code), "key");

		//전달 하부
		$start = date("Y-m-01");
		$end = date("Y-m-t");

		$start = date("Y-m-01", strtotime($start." -1 month"));
		$end =  date("Y-m-t", strtotime($start));

		$DB->single("select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  ", $us_prev, $un_prev, array("member_code" => $member_code), "key");
		$prev_low = $us_prev["c_low"];

		//총 하부

		$start = date("Y-m-01");
		$end = date("Y-m-t");

		$start = date("Y-m-01", strtotime($start." -1 month"));
		$end =  date("Y-m-t", strtotime($start));

		$DB->single("select * from userinfo where c_code=:member_code and (c_date >='$start' and c_date <='$end') order by c_date desc  ", $us_prev, $un_prev, array("member_code" => $member_code), "key");
		// $prev_low = $us_prev[]


		$with_total = $sus3["total"]-$withs["total"];
		$av_total		= ($sus1['total']);
		$su_total		= ($sus1['total'])-$ps["c_usepoint"]-$minus_point;
		$sus_all		= $sus_all["total"];
		// 사용가능수당
		$emoney			= $su_total;
		if($with_total <0)$with_total=0;
		if($emoney <0)$emoney=0;

		$kemoney=$emoney;

?>