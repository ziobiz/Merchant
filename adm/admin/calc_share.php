<?
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/php_function.php";

	$pay_date =$_POST['date3'];	

	$yoil = date("d",strtotime($pay_date));
	
	$db->get("select * from calc_list where c_date ='$pay_date' and c_title='share'", $checks, $checkn);

	if ( $checkn > 0)
	{
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");

	}else if ($yoil != "02"){
		js("alert('it is not a day.');location.replace('main.php?menu=5&sub_menu=1');");

	}
	else
	{

	


		if($pay_date=="0000-00-00"){
			js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
			exit;
		}

		$sdate = date("Y-m", strtotime("-1 month".$pay_date))."-01 00:00:00";
		$edate = date("Y-m-t", strtotime("-1 month".$pay_date))." 23:59:59";


		$sql = "C_PVM2=0,C_M_LOW=0,C_M_LOW2=0 where C_CODE > 0";
		$db->update($member_table, $sql);


		$db->get("select * from $sell_table where c_state !='injung' and c_date between '$sdate' and '$edate'", $rs, $rn);


		for($i=0;$i<$rn;$i++)
		{
			$pv			= $rs[$i]['c_pv'];
			$code		= $rs[$i]['c_code'];

			include "low_acc2.php";

			include "low_acc_jik.php";
			include "low_acc_jik22.php";
		}

		$db->get("select * from $member_table where C_JIK2>3", $rs, $rn);


		for($i=0;$i<$rn;$i++)
		{
			$code		= $rs[$i]['C_CODE'];
			$c_id		= $rs[$i]['C_ID'];
			$low_acc	= $rs[$i]['C_M_LOW'];
			$low_acc2	= $rs[$i]['C_M_LOW2'];
			$jik		= $rs[$i]['C_JIK2'];
			$pay_id		= $rs[$i]['C_ID'];
			$team_value = $rs[$i]['C_PVM_LOW'];
			$lows		=	$rs[$i]['C_PVM2'];
			$db->get("select sum(c_pv) as total from $sell_table where c_state !='injung' and c_date between '$sdate' and '$edate' and c_code='$code'", $sells, $selln);
			$db->get("select * from $member_table where C_C_CODE='$code' and C_JIK2>3 and C_M_LOW > 0",$ccs,$ccn);
			$cc_lows = 0;
			$direct_jik_cnt = 0;

			//echo $c_id."<br>";

			if($lows>=2000000){
				//echo $c_id."/".$ccn."<br>";
				for($c=0;$c<$ccn;$c++)
				{
					$c_jik_lows = $ccs[$c]['C_M_LOW'];
					$c_jik_cash=$c_jik_lows;
					$jik_pay_id = $ccs[$c]['C_ID'];
					if ($c_jik_lows >= 7000000) $c_jik_lows = 7000000;

					$cc_lows =  $cc_lows +$c_jik_lows;
	
				}


				$total_sell = $sells[0]['total'] + $low_acc + $cc_lows;

				//echo "111=========".$total_sell."/".$sells[0]['total']."/".$low_acc."/".$cc_lows."<br>";

				if ($total_sell > 14000000) {
					//기본급
					$sql = "c_code		='$code',
						c_id		='$c_id',
						c_cash		='$total_sell',
						sil			='1000000',
						c_date		='$pay_date',
						title_1		='Basic Bonus',
						title_2		='BB',
						title_3		='cash',
						c_state = 'pendding'";
					$db->insert("su",$sql);
					//echo "기본급 ====".$sql."<br>";
				




					for($c=0;$c<$ccn;$c++)
					{
						$c_jik_lows = $ccs[$c]['C_M_LOW'];
						$c_jik_cash=$c_jik_lows;
						$jik_pay_id = $ccs[$c]['C_ID'];						

						//echo $jik_pay_id."/".$c_jik_lows."/".$cc_lows."/".$c_jik_cash."<br>";

						if ($c_jik_cash >= 14000000)
						{

							//기여수당
							$sql = "c_code		='$code',
								c_id		='$c_id',
								c_cash		='".$c_jik_cash."',
								sil			='700000',
								c_date		='$pay_date',
								title_1		='Contribution Bonus',
								title_2		='COB',
								c_pay_id	='$jik_pay_id',
								title_3		='cash',
								c_state = 'pendding'";
							$db->insert("su",$sql);

							//echo "기여수당 ====".$sql."<br>";

						}
					}

					if ($low_acc > 0)
					{
						//성과급

						//echo $low_acc."<br>";
						$values = $low_acc * 0.05;
						$sql = "c_code		='$code',
							c_id		='$c_id',
							c_cash		='$low_acc',
							sil			='$values',
							c_date		='$pay_date',
							title_1		='Share Bonus',
							title_2		='SRB',
							title_3		='cash',
							c_state = 'pendding'";
						$db->insert("su",$sql);
						//echo "성과급 ====".$sql."<br>";
					}

					$total_sell = $sells[0]['total'] + $low_acc2;


					//echo "2222=========".$total_sell."/".$sells[0]['total']."/".$low_acc2."<br>";


					$sell_bonus = $total_sell - 14000000;
					$s_cnt = floor($sell_bonus / 14000000);

					//echo $sell_bonus."/".$total_sell."/".$s_cnt."<br>";

					if ($s_cnt >= 1)
					{
						$s_bonus = 1000000* $s_cnt;

						//매출수당
						$sql = "c_code		='$code',
							c_id		='$c_id',
							c_cash		='$team_value',
							sil			='$s_bonus',
							c_date		='$pay_date',
							title_1		='Selling Bonus',
							title_2		='SEB',
							title_3		='cash',
							c_state = 'pendding'";
							//echo "매출수당 ====".$sql."<br>";
						$db->insert("su",$sql);
					}
				}

				//echo "<br>";
			}
		}


		$sql = "c_date	='$pay_date',c_title='share',calc_date	='".$sdate." ~ ".$edate."'";
		$db->insert("calc_list", $sql);

		js("alert('Complete.');location.replace('main.php?menu=5&sub_menu=1');");
	}

?>