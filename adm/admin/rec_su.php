<?
	$db->get("select * from $member_table where C_CODE='$code'", $ccs, $ccn);
	$c_c_code = $ccs[0]['C_C_CODE'];
	$db->get("select * from $member_table where C_CODE='$c_c_code'", $ccs, $ccn);

	$cc_id = $ccs[0]['C_ID'];
	$value = $pv * 0.1;

		$db->get("select sum(c_cash) as total from $sell_table where c_code='$c_c_code'", $sells, $selln);
		$limit = $sells[0]['total'] * 3;

		$db->get("select sum(sil) as total from $bonus_table where c_code='$c_c_code' and (title_2<>'CB' and title_2<>'CMB' and title_2='CENTER')", $sus, $sun);
		$total_su = $sus[0]['total']  + $value;

		$k_g = 0;
 		if ($total_su > $limit) $k_g =$total_su  - $limit;

		$real_value = $value - $k_g;


		if ($c_c_code != "" && $real_value > 0)
		{
			$sql = "c_code	='$c_c_code',
					c_date	='$pay_date',
					c_id	='$cc_id',
					sil		='$value',
					title_1	='Direct Bonus',
					title_2='DB',
					c_pay_id	='$userid'";
			
			$db->insert("su", $sql);	


			
		
		}
?>