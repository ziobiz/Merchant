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
	$v_type2 = htmlspecialchars(addslashes($_POST['v_type2']));
	$v_tel		 = htmlspecialchars(addslashes($_POST['v_tel']));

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
	$point_useArr		 = (($_POST['point_useArr']));

	$point_useArr = json_decode($point_useArr,true);

	$pointAll		 = htmlspecialchars(addslashes($_POST['pointAll']));

	if(count($point_useArr)>0){
		foreach ($point_useArr as $key => $value) {
			if($value == "")continue;

			$c_usepoint=$c_usepoint+$value;
		}
	}
	$c_usepoint=$point_use;

	// print_r($point_useArr);exit;
	if($c_month < 10){
		$c_month="0".$c_month;
	}
	if($c_mon == ""){
		$c_mon="00";
	}
	$c_mon="$c_mon";
	$buy_tel=$buy_tel1."-".$buy_tel2."-".$buy_tel3;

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

		if ($custn == 0 && $nonononono=="yeeeeses")
		{
				$result = array("result"=>"0","msg"=>"다시 시도 해주세요.");
				echo json_encode($result);
				exit;
		}

		else
		{

			$DB->single("ANALYZE TABLE `product_order`;",$rs,$rn);
				$DB->single("SELECT AUTO_INCREMENT FROM information_schema.tables WHERE table_name = 'product_order' AND table_schema = DATABASE( ) ;",$rs,$rn);



				$idx = $rs["AUTO_INCREMENT"];
				// $order_code = 10000000+$idx;
				$order_code = "ORDER".date("Ymdi")."-".$idx;
				// echo "ASd";
				// echo $order_code;exit;

				if ($custs['C_CODE'] != "") {
					$member_code	= $custs['C_CODE'];
					$c_id	= $custs['C_ID'];
					$name	= $custs['C_NAME'];
					$hand	= $custs['C_HAND'];
					$email	= $custs['C_EMAIL'];
					$c_code=$member_code;
					$c_id=$c_id;
				}else{
					$member_code	= $buy_tel;
					$c_id	= $buy_tel;
					$name	= $ordNm;
					$hand	= $buy_tel;
					$email	= $ordEmail;
					$c_code=$member_code;
					$c_id=$c_id;
				}
				$user_jik	= $custs['C_JIK2'];
				$userid=$c_id;
				if($user_code != ""){

					// $DB->single("select * from $member_table where C_CODE=:user_code   ", $custs, $custn,array("user_code"=>$user_code),"key");
					// $c_usercode =$custs["C_CODE"];
					// $c_userid =$custs["C_ID"];
					// $c_code=$c_usercode."-1";
					// $c_id=$c_usercode."-1";
					// if($c_usercode == ""){
					// 	$result = array("result"=>"0","msg"=>"판매원 아이디를 찾을수없습니다");
					// 	echo json_encode($result);
					// 	exit;
					// }
				}


				$prev_sdate =date('Y-m-d 23:59:59', strtotime('-1 day'));
				$DB->single("select * from product_order where c_date <='$prev_sdate'   order by idx desc",$es,$en);
				if($en > 0){
					$c_type="upgrade";
				}else{
					$c_type="new";
				}

				include "./total_su.php";
				$DB->single("select * from $su_list ", $infos, $infon, array(), "key");
				$su_price = $infos["su_price"];
				$su_limit = $infos["su_limit"];
				$su_title = $infos["su_title"];
				$su_company = $infos["su_company"];
				$su_bank = $infos["su_bank"];




                $status= "주문접수";
				$code_array = explode(",",$code);
                $count_array = explode(",",$count);
				$optVal1_array = (explode(",",$optVal1));
				$optVal2_array =  (explode(",",$optVal2));
				$optVal3_array =  (explode(",",$optVal3));

				// $DB->single("select * from product_order order by idx desc",$rs,$rn);

				$totalPrice=0;
				$pmall=0;
				foreach ($code_array as $key => $value) {
					if($value == "") continue;
					$count_a = $count_array[$key];
					$DB->single("select * from product  where code = :value  "  ,$moneys_all,$moneyn_all,array("value"=>$value),"key");
					$price = $moneys_all["price"];
					$prices = $moneys_all["prices"];
					$pname = $moneys_all["pname"];

					$optVal1_price = explode("//",$optVal1_array[$key])[1];
					$optVal2_price = explode("//",$optVal2_array[$key])[1];
					$optVal3_price = explode("//",$optVal3_array[$key])[1];
					if($price > $prices && $prices != 0){
						$price = $prices;
					}else{
						$price = $price;
					}

					$total = ($price*$count_a)+$optVal1_price+$optVal2_price+$optVal3_price;

					// $tjp = ($prices*$count)+$optVal1_array[1]+$optVal2_array[1]+$optVal3_array[1];

					$totalPrice = $totalPrice+$total;
					// $totalJp = $totalJp+$tjp;
					if($moneys_all["code1"] == 21){
						$pmall++;
					}
				}

				if($totalPrice < $su_limit){
					$totalPrice = $totalPrice;
					$totalJp = $totalJp;
					$c_charge="$su_price";
				}else{
					$totalPrice = $totalPrice;
					$totalJp = $totalJp;
					$c_charge="0";
				}
				if($pmall >0){
					$c_charge="0";
				}



				if($payment_type == 1){
					$c_card = $c_card1.$c_card2.$c_card3.$c_card4;

					if($c_usepoint > 0 && $c_usepoint != ""){
						if($su_total < $c_usepoint){
							$result = array("result"=>"0","msg"=>"보유 포인트보다 많이 사용할수없습니다.");
							echo json_encode($result);
							exit;
						}

						if($c_usepoint >= $totalPrice+$c_charge){
							$c_usepoint=$totalPrice+$c_charge;
							$status = "결제완료";
						}
					}
					$amount=$totalPrice+$c_charge;

					// /*[ 필수 데이터 ]***************************************/
					// 	$REQ_DATA = array();

					// 	/**************************************************
					// 	 * SubCP 정보
					// 	**************************************************/
					// 	// $REQ_DATA["SUBCPID"] = "subcpid";

					// 	/**************************************************
					// 	 * 결제 정보
					// 	**************************************************/
					// 	$REQ_DATA["AMOUNT"] = $amount-$c_usepoint;
					// 	// echo $amount-$c_usepoint;exit;
					// 	// $REQ_DATA["AMOUNT"] = $TEST_AMOUNT;
					// 	$REQ_DATA["CURRENCY"] = "410";
					// 	$REQ_DATA["ITEMNAME"] = iconv("UTF-8","EUC-KR",$pname);
					// 	$REQ_DATA["ORDERID"] = $order_code;

					// 	/**************************************************
					// 	 * 고객 정보
					// 	**************************************************/
					// 	$REQ_DATA["USERNAME"] =  iconv("UTF-8","EUC-KR",$buy_name);
					// 	$REQ_DATA["USERPHONE"] = $buy_tel;
					// 	$REQ_DATA["USERID"] = $userid;
					// 	$REQ_DATA["USERAGENT"] = "ONLINE"; //고정값
					// 	$REQ_DATA["USEREMAIL"] = $buy_email;

					// 	/**************************************************
					// 	 * 카드 정보
					// 	**************************************************/
					// 	$REQ_DATA["QUOTA"] = $c_mon; //할부개월수. 일시불:00, 2개월:02...
					// 	$REQ_DATA["ISREBILL"] = "N"; //고정값
					// 	$REQ_DATA["BILLINFO"] = $c_card; //카드번호
					// 	$REQ_DATA["EXPIREPERIOD"] = $c_year.$c_month; //유효기간 YYMM
					// 	$REQ_DATA["CARDPWD"] = $c_pass; //비밀번호 앞 2자리
					// 	$REQ_DATA["CARDAUTH"] = $c_birth; //생년월일 YYMMDD

					// 	/**************************************************
					// 	 * 기본 정보
					// 	 **************************************************/
					// 	$REQ_DATA["TXTYPE"] = "OTBILL";
					// 	$REQ_DATA["SERVICETYPE"] = "KEYIN";
					// 	// print_R($REQ_DATA);exit;
					// 	$RES_DATA = CallCredit($REQ_DATA, false);

					// 	if ( $RES_DATA['RETURNCODE'] == "0000" ) {
					// 		$status = "결제완료";
					// 		$RES_PIN_NUMBER =$RES_DATA["CARDNO"];
					// 		$RES_CARD_COMPANY_CODE =$RES_DATA["CARDCODE"];
					// 		$RES_TRANSACTION_ID =$RES_DATA["TID"];
					// 		$tid =$RES_DATA["TID"];
					// 		$ORDER_DATE =date("YmdHis");

					// 		// 결제 성공 시 작업 진행
					// 		// echo urldecode( data2str( $RES_DATA ) );
					// 	}
					// 	else{
					// 		// echo iconv("EUC-KR","UTF-8",$RES_DATA["RETURNMSG"]);
					// 		// echo urldecode( data2str( $RES_DATA ) );
					// 		// exit;
					// 		$result = array("result"=>"0","msg"=>"카드 결제 오류입니다.카드정보를 다시 한번 확인해주세요");
					// 		echo json_encode($result);
					// 		exit;
					// 	}


				}else if($payment_type == 2){
					if($su_total < $totalPrice+$c_charge){
						$result = array("result"=>"0","msg"=>"보유한 포인트가 부족합니다.");
						echo json_encode($result);
						exit;
					}
					$c_usepoint=$totalPrice+$c_charge;
					$status="결제완료";
				}else if($payment_type == 3){

				}else if($payment_type == 11){

				}else if($payment_type == 4){
					if($su_total < $totalPrice+$c_charge){
						$result = array("result"=>"0","msg"=>"보유한 적립금이 부족합니다.");
						echo json_encode($result);
						exit;
					}
					$c_usepoint=$totalPrice+$c_charge;
					$status="결제완료";
				}else if($payment_type == 5){
					if($c_usepoint > 0 && $c_usepoint != ""){
						if($su_total < $c_usepoint){
							$result = array("result"=>"0","msg"=>"보유 포인트보다 많이 사용할수없습니다.");
							echo json_encode($result);
							exit;
						}

						if($c_usepoint >= $totalPrice+$c_charge){
							$c_usepoint=$totalPrice+$c_charge;
							$status = "결제완료";
						}
					}
				}





                $code_array = explode(",",$code);
                $count_array = explode(",",$count);
				$optVal1_array = (explode(",",$optVal1));
				$optVal2_array =  (explode(",",$optVal2));
				$optVal3_array =  (explode(",",$optVal3));
				$date=  date("Y-m-d H:i:s");
				$c_date=  date("Y-m-d H:i:s");
				$total=0;
				$tjp=0;
				$totalPrice=0;
				$totalJp=0;
				$totalpv=0;
				foreach ($code_array as $key => $value) {
					if($value == "") continue;
					$count_a = $count_array[$key];
					$DB->single("select * from product  where code = :value "  ,$moneys_all,$moneyn_all,array("value"=>$value),"key");
					$price = $moneys_all["price"];
					$prices = $moneys_all["prices"];
					$c_div = $moneys_all["c_div"];
					$pv = $moneys_all["pv"];
					$pv10 = $moneys_all["pv10"];
					$pv20 = $moneys_all["pv20"];
					$pv30 = $moneys_all["pv30"];
					if($price > $prices && $prices != 0){
						$price = $prices;
					}else{
						$price = $price;
					}

					$optVal1_price = explode("//",$optVal1_array[$key])[1];
					$optVal2_price = explode("//",$optVal2_array[$key])[1];
					$optVal3_price = explode("//",$optVal3_array[$key])[1];
					$total = ($price*$count_a)+$optVal1_price+$optVal2_price+$optVal3_price;
					$tjp = ($prices*$count_a)+$optVal1_price+$optVal2_price+$optVal3_price;

					$code1=$moneys_all["code1"];
					$code2=$moneys_all["code2"];
					$code3=$moneys_all["code3"];

					// userid
					// member_code
					$point_use=0;

					if($payment_type == 4){
						$pv = 0;
					}else{
						// if($point_useArr[$value] >0){
						// 	$pointPer = floor($point_useArr[$value]/$total*100);


						// 	if($pointPer>0 && $pointPer<=10){
						// 		$pv = $pv10;
						// 	}else if($pointPer>10 && $pointPer<=20){
						// 		$pv = $pv20;
						// 	}else if($pointPer>20 ){

						// 		$pv = $pv30;
						// 	}


						// 	$point_use= $point_useArr[$value];
						// }else{
							$pv = $pv;
						// }

					}
					$pv = ($pv*$count_a);
					$sql = "c_id=:c_id,c_code=:c_code, c_order=:c_order, code=:code, code1=:code1, code2=:code2, code3=:code3, price=:price,prices=:prices, total=:total, su=:su, optVal1=:optVal1, optVal2=:optVal2, optVal3=:optVal3, date=:date, status=:status, c_usercode=:c_usercode, c_userid=:c_userid,c_type=:c_type,c_div=:c_div,totaljp=:totaljp,pv=:pv,mall_dis='1',point_use='$point_use'";
					$DB->insert($sql,array("c_id"=>$userid,"c_code"=>$member_code,"code"=>$value,"code1"=>$code1,"code2"=>$code2,"code3"=>$code3		,"price"=>$price,"prices"=>$prices,"c_order"=>$order_code,"total"=>$total,"su"=>$count_a,	"date"=>$date,"status"=>$status,"optVal1"=>$optVal2_array[$key],"optVal2"=>$optVal3_array[$key],"optVal3"=>$optVal1_array[$key],"c_usercode"=>$c_usercode,"c_userid"=>$c_userid,"c_type"=>$c_type,"c_div"=>$c_div,"totaljp"=>$tjp,"pv"=>$pv),"key","product_buy");
					$totalPrice = $totalPrice+$total;
					$totalJp = $totalJp+$tjp;
					$totalpv = $totalpv+$pv;
					$totalCount = $totalCount+$count_a;
					// 머니업그레이드
					// if($status == "결제완료" && $payment_type != '4'){

					// 	$DB->get("select * from product_buy  where c_code = :member_code order by idx desc limit 1 "  ,$mm,$mn,array("member_code"=>$member_code),"key");
					// 	$c_idx = $mm[0]["idx"];

					// 	$sql = "c_cash		='$totalPrice',
					// 	c_code		='$member_code',
					// 	c_id		='$userid',
					// 	c_date		='$date',
					// 	c_state		='upgrade',
					// 	c_state1	='Active',
					// 	c_price		='$price',
					// 	c_bit		='$total',
					// 	c_type		='$order_code',
					// 	c_order		='$order_code',
					// 	c_pv		='$pv',
					// 	c_qty		='$total',
					// 	c_idx		='$c_idx',
					// 	c_type2		='KRW',
					// 	c_product		='1',
					// 	c_dis		='0'";
					// 	$DB->insert($sql,array(),"key",$sell_table);



					// }
					// 머니업그레이드
				}

				// $DB->get("select sum(c_pv) as total from $sell_table  where c_code = '$member_code' and c_code1='02' "  ,$ms,$mn);
				// if($ms[0]["total"] <250000){
				// 	$C_JIK2=0;
				// }else if($ms[0]["total"] >=250000 && $ms[0]["total"] <500000){
				// 	$C_JIK2=1;
				// }else if($ms[0]["total"] >=500000 && $ms[0]["total"] <1000000){
				// 	$C_JIK2=2;
				// }else if($ms[0]["total"] >=1000000 ){
				// 	$C_JIK2=3;
				// }

				// $sql = "C_JIK2=:C_JIK2 where C_CODE=:member_code";

				// $DB->update($sql,array("C_JIK2"=>$C_JIK2,"member_code"=>$member_code),"key",$member_table);

				// $upsql      = "C_JIK2 ='$C_JIK2'  where c_code	='member_code'";
				// $DB->update($member_table, $upsql);

				if($totalPrice < $su_limit){

					$c_charge="$su_price";
				}else{
					$c_charge=0;
				}
				$totalPrice = $totalPrice;
				$totalJp = $totalJp;
				if($payment_type == 4){
					$totalpv = 0;
				}else{
					$totalpv = $totalpv;
				}
				if($pmall >0){
					$c_charge="0";
				}
				$c_pass="";
				$sql ="
				 order_code=:order_code, buy_name=:buy_name, buy_tel=:buy_tel, buy_email=:buy_email, buy_zip=:buy_zip, buy_addr=:buy_addr, buy_addr2=:buy_addr2, r_name=:r_name, r_tel=:r_tel, r_zip=:r_zip, r_addr=:r_addr, r_addr2=:r_addr2, r_msg=:r_msg, payment_type=:payment_type, c_usepoint=:c_usepoint, c_card=:c_card, c_year=:c_year, c_month=:c_month, c_mon=:c_mon, c_birth=:c_birth, c_pass=:c_pass, v_bank=:v_bank, v_type=:v_type, v_type2=:v_type2, v_tel=:v_tel, c_code=:c_code, c_id=:c_id, c_date=:c_date, c_edate=:c_edate, c_status=:c_status, c_delcom=:c_delcom, c_delnum=:c_delnum, c_delstatus=:c_delstatus,c_usercode=:c_usercode,c_userid=:c_userid,totalPrice=:totalPrice,totalJp=:totalJp,count=:count,c_type=:c_type,c_charge=:c_charge,pv=:totalpv,Moid=:Moid,status=:status,in_name=:in_name,c_caldate=:c_caldate,mall_dis='1',RES_PIN_NUMBER=:RES_PIN_NUMBER,RES_CARD_COMPANY_CODE=:RES_CARD_COMPANY_CODE,RES_TRANSACTION_ID=:RES_TRANSACTION_ID,tid=:tid,ORDER_DATE=:ORDER_DATE";


				 if($c_caldate == "") {$c_caldate =date("Y-m-d H:i:s");}
				$DB->insert($sql,array("order_code"=>$order_code,"buy_name"=>$buy_name,"buy_tel"=>$buy_tel,"buy_email"=>$buy_email,	"buy_zip"=>$buy_zip,"buy_addr"=>$buy_addr,"buy_addr2"=>$buy_addr2,"r_name"=>$r_name,"r_tel"=>$r_tel,"r_zip"=>$r_zip,"r_addr"=>$r_addr,"r_addr2"=>$r_addr2,"r_msg"=>$r_msg,"payment_type"=>$payment_type,"c_usepoint"=>$c_usepoint,"c_card"=>$c_card,"c_year"=>$c_year,"c_month"=>$c_month,"c_mon"=>$c_mon,"c_birth"=>$c_birth,"c_pass"=>$c_pass,"v_bank"=>$v_bank,"v_type"=>$v_type,"v_type2"=>$v_type2,"v_tel"=>$v_tel,"c_code"=>$c_code,"c_id"=>$c_id,"c_date"=>$c_date,"c_edate"=>$c_edate,"c_status"=>$c_status,"c_delcom"=>$c_delcom,"c_delnum"=>$c_delnum,"c_delstatus"=>$c_delstatus,"c_usercode"=>$c_usercode,"c_userid"=>$c_userid,"totalPrice"=>$totalPrice,"totalJp"=>$totalJp,"count"=>$count_a,"c_type"=>$c_type,"c_charge"=>$c_charge,"totalpv"=>$totalpv,"Moid"=>$Moid,"status"=>$status,"in_name"=>$in_name,"c_caldate"=>$c_caldate,"RES_PIN_NUMBER"=>$RES_PIN_NUMBER,"RES_CARD_COMPANY_CODE"=>$RES_CARD_COMPANY_CODE,"RES_TRANSACTION_ID"=>$RES_TRANSACTION_ID,"tid"=>$tid,"ORDER_DATE"=>$ORDER_DATE
			),"key","product_order");


			// 카드결제 성공시


			$DB->get("select * from $sell_table where c_code='$member_code'     order by idx desc", $sss, $ssn);
			if ($ssn == 0) {
			 $c_state = "new";
			} else {
			 $c_state = "upgrade";
			}
			if ($status == "결제완료" ) {
				$DB->get("select * from product_buy where c_order='$order_code'     order by idx desc", $pps, $ppn);
				foreach ($pps as $key => $value) {
					$cash    = $value["total"];
					$code    = $value["c_code"];
					$user_id = $value["c_id"];
					$pv      = $value["pv"];
					$date    = $value["date"];
					$c_idx    = $value["idx"];
					$c_code1    = $value["code1"];
					// $date=date("Y-m-d H:i:s");

					$product_code = $value["code"];
					$product_su = $value["su"];

					$sql = "jaego=jaego-$product_su where code='$product_code'";

					$DB->update($sql,array(),"key","product");


					$sql = "c_cash		='$cash',
						c_code		='$code',
						c_id		='$user_id',
						c_date		='$date',
						c_state		='$c_state',
						c_state1	='Active',
						c_price		='1',
						c_bit		='$cash',
						c_type		='$btype',
						c_pv		='$pv',
						c_qty		='$cash',
						c_type2		='KRW',
						c_edate='$date',
						c_order='$order_code',
						c_idx='$c_idx',
						c_code1='$c_code1',
						c_product='1',
						c_div='1',
						c_dis		='0'";

					$DB->insert($sql, array(), "key", $sell_table);



				}
			}

			$DB->single("select * from $member_table where C_CODE=:member_code   ", $mems, $memn,array("member_code"=>$member_code),"key");
			$now_jik = $mems["C_JIK2"];

			$DB->get("select sum(c_pv) as total from $sell_table  where c_code = '$member_code' and c_state1='Active' "  ,$ms,$mn);
			$cjik=0;
			if($ms[0]["total"]>0){
				$cjik=1;
				if($now_jik == 0){
					$addQuery=",C_JIK2='1',JIK2_CHN='lll'";
				}
			}


			$sql = "C_JIK=:cjik$addQuery where C_CODE=:member_code";

			$DB->update($sql,array("cjik"=>$cjik,"member_code"=>$member_code),"key",$member_table);

			$start_day = date("Y-m-01");
			$end_day = date("Y-m-t");
			$DB->get("select * from $userinfo where (c_date >='$start_day' and c_date <='$end_day') and c_code='$member_code'",$rs,$rn);

			if($rn >0){
			// $sql = "c_jik2 = '$C_JIK2',c_jik2date='$start_day'  where  c_code='$member_code' and (c_date >='$start_day' and c_date <='$end_day')";
			// $DB->update($sql,array(),"key",$userinfo);
			}else{
				$sql     = "
				c_code		='$member_code',
				c_id		='$c_id',
				c_date		='$start_day'
				";
				$DB->insert($sql, array(), "key", $userinfo);

			}

			// 카드결제 성공시
			// 	$content="<div id='wrap'>
			// 	<p style='text-align:center;'><img src='https://icopay.net/img/email_top.jpg?=1'></p>
			// 	<div class='item-1' style='width: 600px;background: #ededed;border-radius: 15px;margin: 20px auto 0px;padding: 25px 20px 20px 20px;box-sizing: border-box;'>
			// 	<div class='header_title' style='font-size: 24px;color: #212121;'><div class='sp10'></div><span style='font-size: 27px;font-weight: 700;'>쇼핑몰 주문 접수</span><div class='sp10'></div></div><p style='font-size: 16px;color: #5e5e5e;font-weight:500;margin-top: 44px;line-height: 1.3;margin-bottom: 30px;'> 아이디 : $userid </p>

			//   </div>";

			// $params = array(
			// 	'from'       => 'vipaladin <vipaladin@icopay.net>',
			// 	'to'         => "krook777@naver.com",
			// 	'subject'    => "VIP 쇼핑몰 주문 접수.",
			// 	'html'       => $content,
			// 	'type'       => '1'
			// );

			// $ch = curl_init();
			// curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
			// curl_setopt($ch, CURLOPT_USERPWD, 'api:' . getenv('MAILGUN_API_KEY'));
			// curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			// curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
			// curl_setopt($ch, CURLOPT_URL, 'https://api.mailgun.net/v3/icopay.net/messages');
			// curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
			// $result_send = curl_exec($ch);
			// curl_close($ch);

if ($payment_type == 5) {
	$msg="주문이 접수되었습니다";
}else{
	$msg="구매에 성공 하였습니다";
}
                $result = array("result"=>"1","msg"=>"$msg","order_code"=>$order_code,"c_charge"=>$c_charge,"buy_name"=>$buy_name,"buy_tel"=>$buy_tel,"buy_email"=>$buy_email,"buy_zip"=>$buy_zip,"buy_addr"=>$buy_addr,"buy_addr2"=>$buy_addr2);
				echo json_encode($result);
				exit;



			}



		} // 2

?>