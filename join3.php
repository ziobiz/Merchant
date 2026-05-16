<?
//   error_reporting( E_ALL );
//   ini_set( "display_errors", 1 );
use \Captcha\CaptchaBuilder;
// $builder = new CaptchaBuilder;
// $builder->build();
include "com.php";
$s_name = $_POST["s_name"];
$s_hand = str_replace("-","",$_POST["s_hand"]);

if($_GET["invitation"] != ""){
    $_SESSION["invitation"] = $_GET["invitation"];
}
$user_id=$_SESSION["invitation"];

$j=htmlspecialchars(addslashes(trim($_GET["j"])));

$div = htmlspecialchars(addslashes($_GET["div"]));


$data = "deId=e7bb77ca2517821473681d3e9fe132e54c21bdff0ef170596f0414032aac3dbc&user_id=".$mem_id."&a_key=".$a_key;
$ch = curl_init();
curl_setopt ($ch, CURLOPT_URL, $api_balance);
curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt ($ch, CURLOPT_POST, 1);
curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
$result = curl_exec ($ch);
curl_close ($ch);
// echo $result;
// exit;
$cart_id = $_SESSION["member_id"];

$json_balance = json_decode($result,true);



?>

<head>
    <title>간편결제 등록</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="ICOPAY 공식 온라인 몰">
	<meta name="keywords" content="ICOPAY,ICOPAY,icopay">
    <meta property="og:title" content="Icopay">
	<meta property="og:image" content="./img/kakao.jpg?=v4">
	<meta property="og:image:width" content="800">
	<meta property="og:image:height" content="400">
	<meta property="og:url" content="">
	<meta property="og:site_name" content="Icopay">
	<meta property="og:type" content="website">
    <link href="css/style.css" rel="stylesheet" media="screen and (min-width:1024px)">
    <link href="css/responsive.css?spo" rel="stylesheet" type="text/css" media="screen and (max-width:1023px)">
    <link href="css/reset.css?spo" rel="stylesheet">
	<link rel="apple-touch-icon" sizes="57x57" href="./favicon/apple-icon-57x57.png">
	<link rel="apple-touch-icon" sizes="60x60" href="./favicon/apple-icon-60x60.png">
	<link rel="apple-touch-icon" sizes="72x72" href="./favicon/apple-icon-72x72.png">
	<link rel="apple-touch-icon" sizes="76x76" href="./favicon/apple-icon-76x76.png">
	<link rel="apple-touch-icon" sizes="114x114" href="./favicon/apple-icon-114x114.png">
	<link rel="apple-touch-icon" sizes="120x120" href="./favicon/apple-icon-120x120.png">
	<link rel="apple-touch-icon" sizes="144x144" href="./favicon/apple-icon-144x144.png">
	<link rel="apple-touch-icon" sizes="152x152" href="./favicon/apple-icon-152x152.png">
	<link rel="apple-touch-icon" sizes="180x180" href="./favicon/apple-icon-180x180.png">
	<link rel="icon" type="image/png" sizes="192x192"  href="./favicon/android-icon-192x192.png">
	<link rel="icon" type="image/png" sizes="32x32" href="./favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="96x96" href="./favicon/favicon-96x96.png">
	<link rel="icon" type="image/png" sizes="16x16" href="./favicon/favicon-16x16.png">
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="/lib/common.js"></script>
    <script type="text/javascript" src="./lib/common.js?234231"></script>
    <script src="//t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
</head>
<style>
    input[type=text]:read-only{
        /* color: #fff; */
        background-color: #f7f7f7 !important;
    }


    .index_r_box_join .login_item .l_s_tit02 {
        margin-bottom: 30px;
    }

    .join_textsrea {
        width: 90%;
        margin-left: 5%;
    }

    .join_textsrea textarea {
        width: 100%;
        height: 80px;
        border-radius: 3px;
    }

    .account {
        font-size: 14px;
        color: #333333;
    }

    #cap {
        width: 100px;
        height: 40px;
    }

    @media screen and (min-width: 1023px) {
        #cap {
            width: 118px;
            height: 56px;
        }
    }

</style>

<?
// $str="22";
// if(!ctype_alnum($str)) {
// 	echo "영문, 숫자만 입력가능합니다.";
//  }else{
// 	echo "사용가능한 문자입니다.";
//  }
?>
<script>
    function maxLengthCheck(object){
        object.value = object.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
    if(object.value.length>object.maxLength){
    object.value=object.value.slice(0,object.maxLength);
    }
}


    function signup_ok() {
        var frm = document.form;
        var numbering = /[0-9]{4}/;

        // var Login_Memory1=$("#Login_Memory1").is(":checked");
        var Login_Memory2=$("#Login_Memory2").is(":checked");
        var Login_Memory3=$("#Login_Memory3").is(":checked");
        var Login_Memory4=$("#Login_Memory4").is(":checked");
        // var Login_Memory6=$("#Login_Memory6").is(":checked");
        //var regType1 = /^[A-Za-z0-9+]*$/;
        var regPass1 =   /^[A-Za-z0-9]{8,20}$/;
        var regPass2 =   /^[A-Za-z0-9]{4,20}$/;

        var numbering = /[0-9]{4}/;
		var patten =/([0-9,\-]{3,6}\-[0-9,\-]{2,6}\-[0-9,\-])/;
		// var C_BANK = $("#C_BANK").val();
		// var C_BANKNUM = $("#C_BANKNUM").val();
		// var C_BANKNAME = $("#C_BANKNAME").val();
        var c_agree1=$("#c_agree1").is(":checked");
        var c_agree2=$("#c_agree2").is(":checked");
        var c_agree3=$("#c_agree3").is(":checked");
        var C_ADIV = $("input:radio[name=C_ADIV]").is(":checked");




        if (frm.recom01.value == "") {
            alert("대리점을 입력하세요");
            frm.recom01.focus();
            return false;
        }
        else if (frm.C_ANAME.value == "") {
            alert("업체명을 입력해주세요");
            frm.C_ANAME.focus();
            return false;
        }
        else if (frm.C_ATEL.value == "") {
            alert("숫자만 입력 가능합니다.업체전화번호를 입력해주세요");
            frm.C_ATEL.focus();
            return false;
        }
        else if (frm.C_ATEL.value.length < "11") {
            alert("11자리 숫자로 입력해주세요 ex)01012341234");
            frm.C_ATEL.focus();
            return false;
        }
        else if (frm.C_ADIV.value == "") {
            alert("사업장구분을 선택해주세요");
            frm.C_ADIV.focus();
            return false;
        }
        else if (frm.C_AREG.value == "") {
            alert("사업자등록번호 혹은 주민등록번호를 입력해주세요.");
            frm.C_AREG.focus();
            return false;
        }
        else if (frm.C_AREG.value.length < "10") {
            alert("사업자등록번호 혹은 주민등록번호를 정확히 입력해주세요");
            frm.C_AREG.focus();
            return false;
        }
        else if (frm.C_ZIP.value == "") {
            alert("주소를 찾아주세요.");
            mapopen();
            frm.C_ZIP.focus();
        }
        else if (frm.C_ADDR.value == "") {
            alert("주소를 찾아주세요.");
            mapopen();
            frm.C_ADDR.focus();
        }
        else if (frm.C_ADDR2.value == "") {
            alert("주소를 찾아주세요.");
            frm.C_ADDR2.focus();
        }
        else if (frm.C_NAME.value == "") {
            alert("대표자명을 입력하세요");
            frm.C_NAME.focus();
        }

        else if (frm.C_HAND.value == "") {
            alert("숫자만 입력 가능합니다.대표자 번호를 입력하세요");
            frm.C_HAND.focus();
        }
        else if (frm.C_HAND.value.length < "11") {
            alert("11자리 숫자로 입력해주세요 ex)01012341234");
            frm.C_HAND.focus();
            return false;
        }
        // else if (frm.C_PRODUCT.value == "") {
        //     alert("기본상품명을  입력하세요");
        //     frm.C_PRODUCT.focus();
        // }
        else if (frm.C_ID.value == "") {
            alert("아이디를 입력하세요");
            frm.C_ID.focus();
            return false;
        }
        // else if (frm.userid_confrom.value == "n") {
        //     alert("아이디 중복확인을 진행해주세요.");
        //     frm.C_ID.focus();
        //     return false;
        // }
        else if (frm.C_ID.value == "" || frm.C_ID.value.length < 4) {
            alert("아이디는 4자리이상 영문+숫자 조합으로 입력해주세요");
            frm.C_ID.focus();
            return false;
        }
        else if(!regPass2.test(frm.C_ID.value)){
            alert("아이디는 4자리 이상 20자 미만 영문 또는 숫자만 입력해주세요");
            frm.C_ID.value = "";
            frm.C_ID.focus();
            return false;
        }
        else if (frm.C_PASS.value == "") {
            alert("비밀번호를 입력해주세요");
            frm.C_PASS.focus();
            return false;
        } else if (frm.C_PASS.value.length < 8) {
            alert("비밀번호는 8자이상 20자 미만 으로 입력해주세요");
            frm.C_PASS.value = "";
            frm.C_PASS.focus();
            return false;
        }
        // else if(!regPass1.test(frm.C_PASS.value)){
        //     alert("비밀번호는 8자이상 20자 미만 영문 또는 숫자만 입력해주세요");
        //     frm.C_PASS.value = "";
        //     frm.C_PASS.focus();
        // }
        else if (frm.C_PASS2.value == "") {
            alert("비밀번호 확인을 입력해주세요");
            frm.C_PASS2.focus();
        } else if (frm.C_PASS.value != frm.C_PASS2.value) {
            frm.C_PASS2.value = "";
            alert("비밀번호와 비밀번호 확인이 동일하지않습니다");
            frm.C_PASS2.focus();
        }
          else if (frm.C_BANK.value == "") {
            alert("은행을 선택해주세요.");
            frm.C_BANK.focus();
        }
        else if (frm.C_BANKNUM.value == "") {
            alert("숫자만 입력 가능합니다.계좌번호를 입력해주세요.");
            frm.C_BANKNUM.focus();
        }
        else if (frm.C_BANKNAME.value == "") {
            alert("계좌주명을 입력하세요");
            frm.C_BANKNAME.focus();
        }
        else if (!c_agree1) {
            alert("이용약관에 동의 해주세요");
            return false;
        }
        else if (!c_agree2) {
            alert("개인정보 취급처리 방침에 동의해주세요.");
            return false;
        }
        else if (!c_agree3) {
            alert("만 14세 이상 유저만 가능합니다.");
            return false;
        }
         else {
            $.ajax({
                type: "POST",
                url: "./joinform_insert.php",
                data: $("#form").serialize(),
                dataType: "json",
                success: function(response) {
                    if (response.result == "1") {
                        alert("가입신청이 완료 되었습니다.");
                        location.href = "/login.php?loginId="+response.c_id;
                        // location.href = "./join-step1.php";
                        return false;
                    } else {
                        alert(response.msg);
                        return false;
                    }
                }
            });
        }
    }


    function checkMail(str) {
        var pattern = /^[0-9a-zA-Z]([-_\.]?[0-9a-zA-Z])*@[0-9a-zA-Z]([-_\.]?[0-9a-zA-Z])*\.[a-zA-Z]{2,3}$/i
        return pattern.test(str);
    }

    function load_sms() {
        var frm = document.form;
        var email = frm.email.value;


        if (frm.email.value == "") {
            alert("<?=$join_alert22?>");
        } else if (checkMail(frm.email.value) == false) {
            alert("<?=$join_alert23?>");
        } else {
            var url = "send_email.php?email=" + email;
            sms_load(url);
        }
    }

</script>

