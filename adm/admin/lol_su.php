<?




	$kk_low = 1;

	$db->get("select * from $board_type where c_code='$code'", $boards, $boadn);
	$lol_up_code = $boards[0]['c_up_code'];

	while ($kk_low)
	{
		$sql = '';
		$db->get("select * from $board_type where idx='$lol_up_code'", $mydatas, $mydatan);
		$su_code	= $mydatas[0]['c_code'];

		//echo $su_code."/".$su_id."<br>";
		$su_id		= $mydatas[0]['c_id'];
		$jik    = $mydatas[0]['c_jik3'];


		$su_active=0; //수당받을 자격

		$db->get("select * from $userinfo where c_code='$su_code' and c_date between '$su_sdate' and '$su_edate' order by c_date desc", $sus, $sun);
		//echo "select * from $userinfo where c_code='$su_code'  and c_date between '$su_sdate' and '$su_edate' order by c_date desc";
		$total_my = $sus[0]['c_mysell']+$sus[0]['c_cosell']+$sus[0]['c_pssell']+$sus[0]['c_pscosell']+$sus[1]['c_mysell']+$sus[1]['c_cosell']+$sus[1]['c_pssell']+$sus[1]['c_pscosell']+$sus[2]['c_mysell']+$sus[2]['c_cosell']+$sus[2]['c_pssell']+$sus[2]['c_pscosell'];

		//echo $sus[0]['c_mysell']."+".$sus[0]['c_cosell']."+".$sus[0]['c_pssell']."+".$sus[0]['c_pscosell']."+".$sus[1]['c_mysell']."+".$sus[1]['c_cosell']."+".$sus[1]['c_pssell']."+".$sus[1]['c_pscosell']."+".$sus[2]['c_mysell']."+".$sus[2]['c_cosell']."+".$sus[2]['c_pssell']."+".$sus[2]['c_pscosell']."<br>";

		$low_ttv=$total_my+$sus[0]['c_teamsell'];

		//echo $su_code."/".$su_id."/".$total_my."/".$low_ttv."<br>";

		/*
		if($jik=="1" && $total_my>=30000000 && $low_ttv>=30000000 && $sus[0]['c_active']==1){
			$su_active=1;
		}else if($jik=="2" && $total_my>=20000000 && $low_ttv>=120000000 && $sus[0]['c_active']==1){
			$su_active=1;
		}else if($jik=="3" && $total_my>=10000000 && $low_ttv>=400000000 && $sus[0]['c_active']==1){
			$su_active=1;
		}
		*/

		if($jik=="1" && $low_ttv>=30000000 && $sus[0]['c_active']==1){
			$su_active=1;
		}else if($jik=="2" && $low_ttv>=120000000 && $sus[0]['c_active']==1){
			$su_active=1;
		}else if($jik=="3" && $low_ttv>=400000000 && $sus[0]['c_active']==1){
			$su_active=1;
		}


		 if($su_id=='Icopay ' or $su_id=='crysbean' or $su_id=='jazzssj' or $su_id=='bigboss' or $su_id=='boss2'){
			 $su_active=1;
		 }

		//echo $su_code."/".$su_id."<br>";

		/*
		if( $sus[0]['c_active']==1){

			$su_active=1;
		}else if( $sus[0]['c_active']==1){
			$su_active=1;

		}else if( $sus[0]['c_active']==1){
			$su_active=1;

		}
		*/

		if($su_active==1){

			$code=$mydatas[0]['c_code'];
			$c_id=$mydatas[0]['c_id'];

			$per2 = 0;

			if($jik>0 && $kk_low==1){
				$per2=1;
			}else if($jik>0 && $kk_low==2){
				$per2=0.5;
			}else if($jik>1 && $kk_low==3){
				$per2=0.3;
			}else if($jik>1 && $kk_low==4){
				$per2=0.2;
			}else if($jik>2 && $kk_low==5){
				$per2=0.15;
			}else if($jik>2 && $kk_low==6){
				$per2=0.15;
			}else if($jik>2 && $kk_low==7){
				$per2=0.10;
			}

			$lol_cash = floor($values * $per2);

			if($lol_cash>0 && $jik>0){
				$sql = "c_code		='$code',
						c_id		='$c_id',
						c_pay_id	='$pay_id',
						c_cash		='$values',
						sil			='$lol_cash',
						c_date		='$pay_date',
						title_1		='ROL - ".($kk_low)."',
						title_2		='ROL',
						c_per		='$per2',
						c_state		='Pending'";
						$db->insert("su",$sql);
				// echo $sql;
				 //echo "<br>";
			}

			$kk_low++;

		}

		$lol_up_code  	= $mydatas[0]['c_up_code'];
		// echo $lol_up_code;
		// echo "//s"."s//";
		// exit;
		if($kk_low==7){
			$kk_low = 0;
			break;
		}

		if ($lol_up_code == "0" || $lol_up_code =='')
		{
			$kk_low = 0;
			break;
		}
	}



?>