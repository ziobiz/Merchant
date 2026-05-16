
<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
// exit;
	include "com.php";
	header("Cache-Control: no-cache");



	$type = trim($_POST['type']);
	$name = trim($_POST['name']);
	$C_BIRTH = trim($_POST['C_BIRTH']);
	$C_JUMIN = trim($_POST['C_JUMIN']);
	if(strlen($C_BIRTH) == 8){
		$C_BIRTH=substr($C_BIRTH,2,6);
	}else if(strlen($C_BIRTH) == 6){
		$C_BIRTH=substr($C_BIRTH,0,6);
	}
	$db->get("select * from $member_table where C_NAME='$name' and C_BIRTH='$C_BIRTH'", $custs, $custn);
	if($custn >0){
		$result = array("result"=>0,"msg"=>"동일한 생년월일을 가진 회원이 가입되있습니다");
		$result = json_encode($result);
		echo $result;
		exit;
	}
	$db->get("select * from $member_table where C_NAME='$name' and C_JUMIN='$C_JUMIN'", $custs, $custn);
	if($custn >0){
		$result = array("result"=>0,"msg"=>"동일한 주민번호를 가진 회원이 가입되있습니다");
		$result = json_encode($result);
		echo $result;
		exit;
	}


	$sSiteID = "IDNID207949";		// NICE평가정보에서 발급한 IPIN 서비스 사이트코드
	$sSitePW = "65741202";		// NICE평가정보에서 발급한 IPIN 서비스 사이트패스워드

	// 모듈의 절대경로 (권한:755, FTP업로드방식: 바이너리)
	$cb_encode_path = "/www/module/SNameCheck";
if ($type == 1) {
    $strJumin  = $C_BIRTH;			// 생년월일 (6자리, 8자리)
}else{
	$C_JUMIN= explode("-",$C_JUMIN)[0];
	if(strlen($C_JUMIN) == 8){
		$C_JUMIN=substr($C_JUMIN,2,6);
	}else{
		$C_JUMIN=$C_JUMIN;
	}
	$strJumin  = $C_JUMIN;			// 생년월일 (6자리, 8자리)
}
// echo $strJumin;
	$strgender = "1";			// 여성:0, 남성:1
	$strName   = $name;			// 이름
	$strName= iconv("UTF-8","EUC-KR",$strName);
	$iReturnCode  = "";
	$iReturnCode = `$cb_encode_path $sSiteID $sSitePW $strJumin $strName`;

	if($iReturnCode == 1){
		$result = array("result"=>1,"msg"=>"확인되었습니다");
	}else if($iReturnCode == 3){
		$result = array("result"=>0,"msg"=>"생년월일과 이름을 다시 확인해주세요.");
	}else if($iReturnCode == 50){
		$result = array("result"=>0,"msg"=>"명의도용차단 서비스를 이용중이시면 실명인증이 불가능합니다");
	}else{
		$result = array("result"=>0,"msg"=>"생년월일과 이름을 다시 확인해주세요.");
	}
	$result = json_encode($result);
	echo $result;
	exit;

?>