<body>
<div id="wrap" class="join">


    <form  method="post" name="form" id="form">

        <input type="hidden" name="userid_confrom" value="n" id="userid_confrom">
        <input type="hidden" name="C_C_CODE" id="C_C_CODE" value="">
        <input type="hidden" name="phone_code" value="n">
        <input type="hidden" name="cidflag" value="n">
        <input type="hidden" name="confirm_cid" value="">
        <input type="hidden" name="s_username" id="s_username" value="">
        <input type="hidden" name="confirm_hid" value="">
        <input type="hidden" name="div" value="6" >
        <input type="hidden" name="nameChk" id="nameChk" value="n">
        <!-- <input type="hidden" name="centerflag" value="n"> -->


	<!-- 컨텐츠 시작 -->
	<div id="content" class="visual_Bg">


		<!-- 정보입력 폼 -->
		<div class="join_content">


			<div class="member_title">
				<p class="tit">간편결제 가맹점 등록</p>
				<img src="../img/logo.png">
			</div>

			<div class="sp30"></div>

			<!--agency-->
			<div class="agency">
				<p class="agency_txt">소속업체(대리점)검색</p>
				<div class="agency_search">
					<input type="text" class="index_input01 " name="recom01" id="recom01" readonly placeholder="" value="<?=$user_id?>">
					<input type="button" value="검색" id="personUp" class="agency_bt ">
				</div>
				<p class="txt2"><a style=" color:#fcfafa;" >※ 소속대리점 정보가 없을 경우 영업 대리점으로 문의 후 검색 및 등록진행 하십시오</a>.</p>
			</div>
			<!--//agency-->

			<div class="sp30"></div>

            <!--login_item-->
            <div class="login_item">



                <div class="incont_box">

				   <!--상위업체-->
                   <!-- <div class="mb-20">
						 <div class="table-flex">
							<p class="input_title impo">상위업체</p>
							<div class="w100">
								<input type="text" class="index_input01" name="C_ANAME" readonly  id="C_ANAME" placeholder="업체명을 입력해주세요.">
							</div>
						</div>
				   </div> -->
                    <!--//상위업체-->

				   <!--업체구분-->
                   <div class="mb-20">
						 <div class="table-flex">
							<p class="input_title impo">업체구분(수정불가)</p>
							<div class="w100">
								<input type="text" class="index_input01" name="" value="간편결제가맹점" readonly  id="" placeholder="업체명을 입력해주세요.">
							</div>
						</div>
				   </div>
                    <!--//업체구분-->

				   <!--업체명-->
                   <div class="mb-20">
						 <div class="table-flex">
							<p class="input_title impo">업체명(개인은 성명)</p>
							<div class="w100">
								<input type="text" class="index_input01" name="C_ANAME"  id="C_ANAME" placeholder="업체명(신청자성명)을 입력해주세요.">
							</div>
						</div>
				   </div>
                    <!--//업체명-->

					<!--업체전화번호-->
					 <div class="mb-20">
						<div class="table-flex">
							<p class="input_title impo">전화번호(휴대폰번호)</p>
							<div class="w100">
								<input type="number" class="index_input01" name="C_ATEL"  id="C_ATEL" placeholder="반드시 - 없이 숫자만 입력해주세요.">
							</div>
						</div>
                    </div>
					<!--//업체전화번호-->

					<!--사업장구분-->
					 <div class="mb-20">
						<div class="table-flex">
							<p class="input_title impo">사업장구분</p>
							<div class="radio_box">
								<label class="label_01"><input value="0" name="C_ADIV" class="C_ADIV" type="radio"><span>법인사업자(개인사업자)</span></label>
								<label class="label_01"><input value="1" name="C_ADIV" class="C_ADIV" type="radio"><span>개인</span></label>
							</div>
						</div>
                    </div>
					<!--//사업장구분-->

					<!--사업자번호 / 주민번호-->
					 <div class="mb-20">
						<div class="table-flex">
							<p class="input_title impo">사업자 혹은 주민등록번호( - 없이 숫자만입력)</p>
							<div class="w100">
                            <input type="number" class="index_input01" name="C_AREG"  id="C_AREG" placeholder="사업자등록번호 혹은 주민등록번호를 숫자만 입력해주세요.">
							</div>
						</div>
                    </div>
					<!--//사업자번호 / 주민번호-->

					<!--주소-->
					<div class="mb-20">
						<div class="table-flex mb-20">
							<p class="input_title impo">주소</p>
							<div class="flex w100">
								<input type="text" value="<?=$buy_zip?>" class="index_input01 felxPut" name="C_ZIP" readonly onclick='mapopen()' id="C_ZIP">
								<input type="button" value="주소검색"  onclick="mapopen()" class="button012">
							</div>
						</div>
						<div class="mb-20">
							<input type="text" value="<?=$buy_addr?>" class="index_input01" name="C_ADDR" readonly onclick='mapopen()' id="C_ADDR">
						</div>
						<div>
							<input type="text" value="<?=$buy_addr2?>" class="index_input01" name="C_ADDR2" id="C_ADDR2" placeholder="상세주소">
						</div>
					</div>
                    <!--//주소-->

					<!--대표자명-->
                   <div class="mb-20">
						 <div class="table-flex">
							<p class="input_title impo">대표자명(신청자성명)</p>
							<div class="w100">
								<input type="text" class="index_input01" id="C_NAME" name="C_NAME"  value="<?=$buy_name?>" placeholder="대표자명 입력해주세요.">
							</div>
						</div>
				   </div>
                   <!--//대표자명-->

					<!--휴대폰 번호-->
					<div class="mb-20">
						<div class="table-flex">
							<p class="input_title impo">대표자 번호(휴대폰번호)</p>
							<div class="flex w100">
								<div class="m-phone">
                                <input type="number" class="index_input01" name="C_HAND" maxlength='11' oninput="maxLengthCheck(this)"  id="C_HAND" placeholder="반드시 - 없이 숫자만 입력해주세요.">

								</div>
							</div>
						</div>
                    </div>
                    <div class="mb-20">
						<div class="table-flex">
							<p class="input_title impo">기본상품명(주의)</p>
							<div class="flex w100">
								<div class="m-phone">
                                <input type="text" class="index_input01" name="C_PRODUCT"id="C_PRODUCT" value="공산품" readonly placeholder="개인은 공산품으로 입력하세요">

								</div>
							</div>
						</div>
                    </div>
                    <!--//휴대폰 번호-->


				  <div class="mb-20">
						<div class="table-flex">
							<p class="input_title impo">로그인 ID(사용할 ID)</p>
							<div class="w100 table-flex flex">
							<input type="text" class="index_input01 felxPut" name="C_ID"  id="C_ID" placeholder="로그인 ID 설정" >
                            <input type="button" value="중복확인" id="check_id" class="button012">
							</div>
                   		</div>
					</div>

				   <!--password-->
                   <div class="mb-20">
						 <div class="table-flex">
							<p class="input_title impo">비밀번호</p>
							<div class="w100"><input autocomplete="off" type="Password" class="index_input01" name="C_PASS" id="C_PASS"></div>
						</div>
						<span class="join_alert">비밀번호는 8자이상 20자 미만 으로 입력해주세요</span>
				   </div>
                    <!--//password-->

                    <!--password check-->
                   <div class="mb-20">
						<div class="table-flex">
							<p class="input_title impo">비밀번호 확인</p>
							<div class="w100"><input type="Password" class="index_input01" name="C_PASS2" id="C_PASS2"></div>
						</div>
                   </div>
                    <!--//password check-->


                    <!--생년월일-->
                   <!-- <div class="mb-20">
                        <div class="table-flex">
                            <p class="input_title">생년월일</p>
							<div class="w100 flex">


                                <select class="phone_select" name="C_BIRTH1" id="C_BIRTH1" >
                                    <option value="" >년 선택</option>
                                    <?for ($i=date("Y")-80; $i <date("Y") ; $i++) {
                                        echo "<option>$i</option>";
                                    }?>
                                </select>
                                &nbsp;&nbsp;&nbsp;
                                <select class="phone_select"  name="C_BIRTH2" id="C_BIRTH2" >
                                    <option value="">월 선택</option>
                                    <?for ($i=1; $i <13 ; $i++) {
                                        if($i<10)$i="0".$i;
                                        echo "<option>$i</option>";
                                    }?>
                                </select>
                                &nbsp;&nbsp;&nbsp;
                                <select class="phone_select"  name="C_BIRTH3" id="C_BIRTH3" >
                                    <option value="">일 선택</option>
                                    <?for ($i=1; $i <32 ; $i++) {
                                        if($i<10)$i="0".$i;
                                        echo "<option>$i</option>";
                                    }?>
                                </select>

							</div>

                        </div>
                    </div> -->
                    <!--//생년월일-->


					<div class="mb-20">
						<div class="table-flex">
							<p class="input_title impo">은행명(주의)</p>
							<div class="w100">
								<select name="C_BANK" id="C_BANK" class="phone_select  required" hname="은행명">
									<option value="">선택</option>
									<option <?=$json_balance['C_BANK'] == "산업은행" ? " selected " : " "?> value="산업은행">산업은행</option>
									<option <?=$json_balance['C_BANK'] == "기업은행" ? " selected " : " "?> value="기업은행">기업은행</option>
									<option <?=$json_balance['C_BANK'] == "KB국민은행" ? " selected " : " "?> value="KB국민은행">KB국민은행</option>
									<option <?=$json_balance['C_BANK'] == "수협은행" ? " selected " : " "?> value="수협은행">수협은행</option>
									<option <?=$json_balance['C_BANK'] == "NH농협은행" ? " selected " : " "?> value="NH농협은행">NH농협은행</option>
									<option <?=$json_balance['C_BANK'] == "단위농협" ? " selected " : " "?> value="단위농협">단위농협</option>
									<option <?=$json_balance['C_BANK'] == "우리은행" ? " selected " : " "?> value="우리은행">우리은행</option>
									<option <?=$json_balance['C_BANK'] == "SC제일은행" ? " selected " : " "?> value="SC제일은행">SC제일은행</option>
									<option <?=$json_balance['C_BANK'] == "한국씨티" ? " selected " : " "?> value="한국씨티">한국씨티</option>
									<option <?=$json_balance['C_BANK'] == "대구은행" ? " selected " : " "?> value="대구은행">대구은행</option>
									<option <?=$json_balance['C_BANK'] == "부산은행" ? " selected " : " "?> value="부산은행">부산은행</option>
									<option <?=$json_balance['C_BANK'] == "광주은행" ? " selected " : " "?> value="광주은행">광주은행</option>
									<option <?=$json_balance['C_BANK'] == "제주은행" ? " selected " : " "?> value="제주은행">제주은행</option>
									<option <?=$json_balance['C_BANK'] == "전북은행" ? " selected " : " "?> value="전북은행">전북은행</option>
									<option <?=$json_balance['C_BANK'] == "경남은행" ? " selected " : " "?> value="경남은행">경남은행</option>
									<option <?=$json_balance['C_BANK'] == "새마을금고중앙회" ? " selected " : " "?> value="새마을금고중앙회">새마을금고중앙회</option>
									<option <?=$json_balance['C_BANK'] == "신협중앙회" ? " selected " : " "?> value="신협중앙회">신협중앙회</option>
									<option <?=$json_balance['C_BANK'] == "상호저축은행중앙회" ? " selected " : " "?> value="상호저축은행중앙회">상호저축은행중앙회</option>
									<option <?=$json_balance['C_BANK'] == "미래에셋대우" ? " selected " : " "?> value="미래에셋대우">미래에셋대우</option>
									<option <?=$json_balance['C_BANK'] == "산림조합중앙회" ? " selected " : " "?> value="산림조합중앙회">산림조합중앙회</option>
									<option <?=$json_balance['C_BANK'] == "우체국" ? " selected " : " "?> value="우체국">우체국</option>
									<option <?=$json_balance['C_BANK'] == "하나은행" ? " selected " : " "?> value="하나은행">하나은행</option>
									<option <?=$json_balance['C_BANK'] == "신한은행" ? " selected " : " "?> value="신한은행">신한은행</option>
									<option <?=$json_balance['C_BANK'] == "케이뱅크" ? " selected " : " "?> value="케이뱅크">케이뱅크</option>
									<option <?=$json_balance['C_BANK'] == "카카오뱅크" ? " selected " : " "?> value="카카오뱅크">카카오뱅크</option>
									<option <?=$json_balance['C_BANK'] == "토스뱅크" ? " selected " : " "?> value="토스뱅크">토스뱅크</option>
									<option <?=$json_balance['C_BANK'] == "유안타증권" ? " selected " : " "?> value="유안타증권">유안타증권</option>
									<option <?=$json_balance['C_BANK'] == "신한금융투자" ? " selected " : " "?> value="신한금융투자">신한금융투자</option>

								</select>
							</div>
						</div>
					</div>

					<div class="mb-20">
						<div class="table-flex">
							<p class="input_title impo">계좌번호</p>
							<div class="w100"><input type="number" name="C_BANKNUM" id="C_BANKNUM" value="<?=$json_balance['C_BANKNUM']?>" placeholder="계좌번호를 주의하여 입력해주세요" class="index_input01 numric" value="" onkeyup="  $(this).val($(this).val().replace(/[^0-9]/g, ""));"></div>
						</div>
					</div>
					<div class="mb-20">
						<div class="table-flex">
							<p class="input_title">계좌주명</p>
							 <div class="flex w100">
								 <input type="text" name="C_BANKNAME" id="C_BANKNAME" value="<?=$s_name?>" placeholder="" class="index_input01" style="background-color:#efefef;" >
								 <!-- <input type="button" value="계좌인증" id="veri" class="button012"> -->
							 </div>
						</div>
					</div>
                    <!--address-->


					<div class="mb-20">
						<div class="table-flex">
							<p class="input_title">이체수수료</p>
							<div class="w100 table-flex flex">
							<input type="text" class="index_input01" readonly value="<?=$json_balance["c_sendfee"]?>" readonly>
							</div>
                   		</div>
					</div>


                </div>

				<div class="sp30 pc_hide"></div>
				<div class="sp50 m_hide"></div>
				<div class="border-line"></div>
				<div class="sp50 m_hide"></div>
				<div class="sp30 pc_hide"></div>


				<div class="incont_box">
					<div class="chk-agree">
						<input type="checkbox" name="agree1" id="agree1" class="checkbox check-all">
						<label for="agree1">
						</label>
						<label for="agree1" class="agree-txt1" style="font-weight: 700;">
							다음 약관에 모두 동의합니다.
						</label>
					</div>

				<div class="sp10"></div>

				<div class="chk-agree02 w100">
						<input type="checkbox" name="c_agree1" id="c_agree1" value="1" class="checkbox ab">
						<label for="c_agree1">
						</label>
						<div class="m-agreeBox">
							<label for="c_agree1" class="agree-txt1">
								ICOPAY 이용약관 및 특약 동의
							</label>
							<p class="pop-open" id="Ag01Up">[보기]</p>
						</div>
				</div>

				<div class="sp10"></div>

				<div class="chk-agree02 w100">
						<input type="checkbox" name="c_agree2" id="c_agree2" value="1" class="checkbox ab">
						<label for="c_agree2">
						</label>
						<div class="m-agreeBox">
							<label for="c_agree2" class="agree-txt1">
								개인정보 취급처리방침에 대한 안내
							</label>
							<p class="pop-open" id="Ag02Up">[보기]</p>
						</div>
				</div>

				<div class="sp10"></div>

				<div class="chk-agree02 w100">
						<input type="checkbox" name="c_agree3" id="c_agree3" value="1" class="checkbox ab">
						<label for="c_agree3">
						</label>
						<div class="m-agreeBox">
							<label for="c_agree3" class="agree-txt1">
								만 14세 이상입니다.
							</label>
						</div>
					</div>
			</div>

				<div class="sp50"></div>

                <div class="incont_box">
                    <input type="button" class="button01" style="" value="<?=$join_26?>" onclick="signup_ok()">
					<div class="sp10"></div>
                    <input type="button" class="btn_bg" style="" value="<?=$join_27?>" onclick="location.href='./login.php'">
                </div>

                <div class="sp50"></div>

            </div>
			<!--login_item-->

        </div>
		<!-- //정보입력 폼 -->


	</div>
    </form>
	<!-- 컨텐츠 종료 -->

