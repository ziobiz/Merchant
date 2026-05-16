<? 
include "head.php";

include "com.php";
$loginId = $_GET["loginId"];
// print_r($_SESSION);
session_unset("member_id");
unset($_SESSION["new_pass_id"]);
unset($_SESSION["new_pass_hand1"]);
unset($_SESSION["new_pass_hand2"]);
unset($_SESSION["new_pass_hand3"]);
unset($_SESSION["new_pass_verify"]);
?>

<div id="wrap" class="login">

	<? 

	include "top.php";
	?>

    <form action="find_ok.php" method="post" name="idpw_form">
		<input type="hidden" name="userid_confrom" value="n" >
		<input type="hidden" name="phone_code" value="n" >
        <div class="memberpage">
			<div class="sp100 m_hide"></div>
			<div class="sp50 pc_hide"></div>
            <div class="inner540" id="req">
				<!--오른쪽 로그인 인풋-->
				<div class="member_title">
						비밀번호 찾기
				</div>

				<div class="sp50"></div>
				<!--로그인박스-->
					
					<div class="index_input mb-35">
						<input type="text" class="input_login" name="id" id='id' placeholder="아이디">
					</div>
					<!-- <div class="index_input mb-35">
						<p class="input_title">이름</p>
						<input type="text" class="input_login" name="username" id='username'>
					</div> -->
					
					<div class="index_input mb-35 flex">
						<input type="text"  oninput="maxLengthCheck(this)"maxlength='4' class="input_login m-phone" name="hand1" id='hand1' style="width:30%;" placeholder="010"> -
						<input type="text"  oninput="maxLengthCheck(this)"maxlength='4' class="input_login m-phone" name="hand2" id='hand2' style="width:31.5%;" placeholder=""> -
						<input type="text"  oninput="maxLengthCheck(this)"maxlength='4' class="input_login m-phone" name="hand3" id='hand3' style="width:31.5%;" placeholder="">
						<input type="button" value="인증번호 전송" class="button012 requestS">
					</div>
					<div class="index_input mb-35">
						<input type="text" class="input_login" name="verify" id='verify' placeholder="인증번호">
					</div>
				
				
					
                    
					<div>
					   <input type="button" class="button01 request" value="비밀번호 찾기" onclick="idpw_ok()">
					   <div class="sp10"></div>
						<input type="button" class="button06 btn_bg" value="돌아가기" onclick="location.href='./login.php'">
					</div>

				<!--//로그인박스-->
			<div class="sp70"></div>
        </div>
           
			<div class="inner540" style="display:none;" id="res">
				<!--오른쪽 로그인 인풋-->
				<div class="member_title">
						비밀번호 재설정
				</div>

				<div class="sp50"></div>
				<!--로그인박스-->
				<div class="index_input mb-35">
						<p class="input_title">새비밀번호</p>
						<input type="password" class="input_login" name="new_pass" id='new_pass'>
					</div>
					<div class="index_input mb-35">
						<p class="input_title">새비밀번호 확인</p>
						<input type="password" class="input_login" name="new_pass2" id='new_pass2'>
					</div>
					<div>
					<input type="button" class="button01 request" value="비밀번호 찾기" onclick="new_pass_change()">
					   <div class="sp10"></div>
						<input type="button" class="button06 btn_bg" value="돌아가기" onclick="location.href='./login.php'">
					</div>

				<!--//로그인박스-->
			<div class="sp70"></div>
        </div>
        </div>
    </form>

	<? 
	include "bottom-new.php";
	?>

</div><!-- / wrap end -->




<script>
	    function maxLengthCheck(object){
        object.value = object.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
    if(object.value.length>object.maxLength){
    object.value=object.value.slice(0,object.maxLength);
    }
}
	$(document).ready(function () {
		$(".requestS").off("click").on("click", function(e) {
            e.preventDefault();

            smsSend();
        });
 var smsSend = function() {
            var hand1 = $("#hand1").val();
            var hand2 = $("#hand2").val();
            var hand3 = $("#hand3").val();

            if(hand1 == "" || hand1 == undefined){
                alert("휴대폰 번호를 입력하세요");
                $("#hand1").focus();
                return false;
            }
            if(hand2 == "" || hand2 == undefined){
                alert("휴대폰 번호를 입력하세요");
                $("#hand2").focus();
                return false;
            }
            if(hand3 == "" || hand3 == undefined){
                alert("휴대폰 번호를 입력하세요");
                $("#hand3").focus();
                return false;
            }
            var m_contury = $("#m_contury").val();
            $.ajax({
                type: "POST",
                url: "./send_sms2.php",
                data: {
                    "hand1": hand1,
                    "hand2": hand2,
                    "hand3": hand3,
                    "m_contury": m_contury
                },
                dataType: "html",
                success: function(response) {
                    if (response == 0) {
                        alert("<?=$join_alert29?>");
                        return false;
                    } else if (response == 1) {
                        alert("인증번호가 발송되었습니다");
                        // location.href="./login.php"
                        return false;
                    } else if (response == 22) {
                        alert("<?=$join_alert31?>");
                        // location.href="./login.php"
                        return false;
                    }
                }
            });
        }

    });

