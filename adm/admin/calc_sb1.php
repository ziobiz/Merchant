<?
	
	$db->get("select sum(c_cash) as total from $sell_table where c_state!='injung' and c_date between '$sdate' and '$edate'", $sellss, $sellsn);

	$m_total=$sellss[0]['total']*0.15;


	$db->get("select sum(sil) as total from su1 where c_date='$pay_date' and title_2='SB'",$sus12, $sun12);

	$s_total=$sus12[0]['total'];
	


	$db->get("select * from su1 where c_date='$pay_date' and title_2='SB'",$sus11, $sun11);




	for($i=0;$i<$sun11;$i++)
	{

		$code = $sus11[$i]['c_code'];
		$view_l = $sus11[$i]['l_pv'];
		$view_r  = $sus11[$i]['r_pv'];
		$id  = $sus11[$i]['c_id'];		
		$real_value  = $sus11[$i]['sil'];
		$per  = $sus11[$i]['c_per'];
		$pay_date  = $sus11[$i]['c_date'];

		$pay_id  = $id;


		$real_value1=0;

		if($m_total<$s_total){
			$rate=$real_value/$s_total*100;
			$rate1=floor($rate*100)/100;
			$real_value1=$m_total*($rate1/100);
		}else{
			$real_value1=$real_value;
		}

      
			$db->get("select sum(c_cash) as total from $sell_table where c_code='$code'", $sells, $selln);
			
			$total_cash = $sells[0]['total'] * 3;

			$db->get("select sum(sil) as total from $bonus_table where c_code='$code' and title_2!='RANK'", $sus, $sun);

			$sucheck="yes";

			if ($sus[0]['total'] >= $total_cash){
				$sucheck="no";
			}

			$s_300=$sus[0]['total']+$real_value1;

			if ($s_300 >= $total_cash){
				$real_value1=$total_cash-$sus[0]['total'];
			}else{
				$real_value1=$real_value1;
			}

		  
		  if($real_value1>0 && $sucheck=="yes"){
			  $sql_so = "c_code   ='$code',
					   l_pv   ='$view_l',
					   r_pv   ='$view_r',
					   c_id   ='$id',
					   c_cash = '$real_value',
					   sil      ='$real_value1',
					   c_per   ='$per',
					   c_date   ='$pay_date',
					   title_1   ='Support Bonus',
					   title_2   ='SB'";

					 //echo $sql_so."<br>";
			  $db->insert("su", $sql_so);	
		  }


		

		 $db->get("select * from $member_table where C_CODE='$code'", $custs1, $custn1);
			$c_c_code1 = $custs1[0]['C_C_CODE'];
			

			$db->get("select * from $member_table where C_CODE='$c_c_code1'", $custs11, $custn11);
			$code1 = $custs11[0]['C_CODE'];
			$c_id1 = $custs11[0]['C_ID'];

			$db->get("select sum(c_cash) as total from $sell_table where c_code='$c_c_code1'", $sells, $selln);
			
			$total_cash = $sells[0]['total'] * 3;
			$total_cash1 = $sells[0]['total'];

			$db->get("select sum(sil) as total from $bonus_table where c_code='$c_c_code1' and title_2!='RANK'", $sus3, $sun3);

			$sucheck="yes";

			if ($sus3[0]['total'] >= $total_cash){
				$sucheck="no";
			}

			$db->get("select sum(sil) as total from $bonus_table where c_code='$c_c_code1' and c_date='$pay_date' and title_2!='RANK'", $sus, $sun);			

			if ($sus[0]['total'] >= $total_cash1){
				$sucheck="no";
			}

			
			
			if ($c_c_code1 != "" && $sucheck=="yes")
			{

				$real_value2=0;
				$real_value2=$real_value1*0.5;


				$s_300=$sus3[0]['total']+$real_value2;

				if ($s_300 >= $total_cash){
					$real_value2=$total_cash-$sus3[0]['total'];
				}else{
					$real_value2=$real_value2;
				}

				$max_bonus=$sus[0]['total']+$real_value2;

				if ($max_bonus >= $total_cash1){
					$real_value2 = $total_cash1-$sus[0]['total'];
				}else{
					$real_value2 = $real_value2;
				}

				 if($real_value2>0){
					  $sql_so = "c_code   ='$c_c_code1',
								 c_id		='$c_id1',							
							   c_cash = '$real_value1',
							   sil      ='$real_value2',
							   c_per   ='$per',
							   c_date   ='$pay_date',
							   c_pay_id	='$pay_id',
							   title_1   ='Support Matching',
							   title_2   ='SB',
							   title_3		='1'";
							  // echo $sql_so."<br>";
					  $db->insert("su", $sql_so);	
				 }

			}

			$db->get("select * from $member_table where C_CODE='$code1'", $custs2, $custn2);
			$c_c_code2 = $custs2[0]['C_C_CODE'];
			

			$db->get("select * from $member_table where C_CODE='$c_c_code2'", $custs22, $custn22);
			$code2 = $custs22[0]['C_CODE'];
			$c_id2 = $custs22[0]['C_ID'];

			$db->get("select sum(c_cash) as total from $sell_table where c_code='$c_c_code2'", $sells, $selln);
			
			$total_cash = $sells[0]['total'] * 3;
			$total_cash1 = $sells[0]['total'];

			$db->get("select sum(sil) as total from $bonus_table where c_code='$c_c_code2' and title_2!='RANK'", $sus3, $sun3);

			$sucheck="yes";

			if ($sus3[0]['total'] >= $total_cash){
				$sucheck="no";
			}

			$db->get("select sum(sil) as total from $bonus_table where c_code='$c_c_code2' and c_date='$pay_date' and title_2!='RANK'", $sus, $sun);			

			if ($sus[0]['total'] >= $total_cash1){
				$sucheck="no";
			}
			
			if ($c_c_code2 != "" && $sucheck=="yes")
			{
				$real_value2=0;
				$real_value2=$real_value1*0.3;

				$s_300=$sus3[0]['total']+$real_value2;

				if ($s_300 >= $total_cash){
					$real_value2=$total_cash-$sus3[0]['total'];
				}else{
					$real_value2=$real_value2;
				}

				$max_bonus=$sus[0]['total']+$real_value2;

				if ($max_bonus >= $total_cash1){
					$real_value2 = $total_cash1-$sus[0]['total'];
				}else{
					$real_value2 = $real_value2;
				}

				 if($real_value2>0){
					  $sql_so = "c_code   ='$c_c_code2',
								 c_id		='$c_id2',							
							   c_cash = '$real_value1',
							   sil      ='$real_value2',
							   c_per   ='$per',
							   c_date   ='$pay_date',
							   c_pay_id	='$pay_id',
							   title_1   ='Support Matching',
							   title_2   ='SB',
							   title_3		='2'";
					  //echo $sql_so."<br>";
						$db->insert("su", $sql_so);	
				 }
			}
		
		$db->get("select * from $member_table where C_CODE='$code2'", $custs3, $custn3);
			$c_c_code3 = $custs3[0]['C_C_CODE'];
			
			$db->get("select * from $member_table where C_CODE='$c_c_code3'", $custs33, $custn33);
			$code3 = $custs33[0]['C_CODE'];
			$c_id3 = $custs33[0]['C_ID'];

			$db->get("select sum(c_cash) as total from $sell_table where c_code='$c_c_code3'", $sells, $selln);
			
			$total_cash = $sells[0]['total'] * 3;
			$total_cash1 = $sells[0]['total'];

			$db->get("select sum(sil) as total from $bonus_table where c_code='$c_c_code3' and title_2!='RANK'", $sus3, $sun3);

			$sucheck="yes";

			if ($sus3[0]['total'] >= $total_cash){
				$sucheck="no";
			}


			$db->get("select sum(sil) as total from $bonus_table where c_code='$c_c_code3' and c_date='$pay_date' and title_2!='RANK'", $sus, $sun);			

			if ($sus[0]['total'] >= $total_cash1){
				$sucheck="no";
			}
			
			if ($c_c_code3 != "" && $sucheck=="yes")
			{
				$real_value2=0;
				$real_value2=$real_value1*0.2;

				$s_300=$sus3[0]['total']+$real_value2;

				if ($s_300 >= $total_cash){
					$real_value2=$total_cash-$sus3[0]['total'];
				}else{
					$real_value2=$real_value2;
				}

				$max_bonus=$sus[0]['total']+$real_value2;

				if ($max_bonus >= $total_cash1){
					$real_value2 = $total_cash1-$sus[0]['total'];
				}else{
					$real_value2 = $real_value2;
				}

				 if($real_value2>0){
					  $sql_so = "c_code   ='$c_c_code3',
								 c_id		='$c_id3',							
							   c_cash = '$real_value1',
							   sil      ='$real_value2',
							   c_per   ='$per',
							   c_date   ='$pay_date',
							   c_pay_id	='$pay_id',
							   title_1   ='Support Matching',
							   title_2   ='SB',
							   title_3		='3'";
					 //echo $sql_so."<br>";
					  $db->insert("su", $sql_so);		
				 }

			}
		  
	
	}  
	
	?>