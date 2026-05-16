<?
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/php_function.php"; 
	
	
	$ip = $_SERVER['REMOTE_ADDR'];


	if($ip!="220.123.234.23" && $ip!="16.162.61.56"){

		$request_uri = $_SERVER['REQUEST_URI'];
		$history="history";
		$sql = "c_ip	='$ip',
		c_date	='".date("Y-m-d H:i:s")."',
		c_id	='auto',
		c_url	='1234567890'";
		$db->insert($history, $sql);
		exit;
	}
	
	
	$pay_date = date("Y-m-d");

	$sdate = date("Y-m-d", strtotime("-1 day".$pay_date))." 00:00:00";
	$edate = date("Y-m-d", strtotime("-1 day".$pay_date))." 23:59:59";




	$db->get("select * from calc_list where c_date ='$pay_date' and c_title='Matching'", $checks, $checkn);


	if($pay_date=="0000-00-00"){
		//js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}
	
	if ( $checkn > 0)
	{
		//js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
	
	}
	else 
	{



		$s_calc = $pay_date;
		$db->get("select c_code,sil,c_id from $bonus_table where c_date='$s_calc' and title_2	='CB'",$sus, $sun);


		for($i=0;$i<$sun;$i++)
		{
			$code = $sus[$i]['c_code'];
			$nvalue = $sus[$i]['sil'];
			$pay_id  = $sus[$i]['c_id'];

			$db->get("select C_C_CODE from $member_table where C_CODE='$code'", $custs1, $custn1);
			$c_c_code = $custs1[0]['C_C_CODE'];

			if ($c_c_code != "")
			{
				
		
				$lol=0;
				for($lol=0;$lol<30;$lol++)
				{

					$lol_cnt = $lol+1;

					$db->get("select C_ID,C_JIK,C_C_CODE,C_C_CNT,C_JIK2 from $member_table where C_CODE='$c_c_code'", $custs, $custn);
					$su_id = $custs[0]['C_ID'];
					$jik		= $custs[0]['C_JIK'];
					$c_cnt = $custs[0]['C_C_CNT'];
					$rank		= $custs[0]['C_JIK2'];

					if ($c_c_code == "" ) break; 

					$db->get("select sum(c_cash) as total from $sell_table where c_code='$c_c_code' and c_state1='Active'", $sells, $selln);

					if ($sells[0]['total'] == 0){ 
						$c_c_code = $custs[0]['C_C_CODE'];
						continue;

					}				
					
					
					
					
					if($lol>19){
						$per=0.01;
					}else if($lol>2){
						$per=0.05;
					}else if($lol==2){
						$per=0.2;
					}else if($lol==1){
						$per=0.5;
					}else if($lol==0){
						$per=1;
					}

					$volume=$sells[0]['total'];
					$limit=$nvalue * $per;
			
					
					$matching_value = floor($nvalue * $per * 1000000)/1000000;
					
					if ($lol==0 && ($c_cnt>0 || $volume>=5000)){  
			
						/*
						if($volume<50000){
							$db->get("select sum(sil) as total from $bonus_table where c_code='$c_c_code' and title_2='MB' and c_date='$s_calc'", $sus, $sun);
							$total_su=$sus[0]['total']+$limit;

							if ($total_su > $volume){ 
								$real_value=$volume-$sus[0]['total'];
								$matching_value=floor($real_value * $per * 1000000)/1000000;
							}else{
								$matching_value=floor($limit * $per * 1000000)/1000000;
							}
						}
						*/

						if($matching_value>0){
						
							$sql = "c_code		='$c_c_code',
									c_id		='$su_id',
									c_cash      ='$nvalue',
									sil			='$matching_value',
									c_date		='$pay_date',
									c_pay_id	='$pay_id',
									title_1		='MB - ".$lol_cnt."',
									title_2		='MB'";
							//echo $sql."--1<br>";
							$db->insert("su",$sql);	
						}
					
					}
					else if ($lol==1 && ($c_cnt>1 || $volume>=5000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==2 && ($c_cnt>2 || $volume>=5000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==3 && ($c_cnt>3 || $volume>=5000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==4 && ($c_cnt>4 || $volume>=5000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==5 && ($c_cnt>5 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==6 && ($c_cnt>6 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==7 && ($c_cnt>7 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==8 && ($c_cnt>8 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==9 && ($c_cnt>9 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==10 && ($c_cnt>10 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==11 && ($c_cnt>11 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==12 && ($c_cnt>12 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==13 && ($c_cnt>13 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==14 && ($c_cnt>14 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==15 && ($c_cnt>15 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==16 && ($c_cnt>16 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==17 && ($c_cnt>17 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==18 && ($c_cnt>18 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol==19 && ($c_cnt>19 || $volume>=10000)){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					else if ($lol>19 && $rank>2){ 
					
						$sql = "c_code		='$c_c_code',
								c_id		='$su_id',
								c_cash      ='$nvalue',
								sil			='$matching_value',
								c_date		='$pay_date',
								c_pay_id	='$pay_id',
								title_1		='MB - ".$lol_cnt."',
								title_2		='MB'";
						
						//echo $sql."--2<br>";
						$db->insert("su",$sql);
					
					
					}
					


					$c_c_code =  $custs[0]['C_C_CODE'];

					if ($c_c_code == "") break;
				}
			}
		}
		


	$sql = "c_date	='$pay_date',
			c_title	='Matching',
			calc_date	='".$sdate." ~ ".$edate."'";
	$db->insert("calc_list", $sql);

	//js("alert('Complete.');location.replace('main.php?menu=5&sub_menu=1');");
	}
	
	
?>