</div>




<div id="pop-up06" class="pop-up2">
    <div class="popTop">
        <h1 class="tit">대리점등록</h1>
        <img src="../img/closeW.png" class="popclose" />
    </div>
	<div class="inArea-scroll">
		<!--inArea-->
		<div class="inArea">
			<div class="item01">
				<p class="tit">대리점명 / 대표자명 / 휴대폰번호 등으로 조회하실 수 있습니다.</p>
				<div class="form">
					<p class="t1">대리점명</p>
					<div class="input-form">
						<input type="text" name="recom1_t" class="recom" id="recom1_t" valid.type="1" placeholder="대리점명을 입력하세요.">
						<span class="searchBt" valid.type="1">검색</span>
					</div>
				</div>
				<div class="sp10"></div>
				<div class="form">
					<p class="t1">대표자명</p>
					<div class="input-form">
						<input type="text" name="recom2_t" class="recom" id="recom2_t" valid.type="2" value="<?=$user_id?>" placeholder="대표자명을 입력하세요.">
						<span class="searchBt" valid.type="2">검색</span>
					</div>
				</div>
				<div class="sp10"></div>
				<div class="form">
					<p class="t1">휴대폰번호</p>
					<div class="input-form">
						<input type="number" name="recom3_t" class="recom" id="recom3_t" valid.type="3" value="<?=$user_id?>" placeholder="대리점 휴대폰번호를 입력하세요.">
						<span class="searchBt" valid.type="3">검색</span>
					</div>
				</div>
			</div>
		</div>
		<!--//inArea-->

		<!--inArea-list-->
		<div class="inArea-list">
			<div class="item01">
				<!-- <p class="tit">Total : <span>0</span>건</p> -->
				<div class="userlist">
					<ul class="listHead">
						<li style="width:50%;" id="tDiv">대리점명</li>
                        <li style="width:50%;">휴대폰번호</li>
					</ul>
					<div class="listbody">
						<table id="rList">

						</table>
					</div>
				</div>
			</div>
		</div>
		<!--//inArea-list-->
	</div>
</div>
<div class="pop_bg"></div>


