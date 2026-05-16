<?
	$board_type = "board1";
	$db->get("select * from $board_type where c_l >= 22500000 and c_r >= 22500000 ", $low_sus, $low_sun);
	
	for($calcsb=0;$calcsb<$low_sun;$calcsb++)
	{
		$c_l  		= $low_sus[$calcsb]['c_l'];
		$c_r  		= $low_sus[$calcsb]['c_r'];
		$so 		= 0;
		$idx 		= $low_sus[$calcsb]['idx'];
		$code 		= $low_sus[$calcsb]['c_code'];
		$id  		= $low_sus[$calcsb]['c_id'];	
		$level		= $low_sus[$calcsb]['c_level'];
		$view_l   	= $c_l;
		$view_r   	= $c_r;
		

		$check_value=3300000;

		

		$chceck_l=floor($c_l/$check_value);
		$chceck_r=floor($c_r/$check_value);

		$jik=0;

		if($chceck_l>=5000 && $chceck_r>=5000){
			$jik=12;
		}else if($chceck_l>=3000 && $chceck_r>=3000){
			$jik=11;
		}else if($chceck_l>=2000 && $chceck_r>=2000){
			$jik=10;
		}else if($chceck_l>=1500 && $chceck_r>=1500){
			$jik=9;
		}else if($chceck_l>=1000 && $chceck_r>=1000){
			$jik=8;
		}else if($chceck_l>=500 && $chceck_r>=500){
			$jik=7;
		}else if($chceck_l>=375 && $chceck_r>=375){
			$jik=6;
		}else if($chceck_l>=250 && $chceck_r>=250){
			$jik=5;
		}else if($chceck_l>=150 && $chceck_r>=150){
			$jik=4;
		}else if($chceck_l>=40 && $chceck_r>=40){
			$jik=3;
		}else if($chceck_l>=18 && $chceck_r>=18){
			$jik=2;
		}else if($chceck_l>=9 && $chceck_r>=9){
			$jik=1;
		}
		
		$sql = "c_jik = '$jik' where c_code='$code'";
		$db->update($board_type, $sql);	
		
		
	
	}  


	$db->get("select * from $board_type where c_jik>0", $rs, $rn);


		for($i=0;$i<$rn;$i++)
		{
			
			$code		= $rs[$i]['c_code'];
			$id			= $rs[$i]['c_id'];
			$c_jik		= $rs[$i]['c_jik'];

			$value=0;
			if($c_jik==12){
				$value=5000000;
			}else if($c_jik==11){
				$value=3500000;
			}else if($c_jik==10){
				$value=2500000;
			}else if($c_jik==9){
				$value=2000000;
			}else if($c_jik==8){
				$value=1000000;
			}else if($c_jik==7){
				$value=400000;
			}else if($c_jik==6){
				$value=250000;
			}else if($c_jik==5){
				$value=150000;
			}else if($c_jik==4){
				$value=75000;
			}else if($c_jik==3){
				$value=40000;
			}else if($c_jik==2){
				$value=15000;
			}else if($c_jik==1){
				$value=5000;
			}
			
					
			if ($value > 0)
			{

				$sql = "c_code		='$code',
					c_id		='$id',				
					sil			='$value ',
					c_date		='$pay_date',
					title_1		='Support Bonus',					
					title_2		='SB',
					c_point		='$c_jik'";	
				
				$db->insert("su",$sql);
			}
		}		
	
	?>