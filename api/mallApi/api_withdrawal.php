<?
	//   error_reporting( E_ALL );
	//   ini_set( "display_errors", 1 );
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 	

	
	$userid		= $_POST['userid'];
	$passwd		= $_POST['passwd'];
	$amount		= $_POST['amount'];
	$deId		= $_POST['deId'];
	$addr		= $_POST['addr'];
	$price		= $_POST['price'];
	$type       = $_POST["type"];
	$verify1       = $_POST["verify1"];
	$sms_veri       = $_POST["sms_veri"];
	$coin_type       = $_POST["coin_type"];
	$type="KRW";
	// if($verify1=="" || $sms_veri == ""){
	// 	 $result = array("result"=>"0","msg"=>"E-mail code fail");
	// 	 echo json_encode($result);
	// 	 exit;
	// }

	// if (!password_verify($verify1 ,$sms_veri)) {
	// 	 $result = array("result"=>"0","msg"=>"E-mail code fail");
	// 	 echo json_encode($result);
	// 	 exit;
	// }
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{

		$DB->single("select * from $member_table where C_ID=:id  ", $custs, $custn,array("id"=>$userid),"key");
		
		if ($custn == 0)
		{
				$result = array("result"=>"0","msg"=>"user password is wrong");
				echo json_encode($result);
		}
		else
		{
				
			$member_del = $custs['C_DEL'];
			$member_code = $custs['C_CODE'];
			$c_bank = $custs['C_BANK'];
			$c_banknum = $custs['C_BANKNUM'];
			$c_bankname = $custs['C_BANKNAME'];
			
			$sdate=date("Y-m-d")." 00:00:00";
			$edate=date("Y-m-d")." 23:59:59";
			if($c_bank == ""){
				$result = array("result"=>"0","msg"=>"계좌정보 등록후 진행 가능합니다.");
				echo json_encode($result);
				exit;
			}

			// $DB->single("select * from $with_list where c_id=:id and c_date between '$sdate' and '$edate' and c_state!='Cancel'  ", $widths, $widthn,array("id"=>$userid),"key");

			// if ($widthn>0){
			// 	$result = array("result"=>"0","msg"=>"Withdrawals today are no longer possible.");
			// 	echo json_encode($result);
			// 	exit;
			// }
			
			
			if ($member_del =='y')
			{
				$result = array("result"=>"0","msg"=>"withdrawal suspended");
				echo json_encode($result);
				exit;
			}


			include "total_su.php";
			$bal = $with_total;


			$DB->single("select * from $su_list order by idx limit 1 ", $infos, $infon,array(),"key");
			$price  = $infos["c_price"];

			$fee	= floor($amount * ($infos['c_wfee'] / 100));
	

			$total = floor(($amount - $fee));

			if ($bal < $amount)
			{
				$result = array("result"=>"0","msg"=>"not enough");
				echo json_encode($result);
			}
			else
			{				
				
				


				$date = date("Y-m-d H:i:s");
				$sql = "c_date		=:date,
						c_code		=:member_code,
						c_id		=:id,
						c_qty		=:amount,
						c_fee		=:fee,
						c_total		=:total,
						c_state		='Request',
						c_amount	=:amount,
						c_bank	=:c_bank,
						c_banknum	=:c_banknum,
						c_bankname	=:c_bankname,
						
						
						c_type	=:type
						";
				
				$DB->insert($sql,array("date"=>$date,"member_code"=>$member_code,"fee"=>$fee,"total"=>$total,
					"amount"=>$amount,"price"=>$price,"type"=>$type,"id"=>$userid
				,"c_bank"=>$c_bank,"c_banknum"=>$c_banknum,"c_bankname"=>$c_bankname),"key",$with_list);
					

				$result = array("result"=>"1","msg"=>"출금 신청 되었습니다.");
				echo json_encode($result);
			}
		}	
	}
?>