<!-- 이용약관 -->
<div id="pop-upAg01" class="pop-up2">
    <div class="popTop">
        <h1 class="tit">ICOPAY 간편결제 이용약관 및 특약</h1>
        <img src="../img/closeW.png" class="popclose" />
    </div>
	<div class="inArea-scroll">

			<p class="pop-inTit">간편결제 가맹점 솔루션 이용약관 및 특약</p>

					<div class="trams-box2">
						전자상거래(인터넷사이버몰) 표준약관<br>


						표준약관 제10023호<br>
						(2015. 6. 26. 개정)<br>
						<br><br>


						제1조(목적) 이 약관은 Icopay 회사(전자상거래 사업자)가 운영하는 Icopay 몰(이하 “몰”이라 한다)에서 제공하는 인터넷 관련 서비스(이하 “서비스”라 한다)를 이용함에 있어 사이버 몰과 이용자의 권리․의무 및 책임사항을 규정함을 목적으로 합니다.<br><br>

						  ※「PC통신, 무선 등을 이용하는 전자상거래에 대해서도 그 성질에 반하지 않는 한 이 약관을 준용합니다.」<br><br>

						<span>제2조(정의)</span><br><br>

						  ① “몰”이란 Icopay 회사가 재화 또는 용역(이하 “재화 등”이라 함)을 이용자에게 제공하기 위하여 컴퓨터 등 정보통신설비를 이용하여 재화 등을 거래할 수 있도록 설정한 가상의 영업장을 말하며, 아울러 사이버몰을 운영하는 사업자의 의미로도 사용합니다.<br><br>

						  ② “이용자”란 “몰”에 접속하여 이 약관에 따라 “몰”이 제공하는 서비스를 받는 회원 및 비회원을 말합니다.<br><br>

						  ③ ‘회원’이라 함은 “몰”에 회원등록을 한 자로서, 계속적으로 “몰”이 제공하는 서비스를 이용할 수 있는 자를 말합니다.<br><br>

						  ④ ‘비회원’이라 함은 회원에 가입하지 않고 “몰”이 제공하는 서비스를 이용하는 자를 말합니다.<br><br>

						<span>제3조 (약관 등의 명시와 설명 및 개정)</span><br><br>

						  ① “몰”은 이 약관의 내용과 상호 및 대표자 성명, 영업소 소재지 주소(소비자의 불만을 처리할 수 있는 곳의 주소를 포함), 전화번호․모사전송번호․전자우편주소, 사업자등록번호, 통신판매업 신고번호, 개인정보관리책임자등을 이용자가 쉽게 알 수 있도록 00 사이버몰의 초기 서비스화면(전면)에 게시합니다. 다만, 약관의 내용은 이용자가 연결화면을 통하여 볼 수 있도록 할 수 있습니다.<br><br>

						  ② “몰은 이용자가 약관에 동의하기에 앞서 약관에 정하여져 있는 내용 중 청약철회․배송책임․환불조건 등과 같은 중요한 내용을 이용자가 이해할 수 있도록 별도의 연결화면 또는 팝업화면 등을 제공하여 이용자의 확인을 구하여야 합니다.<br><br>

						  ③ “몰”은 「전자상거래 등에서의 소비자보호에 관한 법률」, 「약관의 규제에 관한 법률」, 「전자문서 및 전자거래기본법」, 「전자금융거래법」, 「전자서명법」, 「정보통신망 이용촉진 및 정보보호 등에 관한 법률」, 「방문판매 등에 관한 법률」, 「소비자기본법」 등 관련 법을 위배하지 않는 범위에서 이 약관을 개정할 수 있습니다.<br><br>

						  ④ “몰”이 약관을 개정할 경우에는 적용일자 및 개정사유를 명시하여 현행약관과 함께 몰의 초기화면에 그 적용일자 7일 이전부터 적용일자 전일까지 공지합니다. 다만, 이용자에게 불리하게 약관내용을 변경하는 경우에는 최소한 30일 이상의 사전 유예기간을 두고 공지합니다.  이 경우 "몰“은 개정 전 내용과 개정 후 내용을 명확하게 비교하여 이용자가 알기 쉽도록 표시합니다. <br><br>

						  ⑤ “몰”이 약관을 개정할 경우에는 그 개정약관은 그 적용일자 이후에 체결되는 계약에만 적용되고 그 이전에 이미 체결된 계약에 대해서는 개정 전의 약관조항이 그대로 적용됩니다. 다만 이미 계약을 체결한 이용자가 개정약관 조항의 적용을 받기를 원하는 뜻을 제3항에 의한 개정약관의 공지기간 내에 “몰”에 송신하여 “몰”의 동의를 받은 경우에는 개정약관 조항이 적용됩니다.<br><br>

						  ⑥ 이 약관에서 정하지 아니한 사항과 이 약관의 해석에 관하여는 전자상거래 등에서의 소비자보호에 관한 법률, 약관의 규제 등에 관한 법률, 공정거래위원회가 정하는 전자상거래 등에서의 소비자 보호지침 및 관계법령 또는 상관례에 따릅니다.<br><br>

						<span>제4조(서비스의 제공 및 변경)</span><br><br>

						  ① “몰”은 다음과 같은 업무를 수행합니다.<br><br>

							1. 재화 또는 용역에 대한 정보 제공 및 구매계약의 체결<br><br>
							2. 구매계약이 체결된 재화 또는 용역의 배송<br><br>
							3. 기타 “몰”이 정하는 업무<br><br>

						  ② “몰”은 재화 또는 용역의 품절 또는 기술적 사양의 변경 등의 경우에는 장차 체결되는 계약에 의해 제공할 재화 또는 용역의 내용을 변경할 수 있습니다. 이 경우에는 변경된 재화 또는 용역의 내용 및 제공일자를 명시하여 현재의 재화 또는 용역의 내용을 게시한 곳에 즉시 공지합니다.<br><br>

						  ③ “몰”이 제공하기로 이용자와 계약을 체결한 서비스의 내용을 재화등의 품절 또는 기술적 사양의 변경 등의 사유로 변경할 경우에는 그 사유를 이용자에게 통지 가능한 주소로 즉시 통지합니다.<br><br>

						  ④ 전항의 경우 “몰”은 이로 인하여 이용자가 입은 손해를 배상합니다. 다만, “몰”이 고의 또는 과실이 없음을 입증하는 경우에는 그러하지 아니합니다.<br><br>

						<span>제5조(서비스의 중단)</span><br><br>

						  ① “몰”은 컴퓨터 등 정보통신설비의 보수점검․교체 및 고장, 통신의 두절 등의 사유가 발생한 경우에는 서비스의 제공을 일시적으로 중단할 수 있습니다.<br><br>

						  ② “몰”은 제1항의 사유로 서비스의 제공이 일시적으로 중단됨으로 인하여 이용자 또는 제3자가 입은 손해에 대하여 배상합니다. 단, “몰”이 고의 또는 과실이 없음을 입증하는 경우에는 그러하지 아니합니다.<br><br>

						  ③ 사업종목의 전환, 사업의 포기, 업체 간의 통합 등의 이유로 서비스를 제공할 수 없게 되는 경우에는 “몰”은 제8조에 정한 방법으로 이용자에게 통지하고 당초 “몰”에서 제시한 조건에 따라 소비자에게 보상합니다. 다만, “몰”이 보상기준 등을 고지하지 아니한 경우에는 이용자들의 마일리지 또는 적립금 등을 “몰”에서 통용되는 통화가치에 상응하는 현물 또는 현금으로 이용자에게 지급합니다.<br><br>

						<span>제6조(회원가입)</span><br><br>

						  ① 이용자는 “몰”이 정한 가입 양식에 따라 회원정보를 기입한 후 이 약관에 동의한다는 의사표시를 함으로서 회원가입을 신청합니다.<br><br>

						  ② “몰”은 제1항과 같이 회원으로 가입할 것을 신청한 이용자 중 다음 각 호에 해당하지 않는 한 회원으로 등록합니다.<br><br>

							1. 가입신청자가 이 약관 제7조제3항에 의하여 이전에 회원자격을 상실한 적이 있는 경우, 다만 제7조제3항에 의한 회원자격 상실 후 3년이 경과한 자로서 “몰”의 회원재가입 승낙을 얻은 경우에는 예외로 한다.<br>
							2. 등록 내용에 허위, 기재누락, 오기가 있는 경우<br><br>
							3. 기타 회원으로 등록하는 것이 “몰”의 기술상 현저히 지장이 있다고 판단되는 경우<br><br>

						  ③ 회원가입계약의 성립 시기는 “몰”의 승낙이 회원에게 도달한 시점으로 합니다.<br><br>

						  ④ 회원은 회원가입 시 등록한 사항에 변경이 있는 경우, 상당한 기간 이내에 “몰”에 대하여 회원정보 수정 등의 방법으로 그 변경사항을 알려야 합니다.<br><br>

						<span>제7조(회원 탈퇴 및 자격 상실 등)</span><br><br>

						  ① 회원은 “몰”에 언제든지 탈퇴를 요청할 수 있으며 “몰”은 즉시 회원탈퇴를 처리합니다.<br><br>

						  ② 회원이 다음 각 호의 사유에 해당하는 경우, “몰”은 회원자격을 제한 및 정지시킬 수 있습니다.<br><br>

							1. 가입 신청 시에 허위 내용을 등록한 경우<br><br>
							2. “몰”을 이용하여 구입한 재화 등의 대금, 기타 “몰”이용에 관련하여 회원이 부담하는 채무를 기일에 지급하지 않는 경우<br><br>
							3. 다른 사람의 “몰” 이용을 방해하거나 그 정보를 도용하는 등 전자상거래 질서를 위협하는 경우<br><br>
							4. “몰”을 이용하여 법령 또는 이 약관이 금지하거나 공서양속에 반하는 행위를 하는 경우<br><br>

						  ③ “몰”이 회원 자격을 제한․정지 시킨 후, 동일한 행위가 2회 이상 반복되거나 30일 이내에 그 사유가 시정되지 아니하는 경우 “몰”은 회원자격을 상실시킬 수 있습니다.<br><br>

						  ④ “몰”이 회원자격을 상실시키는 경우에는 회원등록을 말소합니다. 이 경우 회원에게 이를 통지하고, 회원등록 말소 전에 최소한 30일 이상의 기간을 정하여 소명할 기회를 부여합니다.<br><br>

						<span>제8조(회원에 대한 통지)</span><br><br>

						  ① “몰”이 회원에 대한 통지를 하는 경우, 회원이 “몰”과 미리 약정하여 지정한 전자우편 주소로 할 수 있습니다.<br><br>

						  ② “몰”은 불특정다수 회원에 대한 통지의 경우 1주일이상 “몰” 게시판에 게시함으로서 개별 통지에 갈음할 수 있습니다. 다만, 회원 본인의 거래와 관련하여 중대한 영향을 미치는 사항에 대하여는 개별통지를 합니다.<br><br>

						<span>제9조(구매신청 및 개인정보 제공 동의 등)</span><br><br>

						  ① “몰”이용자는 “몰”상에서 다음 또는 이와 유사한 방법에 의하여 구매를 신청하며, “몰”은 이용자가 구매신청을 함에 있어서 다음의 각 내용을 알기 쉽게 제공하여야 합니다. <br><br>
							  1. 재화 등의 검색 및 선택<br><br>
							  2. 받는 사람의 성명, 주소, 전화번호, 전자우편주소(또는 이동전화번호) 등의 입력<br><br>
							  3. 약관내용, 청약철회권이 제한되는 서비스, 배송료․설치비 등의 비용부담과 관련한 내용에 대한 확인<br><br>
							  4. 이 약관에 동의하고 위 3.호의 사항을 확인하거나 거부하는 표시<br><br>
								 (예, 마우스 클릭)<br><br>
							  5. 재화등의 구매신청 및 이에 관한 확인 또는 “몰”의 확인에 대한 동의<br><br>
							  6. 결제방법의 선택<br><br>

						  ② “몰”이 제3자에게 구매자 개인정보를 제공할 필요가 있는 경우 1) 개인정보를 제공받는 자, 2)개인정보를 제공받는 자의 개인정보 이용목적, 3) 제공하는 개인정보의 항목, 4) 개인정보를 제공받는 자의 개인정보 보유 및 이용기간을 구매자에게 알리고 동의를 받아야 합니다. (동의를 받은 사항이 변경되는 경우에도 같습니다.)<br><br>


						  ③ “몰”이 제3자에게 구매자의 개인정보를 취급할 수 있도록 업무를 위탁하는 경우에는 1) 개인정보 취급위탁을 받는 자, 2) 개인정보 취급위탁을 하는 업무의 내용을 구매자에게 알리고 동의를 받아야 합니다. (동의를 받은 사항이 변경되는 경우에도 같습니다.) 다만, 서비스제공에 관한 계약이행을 위해 필요하고 구매자의 편의증진과 관련된 경우에는 「정보통신망 이용촉진 및 정보보호 등에 관한 법률」에서 정하고 있는 방법으로 개인정보 취급방침을 통해 알림으로써 고지절차와 동의절차를 거치지 않아도 됩니다.<br><br>


						<span>제10조 (계약의 성립)</span><br><br>

						  ①  “몰”은 제9조와 같은 구매신청에 대하여 다음 각 호에 해당하면 승낙하지 않을 수 있습니다. 다만, 미성년자와 계약을 체결하는 경우에는 법정대리인의 동의를 얻지 못하면 미성년자 본인 또는 법정대리인이 계약을 취소할 수 있다는 내용을 고지하여야 합니다.<br><br>

							1. 신청 내용에 허위, 기재누락, 오기가 있는 경우<br><br>
							2. 미성년자가 담배, 주류 등 청소년보호법에서 금지하는 재화 및 용역을 구매하는 경우<br><br>
							3. 기타 구매신청에 승낙하는 것이 “몰” 기술상 현저히 지장이 있다고 판단하는 경우<br><br>

						  ② “몰”의 승낙이 제12조제1항의 수신확인통지형태로 이용자에게 도달한 시점에 계약이 성립한 것으로 봅니다.<br><br>

						  ③ “몰”의 승낙의 의사표시에는 이용자의 구매 신청에 대한 확인 및 판매가능 여부, 구매신청의 정정 취소 등에 관한 정보 등을 포함하여야 합니다.<br><br>

						<span>제11조(지급방법) “몰”에서 구매한 재화 또는 용역에 대한 대금지급방법은 다음 각 호의 방법중 가용한 방법으로 할 수 있습니다. 단, “몰”은 이용자의 지급방법에 대하여 재화 등의 대금에 어떠한 명목의 수수료도  추가하여 징수할 수 없습니다.</span><br><br>

							1. 폰뱅킹, 인터넷뱅킹, 메일 뱅킹 등의 각종 계좌이체 <br><br>
							2. 선불카드, 직불카드, 신용카드 등의 각종 카드 결제<br><br>
							3. 온라인무통장입금<br><br>
							4. 전자화폐에 의한 결제<br><br>
							5. 수령 시 대금지급<br><br>
							6. 마일리지 등 “몰”이 지급한 포인트에 의한 결제<br><br>
							7. “몰”과 계약을 맺었거나 “몰”이 인정한 상품권에 의한 결제  <br><br>
							8. 기타 전자적 지급 방법에 의한 대금 지급 등<br><br>

						<span>제12조(수신확인통지․구매신청 변경 및 취소)</span><br><br>

						  ① “몰”은 이용자의 구매신청이 있는 경우 이용자에게 수신확인통지를 합니다.<br><br>

						  ② 수신확인통지를 받은 이용자는 의사표시의 불일치 등이 있는 경우에는 수신확인통지를 받은 후 즉시 구매신청 변경 및 취소를 요청할 수 있고 “몰”은 배송 전에 이용자의 요청이 있는 경우에는 지체 없이 그 요청에 따라 처리하여야 합니다. 다만 이미 대금을 지불한 경우에는 제15조의 청약철회 등에 관한 규정에 따릅니다.<br><br>

						<span>제13조(재화 등의 공급)</span><br><br>

						  ① “몰”은 이용자와 재화 등의 공급시기에 관하여 별도의 약정이 없는 이상, 이용자가 청약을 한 날부터 7일 이내에 재화 등을 배송할 수 있도록 주문제작, 포장 등 기타의 필요한 조치를 취합니다. 다만, “몰”이 이미 재화 등의 대금의 전부 또는 일부를 받은 경우에는 대금의 전부 또는 일부를 받은 날부터 3영업일 이내에 조치를 취합니다.  이때 “몰”은 이용자가 재화 등의 공급 절차 및 진행 사항을 확인할 수 있도록 적절한 조치를 합니다.<br><br>

						  ② “몰”은 이용자가 구매한 재화에 대해 배송수단, 수단별 배송비용 부담자, 수단별 배송기간 등을 명시합니다. 만약 “몰”이 약정 배송기간을 초과한 경우에는 그로 인한 이용자의 손해를 배상하여야 합니다. 다만 “몰”이 고의․과실이 없음을 입증한 경우에는 그러하지 아니합니다.<br><br>

						<span>제14조(환급) “몰”은 이용자가 구매신청한 재화 등이 품절 등의 사유로 인도 또는 제공을 할 수 없을 때에는 지체 없이 그 사유를 이용자에게 통지하고 사전에 재화 등의 대금을 받은 경우에는 대금을 받은 날부터 3영업일 이내에 환급하거나 환급에 필요한 조치를 취합니다.</span><br><br>

						<span>제15조(청약철회 등)</span><br><br>

						  ① “몰”과 재화등의 구매에 관한 계약을 체결한 이용자는 「전자상거래 등에서의 소비자보호에 관한 법률」 제13조 제2항에 따른 계약내용에 관한 서면을 받은 날(그 서면을 받은 때보다 재화 등의 공급이 늦게 이루어진 경우에는 재화 등을 공급받거나 재화 등의 공급이 시작된 날을 말합니다)부터 7일 이내에는 청약의 철회를 할 수 있습니다. 다만, 청약철회에 관하여 「전자상거래 등에서의 소비자보호에 관한 법률」에 달리 정함이 있는 경우에는 동 법 규정에 따릅니다. <br><br>

						  ② 이용자는 재화 등을 배송 받은 경우 다음 각 호의 1에 해당하는 경우에는 반품 및 교환을 할 수 없습니다.<br><br>

							1. 이용자에게 책임 있는 사유로 재화 등이 멸실 또는 훼손된 경우(다만, 재화 등의 내용을 확인하기 위하여 포장 등을 훼손한 경우에는 청약철회를 할 수 있습니다)<br><br>
							2. 이용자의 사용 또는 일부 소비에 의하여 재화 등의 가치가 현저히 감소한 경우<br><br>
							3. 시간의 경과에 의하여 재판매가 곤란할 정도로 재화등의 가치가 현저히 감소한 경우<br><br>
							4. 같은 성능을 지닌 재화 등으로 복제가 가능한 경우 그 원본인 재화 등의 포장을 훼손한 경우<br><br>

						  ③ 제2항제2호 내지 제4호의 경우에 “몰”이 사전에 청약철회 등이 제한되는 사실을 소비자가 쉽게 알 수 있는 곳에 명기하거나 시용상품을 제공하는 등의 조치를 하지 않았다면 이용자의 청약철회 등이 제한되지 않습니다.<br><br>

						  ④ 이용자는 제1항 및 제2항의 규정에 불구하고 재화 등의 내용이 표시·광고 내용과 다르거나 계약내용과 다르게 이행된 때에는 당해 재화 등을 공급받은 날부터 3월 이내, 그 사실을 안 날 또는 알 수 있었던 날부터 30일 이내에 청약철회 등을 할 수 있습니다.<br><br>

						<span>제16조(청약철회 등의 효과)</span><br><br>

						  ① “몰”은 이용자로부터 재화 등을 반환받은 경우 3영업일 이내에 이미 지급받은 재화 등의 대금을 환급합니다. 이 경우 “몰”이 이용자에게 재화등의 환급을 지연한때에는 그 지연기간에 대하여 「전자상거래 등에서의 소비자보호에 관한 법률 시행령」제21조의2에서 정하는 지연이자율을 곱하여 산정한 지연이자를 지급합니다.<br><br>

						  ② “몰”은 위 대금을 환급함에 있어서 이용자가 신용카드 또는 전자화폐 등의 결제수단으로 재화 등의 대금을 지급한 때에는 지체 없이 당해 결제수단을 제공한 사업자로 하여금 재화 등의 대금의 청구를 정지 또는 취소하도록 요청합니다.<br><br>

						  ③ 청약철회 등의 경우 공급받은 재화 등의 반환에 필요한 비용은 이용자가 부담합니다. “몰”은 이용자에게 청약철회 등을 이유로 위약금 또는 손해배상을 청구하지 않습니다. 다만 재화 등의 내용이 표시·광고 내용과 다르거나 계약내용과 다르게 이행되어 청약철회 등을 하는 경우 재화 등의 반환에 필요한 비용은 “몰”이 부담합니다.<br><br>

						  ④ 이용자가 재화 등을 제공받을 때 발송비를 부담한 경우에 “몰”은 청약철회 시 그 비용을  누가 부담하는지를 이용자가 알기 쉽도록 명확하게 표시합니다.<br><br>

						<span>제17조(개인정보보호)</span><br><br>

						  ① “몰”은 이용자의 개인정보 수집시 서비스제공을 위하여 필요한 범위에서 최소한의 개인정보를 수집합니다. <br><br>

						  ② “몰”은 회원가입시 구매계약이행에 필요한 정보를 미리 수집하지 않습니다. 다만, 관련 법령상 의무이행을 위하여 구매계약 이전에 본인확인이 필요한 경우로서 최소한의 특정 개인정보를 수집하는 경우에는 그러하지 아니합니다.<br><br>

						  ③ “몰”은 이용자의 개인정보를 수집·이용하는 때에는 당해 이용자에게 그 목적을 고지하고 동의를 받습니다. <br><br>

						  ④ “몰”은 수집된 개인정보를 목적외의 용도로 이용할 수 없으며, 새로운 이용목적이 발생한 경우 또는 제3자에게 제공하는 경우에는 이용·제공단계에서 당해 이용자에게 그 목적을 고지하고 동의를 받습니다. 다만, 관련 법령에 달리 정함이 있는 경우에는 예외로 합니다.<br><br>

						  ⑤ “몰”이 제2항과 제3항에 의해 이용자의 동의를 받아야 하는 경우에는 개인정보관리 책임자의 신원(소속, 성명 및 전화번호, 기타 연락처), 정보의 수집목적 및 이용목적, 제3자에 대한 정보제공 관련사항(제공받은자, 제공목적 및 제공할 정보의 내용) 등 「정보통신망 이용촉진 및 정보보호 등에 관한 법률」 제22조제2항이 규정한 사항을 미리 명시하거나 고지해야 하며 이용자는 언제든지 이 동의를 철회할 수 있습니다.<br><br>

						  ⑥ 이용자는 언제든지 “몰”이 가지고 있는 자신의 개인정보에 대해 열람 및 오류정정을 요구할 수 있으며 “몰”은 이에 대해 지체 없이 필요한 조치를 취할 의무를 집니다. 이용자가 오류의 정정을 요구한 경우에는 “몰”은 그 오류를 정정할 때까지 당해 개인정보를 이용하지 않습니다.<br><br>

						  ⑦ “몰”은 개인정보 보호를 위하여 이용자의 개인정보를 취급하는 자를  최소한으로 제한하여야 하며 신용카드, 은행계좌 등을 포함한 이용자의 개인정보의 분실, 도난, 유출, 동의 없는 제3자 제공, 변조 등으로 인한 이용자의 손해에 대하여 모든 책임을 집니다.<br><br>

						  ⑧ “몰” 또는 그로부터 개인정보를 제공받은 제3자는 개인정보의 수집목적 또는 제공받은 목적을 달성한 때에는 당해 개인정보를 지체 없이 파기합니다.<br><br>

						  ⑨ “몰”은 개인정보의 수집·이용·제공에 관한 동의 란을 미리 선택한 것으로 설정해두지 않습니다. 또한 개인정보의 수집·이용·제공에 관한 이용자의 동의거절시 제한되는 서비스를 구체적으로 명시하고, 필수수집항목이 아닌 개인정보의 수집·이용·제공에 관한 이용자의 동의 거절을 이유로 회원가입 등 서비스 제공을 제한하거나 거절하지 않습니다.<br><br>

						<span>제18조(“몰“의 의무)</span><br><br>

						  ① “몰”은 법령과 이 약관이 금지하거나 공서양속에 반하는 행위를 하지 않으며 이 약관이 정하는 바에 따라 지속적이고, 안정적으로 재화․용역을 제공하는데 최선을 다하여야 합니다.<br><br>

						  ② “몰”은 이용자가 안전하게 인터넷 서비스를 이용할 수 있도록 이용자의 개인정보(신용정보 포함)보호를 위한 보안 시스템을 갖추어야 합니다.<br><br>

						  ③ “몰”이 상품이나 용역에 대하여 「표시․광고의 공정화에 관한 법률」 제3조 소정의 부당한 표시․광고행위를 함으로써 이용자가 손해를 입은 때에는 이를 배상할 책임을 집니다.<br><br>

						  ④ “몰”은 이용자가 원하지 않는 영리목적의 광고성 전자우편을 발송하지 않습니다.<br><br>

						<span>제19조(회원의 ID 및 비밀번호에 대한 의무)</span><br><br>

						  ① 제17조의 경우를 제외한 ID와 비밀번호에 관한 관리책임은 회원에게 있습니다.<br><br>

						  ② 회원은 자신의 ID 및 비밀번호를 제3자에게 이용하게 해서는 안됩니다.<br><br>

						  ③ 회원이 자신의 ID 및 비밀번호를 도난당하거나 제3자가 사용하고 있음을 인지한 경우에는 바로 “몰”에 통보하고 “몰”의 안내가 있는 경우에는 그에 따라야 합니다.<br><br>

						<span>제20조(이용자의 의무) 이용자는 다음 행위를 하여서는 안 됩니다.</span><br><br>

							1. 신청 또는 변경시 허위 내용의 등록<br><br>
							2. 타인의 정보 도용<br><br>
							3. “몰”에 게시된 정보의 변경<br><br>
							4. “몰”이 정한 정보 이외의 정보(컴퓨터 프로그램 등) 등의 송신 또는 게시<br><br>
							5. “몰” 기타 제3자의 저작권 등 지적재산권에 대한 침해<br><br>
							6. “몰” 기타 제3자의 명예를 손상시키거나 업무를 방해하는 행위<br><br>
							7. 외설 또는 폭력적인 메시지, 화상, 음성, 기타 공서양속에 반하는 정보를 몰에 공개 또는 게시하는 행위<br><br>

						<span>제21조(연결“몰”과 피연결“몰” 간의 관계)</span><br><br>

						  ① 상위 “몰”과 하위 “몰”이 하이퍼링크(예: 하이퍼링크의 대상에는 문자, 그림 및 동화상 등이 포함됨)방식 등으로 연결된 경우, 전자를 연결 “몰”(웹 사이트)이라고 하고 후자를 피연결 “몰”(웹사이트)이라고 합니다.<br><br>

						  ② 연결“몰”은 피연결“몰”이 독자적으로 제공하는 재화 등에 의하여 이용자와 행하는 거래에 대해서 보증 책임을 지지 않는다는 뜻을 연결“몰”의 초기화면 또는 연결되는 시점의 팝업화면으로 명시한 경우에는 그 거래에 대한 보증 책임을 지지 않습니다.<br><br>

						<span>제22조(저작권의 귀속 및 이용제한)</span><br><br>

						  ① “몰“이 작성한 저작물에 대한 저작권 기타 지적재산권은 ”몰“에 귀속합니다.<br><br>

						  ② 이용자는 “몰”을 이용함으로써 얻은 정보 중 “몰”에게 지적재산권이 귀속된 정보를 “몰”의 사전 승낙 없이 복제, 송신, 출판, 배포, 방송 기타 방법에 의하여 영리목적으로 이용하거나 제3자에게 이용하게 하여서는 안됩니다.<br><br>

						  ③ “몰”은 약정에 따라 이용자에게 귀속된 저작권을 사용하는 경우 당해 이용자에게 통보하여야 합니다.<br><br>

						<span>제23조(분쟁해결)</span><br><br>

						  ① “몰”은 이용자가 제기하는 정당한 의견이나 불만을 반영하고 그 피해를 보상처리하기 위하여 피해보상처리기구를 설치․운영합니다.<br><br>

						  ② “몰”은 이용자로부터 제출되는 불만사항 및 의견은 우선적으로 그 사항을 처리합니다. 다만, 신속한 처리가 곤란한 경우에는 이용자에게 그 사유와 처리일정을 즉시 통보해 드립니다.<br><br>

						  ③ “몰”과 이용자 간에 발생한 전자상거래 분쟁과 관련하여 이용자의 피해구제신청이 있는 경우에는 공정거래위원회 또는 시·도대리점가 의뢰하는 분쟁조정기관의 조정에 따를 수 있습니다.<br><br>

 <span>"특약" </span><br><br>

                                                 <span>(주)온더라인에서 제공하는 전자지불대행서비스를 이용함에 있어 다음의 이 사항을 확약합니다. </span><br><br>

						  ① 결제 고객 및 서비스 가맹점(신청인)은 본 서비스를 이용하여 매출 누락 등 조세법 위반 시 위 계약은 자동 해지되며, 불법 업종 거래 발생 시 1. 정산대금 지급보류 2, 불법매출 직권취소(취소당일 취소 금 반환) 3, 해당 가맹점 즉시 해지(거래중지)조치와 모든 손해배상 및 민형사상 책임을 감수하겠습니다.<br><br>

						  ② 결제 고객 및 서비스 가맹점(신청인)은 전자지불대행서비스 불가 업종인 1. 유사투자 2, 유사수신 3, 금융다단계 4, 주식리딩(펀딩) 5, 가상자산(코인) 6, 현금융통(카드 깡) 7, 대출정보 8, 회원권 9, 분양권 등 이와 유사한 불완전 판매 일체에 행위를 하여서는 안되며 만약, 이런 행위가 적발될 경우 가맹점 즉시 해지(거래중지)조치와 모든 손해 민 형사상 책임을 감수하겠습니다.<br><br>

						  ③ 고객의 신용카드 취소 민원이 발생할 경우 당사는 고객요청에 의해 신용카드 결제에 대해 선취소를 원칙으로 하며, 결제 취소로 발생된 카드결제 정산 금 대해 가맹점은 즉시 반환 처리합니다. 즉시 반환이 안될 경우 해당 지사나 대리점에서 선 반환할 수 있으며 가맹점은 해당 지사나 대리점에 취소 시 발생된' 정산금을 즉시 변제합니다. 이때 발생될 수 있는 고객과의 취소관련 분쟁에 대해서는 당사는 관여하지 않습니다.<br><br>

					</div>

	</div>
