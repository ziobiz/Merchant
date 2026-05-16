<?

		$db->get("select * from $member_table where C_CODE='$member_code' ", $custs111, $custn111);

		$C_SU			= $custs111['C_SU'];




		$today  = date("Y-m-d");
        $start_date  = date("Y-m-d", strtotime($today . " -15 day"));

		$sql_su = "select sum(sil) as total from $bonus_table where title_2='SAVE' and (c_date <='$start_date') and c_code ='$member_code'  and (c_type <>'minus' || isnull(c_type))  ";
        $db->get($sql_su, $sus1, $sun1);

		// 구매수당
		$sql_su = "select sum(sil) as total from $bonus_table where title_2='BB' and c_code ='$member_code'    ";
        $db->get($sql_su, $sus_total1, $sus_totaln1);

		// 기본급
		$sql_su = "select sum(sil) as total from $bonus_table where title_2='BB' and c_code ='$member_code'    ";
        $db->get($sql_su, $sus_total2, $sus_totaln2);

		// 성과급
		$sql_su = "select sum(sil) as total from $bonus_table where title_2='SRB' and c_code ='$member_code'    ";
        $db->get($sql_su, $sus_total3, $sus_totaln3);
	// print_r($sus_total3);
		// 매출수당
		$sql_su = "select sum(sil) as total from $bonus_table where title_2='SEB' and c_code ='$member_code'    ";
        $db->get($sql_su, $sus_total4, $sus_totaln4);

		// 기여수당
		$sql_su = "select sum(sil) as total from $bonus_table where title_2='COB' and c_code ='$member_code'    ";
        $db->get($sql_su, $sus_total5, $sus_totaln5);


		$total_BB = $sus_total2[0]["total"];
		$total_SRB = $sus_total3[0]["total"];
		$total_SEB = $sus_total4[0]["total"];
		$total_COB = $sus_total5[0]["total"];

	// echo $total_SRB;

		$sql_su = "select sum(sil) as total from $bonus_table where title_2='SAVE' and c_code ='$member_code'  and c_type='MINUS'  ";
        // echo $sql_su;
        $db->get($sql_su, $sus2, $sun2);
        $minus_point = $sus2[0]["total"];


		// SAVE 제외
		$sql_su = "select  sum(sil) as total  from $bonus_table where c_code='$member_code' and title_2 <>'SAVE'  ";
		$db->get($sql_su, $sus3,$sun3);



		$db->get("select sum(totalPrice+c_charge) as total,sum(pv) as pv,sum(c_usepoint) as c_usepoint from product_order where c_code = '$member_code' and (status <>'주문취소' && status <>'전체반품' && status <>'일부반품' && status <>'결제실패')  ",$ps,$pn);

		$db->get("select sum(c_amount) as total from $with_list  where c_code = '$member_code'  and c_state!='Cancel' ", $withs, $withn);

		//전달 하부
		$start_date = date("Y-m-01");
		$end = date("Y-m-t");

		$start_date = date("Y-m-01", strtotime($start_date." -1 month"));
		$end =  date("Y-m-t", strtotime($start_date));

		$db->get("select * from userinfo where c_code='$member_code' and (c_date >='$start_date' and c_date <='$end') order by c_date desc  ", $us_prev, $un_prev);
		$prev_low = $us_prev[0]["c_low"];

		//총 하부

		$start_date = date("Y-m-01");
		$end = date("Y-m-t");

		$start_date = date("Y-m-01", strtotime($start_date." -1 month"));
		$end =  date("Y-m-t", strtotime($start_date));

		$db->get("select * from userinfo where c_code='$member_code' and (c_date >='$start_date' and c_date <='$end') order by c_date desc  ", $us_prev, $un_prev);
		// $prev_low = $us_prev[]


		$with_total = $sus3[0]["total"]-$withs[0]["total"];
		$av_total		= ($sus1[0]['total']);
		$su_total		= ($sus1[0]['total'])-$ps[0]["c_usepoint"]-$minus_point;
		$sus_all		= $sus_all[0]["total"];
		// 사용가능수당
		$emoney			= $su_total;
		if($with_total <0)$with_total=0;
		if($emoney <0)$emoney=0;

		$kemoney=$emoney;

?>