<?php
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 

	$member_id		= $_POST['user_id'];
	$deId			= $_POST['deId'];
	

	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{


		$DB->single("select * from $member_table where C_ID=:id", $custs, $custn,array("id"=>$member_id),"key");

		

		$member_code	= $custs['C_CODE'];
		$name			= $custs['C_NAME'];
		$email			= $custs['C_EMAIL'];
		$rcount			= $custs['C_C_CNT'];
		$lowacc			= $custs['C_C_ACC'];
		$level			= $custs['C_JIK'];
		$rank			= $custs['C_JIK2'];
		$camprice			= $custs['C_CAMPPRICE'];
		$ethprice			= $custs['C_CAMPRICEETH'];
		
		$campdate			= $custs['C_CAMPDATE'];


		$pay_date = date("Y-m-d H:i:s");

		// $rdate = date("Y-m-d H:i:s", strtotime("-1 day".$pay_date));
		// $sql= "c_txid='' and c_state1='Request' and c_date<'$rdate'";
		// $DB->delete($sql,array(),"key",$sell_table); 
		
		
		
		
		$DB->single("select * from $su_list", $rs, $rn,array(),"key");
		$price_balance = $rs['c_price'];
		$price_balanceETH = $rs['c_eprice'];
		
		
		
		
	
		$gday1 = strtotime($campdate);

		$gday2 = strtotime(date("Y-m-d H:i:s"));
		
		$interval = ($gday2 - $gday1) / 60;
		
		
		if(($price_balance>0 || $price_balanceETH > 0)  && $interval >= 60){
			
			$campdate1=date("Y-m-d H:i:s");
			

			$sql = "C_CAMPPRICE	=:price_balance,C_CAMPRICEETH= :price_balanceETH,C_CAMPDATE=:campdate1 where C_CODE=:code";
		
			$DB->update($sql,array("code"=>$member_code,"price_balance"=>$price_balance,"campdate1"=>$campdate1,"price_balanceETH"=>$price_balanceETH),"key",$member_table);

			$camprice			= $price_balance;
			$ethprice			= $price_balanceETH;
			$campdate			= $campdate1;
		}
		else if ($camprice == 0 || $ethprice==0)
		{
			$campdate1=date("Y-m-d H:i:s");

			$sql = "C_CAMPPRICE	=:price_balance,C_CAMPRICEETH= :price_balanceETH,C_CAMPDATE=:campdate1 where C_CODE=:code";
			$DB->update($sql,array("code"=>$member_code,"price_balance"=>$price_balance,"campdate1"=>$campdate1,"price_balanceETH"=>$price_balanceETH),"key",$member_table);
			$camprice			= $price_balance;
			$ethprice			= $price_balanceETH;
			$campdate			= $campdate1;
		}
		
		
		
		$result =array("camprice"=>$camprice,"ethprice"=>$ethprice,"campdate"=>$campdate);
		
		// err_log("---camprice :". var_export($result, true));
		
		echo json_encode($result);
		
	}
	
?>
