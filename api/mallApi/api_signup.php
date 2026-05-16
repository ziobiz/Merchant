<?
//   error_reporting( E_ALL );
//   ini_set( "display_errors", 1 );

	include_once( "../lib/basic_class.php");
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/php_function.php");

	$deId = htmlspecialchars(addslashes($_POST['deId']));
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
	$C_PRODUCT = htmlspecialchars(addslashes($_POST["C_PRODUCT"]));
	// if($C_PASS == ""){
	// 	$C_PASS = $C_BIRTH;
	// }
	$C_PASSVIEW = $C_PASS;
	$C_PASS			= password_hash($C_PASS,PASSWORD_DEFAULT);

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




	$DB->single("select * from $member_table where C_ID=:C_ID  ",$codes,$coden,array("C_ID"=>"$C_ID"),"key");
	if($coden>0){
		$result = array("result"=>"0","msg"=>"이미 가입된 아이디 입니다.");
		echo json_encode($result);
		exit;
	}


	// $DB->single("select * from $member_table where C_NAME=:name and C_BIRTH=:C_BIRTH",$codes,$coden,array("name"=>"$name","C_BIRTH"=>$C_BIRTH),"key");
	// if($coden>0){
	// 	$result = array("result"=>"0","msg"=>"동일한 성명/생년월일 회원이 있습니다.");
	// 	echo json_encode($result);
	// 	exit;
	// }


	$DB->single("select * from $su_list", $infos, $infon, array(), "key");
	$c_bfee  = $infos['c_bfee'];
	$c_cfee  = $infos['c_cfee'];
	$c_jfee  = $infos['c_jfee'];
	$c_gfee  = $infos['c_gfee'];
	$c_dfee  = $infos['c_dfee'];/*  */
	$c_email1  = $infos['c_email1'];/*  */
	$c_email2  = $infos['c_email2'];/*  */
	$c_email3  = $infos['c_email3'];/*  */



	// $C_C_CODE = $custs["C_CODE"];
	// $C_JISA = $custs["C_JISA"];
	$C_NAL=0;

	if($div==4){
		$addQuery=" and C_DIV='3'";
		$C_FEE= $c_dfee;
	}else{
		$addQuery=" and C_DIV='4'";
		$C_FEE= $c_gfee;
	}
	$DB->single("select * from $member_table where C_HAND=:C_HAND $addQuery  ",$codes,$coden,array("C_HAND"=>"$C_HAND"),"key");
	if($coden>0){
		$result = array("result"=>"0","msg"=>"이미 가입된 핸드폰번호입니다");
		echo json_encode($result);
		exit;
	}

	$DB->single("select * from $member_table where ( C_CODE =:C_C_CODE) $addQuery ",$custs,$custn,array("C_C_CODE"=>$C_C_CODE),"key");
		if($custn == 0){
			$result = array("result"=>"0","msg"=>"지사를 확인해주세요");
			echo json_encode($result);
			exit;
		}
		$C_C_ID = $custs["C_ID"];
		$upname = $custs["C_NAME"];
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




	$DB->single("select * from $member_table where C_C_CODE=:C_C_CODE    ",$codes,$coden2,array("C_C_CODE"=>$C_C_CODE),"key");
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







			$sql = "C_CODE=:code,C_DATE=:date,C_NAME =:C_NAME,C_HAND=:C_HAND,C_ID=:C_ID,C_EMAIL=:email,C_PASS=:C_PASS,
			c_country_num	=:country_num,C_C_CODE	=:C_C_CODE,C_C_ID =:C_C_ID,C_NAL=:C_NAL,C_ZIP=:C_ZIP,C_ADDR=:C_ADDR,C_ADDR2=:C_ADDR2,C_JISA=:C_JISA,C_BIRTH=:C_BIRTH,C_BANK=:C_BANK,C_BANKNUM=:C_BANKNUM,C_BANKNAME=:C_BANKNAME,C_PRODUCT=:C_PRODUCT,c_agree1=:c_agree1,c_agree2=:c_agree2,C_DIV=:div,C_ANAME=:C_ANAME,C_ATEL=:C_ATEL,C_ADIV=:C_ADIV,C_AREG=:C_AREG,C_FEE='$C_FEE',C_PASSVIEW='$C_PASSVIEW',C_STATE='0'";
			$DB->insert($sql,
			array("code"=>$code,"date"=>$date,"C_NAME"=>$C_NAME,"C_HAND"=>$C_HAND,"email"=>$email,"C_PASS"=>$C_PASS,"country_num"=>"82","C_C_CODE"=>$C_C_CODE,"C_C_ID"=>$C_C_ID,"C_ID"=>$C_ID,"C_NAL"=>$C_NAL,"C_ZIP"=>$C_ZIP,"C_ADDR"=>$C_ADDR,"C_ADDR2"=>$C_ADDR2,"C_JISA"=>$C_JISA,"C_BIRTH"=>$C_BIRTH,"C_BANK"=>$C_BANK,"C_BANKNUM"=>$C_BANKNUM,"C_BANKNAME"=>$C_BANKNAME,"c_agree1"=>$c_agree1,"c_agree2"=>$c_agree2,"div"=>$div,"C_ANAME"=>$C_ANAME,
			"C_ANAME"=>$C_ANAME,
			"C_ATEL"=>$C_ATEL,
			"C_PRODUCT"=>$C_PRODUCT,
			"C_ADIV"=>$C_ADIV,
			"C_AREG"=>$C_AREG,
		),"key",$member_table);



			$date = date("Y-m-01");
			$sql = "c_code		='$code',
			c_id		='$c_id',
			c_date			='$date'";
			$DB->insert($sql,array(),"key",$userinfo);



