<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 

	$code	= $_POST['code'];
	$deId	= $_POST['deId'];
	$user_id= $_POST['userid'];
	
	// echo $Type;exit;
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
	
		$DB->single("select * from $member_table where C_ID=:id  ", $custs, $custn,array("id"=>$user_id),"key");
		$member_code = $custs['C_CODE'];
		$member_id = $custs['C_ID'];
		if($custn == 0){
			exit;
		}
		$DB->single("select * from product_like where c_code=:member_code and code = :code  ", $custs, $custn,array("member_code"=>$member_code,"code"=>$code),"key");
		if($custn == 0 ){
			$date= date("Y-m-d H:i:s");
			$query ="
			code='$code',
			c_code='$member_code',
			c_id='$member_id',
			c_date='$date'
			
			
			";
			$DB->insert($query,array(),"key","product_like");
			
			$result = array("result"=>1,"msg"=>"좋아요 완료.","val"=>"1");
			echo json_encode($result,true);
			exit;
		}else{

			$DB->delete("code =:code and c_code =:member_code", array("member_code"=>$member_code,"code"=>$code), "key", "product_like");

			$result = array("result"=>1,"msg"=>"좋아요 취소 완료.","val"=>"0");
			echo json_encode($result,true);
			exit;
		}

		
	
			

	
		
}




?>