<?
//   error_reporting( E_ALL );
//   ini_set( "display_errors", 1 );

	include_once( "../lib/basic_class.php");
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php");

	$deId = htmlspecialchars(addslashes($_POST['deId']));
	$recom01 = htmlspecialchars(addslashes($_POST['recom01']));
	$recom02 = htmlspecialchars(addslashes($_POST['recom02']));
	$C_METHOD = htmlspecialchars(addslashes($_POST['C_METHOD']));
	$name = htmlspecialchars(addslashes($_POST['name']));
	$m_contury = htmlspecialchars(addslashes($_POST['m_contury']));
	$tel = htmlspecialchars(addslashes($_POST['tel']));
	$C_BIRTH = htmlspecialchars(addslashes($_POST['C_BIRTH']));
	$passwd = htmlspecialchars(addslashes($_POST['passwd']));
	$email = htmlspecialchars(addslashes($_POST['email']));
	$C_ZIP = htmlspecialchars(addslashes($_POST['C_ZIP']));
	$C_ADDR = htmlspecialchars(addslashes($_POST['C_ADDR']));
	$C_ADDR2 = htmlspecialchars(addslashes($_POST['C_ADDR2']));
	$C_BANK = htmlspecialchars(addslashes($_POST['C_BANK']));
	$C_BANKNUM = htmlspecialchars(addslashes($_POST['C_BANKNUM']));
	$C_BANKNAME = htmlspecialchars(addslashes($_POST['C_BANKNAME']));
	$C_GENDER = htmlspecialchars(addslashes($_POST['C_GENDER']));
	$c_id = htmlspecialchars(addslashes($_POST['c_id']));
	$name1 = htmlspecialchars(addslashes($_POST['name1']));
	$name2 = htmlspecialchars(addslashes($_POST['name2']));
	$a_key = htmlspecialchars(addslashes($_POST['a_key']));
	$c_agree1 = htmlspecialchars(addslashes($_POST['c_agree1']));
	$c_agree2 = htmlspecialchars(addslashes($_POST['c_agree2']));
	$smsveri = (trim($_POST['smsveri']));
	$veri_input = htmlspecialchars(trim($_POST['veri_input']));
	// if($passwd == ""){
	// 	$passwd = $C_BIRTH;
	// }
	$passwd			= password_hash($passwd,PASSWORD_DEFAULT);

	//추천코드확인
	// if(!password_verify($veri_input,$smsveri)){
	// 	$result = array("result"=>"0","msg"=>"Please check the authentication number.");
	// 	echo json_encode($result);
	// 	exit;
	// }
	//if(!password_verify($email_code,$emailveri)){
	//	$result = array("result"=>"0","msg"=>"Please check the email code.");
	//	echo json_encode($result);
	//	exit;
	//}

	// $DB->single("select * from $sms_list where c_id=:tel  ",$codes,$coden,array("tel"=>"$tel"),"key");
	// if($coden==0){
	// 	$result = array("result"=>"22","msg"=>"This is the registered tel number.");
	// 	echo json_encode($result);
	// 	exit;
	// }
	// if(!password_verify($email_code,$emailveri)){
	// 	$result = array("result"=>"0","msg"=>"Please check the email code.");
	// 	echo json_encode($result);
	// 	exit;
	// }



	$DB->single("select * from $member_table where C_HAND=:tel  ",$codes,$coden,array("tel"=>"$tel"),"key");
	if($coden>0){
		$result = array("result"=>"0","msg"=>"이미 가입된 핸드폰번호입니다");
		echo json_encode($result);
		exit;
	}
	// $DB->single("select * from $member_table where C_NAME=:name and C_BIRTH=:C_BIRTH",$codes,$coden,array("name"=>"$name","C_BIRTH"=>$C_BIRTH),"key");
	// if($coden>0){
	// 	$result = array("result"=>"0","msg"=>"동일한 성명/생년월일 회원이 있습니다.");
	// 	echo json_encode($result);
	// 	exit;
	// }


	if($recom01 != ""){

	}else{
		$recom01="icopay";
	}

	$DB->single("select * from $member_table where (C_ID=:recom01 or C_CODE =:recom01) ",$custs,$custn,array("recom01"=>$recom01,"recom02"=>$recom02),"key");
		if($custn == 0){
			$result = array("result"=>"0","msg"=>"매니저 아이디를 확인해주세요");
			echo json_encode($result);
			exit;
		}
	// include_once $_SERVER["DOCUMENT_ROOT"]."/verify/function.php";


	// $C_BANK = htmlspecialchars(trim($_POST['C_BANK']));
	// $C_BANKNUM = htmlspecialchars(trim($_POST['C_BANKNUM']));
	// $C_BANKNAME = htmlspecialchars(trim($_POST['C_BANKNAME']));
	// $emailveri = $_SESSION["emailveri"];
	// $clientToken = getClientToken($CLIENT_ID, $CLIENT_SECRET);
	// // echo "$CLIENT_ID, $PRODUCT_ID2, $clientToken, $C_BANK, $C_BANKNUM,$C_BANKNAME";
	// $data = getBankData($CLIENT_ID, $PRODUCT_ID2, $clientToken, $C_BANK, $C_BANKNUM,$C_BANKNAME);
	// if($data["dataBody"]["result_cd"] != "0000"){
	// 	$result = array("result"=>"0","msg"=>"계좌정보가 확인 되지 않습니다. 다시 시도해주세요.");
	// 	echo json_encode($result);
	// 	exit;
	// }



	// print_r($custs);e;
	$C_C_ID = $custs["C_ID"];
	$C_C_CODE = $custs["C_CODE"];
	$C_JISA = $custs["C_JISA"];
	$C_NAL=0;



	$DB->single("select * from $member_table where C_C_CODE=:C_C_CODE   ",$codes,$coden2,array("C_C_CODE"=>$C_C_CODE),"key");
	$C_NAL2 = $coden2+1;

	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
		exit;
	}

	else
	{

			// $C_H_CODE="";
			// $C_H_ID="";
			// $C_NAL=0;
			$date=date("Y-m-d H:i:s");
			$sdate=date("Y-m-01 00:00:00");
			$edate=date("Y-m-t 23:59:59");


			// $DB->single("SELECT AUTO_INCREMENT FROM information_schema.tables WHERE table_name = 'cust_member' AND table_schema = DATABASE( ) ;",$ls,$ln);
			// $ai = $ls["AUTO_INCREMENT"];
			// $scode=10000000;
			// $code 			= str_pad($ai, 4, "0", STR_PAD_LEFT) ;
			// $code = $scode+$code;

			$DB->get("select * from $member_table order by C_CODE desc limit 0,1", $cnts, $cntn);
			$code	= $cnts[0]['C_CODE'] +1;

			// $DB->single("select * from $member_table where C_CODE ='$code'",$cccs,$cccn);


			// if($cccn>0){
			// 	$code 			= str_pad($cntn+1, 4, "0", STR_PAD_LEFT) ;
			// 	$code = $scode.$code;
			// }
			$sql = "C_CODE=:code,C_DATE=:date,C_NAME =:name,C_HAND=:tel,C_ID=:c_id,C_EMAIL=:email,C_PASS=:pass,
			c_country_num	=:country_num,C_C_CODE	=:C_C_CODE,C_C_ID =:C_C_ID,C_NAL=:C_NAL,C_ZIP=:C_ZIP,C_ADDR=:C_ADDR,C_ADDR2=:C_ADDR2,C_JISA=:C_JISA,C_BIRTH=:C_BIRTH,C_BANK=:C_BANK,C_BANKNUM=:C_BANKNUM,C_BANKNAME=:C_BANKNAME,c_agree1=:c_agree1,c_agree2=:c_agree2,C_DIV='1',C_METHOD=:C_METHOD";
			$DB->insert($sql,
			array("code"=>$code,"date"=>$date,"name"=>$name,"tel"=>$tel,"email"=>$email,"pass"=>$passwd,"country_num"=>$m_contury,"C_C_CODE"=>$C_C_CODE,"C_C_ID"=>$C_C_ID,"c_id"=>$c_id,"C_NAL"=>$C_NAL,"C_ZIP"=>$C_ZIP,"C_ADDR"=>$C_ADDR,"C_ADDR2"=>$C_ADDR2,"C_JISA"=>$C_JISA,"C_BIRTH"=>$C_BIRTH,"C_BANK"=>$C_BANK,"C_BANKNUM"=>$C_BANKNUM,"C_BANKNAME"=>$C_BANKNAME,"c_agree1"=>$c_agree1,"c_agree2"=>$c_agree2,"C_METHOD"=>$C_METHOD),"key",$member_table);



			$date = date("Y-m-01");
			$sql = "c_code		='$code',
			c_id		='$c_id',
			c_date			='$date'";
			$DB->insert($sql,array(),"key",$userinfo);


			// $DB->update("C_C_CNT=C_C_CNT+1 where C_CODE ='$C_C_CODE'",array(),"key",$member_table);
			// exit;
			$result = array("result"=>"1","msg"=>"가입 완료 되었습니다","code"=>$code,"c_id"=>$c_id);
			echo json_encode($result);
			exit;

	}
?>