// 메일전송
// c_email1
// c_email2
// c_email3

$to1 = $c_email1;
$to2 = $c_email2;
$to3 = $c_email3;

if($div == "4"){
	$subject = "신규 대리점 접수";

	// $contents = "[상위업체명]".$upname."[업체명]".$C_ANAME."<br> [업체번호]".$C_ATEL."<br>[대표자명]".$C_NAME."<br>[대표자번호]".$C_HAND;
}else if($div == "5"){
	$subject = "신규 가맹점 접수";

	// $contents = "[상위업체명]".$upname."[업체명]".$C_ANAME."<br> [업체번호]".$C_ATEL."<br>[대표자명]".$C_NAME."<br>[대표자번호]".$C_HAND;
}else{
	$subject = "신규 간편걸제 가맹점 접수";

}
$contents = "[상위업체명]".$upname."[업체명]".$C_ANAME."<br> [업체번호]".$C_ATEL."<br>[대표자명]".$C_NAME."<br>[대표자번호]".$C_HAND;



$headers = "From: $c_email\r\n";


if($c_email1 !=""){


	$params = array(
		'from'       => 'icopay <icopay@icopay.net>',
		'to'         => $c_email1,
		'subject'    => $subject,
		'html'       => $contents,
		'type'       => '1'
	);

$ch = curl_init();
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_USERPWD, 'api:' . $mailgun_api_key);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
curl_setopt($ch, CURLOPT_URL, 'https://api.mailgun.net/v3/icopay.net/messages');
curl_setopt($ch, CURLOPT_POSTFIELDS, $params);

$result_send = curl_exec($ch);

curl_close($ch);
}
if($c_email2 !=""){


					  $params = array(
						'from'       => 'icopay <icopay@icopay.net>',
						'to'         => $c_email2,
						'subject'    => $subject,
						'html'       => $contents,
						'type'       => '1'
					);

			$ch = curl_init();
			curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
			curl_setopt($ch, CURLOPT_USERPWD, 'api:' . $mailgun_api_key);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
			curl_setopt($ch, CURLOPT_URL, 'https://api.mailgun.net/v3/icopay.net/messages');
			curl_setopt($ch, CURLOPT_POSTFIELDS, $params);

			$result_send = curl_exec($ch);

			curl_close($ch);


	// mail($to2, $subject, $contents, $headers);
}
if($c_email3 !=""){


	$params = array(
		'from'       => 'icopay <icopay@icopay.net>',
		'to'         => $c_email3,
		'subject'    => $subject,
		'html'       => $contents,
		'type'       => '1'
	);

$ch = curl_init();
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_USERPWD, 'api:' . $mailgun_api_key);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
curl_setopt($ch, CURLOPT_URL, 'https://api.mailgun.net/v3/icopay.net/messages');
curl_setopt($ch, CURLOPT_POSTFIELDS, $params);

$result_send = curl_exec($ch);

curl_close($ch);
	// mail($to3, $subject, $contents, $headers);
}

// 메일전송

			// $DB->update("C_C_CNT=C_C_CNT+1 where C_CODE ='$C_C_CODE'",array(),"key",$member_table);
			// exit;
			$result = array("result"=>"1","msg"=>"가입 완료 되었습니다","code"=>$code,"c_id"=>$C_ID);
			echo json_encode($result);
			exit;

	}
?>