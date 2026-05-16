<?
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 

	
	$deId	= $_POST['deId'];
	$logid	= $_POST['logid'];
	$request_uri	= $_POST['url'];
	$ip	= $_POST['ip'];


	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
		$history="history";

		$query="c_ip	=:ip,
		c_date	=:date,
		c_id	=:id,
		c_url	=:request_uri";
		$DB->insert($query,array("date"=>date("Y-m-d H:i:s"),"ip"=>$ip,"id"=>$logid,"request_uri"=>$request_uri),"key",$history);
	}
	
?>