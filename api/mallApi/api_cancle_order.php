<?
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php"); 


	$deId	= $_POST['deId'];
	$userid	= $_POST['user_id'];
	$idx	= $_POST['idx'];
	


	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else
	{
        $DB->single("select * from $member_table where C_ID=:id", $rs, $rn,array("id"=>$userid),"key");
        if ($rn == "0")
        {
            $result = array("result"=>"0","msg"=>"userid is empty");
            echo json_encode($result);
            exit;
        
        }
        $code =$rs['C_CODE'];
        
        $DB->single("select * from $sell_table where c_code=:code and idx=:idx and c_state1 ='Request'", $rs, $rn,array("code"=>$code,"idx"=>$idx),"key");
        
        if ($rn == "0")
        {
            $result = array("result"=>"0","msg"=>"dont have any products requesting.");
            echo json_encode($result);
            exit;
        }
        if($rs["c_txid"] != ""){
            $result = array("result"=>"1","msg"=>"Txid Already used");
            echo json_encode($result);
            exit;
        }
        $query ="idx=:idx";
        $DB->delete($query,array("idx"=>$idx),"key",$sell_table);
        $result = array("result"=>"1","msg"=>"Cancellation Successful");
        echo json_encode($result);
        exit;

    }
    
    
    ?>