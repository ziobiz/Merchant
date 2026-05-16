<?

include "./com.php";

$c_pv_m="C_PV_M1";
			$c_pv_m1="C_PV_M2";
			$c_pv_m2="C_PV_M3";
			$c_pv_m3="C_PV_M4";

			$c_pv_month="C_PV_MONTH1";
			$c_pv_month1="C_PV_MONTH2";
			$c_pv_month2="C_PV_MONTH3";
			$c_pv_month3="C_PV_MONTH4";
			$c_pvm="C_PVM1";
			$c_pv_ta="C_PV_TA1";
			$c_pv_ta1="C_PV_TA2";
			$c_pv_ta2="C_PV_TA3";
			$c_pv_ta3="C_PV_TA4";
			$c_pv_t="C_PV_T1";
			$c_pv_t1="C_PV_T2";
			$c_pv_t2="C_PV_T3";
			$c_pv_t3="C_PV_T4";


$db->get("select * from $board_type where C_JIK2 >0 group by c_dep order by c_dep desc",$rs,$rn);

		for($i=0;$i<$rn;$i++)
		{
			$dep = $rs[$i]['c_dep'];
			
			$db->get("select * from $board_type where c_dep='$dep'", $bs,$bn);


			for($j=0;$j<$bn;$j++)
			{
				$code = $bs[$j]['c_code'];
				
				$db->get("select * from $member_table where c_code='$code'",$cs,$cn);

				// $total_my = $cs[0]['C_PV_T1']+$cs[0]['C_PV_T2']+$cs[0]['C_PV_T3']+$cs[0]['C_PV_TA1']+$cs[0]['C_PV_TA2']+$cs[0]['C_PV_TA3']+$cs[0]['C_PV_M3']+$cs[0]['C_PV_M2']+$cs[0]['C_PV_M1'];

				// $low_acc_total = $cs[0]['C_PV_T1']+$cs[0]['C_PV_T2']+$cs[0]['C_PV_T3']+$cs[0]['C_PV_TA1']+$cs[0]['C_PV_TA2']+$cs[0]['C_PV_TA3'];

				
				$total_my =$cs[0][$c_pv_t1]+$cs[0][$c_pv_ta1]+$cs[0][$c_pv_ta2]+$cs[0][$c_pv_ta3]+$cs[0][$c_pvm1]+$cs[0][$c_pvm2]+$cs[0][$c_pvm3];

				$low_acc_total =$cs[0][$c_pv_t1]+$cs[0][$c_pv_ta1]+$cs[0][$c_pv_ta2]+$cs[0][$c_pv_ta3];
				echo $low_acc_total;
	
	$db->get("select * from $member_table where c_code='$code' order by C_SERIAL", $lows, $lown);
	
	
	
	$up_code = $lows[0]['C_C_CODE'];
	
	$check_low = 1;
	

while ($check_low) {
    $sql = '';
    $db->get("select * from $member_table where C_CODE='$up_code' ", $lows2, $lown2);
    $jik = $lows2[0]['C_JIK2'];

    $low_acc_pv = 0;

    if ($jik == 1 && $total_my >= 50000000) {
        $low_acc_pv = 50000000 * 0.4;
    } elseif ($jik == 2 && $total_my >= 200000000) {
        $low_acc_pv = 200000000 * 0.4;
    } elseif ($jik == 3 && $total_my >= 500000000) {
        $low_acc_pv = 500000000 * 0.4;
    } elseif ($jik == 4 && $total_my >= 1000000000) {
        $low_acc_pv = 1000000000 * 0.4;
    }


    if ($low_acc_pv == 0 && $jik > 0) {
        $low_acc_pv = $low_acc_total;
    }

	$low_acc_pv=$low_acc_pv+$lows2[0][$c_pv_ta1]+$lows2[0][$c_pv_ta2]+$lows2[0][$c_pv_ta3]+$lows2[0][$c_pv_m1]+$lows2[0][$c_pv_m2]+$lows2[0][$c_pv_m3];

    if ($low_acc_pv > 0 && $jik > 0) {
        $sql = "$c_pv_t = $c_pv_t + $low_acc_pv  where C_CODE='$up_code'";
        // $db->update($member_table, $sql);
		echo $total_my;
		echo "/";
		echo $low_acc_total;
		echo "/";
		echo $low_acc_pv;
		$ttt=$ttt+$low_acc_pv;
		echo "매출자 코드 :"  .$code."  매출 PV : ".number_format($low_acc_pv)."  받는이 : ".$up_code;
		echo "<br>";
        break;
    }


		$up_code  	= $lows2[0]['C_C_CODE'];
		$jik		= $lows2[0]['C_JIK2'];
 		
		if ($up_code == "0" || $up_code =='') 
		{
			$check_low = 0; 
			break;
		}
		
	}
	
	

			
			}

		}