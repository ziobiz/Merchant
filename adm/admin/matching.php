<?
     

	$db->get("select c_code,sil,c_id from $bonus_table where c_date='$pay_date' and title_2	='SB'",$sus, $sun);

	for($i=0;$i<$sun;$i++)
	{
		$code = $sus[$i]['c_code'];
		$nvalue = $sus[$i]['sil'];
		$pay_id  = $sus[$i]['c_id'];

		

		$db->get("select C_C_CODE from $member_table where C_CODE='$code'", $custs1, $custn1);
		$c_c_code = $custs1[0]['C_C_CODE'];


		if ($c_c_code != "")
			{
				
				for($k=0;$k<12;$k++)
				{


					$db->get("select C_ID,C_JIK,C_C_CODE,C_C_CNT from $member_table where C_CODE='$c_c_code'", $custs, $custn);
					$rec_id = $custs[0]['C_ID'];
					$cnt		= $custs[0]['C_C_CNT'];	

					if ($c_c_code == "" ) break; 


					if ($k==0) $per = 0.2;
					else if ($k==1) $per = 0.1;
					else if ($k==2) $per = 0.1;
					else if ($k==3) $per = 0.1;
					else if ($k==4) $per = 0.05;
					else if ($k==5) $per = 0.05;
					else if ($k==6) $per = 0.03;
					else if ($k==7) $per = 0.02;
					else if ($k==8) $per = 0.02;
					else if ($k>=9) $per = 0.01;
				
					$su_check = "no";
					if ($cnt >= 8) $su_check = "yes";
					else if ($cnt >= 7 && $k < 10 ) $su_check = "yes";
					else if ($cnt >= 5 && $k < 8 ) $su_check = "yes";
					else if ($cnt >= 3 && $k < 6 ) $su_check = "yes";
					else if ($cnt >= 2 && $k < 2 ) $su_check = "yes";
					else if ($cnt >= 1 && $k < 1 ) $su_check = "yes";


					if ($su_check == "yes")
					{
						$matching_value = floor($nvalue * $per );
			
						$db->get("select sum(c_cash) as total from $sell_table where c_code='$c_c_code'", $sells, $selln);
						$limit = $sells[0]['total'] * 3;

						$db->get("select sum(sil) as total from $bonus_table where c_code='$c_c_code' and (title_2<>'CB' and title_2<>'CMB' and title_2='CENTER')", $sus1, $sun1);
						$total_su = $sus1[0]['total']  + $matching_value;

						$k_g = 0;
				 		if ($total_su > $limit) $k_g =$total_su  - $limit;

						$real_value = $matching_value-$k_g;

					
					
					
						if($real_value>0 && $su_check=="yes")
						{
							$sql_so = "c_code			='$c_c_code',
										c_id		='$rec_id',
										sil			='$real_value',
										c_pay_id	='$pay_id',
										c_per		='$per',
										c_date		='$pay_date',
										title_1		='Matching Bonus',
										title_3		='".($k+1)."',
										title_2	='MB'";

							$db->insert("su", $sql_so);
						}
					}
					
					
					$c_c_code = $custs[0]['C_C_CODE'];
					
					if ($c_c_code == "" ) break; 
				
			} // for
		}// if
	}


?>
