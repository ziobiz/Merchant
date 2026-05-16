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
	$rec_id		= $_POST['rec_id'];
	$price		= $_POST['price'];
	$type       = $_POST["type"];
	$verify1       = $_POST["verify1"];
	$sms_veri       = $_POST["sms_veri"];
	$coin_type       = $_POST["coin_type"];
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
		$DB->single("select * from $member_table where C_ID=:id2  ", $cust2s, $cust2n,array("id2"=>$rec_id),"key");
		
		if ($custn == 0)
		{
			$result = array("result"=>"0","msg"=>"user password is wrong");
			echo json_encode($result);
		}
		else if ($cust2n == 0 || $rec_id == '')
		{
			$result = array("result"=>"0","msg"=>"The receiving ID does not exist.");
			echo json_encode($result);
		}
		else
		{
			
			
			//$member_del = $custs['C_DEL'];
			
			if(!password_verify($passwd,$custs["C_FIN_PASS"])){
				$result = array("result"=>"0","msg"=>"user password is wrong");
				echo json_encode($result);
				exit;
			}
			/*
			if ($member_del =='y')
			{
				$result = array("result"=>"0","msg"=>"withdrawal suspended");
				echo json_encode($result);
				exit;
			}
			*/
			$member_code = $custs['C_CODE'];
			include "total_su.php";
			
			$rec_code = $cust2s['C_CODE'];
			
			$DB->single("select * from $su_list ", $infos, $infon,array(),"key");
			$price  = $infos["c_price"];


			if ($emoney < $amount)
			{
				$result = array("result"=>"0","msg"=>"not enough");
				echo json_encode($result);
			}
			else
			{
				
				$fee	= ($amount * ($infos['c_pfee'] / 100));
				
				
				$total = $amount + $fee;


				$date = date("Y-m-d H:i:s");
		
				$sql = "c_date		=:date,
						send_id		=:send_id,
						send_code		=:send_code,
						receive_id		=:receive_id,
						receive_code		=:receive_code,
						emoney		=:emoney,
						fee		=:fee,
						c_state		='Complete',
						total	=:total,
						 a_key='$a_key'
						";

	
				$DB->insert($sql,array("date"=>$date,"send_id"=>$userid,"send_code"=>$member_code,"receive_id"=>$rec_id,"receive_code"=>$rec_code,"emoney"=>$amount,
					"fee"=>$fee,"total"=>$total),"key",$p2p);
					
				$result = array("result"=>"1","msg"=>"p2p complete");
				echo json_encode($result);
				
			}
		}	
	}
?>