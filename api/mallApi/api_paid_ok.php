<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");
	include_once( "../lib/common.php");
	include_once( "../pay/function.php");


	$userid		= trim($_POST['userid']);

	$deId		= trim($_POST['deId']);
    $code = htmlspecialchars(addslashes($_POST['code']));
    $type = htmlspecialchars(addslashes($_POST['type']));
	$buy_name = htmlspecialchars(addslashes($_POST['buy_name']));
	$buy_tel1 = htmlspecialchars(addslashes($_POST['buy_tel1']));
	$buy_tel2 = htmlspecialchars(addslashes($_POST['buy_tel2']));
	$buy_tel3 = htmlspecialchars(addslashes($_POST['buy_tel3']));
	$buy_email = htmlspecialchars(addslashes($_POST['buy_email']));
	$buy_zip = htmlspecialchars(addslashes($_POST['buy_zip']));
	$buy_addr = htmlspecialchars(addslashes($_POST['buy_addr']));
	$buy_addr2 = htmlspecialchars(addslashes($_POST['buy_addr2']));
	$rtype = htmlspecialchars(addslashes($_POST['rtype']));
	$r_name = htmlspecialchars(addslashes($_POST['r_name']));
	$r_tel1 = htmlspecialchars(addslashes($_POST['r_tel1']));
	$r_tel2 = htmlspecialchars(addslashes($_POST['r_tel2']));
	$r_tel3 = htmlspecialchars(addslashes($_POST['r_tel3']));
	$r_zip = htmlspecialchars(addslashes($_POST['r_zip']));
	$r_addr = htmlspecialchars(addslashes($_POST['r_addr']));
	$r_addr2 = htmlspecialchars(addslashes($_POST['r_addr2']));
	$r_msg = htmlspecialchars(addslashes($_POST['r_msg']));
	$payment_type = htmlspecialchars(addslashes($_POST['payment_type']));
	$c_usepoint = htmlspecialchars(addslashes($_POST['c_usepoint']));
	$c_card1 = htmlspecialchars(addslashes($_POST['c_card1']));
	$c_card2 = htmlspecialchars(addslashes($_POST['c_card2']));
	$c_card3 = htmlspecialchars(addslashes($_POST['c_card3']));
	$c_card4 = htmlspecialchars(addslashes($_POST['c_card4']));
	$c_year = htmlspecialchars(addslashes($_POST['c_year']));
	$c_month = htmlspecialchars(addslashes($_POST['c_month']));
	$c_mon = htmlspecialchars(addslashes($_POST['c_mon']));
	$c_birth= htmlspecialchars(addslashes($_POST['c_birth']));
	$c_pass = htmlspecialchars(addslashes($_POST['c_pass']));
	$v_bank = htmlspecialchars(addslashes($_POST['v_bank']));
	$v_type = htmlspecialchars(addslashes($_POST['v_type']));
	$v_tel1		 = htmlspecialchars(addslashes($_POST['v_tel1']));
	$v_tel2		 = htmlspecialchars(addslashes($_POST['v_tel2']));
	$v_tel3		 = htmlspecialchars(addslashes($_POST['v_tel3']));
	$a_key		 = htmlspecialchars(addslashes($_POST['a_key']));
	$optVal1		 = htmlspecialchars(addslashes($_POST['optVal1']));
	$optVal2		 = htmlspecialchars(addslashes($_POST['optVal2']));
	$optVal3		 = htmlspecialchars(addslashes($_POST['optVal3']));

	$count		 = htmlspecialchars(addslashes($_POST['count']));
	$user_code		 = htmlspecialchars(addslashes($_POST['user_code']));
	$Moid		 = htmlspecialchars(addslashes($_POST['Moid']));
	$in_name		 = htmlspecialchars(addslashes($_POST['in_name']));
	$p_type		 = htmlspecialchars(addslashes($_POST['p_type']));
	$ordNm		 = htmlspecialchars(addslashes($_POST['ordNm']));
	$ordTel		 = htmlspecialchars(addslashes($_POST['ordTel']));
	$ordEmail		 = htmlspecialchars(addslashes($_POST['ordEmail']));
	$point_use		 = htmlspecialchars(addslashes($_POST['point_use']));
	$c_id		 = htmlspecialchars(addslashes($_POST['c_id']));
	$order_code		 = htmlspecialchars(addslashes($_POST['order_code']));
	$point_useArr		 = (($_POST['point_useArr']));

	$point_useArr = json_decode($point_useArr,true);

	$pointAll		 = htmlspecialchars(addslashes($_POST['pointAll']));


	$userid=$c_id;
	$r_tel=$r_tel1."-".$r_tel2."-".$r_tel3;
	if ($deId != $store_key)
	{
		$result = array("result"=>"0","msg"=>"deId is wrong");
		echo json_encode($result);
		exit;
	}

	else
	{
		$DB->single("select * from $member_table where C_ID=:id   ", $custs, $custn,array("id"=>$userid),"key");

		if ($custn == 0)
		{
				$result = array("result"=>"0","msg"=>"다시 시도 해주세요.");
				echo json_encode($result);
				exit;
		}

		else
		{


				$c_pass="";
				$sql ="
				 r_name=:r_name, r_tel=:r_tel, r_zip=:r_zip, r_addr=:r_addr, r_addr2=:r_addr2, r_msg=:r_msg";


				 if($c_caldate == "") {$c_caldate =date("Y-m-d H:i:s");}


				$sql = "r_name=:r_name, r_tel=:r_tel, r_zip=:r_zip, r_addr=:r_addr, r_addr2=:r_addr2, r_msg=:r_msg,c_pass='타인결제' where order_code='$order_code'";

				$DB->update($sql,array("r_name"=>$r_name,"r_tel"=>$r_tel,"r_zip"=>$r_zip,"r_addr"=>$r_addr,"r_addr2"=>$r_addr2,"r_msg"=>$r_msg),"key","product_order");

				$msg="구매에 성공 하였습니다";

                $result = array("result"=>"1","msg"=>"$msg","order_code"=>$order_code,"c_charge"=>$c_charge,"buy_name"=>$buy_name,"buy_tel"=>$buy_tel,"buy_email"=>$buy_email,"buy_zip"=>$buy_zip,"buy_addr"=>$buy_addr,"buy_addr2"=>$buy_addr2);
				echo json_encode($result);
				exit;



			}



		} // 2

?>