</div>
<!-- //이용약관 -->

<!-- 개인정보취급처리방침 -->
<div id="pop-upAg02" class="pop-up2">
    <div class="popTop">
        <h1 class="tit">개인정보취급처리방침</h1>
        <img src="../img/closeW.png" class="popclose" />
    </div>
	<div class="inArea-scroll">

				<p class="pop-inTit">개인정보취급처리방침</p>

					<div class="trams-box2">
							<span>개인정보처리방침</span><br><br>

							<span>1. 개인정보의 수집·이용</span><br><br>
							가. 회사가 개인정보를 수집하는 목적은 이용자의 신분과 서비스 이용의사를 확인하여 최적화되고 맞춤화된 서비스를 제공하기 위함입니다. 회사는 최초 회원가입 시 서비스의 본질적 기능을 수행하기 위해 반드시 필요한 최소한의 정보만을 수집하고 있으며 회사가 제공하는 서비스 이용에 따른 대금결제, 물품배송 및 환불 등에 필요한 정보를 추가로 수집할 수 있습니다.<br><br>

							나. 회사는 개인정보를 수집·이용목적 이외에 다른 용도로 이를 이용하거나 이용자의 동의 없이 제3자에게 이를 제공하지 않습니다.<br><br>

							다. 회사는 다음과 같은 목적으로 개인정보를 수집하여 이용할 수 있습니다. 다만, 전자상거래 등에서의 소비자보호에 관한 법률, 국세기본법, 전자금융거래법, 특정 금융거래정보의 보고 및 이용 등에 관한 법률 등 관계법령에 따라 주민등록번호 및 은행계좌번호의 수집·보관이 불가피한 경우나, 휴대폰 소액결제 등 요금정산을 위하여 이동전화번호정보<br><br>

							<span>2. 개인정보 제3자 제공</span><br><br>

							가. 회사는 원칙적으로 이용자의 사전 동의를 받아 이용자들의 개인정보를 외부에 제공합니다. 다만, 아래의 경우에는 예외로 합니다.<br><br>
							1) 법령의 규정에 의거하거나, 수사, 조사 목적으로 법령에 정해진 절차와 방법에 따라 수사기관 및 감독당국의 요구가 있는 경우<br><br>
							2) 요금 정산을 위하여 필요한 경우
							3) 이용자 또는 제3자의 급박한 생명, 신체, 재산의 이익을 위하여 필요함에도 불구하고 동의를 받을 수 없는 경우<br><br>

							나. 회사는 원칙적으로 「개인정보의 수집·이용」에서 고지한 범위 내에서 개인정보를 이용하거나 제3자에게 제공하며, 동 범위를 초과하여 이용하거나 제3자에게 제공하지 않습니다. 다만, 아래의 경우에는 예외로 합니다.<br><br>
							1) 이용자들이 사전에 공개 또는 제3자 제공에 동의한 경우<br><br>
							2) 법령의 규정에 의거하거나, 수사, 조사 목적으로 법령에 정해진 절차와 방법에 따라 수사기관 및 감독당국의 요구가 있는 경우<br><br>
							다. 그 밖에 개인정보 제3자 제공이 필요한 경우에는 이용자의 동의를 얻는 등 적법한 절차를 통하여 제3자에게 개인정보를 제공할 수 있습니다. 회사는 이용자들의 거래 이행을 위하여 필요한 경우 이용자의 동의를 얻는 등 적법한 절차를 통하여 아래와 같이 개인정보를 제공할 수 있습니다.<br><br>
							※ 단, 관계법령의 규정에 의하여 보존할 필요가 있는 경우 해당 보유 기간에 따라 보유할 수 있습니다.<br><br>

							라. 이용자는 개인정보의 제3자 제공에 대하여 동의를 하지 않을 수 있고, 언제든지 제3자 제공 동의를 철회할 수 있습니다. 동의를 거부하시는 경우에도 회원가입서비스는 이용하실 수 있으나, 제 3자 제공에 기반한 관련 서비스의 이용/제공이 제한될 수 있습니다. 기타 개인정보 제3자 제공에 대한 변동사항은 공지 및 별도 통지를 할 예정입니다.<br><br>

							<span>3. 개인정보의 처리위탁</span><br><br>
							가. 회사는 원활하고 향상된 서비스를 위하여 개인정보 처리를 타인에게 위탁할 수 있습니다.이 경우 회사는 사전에 다음 각 호의 사항 모두를 이용자에게 미리 알리고 동의를 받습니다. 다음 각 호의 어느 하나의 사항이 변경되는 경우에도 같습니다.<br><br>
							1) 개인정보 처리위탁을 받는 자<br><br>
							2) 개인정보 처리위탁을 하는 업무의 내용<br><br>

							나. 회사는 정보통신서비스의 제공에 관한 계약을 이행하고 이용자 편의 증진 등을 위하여 필요한 경우 개인정보처리방침에 따라 가항 각 호의 사항을 공개함으로써 고지절차와 동의절차를 거치지 아니하고 개인정보 처리를 타인에게 위탁할 수 있습니다<br><br>

							다. 회사는 개인정보의 처리와 관련하여 아래와 같이 업무를 위탁하고 있으며, 관계법령에 따라 위탁 계약 시 개인정보가 안전하게 관리될 수 있도록 필요한 조치를 하고 있습니다. 회사는 위탁 계약 시 수탁자의 개인정보 보호조치 능력을 고려하고, 개인정보의 안전한 관리 및 파기 등 수탁자의 의무 이행 여부를 주기적으로 확인합니다. 또한 위탁처리하는 정보는 원활한 서비스를 제공하기 위하여 필요한 최소한의 정보에 국한됩니다.<br><br>

							<span>4. 이용자 개인정보의 보유 ： 이용기간 및 파기</span><br><br>
							회사는 이용자의 개인정보를 원칙적으로 고지 및 약정한 기간 동안 보유 및 이용하며 개인정보의 수집 및 이용목적이 달성되거나 이용자의 파기 요청이 있는 경우 지체 없이 파기합니다. 단, 다음의 정보에 대해서는 아래의 이유로 명시한 기간 동안 보존합니다<br><br>

							가. 관계법령 및 회사 방침에 의한 정보보유 사유<br><br>
							상법 등 관계법령의 규정에 의하여 보존할 필요가 있는 경우 법령에서 규정한 바에 따라 이용자의 개인정보를 보관하며 마케팅 등 다른 목적으로 이용하지 않습니다.<br><br>

							나. 수집된 개인정보의 보유·이용기간은 서비스이용계약체결(회원가입)시부터 서비스이용계약해지(탈퇴신청, 직권탈퇴 포함)입니다. 또한 동의 해지 시 회사는 이용자의 개인정보를 상기 명시한 정보보유 사유에 따라 일정 기간 저장하는 자료를 제외하고는 지체 없이 파기하며 개인정보처리가 제3자에게 위탁된 경우에는 수탁자에게도 파기하도록 지시합니다.<br><br>

							다. 2015년 8월 18일부터, 회사는 1년 동안 회사의 서비스를 이용하지 않은 이용자의 개인정보는 ‘정보통신망 이용촉진 및 정보보호등에 관한 법률 제29조’ 에 근거하여 이용자에게 사전통지하고 개인정보를 파기하거나 별도로 분리하여 저장 관리합니다. 이용자의 요청이 있을 경우에는 위 기간을 달리 정할 수 있습니다. 단, 통신비밀보호법, 전자상거래 등에서의 소비자보호에 관한 법률 등의 관계법령의 규정에 의하여 보존할 필요가 있는 경우 관계법령에서 규정한 일정한 기간 동안 이용자 개인정보를 보관합니다<br><br>

							라. 회사는 다항 기간 만료 30일 전까지 개인정보가 파기되거나 분리되어 저장·관리되는 사실과 기간 만료일 및 해당 개인정보의 항목을 공대리점항, 전자우편 등의 방법으로 이용자에게 알립니다. 이를 위해 이용자는 회사에 정확한 연락처 정보를 제공/수정하여야 합니다.<br><br>

							마. 파기방법<br>
							이용자의 개인정보는 수집 및 이용목적이 달성된 후에는 지체 없이 파기됩니다. 종이에 출력된 개인정보는 분쇄기로 분쇄하거나 소각 등을 통하여 파기하고, 전자적 파일형태로 저장된 개인정보는 기록을 재생할 수 없는 기술적 방법 또는 물리적 방법을 사용하여 파기합니다<br><br>

							<span>5. 스마트폰 앱 관리</span><br><br>
							스마트폰 앱을 통해 서비스 이용 시, 이용자에게 개인정보 수집·이용 동의를 받은 범위 내에서 단말기정보 등에 접근한다는 것을 고지하고 승인을 획득한 후 정보가 수집되거나 전송됩니다. 앱 상에서 이용자가 단말기 접근 권한을 허용하였다고 하여 허용권한과 관련된 모든 정보가 즉시 수집되거나 전송되는 것은 아닙니다.서비스 제공을 위하여 스마트폰 앱의 접근 권한을 필수 또는 선택적으로 이용자에게 요청하고 있으며, 단말기 내 "설정" 메뉴를 통하여 이용자가 직접 권한을 변경할 수 있습니다. 앱 권한에 대한 자세한 사항은 애플리케이션 스토어를 통해 확인하실 수 있습니다.<br><br>

							스마트폰 상에서 앱을 삭제하더라도 이용자의 회원계정은 유지되므로, 회원탈퇴를 원하실 경우 G마켓 PC 웹페이지 상에서 “회원탈퇴” 기능을 이용하시거나 고객센터(1566-5701)로 연락하여 주시기 바랍니다.<br><br>

							<span>6. 쿠키(Cookie)의 운용 및 거부</span><br><br>
							가. 쿠키의 사용 목적<br><br>
							1) 회사는 회사가 운영하는 인터넷 사이트에서 개인 맞춤 서비스를 제공하기 위해 이용 정보를 저장하는 ‘쿠키(cookie)’를 사용합니다. 쿠키는 웹사이트 서버가 이용자의 브라우저에게 전송하는 소량의 정보로서 이용자 컴퓨터의 하드디스크에 저장됩니다.<br><br>
							2) 회사는 쿠키의 사용을 통해서만 가능한 특정된 맞춤형 서비스를 제공할 수 있습니다.<br><br>
							3)회사는 회원을 식별하고 회원의 로그인 상태를 유지하기 위해 쿠키를 사용할 수 있습니다.<br><br>

							<span>7. 이용자의 권리</span><br><br>
							가. 이용자는 언제든지 지마켓 사이트의 “정보수정”을 통하여 회원님의 개인정보를 열람, 정정 처리하실 수 있으며, 전자우편 또는 서면으로 요청하신 경우 열람, 정정, 삭제처리 해드리겠습니다. 이용자의 개인정보가 제3자에게 제공되거나 처리위탁된 경우 이용자는 회사 또는 ‘제3자’/’수탁자’에게 파기를 요청할 수 있습니다. 단, 회원 아이디(ID), 성명, 주민등록번호, 외국인등록번호는 정정이 불가능하며, 개명으로 인한 성명 변경 및 행정상의 문제로 인한 주민(사업자)등록번호 변경은 예외적으로 허용 될 수 있습니다. 기타 법률에 따라 정정 또는 삭제가 금지되거나 제한되어 있는 경우에는 해당 처리가 제한될 수 있습니다. 또한 개인정보 오류에 대한 정정 요청한 경우에는 다른 법률에 따라 개인정보의 제공을 요청받는 경우가 아닌 한 정정을 완료하기 전까지 당해 개인정보를 이용 또는 제공하지 않습니다, 만약 잘못된 개인정보를 이미 제공한 경우에는 정정 처리 결과를 제 3자에게 통지하여 정정이 이루어지도록 하겠습니다.<br><br>

							나. 이용자는 언제든지 지마켓 사이트의 개인정보에 대하여 처리의 정지를 요구 할 수 있습니다. 다만 아래의 경우에 해당하는 경우 처리정지 요구를 거절할 수 있습니다.<br><br>
							1) 법률에 특별한 규정이 있거나 법령상 의무를 준수하기 위하여 불가피한 경우<br><br>
							2) 다른 사람의 생명·신체를 해할 우려가 있거나 다른 사람의 재산과 그 밖의 이익을 부당하게 침해할 우려가 있는 경우<br><br>
							3) 개인정보를 처리하지 아니하면 정보주체와 약정한 서비스를 제공하지 못하는 등 계약의 이행이 곤란한 경우로서 정보주체가 그 계약의 해지 의사를 명확하게 밝히지 아니한 경우<br><br>

							다. 회원가입 등을 통해 개인정보의 수집·이용·제공에 대해 회원님께서 동의하신 내용을 언제든지 철회할 수 있습니다. 동의철회는 회사 사이트 내 “회원 탈퇴 신청”을 클릭하거나 서면, 이메일 등으로 연락하시면 지체 없이 개인정보의 삭제 등 필요한 조치를 하겠습니다. 다만 법률 또는 약관의 규정에 따라 회사가 회원님의 개인정보를 보존하여야 하는 경우에는 해당 처리가 제한될 수 있습니다. 이 경우 회원님은 본인 식별을 위하여 반드시 회원아이디(ID)와 본인확인 식별정보를 밝히셔야 하며, 철회로 인해 서비스에 다소 제약이 있거나 일부 서비스를 이용하지 못하실 수 있습니다<br><br>

							<span>8. 이용자의 의무</span><br><br>
							이용자는 자신의 개인정보를 보호할 의무가 있으며, 회사의 귀책사유가 없이 ID, 비밀번호, 접근매체 등의 양도·대여·분실이나 로그인 상태에서 이석 등 이용자 본인의 부주의나 관계법령에 의한 보안조치로 차단할 수 없는 방법이나 기술을 사용한 해킹 등 회사가 상당한 주의에도 불구하고 통제할 수 없는 인터넷 상의 문제 등으로 개인정보가 유출되어 발생한 문제에 대해 회사는 책임을 지지 않습니다.<br><br>

							가. 이용자는 자신의 개인정보를 최신의 상태로 유지해야 하며, 이용자의 부정확한 정보 입력으로 발생하는 문제의 책임은 이용자 자신에게 있습니다.<br><br>

							나. 타인의 개인정보를 도용한 회원가입 또는 ID 등을 도용하여 결제처리 시 이용자자격 상실과 함께 관계법령에 의거하여 처벌될 수 있습니다.<br><br>

							다. 이용자는 ID, 비밀번호 등에 대해 보안을 유지할 책임이 있으며 제3자에게 이를 양도하거나 대여할 수 없습니다. 이용자는 회사의 개인정보보호정책에 따라 보안을 위해 비밀번호의 주기적 변경에 협조할 의무가 있습니다.<br><br>

							라. 이용자는 회사의 서비스를 이용한 후에는 반드시 로그인 계정을 종료하고 웹 브라우저 프로그램을 종료해야 합니다.<br><br>

							마. 이용자는 "정보 통신망 이용촉진 및 정보보호 등에 관한 법률", “개인정보보호법”, "주민등록법" 등 기타 개인정보에 관한 법률을 준수하여야 합니다.<br><br>

							<span>9. 링크 사이트에 대한 책임</span><br><br>
							회사는 이용자에게 다른 웹사이트에 대한 링크를 제공할 수 있습니다. 다만, 링크되어 있는 웹사이트들이 개인정보를 수집하는 행위에 대해서는 본 "개인정보처리방침"이 적용되지 않습니다.<br><br>


							<span>10. 개인정보의 기술적／관리적 보호 대책</span><br><br>
							회사는 이용자들의 개인정보를 처리함에 있어 개인정보가 분실, 도난, 유출, 변조 또는 훼손되지 않도록 안전성 확보를 위하여 다음과 같은 기술적/관리적 보호대책을 강구하고 있습니다.

							가. 개인정보의 암호화<br><br>
							이용자의 비밀번호는 일방향 암호화하여 저장 및 관리되고 있으며, 개인정보의 확인 및 변경은 비밀번호를 알고 있는 본인에 의해서만 가능합니다. 비밀번호는 이용자의 생일, 전화번호 등 타인이 추측하기 쉬운 숫자 등을 이용하지 않도록 비밀번호 생성규칙을 수립하여 적용하고 있습니다. 주민등록번호, 외국인 등록번호, 은행계좌번호 및 신용카드번호 등의 개인정보는 안전한 암호 알고리즘으로 암호화되어 저장 및 관리되고 있습니다.<br><br>

							나. 해킹 등에 대비한 대책<br><br>
							회사는 해킹 등 회사 정보통신망 침입에 의해 이용자의 개인정보가 유출되는 것을 방지하기 위해 침입탐지 및 침입차단 시스템을 24시간 가동하고 있습니다. 만일의 사태에 대비하여 모든 침입탐지 시스템과 침입차단 시스템은 이중화로 구성하여 운영하고 있으며, 민감한 개인정보는 암호화 통신 등을 통하여 네트워크상에서 개인정보를 안전하게 전송할 수 있도록 하고 있습니다.<br><br>

							다. 개인정보 취급자의 최소화 및 교육<br><br>
							회사는 회사의 개인정보 취급자를 최소한으로 제한하며, 개인정보 취급자에 대한 교육 등 관리적 조치를 통해 개인정보보호의 중요성을 인식시키고 있습니다.<br><br>

							라. 개인정보보호 전담부서의 운영<br><br>
							회사는 개인정보의 효율적 보호를 위해 개인정보보호전담부서를 운영하고 있으며, 개인정보처리방침의 이행사항 및 개인정보 취급자의 준수여부를 확인하여 문제가 발견될 경우 즉시 수정할 수 있도록 노력하고 있습니다.<br><br>

							<span>12. 고지의 의무</span><br><br>
							본 개인정보처리방침은 관계법령 및 지침의 변경 또는 회사의 필요 등에 의하여 내용의 추가, 삭제 및 수정이 생길 수 있습니다. 이 경우 최소 7일 전에 홈페이지 또는 이메일을 통해 사전 공지하고 사전 공지가 곤란한 경우 지체 없이 공지하며, 별도 공지가 없는 한 7일이 경과된 후에 시행됩니다. 다만, 중대한 내용이 변경되는 경우에는 최소 30일 전에 공지하고, 별도 공지가 없는 한 30일이 경과된 후에 시행됩니다. 또한 당사는 관계법령에 따라 필요한 경우 고객의 별도 동의를 받을 수 있습니다.<br><br>
							공고일자 : 2023년 02월 01일<br><br>
							시행일자 : 2023년 02월 01일<br><br>
					</div>

	</div>
