<?

// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");

	$member_id		= $_POST['userid'];
	$deId = htmlspecialchars(addslashes($_POST['deId']));
	$type = htmlspecialchars(addslashes($_POST['type']));
	$div = htmlspecialchars(addslashes($_POST["div"]));
	$recom01 = htmlspecialchars(addslashes($_POST["recom01"]));
	$C_ANAME = htmlspecialchars(addslashes($_POST["C_ANAME"]));
	$C_ATEL = htmlspecialchars(addslashes($_POST["C_ATEL"]));
	$C_ADIV = htmlspecialchars(addslashes($_POST["C_ADIV"]));
	$C_AREG = htmlspecialchars(addslashes($_POST["C_AREG"]));
	$C_ZIP = htmlspecialchars(addslashes($_POST["C_ZIP"]));
	$C_ADDR = htmlspecialchars(addslashes($_POST["C_ADDR"]));
	$C_ADDR2 = htmlspecialchars(addslashes($_POST["C_ADDR2"]));
	$C_NAME = htmlspecialchars(addslashes($_POST["C_NAME"]));
	$C_HAND = htmlspecialchars(addslashes($_POST["C_HAND"]));
	$C_ID = htmlspecialchars(addslashes($_POST["C_ID"]));
	$C_PASS = htmlspecialchars(addslashes($_POST["C_PASS"]));
	$C_PASS2 = htmlspecialchars(addslashes($_POST["C_PASS2"]));
	$C_BANK = htmlspecialchars(addslashes($_POST["C_BANK"]));
	$C_BANKNUM = htmlspecialchars(addslashes($_POST["C_BANKNUM"]));
	$C_BANKNAME = htmlspecialchars(addslashes($_POST["C_BANKNAME"]));
	$C_C_CODE = htmlspecialchars(addslashes($_POST["C_C_CODE"]));
	$c_agree1 = htmlspecialchars(addslashes($_POST["c_agree1"]));
	$c_agree2 = htmlspecialchars(addslashes($_POST["c_agree2"]));



	$DB->single("select * from $member_table where C_ID='$member_id'", $custs, $custn);
	$member_code=$custs['C_CODE'];
	$C_EMAIL=$custs['C_EMAIL'];
	$C_STATE=$custs['C_STATE'];
	$bank=$custs['C_BANK'];
	$C_HAND=str_replace(array(",","-","-"),"",$custs['C_HAND']);

	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
	}
	else if ($custn == 0)
	{
		$result = array("result"=>"0","msg"=>"member info does not exist");
		echo json_encode($result);
	}
	else
	{
		if($type == "name"){

			// if($pass == ""){
			// 	$pass= $custs["C_PASS"];
			// }else{
			// 	if(!password_verify($old_password,$custs["C_PASS"])){
			// 		$result = array("result"=>"0","msg"=>"기존 비밀번호가 동일하지 않습니다.");
			// 		echo json_encode($result);
			// 		exit;
			// 	}
			// 	$pass=  password_hash($pass,PASSWORD_DEFAULT);
			// }

			$member_id		= $_POST['userid'];
			$deId = htmlspecialchars(addslashes($_POST['deId']));
			$type = htmlspecialchars(addslashes($_POST['type']));
			$div = htmlspecialchars(addslashes($_POST["div"]));
			$recom01 = htmlspecialchars(addslashes($_POST["recom01"]));
			$C_ANAME = htmlspecialchars(addslashes($_POST["C_ANAME"]));
			$C_ATEL = htmlspecialchars(addslashes($_POST["C_ATEL"]));
			$C_ADIV = htmlspecialchars(addslashes($_POST["C_ADIV"]));
			$C_AREG = htmlspecialchars(addslashes($_POST["C_AREG"]));
			$C_ZIP = htmlspecialchars(addslashes($_POST["C_ZIP"]));
			$C_ADDR = htmlspecialchars(addslashes($_POST["C_ADDR"]));
			$C_ADDR2 = htmlspecialchars(addslashes($_POST["C_ADDR2"]));
			$C_NAME = htmlspecialchars(addslashes($_POST["C_NAME"]));
			$C_HAND = htmlspecialchars(addslashes($_POST["C_HAND"]));
			$C_ID = htmlspecialchars(addslashes($_POST["C_ID"]));
			$C_PASS = htmlspecialchars(addslashes($_POST["C_PASS"]));
			$C_PASS2 = htmlspecialchars(addslashes($_POST["C_PASS2"]));
			$C_BANK = htmlspecialchars(addslashes($_POST["C_BANK"]));
			$C_BANKNUM = htmlspecialchars(addslashes($_POST["C_BANKNUM"]));
			$C_BANKNAME = htmlspecialchars(addslashes($_POST["C_BANKNAME"]));
			$C_C_CODE = htmlspecialchars(addslashes($_POST["C_C_CODE"]));
			$c_agree1 = htmlspecialchars(addslashes($_POST["c_agree1"]));
			$c_agree2 = htmlspecialchars(addslashes($_POST["c_agree2"]));
			if($C_STATE != 0){
				$result = array("result"=>"0","msg"=>"검토 상태중에만 정보수정이 가능합니다");
				echo json_encode($result);

				exit;
			}
			$sql = "
			C_ANAME=:C_ANAME,
			C_ATEL=:C_ATEL,
			C_ADIV=:C_ADIV,
			C_AREG=:C_AREG,
			C_ZIP=:C_ZIP,
			C_ADDR=:C_ADDR,
			C_ADDR2=:C_ADDR2,
			C_NAME=:C_NAME,
			C_HAND=:C_HAND,
			C_BANK=:C_BANK,
			C_BANKNUM=:C_BANKNUM,
			C_BANKNAME=:C_BANKNAME
			where C_CODE=:code";

			$DB->update($sql,array(
				"C_ANAME"=>$C_ANAME,
				"C_ATEL"=>$C_ATEL,
				"C_ADIV"=>$C_ADIV,
				"C_AREG"=>$C_AREG,
				"C_ZIP"=>$C_ZIP,
				"C_ADDR"=>$C_ADDR,
				"C_ADDR2"=>$C_ADDR2,
				"C_NAME"=>$C_NAME,
				"C_HAND"=>$C_HAND,
				"C_BANK"=>$C_BANK,
				"C_BANKNUM"=>$C_BANKNUM,
				"C_BANKNAME"=>$C_BANKNAME,
				"code"=>$member_code

			),"key",$member_table);
			$result = array("result"=>"1","msg"=>"정보수정 완료");
			echo json_encode($result);

			exit;
		}
		else if($type == "password"){
			// hand
			// pass
			// C_ZIP
			// C_ADDR
			// C_ADDR2
			if($pass == ""){
				$pass= $custs["C_PASS"];
			}else{
				if(!password_verify($old_pass,$custs["C_PASS"])){
					$result = array("result"=>"0","msg"=>"기존 비밀번호가 동일하지 않습니다.");
					echo json_encode($result);
					exit;
				}
				$pass=  password_hash($pass,PASSWORD_DEFAULT);
			}
			$sql = "C_PASS=:pass where C_CODE=:code";

			$DB->update($sql,array("pass"=>$pass,"code"=>$member_code),"key",$member_table);
			$result = array("result"=>"1","msg"=>"정보수정 완료");
			echo json_encode($result);

			exit;
		}
		else if($type == "su"){
			// hand
			// pass
			// C_ZIP
			// C_ADDR
			// C_ADDR2

			$sql = "C_SUNAME=:C_SUNAME,C_SUREG=:C_SUREG where C_CODE=:code";

			$DB->update($sql,array("C_SUNAME"=>$C_SUNAME,"C_SUREG"=>$C_SUREG,"code"=>$member_code),"key",$member_table);
			$result = array("result"=>"1","msg"=>"정보수정 완료");
			echo json_encode($result);

			exit;
		}
		else if($type == "bank"){
			if($bank != ""){
				$result = array("result"=>"0","msg"=>"이미 계좌정보를 등록하였습니다.");
					echo json_encode($result);
					exit;
			}
			include_once $_SERVER["DOCUMENT_ROOT"]."/verify/function.php";


				$C_BANK = htmlspecialchars(trim($_POST['C_BANK']));
				$C_BANKNUM = htmlspecialchars(trim($_POST['C_BANKNUM']));
				$C_BANKNAME = htmlspecialchars(trim($_POST['C_BANKNAME']));
				$emailveri = $_SESSION["emailveri"];
				$clientToken = getClientToken($CLIENT_ID, $CLIENT_SECRET);
				// echo "$CLIENT_ID, $PRODUCT_ID2, $clientToken, $C_BANK, $C_BANKNUM,$C_BANKNAME";
				$data = getBankData($CLIENT_ID, $PRODUCT_ID2, $clientToken, $C_BANK, $C_BANKNUM,$C_BANKNAME);
				if($data["dataBody"]["result_cd"] != "0000"){
					$result = array("result"=>"0","msg"=>"계좌정보가 확인 되지 않습니다. 다시 시도해주세요.");
					echo json_encode($result);
					exit;
				}


			// 계좌번호


						$sql = "C_BANK=:C_BANK,C_BANKNUM=:C_BANKNUM,C_BANKNAME=:C_BANKNAME,C_SUNAME=:C_SUNAME,C_SUREG=:C_SUREG where C_CODE=:code";

						$DB->update($sql,array("C_SUNAME"=>$C_SUNAME,"C_SUREG"=>$C_SUREG,"C_BANK"=>$C_BANK,"C_BANKNUM"=>$C_BANKNUM,"code"=>$member_code,"C_BANKNAME"=>$C_BANKNAME),"key",$member_table);

						$result = array("result"=>"1","msg"=>"update Complete");
						echo json_encode($result);

						exit;
					}


		else if($type == "del"){
			// if(password_verify($old_pass,$custs["C_PASS"])){
				// $pass			= password_hash(trim($pass),PASSWORD_DEFAULT);
				$sql = "C_REMOVE='1' where C_CODE=:code  ";

				$DB->update($sql,array("code"=>$member_code),"key",$member_table);
				$result = array("result"=>"1","msg"=>"회원 탈퇴 성공");
				echo json_encode($result);
				exit;
			// }

			// $result = array("result"=>"0","msg"=>"Not the same as the old password.");
			// echo json_encode($result);
			// exit;
		}
		else if($type == "addr"){

			$sql = "C_ZIP='$C_ZIP',C_ADDR='$C_ADDR',C_ADDR2='$C_ADDR2' where C_CODE=:code";
			$DB->update($sql,array("code"=>$member_code),"key",$member_table);
				$result = array("result"=>"1","msg"=>"수정 완료");
				echo json_encode($result);
				exit;
		}
		else if($type == "phone"){
			if(!password_verify($verify1,$smsveri)){
				$result = array("result"=>"0","msg"=>"인증번호를 확인하세요.");
				echo json_encode($result);
				exit;
			}
			// smsveri
			// echo $old_pass.",".$custs["C_PASS"];
			// echo $C_HAND;
			if($C_HAND != $old_tel_1.$old_tel_2.$old_tel_3){
				$result = array("result"=>"0","msg"=>"현재 연락처가 동일하지않습니다.");
				echo json_encode($result);
				exit;
			}
			$hand = $tel_1."-".$tel_2."-".$tel_3;
			$sql = "C_HAND='$hand' where C_CODE=:code";
			$DB->update($sql,array("code"=>$member_code),"key",$member_table);
				$result = array("result"=>"1","msg"=>"수정 완료");
				echo json_encode($result);
				exit;
		}
	else if($type == "email"){
			// echo $old_pass.",".$custs["C_PASS"];
			// echo $C_HAND;
			if($C_EMAIL != $old_email){
				$result = array("result"=>"0","msg"=>"현재 이메일이 동일하지않습니다.");
				echo json_encode($result);
				exit;
			}
			$hand = $tel_1."-".$tel_2."-".$tel_3;
			$sql = "C_EMAIL='$email' where C_CODE=:code";
			$DB->update($sql,array("code"=>$member_code),"key",$member_table);
				$result = array("result"=>"1","msg"=>"수정 완료");
				echo json_encode($result);
				exit;
		}
		else if($type == "fin"){
			if(password_verify($old_pin,$custs["C_FIN_PASS"])){
				if(!is_numeric($pin)){
					$result = array("result"=>"0","msg"=>"You can only enter pin numbers.");
					echo json_encode($result);
					exit;
				}
				$pin			= password_hash(trim($pin),PASSWORD_DEFAULT);
				$sql = "C_FIN_PASS=:pin where C_CODE=:code  ";

				$DB->update($sql,array("code"=>$member_code,"pin"=>$pin),"key",$member_table);
				$result = array("result"=>"1","msg"=>"update Complete");
				echo json_encode($result);
				exit;
			}
			$result = array("result"=>"0","msg"=>"Not the same as the old fin.");
			echo json_encode($result);
			exit;
		}else{
			$result = array("result"=>"0","msg"=>"ERROR");
			echo json_encode($result);
			exit;
		}


exit;




		$result = array("result"=>"1","msg"=>"update Complete");
		echo json_encode($result);
	}

?>