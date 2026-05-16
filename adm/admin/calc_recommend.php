<?
	include "com.php";
	// error_reporting( E_ALL );
  	// ini_set( "display_errors", 1 );
	
	$pay_date =$_POST['date2'];


	$s_calc = $pay_date;


	


	if($pay_date=="0000-00-00"){
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
		exit;
	}

	$db->get("select * from calc_list where c_date ='$pay_date' and c_title='Selling'", $checks, $checkn);
	
	if ( $checkn > 0)
	{
		js("alert('Already.');location.replace('main.php?menu=5&sub_menu=1');");
	
	}
	else 
	{
		 
		$check_date = explode("-",$pay_date);
		
		if ($check_date[2] == "02")
		{
			$sql = "C_PVM7 = C_PVM6,C_PVM6 = C_PVM5,C_PVM5 = C_PVM4,C_PVM4 = C_PVM3,C_PVM3 = C_PVM2,C_PVM2 = C_PVM1,C_PVM1=0";
			$db->update($member_table, $sql);
		}


		
		//$sdate = date("Y-m-d", strtotime("-15 day".$pay_date))." 00:00:00";
		//$edate = date("Y-m-d", strtotime("-15 day".$pay_date))." 23:59:59";	
		$sdate = date("Y-m-d", strtotime("-1 day".$pay_date))." 00:00:00";
		$edate = date("Y-m-d", strtotime("-1 day".$pay_date))." 23:59:59";	
		
		
	//1,3직급
	$db->get("select * from $sell_table where c_state1='Active' and c_date between '$sdate' and '$edate'",$rs,$rn);
	for ($i=0;$i<$rn;$i++)
	{
		$code	= $rs[$i]['c_code'];
		$pv		= $rs[$i]['c_pv'];
		$date	= $rs[$i]['c_date'];

		$db->get("select * from $member_table where C_CODE='$code'",$custs,$custn);
		$c_jik2 = $custs[0]['C_JIK2'];

		if($c_jik2==0){
			$sql = "C_JIK_DATE='$today',C_JIK2='1',JIK2_CHN='bbb' where C_CODE='$code'";
			$db->update($member_table, $sql);
		}


		$db->get("select sum(c_pv) as total from $sell_table where c_code='$code' and c_date between '$sdate' and '$edate'",$cs,$cn);


		if($cs[0]['total']>=2000000 && $c_jik2<4){
			$sql = "C_JIK_DATE='$today', C_JIK2='3' where C_CODE='$code'";
			$db->update($member_table,$sql);
		}
	}


	

	$db->get("select * from $sell_table where c_state1='Active' and c_state ='new' and c_date between '$sdate' and '$edate'", $sus, $sun);
  

	for ($i=0;$i<$sun;$i++) {

		$code	= $sus[$i]['c_code'];
		$id = $sus[$i]['c_id'];
		$pv		= $sus[$i]['c_pv'];
		$db->get("select C_C_CODE,C_JIK2 from $member_table where C_CODE='$code'",$custs,$custn);
		$c_c_code_org = $custs[0]['C_C_CODE'];
		$my_jik = $custs[0]['C_JIK2'];
		$pay_id = $id;


		include "low_acc.php";		
		

		//마일리지
		$per =  0.05;
		if ($my_jik == 3)  $per =  0.1;

		if($my_jik<4){
			$value = $pv * $per;
			if($value>0){
			$sql = "c_code		='$code',
					c_cash		='$pv',
					c_id		='$id',
					sil			='$value',
					c_date		='$pay_date',
					c_jik		='$my_jik',
					c_per		='$per',
					title_1		='SAVE Bonus',
					title_2		='SAVE',
					c_pay_id	='$pay_id',
					c_state = 'pendding'";
			//echo $sql."<br>";
			$db->insert("su", $sql);
			}
		}

		//직대캐쉬백
		$db->get("select C_ID,C_JIK2 from $member_table where C_CODE='$c_c_code_org' and C_JIK2>0",$custs2,$custn2);
		$cc_jik = $custs2[0]['C_JIK2'];
		$cc_id = $custs2[0]['C_ID'];

		if($cc_jik<4){

			$per=0;
			if ($cc_jik == 2) { $per =  0.1; $title_1	='Cashback Bonus'; $title_2	='CB'; }
			else if ($cc_jik == 3) { $per =  0.4; $title_1	='Cashback Bonus'; $title_2	='CB'; }

			$rec_value = $pv * $per;

			if($rec_value>0){
				$sql = "c_code		='$c_c_code_org',
						c_cash		='$pv',
						c_id		='$cc_id',
						sil			='$rec_value',
						c_date		='$pay_date',
						c_jik		='$cc_jik',
						c_per		='$per',
						title_1		='$title_1',
						title_2		='$title_2',
						c_pay_id	='$pay_id',
						c_state = 'pendding'";
				//echo "2222--".$sql."<br>";
				$db->insert("su", $sql);
			}
		}else{

			$per=0;

			
			if ($cc_jik > 3) { $per =  0.5; $title_1	='Cashback Bonus'; $title_2	='CB'; }
			

			$rec_value = $pv * $per;

			if($rec_value>0){
				$sql = "c_code		='$c_c_code_org',
						c_cash		='$pv',
						c_id		='$cc_id',
						sil			='$rec_value',
						c_date		='$pay_date',
						c_per		='$per',
						c_jik		='$cc_jik',
						title_1		='$title_1',
						title_2		='$title_2',
						c_pay_id	='$pay_id',
						c_state = 'pendding'";
				//echo "2222--".$sql."<br>";
				$db->insert("su", $sql);
			}
		}

		//실장,팀장
		if ($cc_jik < 4)
		{
			include "calc_sub_point2.php";
		}
	}
	
	$db->get("select * from $sell_table where c_state1='Active' and c_state ='upgrade' and c_date between '$sdate' and '$edate'", $sus, $sun);
  
    for ($i=0;$i<$sun;$i++) {

        $code	= $sus[$i]['c_code'];
        $id = $sus[$i]['c_id'];
		$pv		= $sus[$i]['c_pv'];
		$db->get("select C_C_CODE,C_JIK2 from $member_table where C_CODE='$code'",$custs,$custn);
		$my_jik = $custs[0]['C_JIK2'];
		$c_c_code_org = $custs[0]['C_C_CODE'];
		$pay_id = $id;
		
		include "low_acc.php";

		$pay_type = "point";
		 if ($my_jik == 1)  { $per =  0.05; $title_1	='SAVE Bonus'; $title_2	='SAVE'; } 
		 else if ($my_jik == 2) { $per =  0.1; $title_1	='Cashback Bonus'; $title_2	='CB'; }
		 else if ($my_jik == 3) { $per =  0.4; $title_1	='Cashback Bonus'; $title_2	='CB'; }
		 else if ($my_jik == 4 || $my_jik == 5 || $my_jik == 6) { $per =  0.5; $title_1	='Cashback Bonus'; $title_2	='CB'; }

		$value = $pv * $per;
		$pay_rank = $my_jik;
				
				
		if($value>0){
			$sql = "c_code		='$code',
					c_cash		='$pv',
					c_id		='$id',
					sil			='$value',
					c_date		='$pay_date',
					title_1		='$title_1',
					title_2		='$title_2',
					c_per		='$per',
					c_pay_id	='$pay_id',
					c_state = 'pendding'";
			//echo "111--".$sql."<br>";
			$db->insert("su", $sql);
		}

		//$jik_per = 0;
		//$pay_rank = 0;

		$db->get("select C_ID,C_JIK2 from $member_table where C_CODE='$c_c_code_org' and C_JIK2>1",$custs2,$custn2);
		$cc_jik = $custs2[0]['C_JIK2'];
		$cc_id = $custs2[0]['C_ID'];
		//echo $cc_jik."/".$my_jik."<br>";
		

			if($my_jik>=$cc_jik && ($cc_jik>1 && $cc_jik<4)){
				$rec_value = $pv * 0.05;
				if($rec_value>0){
					$sql = "c_code		='$c_c_code_org',
							c_cash		='$pv',
							c_id		='$cc_id',
							sil			='$rec_value',
							c_date		='$pay_date',
							title_1		='SAVE Bonus',
							title_2		='SAVE',
							c_per		='0.05',
							c_pay_id	='$pay_id',
							c_state = 'pendding'";
					//echo "2222--".$sql."<br>";
					$db->insert("su", $sql);
				}
				if($my_jik>$cc_jik){	
					$cc_jik=$my_jik;
				}

			}else{

				$per=0;

				if($my_jik==1){
					if ($cc_jik == 2) { $per =  0.1; $title_1	='Cashback Bonus'; $title_2	='CB'; }
					else if ($cc_jik == 3) { $per =  0.4; $title_1	='Cashback Bonus'; $title_2	='CB'; }
					else if ($cc_jik > 3) { $per =  0.5; $title_1	='Cashback Bonus'; $title_2	='CB'; }
				}else if($my_jik==2){
					if ($cc_jik == 3) { $per =  0.3; $title_1	='Cashback Bonus'; $title_2	='CB'; }
					else if ($cc_jik > 3) { $per =  0.4; $title_1	='Cashback Bonus'; $title_2	='CB'; }
				}else if($my_jik==3){
					if ($cc_jik > 3) { $per =  0.1; $title_1	='Cashback Bonus'; $title_2	='CB'; }
				}

				$rec_value = $pv * $per;

				if($rec_value>0){
					$sql = "c_code		='$c_c_code_org',
							c_cash		='$pv',
							c_id		='$cc_id',
							sil			='$rec_value',
							c_date		='$pay_date',
							c_jik		='$cc_jik',
							title_1		='$title_1',
							title_2		='$title_2',
							c_per		='$per',
							c_pay_id	='$pay_id',
							c_state = 'pendding'";
					//echo "2222--".$sql."<br>";
					$db->insert("su", $sql);
				}
			}

		if ($cc_jik < 4)
		{
			include "calc_sub_point3.php";
		}
    }


	//지사장,본부장,총괄본부장
	$sql = "C_JISA_LOW=0,C_JISA2_LOW=0,C_JISA3_LOW=0 where C_CODE > 0";
	$db->update($member_table, $sql);

	$db->get("select * from $sell_table where c_state1='Active' and c_date between '$sdate' and '$edate'", $sus, $sun);
  

	for ($i=0;$i<$sun;$i++) {

		$code	= $sus[$i]['c_code'];
		$id = $sus[$i]['c_id'];
		$pv		= $sus[$i]['c_pv'];
	
		include "low_acc_jik3.php";
		include "low_acc_jik4.php";
		//include "low_acc_jik5.php";
	}


	$db->get("select * from $member_table where C_JIK2=5 and C_JISA_LOW>0",$rs,$rn);
	for ($i=0;$i<$rn;$i++) {

		$code		= $rs[$i]['C_CODE'];
		$id			= $rs[$i]['C_ID'];
		$lows		= $rs[$i]['C_JISA_LOW'];


		$db->get("select sum(c_pv) as total from $sell_table where c_code='$code' and c_state1='Active' and c_date between '$sdate' and '$edate'", $sells, $selln);


		//$value		= ($lows+$sells[0]['total']) * 0.03;
		//8월 2일 부터변경
		$value		= ($lows+$sells[0]['total']) * 0.02;

		$c_c_code	= $rs[$i]['C_C_CODE'];

		$sql = "c_code		='$code',
		c_id		='$id',
		c_cash		='$lows',
		sil			='$value',
		c_date		='$pay_date',
		title_1		='Center Bonus',
		c_per		='0.02',
		title_2		='CB',
		c_state = 'pendding'";
		//echo $sql."<br>";
		$db->insert("su", $sql);

		$db->get("select * from $member_table where C_CODE='$c_c_code'",$cs,$cn);
		$cc_id=$cs[0]['C_ID'];

		if ($cs[0]['C_JIK2'] == 5)
		{
				$valuec		= $lows * 0.01;
				if($valuec>0){
				$sql = "c_code		='$c_c_code',
				c_id		='$cc_id',
				c_cash		='$lows',
				sil			='$valuec',
				c_date		='$pay_date',
				title_1		='Center Recommend Bonus',
				title_2		='CB',
				c_per		='0.01',
				c_pay_id	='$id',
				c_state = 'pendding'";
				//echo $sql."<br>";
				$db->insert("su", $sql);
				}
		}

		$db->get("select * from $member_table where c_code='$code'", $lols, $loln);

		while(true)
		{
			$lol_code	=	$lols[0]['C_CODE'];
			$lol_id		=	$lols[0]['C_ID'];
			$c_c_code	=	$lols[0]['C_C_CODE'];
			$lol_jik	=	$lols[0]['C_JIK2'];
			$lows		=	$lols[0]['C_PVM2'];	
			
			if ($lol_jik == 6)
			{
					$valuec		= $lows * 0.02;
					if($valuec>0){
					$sql = "c_code		='$lol_code',
					c_id		='$lol_id',
					c_cash		='$lows',
					sil			='$valuec',
					c_date		='$pay_date',
					title_1		='Center2 Bonus',
					title_2		='CB',
					c_per		='0.02',
					c_pay_id	='$id',
					c_state = 'pendding'";
					//echo $sql."<br>";
					$db->insert("su", $sql);
					}
					break;
			}
		

			if ($c_c_code == "") break;
			$db->get("select * from $member_table where c_code='$c_c_code'", $lols, $loln);
		}
	}


	$db->get("select * from $member_table where C_JIK2=6 and C_JISA_LOW>0",$rs,$rn);
	for ($i=0;$i<$rn;$i++) {

		$code		= $rs[$i]['C_CODE'];
		$id			= $rs[$i]['C_ID'];
		$lows		= $rs[$i]['C_JISA_LOW'];

		$c_c_code	= $rs[$i]['C_C_CODE'];

		$db->get("select sum(c_pv) as total from $sell_table where c_code='$code' and c_state1='Active' and c_date between '$sdate' and '$edate'", $sells, $selln);
		//$value		= ($lows+$sells[0]['total']) * 0.02;
		//8월 2일 부터변경
		$value		= ($lows+$sells[0]['total']) * 0.04;

		if($value>0){	
		$sql = "c_code		='$code',
		c_id		='$id',
		c_cash		='$lows',
		sil			='$value',
		c_date		='$pay_date',
		title_1		='Center2 Bonus',
		title_2		='CB',
		c_per		='0.04',
		c_pay_id	='$id',
		c_state = 'pendding'";
		//echo $sql."<br>";
		$db->insert("su", $sql);
		}

		$db->get("select * from $member_table where C_CODE='$c_c_code'",$cs,$cn);
		$cc_id=$cs[0]['C_ID'];

		if ($cs[0]['C_JIK2'] == 6)
		{
				$valuec		= $lows * 0.02;
				if($valuec>0){
				$sql = "c_code		='$c_c_code',
				c_id		='$cc_id',
				c_cash		='$lows',
				sil			='$valuec',
				c_date		='$pay_date',
				title_1		='Center2 Bonus',
				title_2		='CB',
				c_pay_id	='$id',
				c_per		='0.02',
				c_state = 'pendding'";
				//echo $sql."<br>";
				$db->insert("su", $sql);
				}
		}
	
	}


	
	$db->get("select * from $member_table where C_JIK2=7 and C_JISA2_LOW>0",$rs,$rn);
	for ($i=0;$i<$rn;$i++) {

		$code		= $rs[$i]['C_CODE'];
		$id			= $rs[$i]['C_ID'];
		$lows		= $rs[$i]['C_JISA2_LOW'];
		$c_c_code	= $rs[$i]['C_C_CODE'];
		$value		= $lows * 0.06;
			
		$sql = "c_code		='$code',
		c_id		='$id',
		c_cash		='$lows',
		sil			='$value',
		c_date		='$pay_date',
		title_1		='Center3 Bonus',
		title_2		='CB',
		c_pay_id	='$id',
		c_per		='0.06',
		c_state = 'pendding'";
		//echo $sql."<br>";
		$db->insert("su", $sql);

		$db->get("select * from $member_table where C_CODE='$c_c_code'",$cs,$cn);
		$cc_id=$cs[0]['C_ID'];

		if ($cs[0]['C_JIK2'] == 7)
		{
				$valuec		= $lows * 0.03;
				if($valuec>0){
				$sql = "c_code		='$c_c_code',
				c_id		='$cc_id',
				c_cash		='$lows',
				sil			='$valuec',
				c_date		='$pay_date',
				title_1		='Center3 Bonus',
				title_2		='CB',
				c_per		='0.03',
				c_pay_id	='$id',
				c_state = 'pendding'";
				//echo $sql."<br>";
				$db->insert("su", $sql);
				}
		}
	
	}
	

	$sql = "c_date	='$pay_date',
			c_title	='Selling',
			calc_date	='".$sdate." ~ ".$edate."'";
    $db->insert("calc_list", $sql);

   js("alert('Complete.');location.replace('main.php?menu=5&sub_menu=1');");
}
	
?>