</div>
<!-- //개인정보취급처리방침 -->

<div id="layer" style="display:none;position:fixed;overflow:hidden;z-index:1;-webkit-overflow-scrolling:touch;">
<img src="//t1.daumcdn.net/postcode/resource/images/close.png" id="btnCloseLayer" style="cursor:pointer;position:absolute;right:-3px;top:-3px;z-index:1" onclick="closeDaumPostcode()" alt="닫기 버튼">
</div>
<script>
        var us = "<?=$user_id?>";

    $(document).ready(function() {
        $("#check_id").on("click", function () {
            var C_ID = $("#C_ID").val();
            if(C_ID == undefined || C_ID == ""){
                alert("아이디를 입력해주세요");
                $("#C_ID").focus();
                return false;
            }
            $.ajax({
                type: "POST",
                url: "./check_id.php",
                data: {"type":"check_id","uid":C_ID},
                dataType: "json",
                success: function (response) {
                    alert(response.msg);
                    if(response.result ==0){
                        $("#c_id").val("");
                        $("#userid_confrom").val("n");
                    }else{
                        $("#userid_confrom").val("y");
                    }
                }
            });
        });
        $(".check-all").on("click", function () {
            $(".ab").prop("checked",true);
        });
        $("#veri").on("click", function () {

            var numbering = /[0-9]{4}/;
		var patten =/([0-9,\-]{3,6}\-[0-9,\-]{2,6}\-[0-9,\-])/;
		var C_BANK = $("#C_BANK").val();
		var C_BANKNUM = $("#C_BANKNUM").val();
		var C_BANKNAME = $("#C_BANKNAME").val();
		if(C_BANK == "" || C_BANK == undefined){
			alert("은행을 선택해주세요");
			$("#C_BANK").focus();
			return false;
		}
		if(C_BANKNUM == "" || C_BANKNUM == undefined){
			alert("계좌번호를 입력해주세요.");
			$("#C_BANKNUM").focus();
			return false;
		}

		// if (!patten.test(C_BANKNUM)) {
		// 	alert("계좌번호 형식을 확인해주세요 -을 포함하여 입력해주세요");
		// 	$("#C_BANKNUM").focus();
		// 	return false;
		// }

		if(C_BANKNAME		 == "" || C_BANKNAME == undefined){
			alert("예금주명을 입력해주세요.");
			$("#C_BANKNAME").focus();
			return false;
		}

			$.ajax({
				type: "POST",
				url: "./bank_verify.php",
				data: $("form").serialize(),
				dataType: "json",
				success: function (response) {
					if(response.result == 0 ){
						alert(response.msg);
						return false;
					}else{
						alert(response.msg);
                        $("#C_BANK").attr("readonly",true).css({"background-color":"#efefef"});
                        $("#C_BANKNUM").attr("readonly",true).css({"background-color":"#efefef"});
                        $("#C_BANKNAME").attr("readonly",true).css({"background-color":"#efefef"});
						// location.reload();
						return false;
					}
				}
			});
        });




        $(".requestE").off("click").on("click", function(e) {
            e.preventDefault();
            var frm = document.form;

            if ($("#email").val() == "" || $("#email").val() == undefined) {
                $("#email").focus();
                alert("<?=$join_alert24?>");
                return false;
            }

            emailSend();
        });
        $(".requestS").off("click").on("click", function(e) {
            e.preventDefault();

            smsSend();
        });
        var emailSend = function() {
            var email = $("#email").val();

            $.ajax({
                type: "POST",
                url: "./send_email.php",
                data: {
                    "email": email
                },
                dataType: "html",
                success: function(response) {
                    if (response == 0) {
                        alert("<?=$join_alert25?>");
                        return false;
                    } else if (response == 1) {
                        alert("<?=$join_alert26?>");
                        // location.href="./login.php"
                        return false;
                    } else if (response == 22) {
                        alert("<?=$join_alert27?>");
                        // location.href="./login.php"
                        return false;
                    } else if (response == 999) {
                        alert("<?=$join_alert28?>");
                        // location.href="./login.php"
                        return false;
                    } else {
                        alert("<?=$join_alert28?>");
                        return false;
                    }
                }
            });
        }
        var smsSend = function() {
            var tel_1 = $("#tel1").val();
            var tel_2 = $("#tel2").val();
            var tel_3 = $("#tel3").val();

            if(tel_1 == "" || tel_1 == undefined){
                alert("휴대폰 번호를 입력하세요");
                $("#tel1").focus();
                return false;
            }
            if(tel_2 == "" || tel_2 == undefined){
                alert("휴대폰 번호를 입력하세요");
                $("#tel2").focus();
                return false;
            }
            if(tel_3 == "" || tel_3 == undefined){
                alert("휴대폰 번호를 입력하세요");
                $("#tel3").focus();
                return false;
            }
            var m_contury = $("#m_contury").val();
            $.ajax({
                type: "POST",
                url: "./sms_check.php",
                data: {
                    "tel_1": tel_1,
                    "tel_2": tel_2,
                    "tel_3": tel_3,
                    "m_contury": m_contury
                },
                dataType: "json",
                success: function(response) {
                   alert(response.msg);
                   if(response.result ==1){
                    $("#tel1").prop("readonly",true);
                    $("#tel2").prop("readonly",true);
                    $("#tel3").prop("readonly",true);
                   }else{
                    $("#tel1").prop("readonly",false);
                    $("#tel2").prop("readonly",false);
                    $("#tel3").prop("readonly",false);
                   }
                }
            });
        }

    });



    $(document).ready(function () {
        $("#vBtn").on("click", function () {
            // return false;
            var name = $("#name").val();
            var C_BIRTH = $("#C_BIRTH").val();
            if(name == "" || name == undefined){
                alert("이름을 입력해주세요");
                $("#name").focus();
                return false;
            }
            if(C_BIRTH == "" || C_BIRTH == undefined){
                alert("생년월일을 입력해주세요");
                $("#C_BIRTH").focus();
                return false;
            }

            // var birth_pattern =/([0-9]{2}(0[1-9]|1[0-2])(0[1-9]|[1,2][0-9]|3[0,1]))/;
            var birth_pattern =/([0-9]{2}(0[1-9]|1[0-2])(0[1-9]|[1,2][0-9]|3[0,1]))/;
            if (!birth_pattern.test(C_BIRTH) || C_BIRTH.length != 6) {
                alert("생년월일은 6자리 숫자 EX)901203 처럼 입력해주세요");
                $("#C_BIRTH").focus();
                return false;
            }
            $.ajax({
                type: "POST",
                url: "./verify.php",
                data: {"name":name,"C_BIRTH":C_BIRTH},
                dataType: "json",
                success: function (response) {
                    alert(response.msg);
                    if(response.result == 1){
                        $("#name").attr("readonly",true);
                        $("#C_BIRTH").attr("readonly",true);
                        $("#C_BANK").attr("disabled",true);
                        $("#name").css({"background-color":"#e0e0e0"});
                        $("#C_BIRTH").css({"background-color":"#e0e0e0"});
                        $("#nameChk").val("y");

                    }
                }
            });
        });
        $(".recom").on("keyup", function (e) {
            if(e.which == 13){
                var t = $(this).attr("valid.type");
                re_serach(t);
            }
        });
        $(".searchBt").on("click", function () {
            // alert("1");
            var t = $(this).attr("valid.type");
                re_serach(t);
        });
        var re_serach = function(t){
            var recom1_t = $("#recom1_t").val() || "";
            var recom2_t = $("#recom2_t").val() || "";
            var recom3_t = $("#recom3_t").val() || "";
            if(t == 1){
                if((recom1_t == "" || recom1_t == undefined ) ){
                    $("#recom1_t").focus();
                    alert("대리점명을 입력해주세요");
                    return false;
                }
                $("#tDiv").text("대리점명");
            }else if(t == 2){
                if((recom2_t == "" || recom2_t == undefined ) ){
                    $("#recom2_t").focus();
                    alert("대표자명을 입력해주세요");
                    return false;
                }
                $("#tDiv").text("대표자명");
            }else{
                if((recom3_t == "" || recom3_t == undefined ) ){
                    $("#recom3_t").focus();
                    alert("대리점 휴대폰번호를 입력해주세요");
                    return false;
                }
                $("#tDiv").text("대리점명");
            }

            $.ajax({
                type: "POST",
                url: "./check_id.php",
                data: {"recom01":recom1_t,"recom02":recom2_t,"recom03":recom3_t,"type":"rec2","t":t,"div":5},
                dataType: "json",
                success: function (response) {
                    if(response.result==0){
                        $("#rList").empty();
                        $("#rList").html('<tr><td colspan=4>존재하지 않는 회원 입니다.</td></tr>');

                    }else{
                        var k=1;
                        var list="";
                        if(t==2){
                            $.each(response.list, function (i, v) {
                                list=list+"<tr style='cursor:pointer;' class='sel' valid.C_CODE="+v.C_CODE+" valid.name="+v.C_NAME+" valid.id="+v.id+"><td>"+v.C_NAME+"</td><td>"+v.C_ATEL+"</td></tr>";
                                k++;
                            });
                        }else{
                            $.each(response.list, function (i, v) {
                                list=list+"<tr style='cursor:pointer;' class='sel' valid.C_CODE="+v.C_CODE+" valid.name="+v.C_ANAME+" valid.id="+v.id+"><td>"+v.C_ANAME+"</td><td>"+v.C_ATEL+"</td></tr>";
                                k++;
                            });
                        }
                        $("#rList").empty();
                        $("#rList").html(list);
                    }
                    $(".sel").on("click", function () {
                        var C_CODE=$(this).attr("valid.C_CODE");
                        var name=$(this).attr("valid.name");
                        $("#recom01").val(name);
                        $("#C_C_CODE").val(C_CODE);
                        // $("#recom02").val(name);
                        $(".pop-up, .pop_bg,.pop-up2").css("display", "none");


                    });
                    // console.log(response);return false;
                }
            });
        }
        if (us != "") {
            // alert("1");
            // $("#personUp").trigger("click");

            // re_serach(2);
        }
        $("input:checkbox[name=Login_Memory]").on("change", function () {
            if($(this).val() == 5){
                var ch = $("input:checkbox[id=Login_Memory5]").is(":checked");

                if(ch ==true){
                    $("input:checkbox[name=Login_Memory]").each(function (index, element) {
                        // element == this
                        $(this).prop("checked",true);
                    });
                }else{
                    $("input:checkbox[name=Login_Memory]").each(function (index, element) {
                        // element == this
                        $(this).prop("checked",false);
                    });
                }
            }
        });
        $(".cFind").on("click", function () {
            var recom01 = $("#recom01").val();
            // var recom02 = $("#recom02").val();
            var recom02 = "";
            if(recom01 == "" || recom01 == undefined){
                alert("매니저 아이디를 입력하세요");
                $("#recom01").focus();
                return false;
            }
            // if(recom02 == "" || recom02 == undefined){
            //     alert("매니저 이름을 입력하세요");
            //     $("#recom02").focus();
            //     return false;
            // }
            $.ajax({
                type: "POST",
                url: "./check_id.php",
                data: {"recom01":recom01,"recom02":recom02,"type":"rec"},
                dataType: "json",
                success: function (response) {
                    if(response.result ==1){
                        alert(response.msg);
                        $("#s_username").val(response.cid);
                        $("#recom01").prop("readonly","true");
                        // $("#recom02").prop("readonly","true");
                        $("#recom01").css({"background-color":"#f2f2f2"});
                        // $("#recom02").css({"background-color":"#f2f2f2"});
                        $(".cFind").remove();
                        // $("#jisa").empty();
                        // $("#jisa").append("<option value='"+response.jisa+"' >"+response.jisa+"</option>")
                        return false;
                    }else{
                        alert(response.msg);
                        return false;
                    }
                }
            });
        });
        $("#name").on("keyup", function () {
            var name = $("#name").val();
            $("#C_BANKNAME").val(name);
        });
        $("#C_BIRTH").on("keyup", function () {
            $("#bank_birth").val($(this).val());
        });
    });

    // popup
    $("#personUp").click(function() {
        $("#pop-up06, .pop_bg").css("display", "block");
    });
	$("#Ag01Up").click(function() {
        $("#pop-upAg01, .pop_bg").css("display", "block");
    });
	$("#Ag02Up").click(function() {
        $("#pop-upAg02, .pop_bg").css("display", "block");
    });
    // popup


    // close
    $(".popclose").click(function() {
        $(".pop-up, .pop_bg,.pop-up2").css("display", "none");
    });
    // close
    var element_wrap = document.getElementById('mapView');

