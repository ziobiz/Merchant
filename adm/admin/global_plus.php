<?
	include "com.php";
	
	$c_date		= trim($_POST['cccdate2']); 
	$c_sil		= trim($_POST['cccsil2']); 
	$c_id		= trim($_POST['cccid2']); 
	$title_3		= trim($_POST['ccctext2']); 


	$adminid = $_SESSION["adminid"];

	if(!is_numeric($c_sil)){
		$result = array("msg"=>"금액이 숫자가 아닌 문자가 포함되어있습니다","result"=>"0");
		echo json_encode($result);
		exit;
		
	}
	$db->get("select C_CODE from $member_table where C_ID = '$c_id' ", $custs, $custn);
	$c_code = $custs[0]["C_CODE"];
	
	if($c_code == ""){
		$result = array("msg"=>"존재하지 않는 아이디 입니다.","result"=>"0");
		echo json_encode($result);
		exit;
	}

	$sql = "
	c_date		='$c_date',
	c_code		='$c_code',
	c_id		='$c_id',
	title_3		='$title_3',
	c_state		='Pending',
			
	sil ='$c_sil',
	dis ='1',
	c_type ='PLUS',
	title_2 ='SAVE',
	title_1='Save Point'
	";

	

	$db->insert('su', $sql);
	$result = array("msg"=>"증감 저장성공","result"=>"1");
	echo json_encode($result);
	exit;
	/*
	$db->get("select c_price,c_wfee,c_addr,c_wlimit,c_wplimit,c_pandoaddrs from $su_list", $new, $infon);
	$new = json_encode($new);

	$params = array(
		'from'       => 'globalpando<pando@globalpando2.com>',
		'to'         => "globalpando@gmail.com",
		'subject'    => "Pando 회사 계정 변경 메일",
		'html'       => "Pando Company<br> OLD DATA :".$old."<br> NEW DATA : ".$new." <br>Change",
		'type'       => '1'
	);			
	

	$ch = curl_init();

	curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
	curl_setopt($ch, CURLOPT_USERPWD, 'api:' . getenv('MAILGUN_API_KEY'));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
	curl_setopt($ch, CURLOPT_URL, 'https://api.mailgun.net/v3/globalpando2.com/messages');
	curl_setopt($ch, CURLOPT_POSTFIELDS, $params);

	$result_send = curl_exec($ch);
	curl_close($ch);  
	*/

	js("alert('update.');location.replace('main.php?menu=5&sub_menu=3');");

?>