<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

	include "com.php";	

	$type = $_POST['type'];
	$cate1_text = $_POST['cate1_text'];
	$code1_text = $_POST['code1_text'];
	$code1_text_old = $_POST['code1_text_old'];
	$cate1_text_old = $_POST['cate1_text_old'];

	$cate2_text = $_POST['cate2_text'];
	$code2_text = $_POST['code2_text'];
	$code2_text_old = $_POST['code2_text_old'];
	$cate2_text_old = $_POST['cate2_text_old'];

	$cate3_text = $_POST['cate3_text'];
	$code3_text = $_POST['code3_text'];
	$code3_text_old = $_POST['code3_text_old'];
	$cate3_text_old = $_POST['cate3_text_old'];

	$idx1 = $_POST['idx1'];
	$idx2 = $_POST['idx2'];
	$idx3 = $_POST['idx3'];
	$idx3 = $_POST['idx3'];
	$view1_text = $_POST['view1_text'];
	$view2_text = $_POST['view2_text'];
	$c_div = $_POST['c_div'];
	if($c_div == ""){
		$c_div=0;
	}
	if($_SESSION['level'] == 9){
		$c_div=1;
	}
	$idx = $_POST['idx'];
	
	if($type=="add1"){
		$db->get("select * from cate where code1='$code1_text' ",$rs,$rn);
		if($rn >0){
			$result = array("result"=>"0","msg"=>"코드 혹은 타이틀명이 중복되있습니다");
			echo json_encode($result);
			exit;
		}
		$upsql = "cate1 ='$cate1_text',
		code1 ='$code1_text',
		view ='$view1_text',
		c_div ='$c_div',
		a_key='".$_SESSION['a_key']."',
		c_order='999'";
		$db->insert("cate", $upsql);
		$result = array("result"=>"1","msg"=>"등록완료.");
		echo json_encode($result);
		exit;
	}else if($type=="add2"){
		$db->get("select * from cate where code1='$code1_text'  and (code2='$code2_text' or cate2='$cate2_text') ",$rs,$rn);
		if($rn >0){
			$result = array("result"=>"0","msg"=>"코드 혹은 타이틀명이 중복되있습니다");
			echo json_encode($result);
			exit;
		}
		$upsql = "cate1 ='$cate1_text',
		code1 ='$code1_text',
		cate2 ='$cate2_text',
		view ='$view2_text',
		code2 ='$code2_text',
		a_key='".$_SESSION['a_key']."',
		c_order='999'";
		$db->insert("cate", $upsql);
		$result = array("result"=>"1","msg"=>"등록완료.");
		echo json_encode($result);
		exit;
	}else if($type=="add3"){
		$db->get("select * from cate where code1='$code1_text'  and  code2='$code2_text' and  (code3='$code3_text' or cate3='$cate3_text') ",$rs,$rn);
		if($rn >0){
			$result = array("result"=>"0","msg"=>"코드 혹은 타이틀명이 중복되있습니다");
			echo json_encode($result);
			exit;
		}
		$upsql = "cate1 ='$cate1_text',
		code1 ='$code1_text',
		cate2 ='$cate2_text',
		code2 ='$code2_text',
		cate3 ='$cate3_text',
		code3 ='$code3_text',
		a_key='".$_SESSION['a_key']."',
		c_order='999'";
		$db->insert("cate", $upsql);
		$result = array("result"=>"1","msg"=>"등록완료.");
		echo json_encode($result);
		exit;
	}
	else if($type=="mod1"){

		if($code1_text_old != $code1_text){
			$db->get("select * from cate where code1='$code1_text'   ",$rs,$rn);
			
			if($rn >0){
				$result = array("result"=>"0","msg"=>"코드가 중복되있습니다");
				echo json_encode($result);
				exit;
			}
		}
		if($cate1_text_old != $cate1_text){
			$db->get("select * from cate where cate1='$cate1_text'  ",$rs,$rn);
			if($rn >0){
				$result = array("result"=>"0","msg"=>"타이틀명이 중복되있습니다");
				echo json_encode($result);
				exit;
			}
		}
		
		$upsql = "cate1 ='$cate1_text',
		code1 ='$code1_text',
		view ='$view1_text',
		c_div ='$c_div',
		c_order='999' where idx='$idx1'";
		
		$db->update("cate", $upsql);
		$result = array("result"=>"1","msg"=>"수정완료.");
		echo json_encode($result);
		exit;
	}else if($type=="mod2"){

		if($code2_text_old != $code2_text){
			$db->get("select * from cate where code1='$code1_text'  and code2='$code2_text' ",$rs,$rn);
			
			if($rn >0){
				$result = array("result"=>"0","msg"=>"코드가 중복되있습니다");
				echo json_encode($result);
				exit;
			}
		}
		if($cate2_text_old != $cate2_text){
			$db->get("select * from cate where code1='$code1_text'  and cate2='$cate2_text' ",$rs,$rn);
			if($rn >0){
				$result = array("result"=>"0","msg"=>"타이틀명이 중복되있습니다");
				echo json_encode($result);
				exit;
			}
		}
		
		$upsql = "cate2 ='$cate2_text',
		code2 ='$code2_text',
		view ='$view2_text',
		c_order='999' where idx='$idx2'";
		
		$db->update("cate", $upsql);
		$result = array("result"=>"1","msg"=>"수정완료.");
		echo json_encode($result);
		exit;
	}else if($type=="mod3"){

		if($code3_text_old != $code3_text){
			$db->get("select * from cate where code1='$code1_text'  and code2='$code2_text' and code3='$code3_text' ",$rs,$rn);
			
			if($rn >0){
				$result = array("result"=>"0","msg"=>"코드가 중복되있습니다");
				echo json_encode($result);
				exit;
			}
		}
		if($cate3_text_old != $cate3_text){
			$db->get("select * from cate where code1='$code1_text'  and code2='$code2_text' and cate3='$cate3_text' ",$rs,$rn);
			if($rn >0){
				$result = array("result"=>"0","msg"=>"타이틀명이 중복되있습니다");
				echo json_encode($result);
				exit;
			}
		}
		
		$upsql = "cate3 ='$cate3_text',
		code3 ='$code3_text',
		c_order='999' where idx='$idx3'";
		
		$db->update("cate", $upsql);
		$result = array("result"=>"1","msg"=>"수정완료.");
		echo json_encode($result);
		exit;
	}

	else if($type=="del1"){
		$db->get("select * from cate where idx='$idx'  ",$rs,$rn);

		$code1 = $rs[0]["code1"];
		
		$db->get("select * from cate where code1='$code1'   ",$rs,$rn);
		if($rn >1){
			$result = array("result"=>"0","msg"=>"하위 분류가 존재할시 삭제가 불가능합니다. 맨 마지막 하위분류부터 모두 삭제후 제거 가능합니다.");
			echo json_encode($result);
			exit;
		}
		

		$upsql="where idx='".$idx."' ";
		$db->delete("cate",$upsql);
		$result = array("result"=>"1","msg"=>"삭제완료.");
		echo json_encode($result);
		exit;
	}else if($type=="del2"){
		$db->get("select * from cate where idx='$idx'  ",$rs,$rn);
		$code1 = $rs[0]["code1"];
		$code2 = $rs[0]["code2"];
		
		$db->get("select * from cate where code1='$code1' and code2='$code2' ",$rs,$rn);
		if($rn >1){
			$result = array("result"=>"0","msg"=>"하위 분류가 존재할시 삭제가 불가능합니다. 맨 마지막 하위분류부터 모두 삭제후 제거 가능합니다.");
			echo json_encode($result);
			exit;
		}

		$upsql="where idx='".$idx."'  ";
		$db->delete("cate",$upsql);
		$result = array("result"=>"1","msg"=>"삭제완료.");
		echo json_encode($result);
		exit;
	}else if($type=="del3"){
		$db->get("select * from cate where idx='$idx'  ",$rs,$rn);
		$code1 = $rs[0]["code1"];
		$code2 = $rs[0]["code2"];
		$code3 = $rs[0]["code3"];
		
		
		$db->get("select * from cate where code1='$code1'  and code2='$code2' and code3 ='$code2'  ",$rs,$rn);
		if($rn >1){
			$result = array("result"=>"0","msg"=>"하위 분류가 존재할시 삭제가 불가능합니다. 맨 마지막 하위분류부터 모두 삭제후 제거 가능합니다.");
			echo json_encode($result);
			exit;
		}

		$upsql="where idx='".$idx."'  ";
		$db->delete("cate",$upsql);
		$result = array("result"=>"1","msg"=>"삭제완료.");
		echo json_encode($result);
		exit;
	}