function foldDaumPostcode() {
    // iframe을 넣은 element를 안보이게 한다.
    element_wrap.style.display = 'none';
}
var element_layer = document.getElementById('layer');
function closeDaumPostcode() {
        // iframe을 넣은 element를 안보이게 한다.
        element_layer.style.display = 'none';
    }

function mapopen() {
    // 현재 scroll 위치를 저장해놓는다.
    new daum.Postcode({
            oncomplete: function(data) {
                // 팝업에서 검색결과 항목을 클릭했을때 실행할 코드를 작성하는 부분.

                // 각 주소의 노출 규칙에 따라 주소를 조합한다.
                // 내려오는 변수가 값이 없는 경우엔 공백('')값을 가지므로, 이를 참고하여 분기 한다.
                var addr = ''; // 주소 변수
                var extraAddr = ''; // 참고항목 변수

                //사용자가 선택한 주소 타입에 따라 해당 주소 값을 가져온다.
                if (data.userSelectedType === 'R') { // 사용자가 도로명 주소를 선택했을 경우
                    addr = data.roadAddress;
                } else { // 사용자가 지번 주소를 선택했을 경우(J)
                    addr = data.jibunAddress;
                }

                document.getElementById('C_ZIP').value = data.zonecode;
            document.getElementById("C_ADDR").value = addr;
            // 커서를 상세주소 필드로 이동한다.
            document.getElementById("C_ADDR2").focus();
            element_layer.style.display = 'none';

            },
            width : '100%',
            height : '100%',
            maxSuggestItems : 5
        }).embed(element_layer);

        // iframe을 넣은 element를 보이게 한다.
        element_layer.style.display = 'block';

        // iframe을 넣은 element의 위치를 화면의 가운데로 이동시킨다.
        initLayerPosition();

    // iframe을 넣은 element를 보이게 한다.

}
function initLayerPosition(){
        var width = 300; //우편번호서비스가 들어갈 element의 width
        var height = 400; //우편번호서비스가 들어갈 element의 height
        var borderWidth = 5; //샘플에서 사용하는 border의 두께

        // 위에서 선언한 값들을 실제 element에 넣는다.
        element_layer.style.width = width + 'px';
        element_layer.style.height = height + 'px';
        element_layer.style.border = borderWidth + 'px solid';
        // 실행되는 순간의 화면 너비와 높이 값을 가져와서 중앙에 뜰 수 있도록 위치를 계산한다.
        element_layer.style.left = (((window.innerWidth || document.documentElement.clientWidth) - width)/2 - borderWidth) + 'px';
        element_layer.style.top = (((window.innerHeight || document.documentElement.clientHeight) - height)/2 - borderWidth) + 'px';
    }
</script>
</body>