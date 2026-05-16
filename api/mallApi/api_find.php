<?php
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");

	$username			= $_POST['username'];
	$birthday			= $_POST['birthday'];
	$deId			= $_POST['deId'];
	$type			= $_POST['type'];
	$id			= $_POST['id'];
	$hand1			= $_POST['hand1'];
	$hand2			= $_POST['hand2'];
	$hand3			= $_POST['hand3'];
	$verify			= $_POST['verify'];
	$new_pass			= $_POST['new_pass'];
	$smsveri			= $_POST['smsveri'];
	$new_pass_id			= $_POST['new_pass_id'];
	$new_pass_hand1			= $_POST['new_pass_hand1'];
	$new_pass_hand2			= $_POST['new_pass_hand2'];
	$new_pass_hand3			= $_POST['new_pass_hand3'];
	$new_pass_verify			= $_POST['new_pass_verify'];
	$hand=$hand1."-".$hand2."-".$hand3;
	$new_pass_hand=$new_pass_hand1."-".$new_pass_hand2."-".$new_pass_hand3;
	function getRandStr($length = 6) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }


	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
		exit;
	}
	else
	{
		if($type =="id"){
			
			// type
			if(!password_verify($verify,$smsveri)){
				$result = array("result"=>"0","msg"=>"문자인증번호가 틀렸습니다");
				echo json_encode($result);
				exit;	
			}

			
			$DB->get("select * from $member_table where C_NAME=:username  and (C_HAND=:hand or replace(C_HAND,'-','') = :hand  )     ",$custs,$custn,array("username"=>$username,"birthday"=>$birthday,"hand"=>$hand),"key");
			
			if($custn >0){
				$arr=array();
				foreach ($custs as $key => $value) {
					$arr[]=array("id"=>$value["C_ID"],"name"=>$value["C_NAME"]);
				}
				$result = array("result"=>"1","msg"=>"Complete","list"=>$arr);
				echo json_encode($result);
				exit;				
			}else{
				$result = array("result"=>"0","msg"=>"조회된 회원이 없습니다. 생년월일은 6자리 숫자 EX)901203 처럼 입력해주세요");
				echo json_encode($result);
				exit;				
			}
		
		
		}
		else if($type =="pass_check"){
			// 			username
			// birthday
			// type
			if(!password_verify($verify,$smsveri)){
				$result = array("result"=>"0","msg"=>"문자인증번호가 틀렸습니다");
				echo json_encode($result);
				exit;	
			}else{
				$DB->get("select * from $member_table where  C_ID =:id and (C_HAND=:hand or replace(C_HAND,'-','') = :hand  )   ",$custs,$custn,array("id"=>$id,"hand"=>$hand),"key");

				if($custn >0){
		
					$result = array("result"=>"1","msg"=>"");
					echo json_encode($result);
					exit;	
				}else{
					$result = array("result"=>"0","msg"=>"조회된 회원이 없습니다.");
					echo json_encode($result);
					exit;				
				}
				
			}

		}
		else if($type =="pass"){
			// 			username
			// birthday

			if(!password_verify($new_pass_verify,$smsveri)){
				$result = array("result"=>"0","msg"=>"문자인증번호가 틀렸습니다");
				echo json_encode($result);
				exit;	
			}
			
						$DB->get("select * from $member_table where  C_ID =:id and (C_HAND=:hand or replace(C_HAND,'-','') = :hand  )   ",$custs,$custn,array("id"=>$new_pass_id,"hand"=>$new_pass_hand),"key");
						
						if($custn >0){
							$new_pass=$new_pass;
							$new_pass2=password_hash($new_pass,PASSWORD_DEFAULT);
							$query = "C_PASS=:new_pass2 where C_CODE=:code  ";
							$DB->update($query,array("new_pass2"=>$new_pass2,"code"=>$custs[0]['C_CODE']),"key",$member_table);

							$result = array("result"=>"1","msg"=>"Complete","new_pass"=>$new_pass,"C_HAND"=>$custs[0]["C_HAND"],"new_pass"=>$new_pass);
							echo json_encode($result);
							exit;				
						}else{
							$result = array("result"=>"0","msg"=>"조회된 회원이 없습니다.");
							echo json_encode($result);
							exit;				
						}
					
					
					}
}
	
?>