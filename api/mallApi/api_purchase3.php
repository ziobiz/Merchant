<?
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 	

	$userid		= $_POST['userid'];
	$passwd		= $_POST['passwd'];
	$price		= $_POST['price'];
	$deId		= $_POST['deId'];

	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
		$DB->get("select * from $member_table where C_ID='$userid' and C_FIN_PASS='$passwd'", $custs, $custn);

		if ($custn == 0)
		{
				$result = array("result"=>"0","msg"=>"user password is wrong");
				echo json_encode($result);
		}
		else
		{
				
				$member_code	= $custs[0]['C_CODE'];
				$jik			= $custs[0]['C_JIK'];

				$amount = 0;
				if ($jik == "1") $amount = 300;
				if ($jik == "2") $amount = 500;
				if ($jik == "3") $amount = 1000;
				if ($jik == "4") $amount = 3000;
				if ($jik == "5") $amount = 5000;
				if ($jik == "6") $amount = 10000;



				include "total_su.php";


				$eth_qty = round(($amount / $price),4);




				if ($mst_balance < $eth_qty)
				{
					$result = array("result"=>"0","msg"=>"not enough mst");
					echo json_encode($result);
				}
				else
				{
						
							
							$date = date("Y-m-d H:i:s");

							$sql = "c_code		='$member_code',
									c_id		='$userid',
									c_date		='$date',
									c_cash		='$amount',
									c_price		='$price',
									c_bit		='$eth_qty',
									c_type		='$jik',
									c_type2		='mst',
									c_state		='reorder'";


							$DB->insert($sell_table, $sql);
							$result = array("result"=>"1","msg"=>"Complete");
							echo json_encode($result);
				 }
					 
				
				
		
		} // 2
	} //1

?>