function copy_to_clipboard() {
    var id = $("#id").val();    
		var urlAddress = $('#new_pass');
		var copyText = document.getElementById("new_pass"); // 복사할 TEXT BOX ID 
		
		copyText.select();
		document.execCommand("Copy");
		
    

		alert('복사완료');
        if(!confirm("확인을 누르시면 로그인 페이지로 이동합니다")){
            return false;
        }else{
            location.href="./login.php?loginId="+id;
        }
	}
function idpw_ok()
{
	var frm = document.idpw_form;
    // var username = $("#username").val();
    var id = $("#id").val();
    var hand1 = $("#hand1").val();
    var hand2 = $("#hand2").val();
    var hand3 = $("#hand3").val();
    var verify = $("#verify").val();
	if (frm.id.value == "")
	{
		alert("아이디를 입력해주세요");
		return false;
	}
	else if (frm.hand1.value == "")
	{
		alert("핸드폰번호를 입력해주세요");
		return false;
	}
	else if (frm.hand2.value == "")
	{
		alert("핸드폰번호를 입력해주세요");
		return false;
	}
	else if (frm.hand3.value == "")
	{
		alert("핸드폰번호를 입력해주세요");
		return false;
	}
	else if (frm.verify.value == "")
	{
		alert("인증번호를 입력해주세요");
		return false;
	}
    
    else{
        // jqaj
    $.ajax({
        type: "POST",
        url: "./find_ok.php",
        data: {"id":id,"hand1":hand1,"hand2":hand2,"hand3":hand3,"verify":verify,"type":"pass_check"},
        dataType: "json",
        success: function (response) {
            if(response.result == 0){
                alert(response.msg);
                return false;
            }else{
				$("#req").hide();
                $("#res").show();
				// alert("새 비밀번호를 전송하였습니다.");
				// location.reload();
                // $("#req").hide();
                // $("#res").show();
                // $("#new_pass").val(response.new_pass);
                
            }
        }
    });
}
    // smsSend();
    // jqaj
	
	// frm.submit();	

}

function new_pass_change()
{
	var frm = document.idpw_form;
    // var username = $("#username").val();
    var new_pass = $("#new_pass").val();
    var new_pass2 = $("#new_pass2").val();

	if (frm.new_pass.value == "")
	{
		frm.new_pass.focus();
		alert("새비밀번호를 입력해주세요");
		return false;
	}
	// else if (frm.username.value == "")
	// {
	// 	alert("이름을 입력해주세요");
	// 	return false;
	// }
	else if (frm.new_pass2.value == "")
	{
		frm.new_pass2.focus();
		alert("새 비밀번호 확인을 입력해주세요");
		return false;
	}
	else if (frm.new_pass.value !=  frm.new_pass2.value)
	{
		frm.new_pass.focus();
		alert("새 비밀번호와 새 비밀번호 확인이 동일하지 않습니다");
		return false;
	}

    
    else{
        // jqaj
    $.ajax({
        type: "POST",
        url: "./find_ok.php",
        data: {"new_pass":new_pass,"type":"pass"},
        dataType: "json",
        success: function (response) {
            if(response.result == 0){
                alert(response.msg);
                return false;
            }else{
				alert("새 비밀번호를 설정하였습니다.");
				location.reload();
                // $("#req").hide();
                // $("#res").show();
                // $("#new_pass").val(response.new_pass);
                
            }
        }
    });
}
    // smsSend();
    // jqaj
	
	// frm.submit();	

}
function go(g){
    if(!confirm("확인을 누르면 해당 아이디로 로그인화면으로 이동합니다")){
        return false;
    }
    location.href="./login.php?loginId="+g;
}

</script>
