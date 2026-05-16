<?
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 	
exit;

	

	$deId		= $_POST['deId'];
	$userid		= $_POST['userid'];
	$passwd		= $_POST['passwd'];
	$amount		= $_POST['ytx_qty'];
	$ex_point	= $_POST['ex_point'];

	$yoil = date("w");

	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{

	

		
		$DB->single("select * from $member_table where C_ID=:id     ",$custs,$custn,array("id"=>$userid),"key");
	
		if ($custn == 0)
		{
				$result = array("result"=>"0","msg"=>"Payment password is wrong");
				echo json_encode($result);
				exit;
		}
		else
		{
			if(!password_verify($passwd,$custs["C_FIN_PASS"])){
				$result = array("result"=>"0","msg"=>"Payment password is wrong");
				echo json_encode($result);
				exit;
			}
			$member_code = $custs[0]['C_CODE'];
			
			include "total_su.php";
			
 
			if ($E_MONEY < $amount)
			{
				$result = array("result"=>"0","msg"=>"not enough ytx");
				echo json_encode($result);
			}
			else
			{
				$date = date("Y-m-d H:i:s");
				$DB->single("select * from $su_list ",$infos,$infon,array(),"key");
				
				$price = $infos['c_price'];

				
				

				$query	=	"c_code	=:code,
							c_id	=:id,
							c_date	=:date,
							c_ytx	=:amount,
							c_price	=:price,
							c_point	=:ex_point";
				$DB->insert($query,array("date"=>date("Y-m-d"),"code"=>$member_code,"id"=>$userid,"amount"=>$amount,"price"=>$price,"ex_point"=>$ex_point),"key",$ex_shop);
							

				$result = array("result"=>"1","msg"=>"complete");
				echo json_encode($result);
				
			}

		}	
	}
?>