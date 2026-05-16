<?


// phpinfo();exit;
include "../include/get_balance.php";
include "../include/login_check.php";
// print_r($_SESSION);exit;
include "../head.php";
if($_GET["invitation"] != ""){
    $_SESSION["invitation"] = $_GET["invitation"];
}

// print_r($json_balance);
?>

<!--팝업소스-->
<style>
    #wrap {
        position: relative;
        overflow: hidden;
    }

    .bx-wrapper .bx-prev {
        left: 10px;
        background: url(images/controls.png) no-repeat 0 -32px;
        display: none;
    }

    .bx-wrapper .bx-next {
        right: 10px;
        background: url(images/controls.png) no-repeat -43px -32px;
        display: none;
    }

    .bx-wrapper .bx-pager {
        display: none;
    }

    .bx-wrapper {
        -moz-box-shadow: none;
        -webkit-box-shadow: none;
        box-shadow: none;
        border: none;
        background: transparent;
        margin-bottom: 0px;
    }
	input[type=text]:read-only {
    background-color: #f7f7f7 !important;
	}
</style>
<script>
    $('.sub-menu ul').hide();
    $(".sub-menu a").click(function() {
        $(this).parent(".sub-menu").children("ul").slideToggle("100");
        $(this).find(".right").toggleClass("fa-caret-up fa-caret-down");
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $(".menu").click(function() {
            $("#m_nav").animate({
                "left": "0%"
            }, 500);
        });
        $(".close").click(function() {
            $("#m_nav").animate({
                "left": "-150%"
            }, 500);
        });
    });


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


         if (frm.C_ANAME.value == "") {
            alert("업체명을 입력해주세요");
            frm.C_ANAME.focus();
            return false;
        }
        else if (frm.C_ATEL.value == "") {
            alert("업체전화번호를 입력해주세요");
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
            alert("대표자 번호를 입력하세요");
            frm.C_HAND.focus();
        }


        // else if (frm.C_PASS.value == "") {
        //     alert("비밀번호를 입력해주세요");
        //     frm.C_PASS.focus();
        //     return false;
        // } else if (frm.C_PASS.value.length < 8) {
        //     alert("비밀번호는 8자이상 20자 미만 으로 입력해주세요");
        //     frm.C_PASS.value = "";
        //     frm.C_PASS.focus();
        //     return false;
        // }
        // else if (frm.C_PASS2.value == "") {
        //     alert("비밀번호 확인을 입력해주세요");
        //     frm.C_PASS2.focus();
        // } else if (frm.C_PASS.value != frm.C_PASS2.value) {
        //     frm.C_PASS2.value = "";
        //     alert("비밀번호와 비밀번호 확인이 동일하지않습니다");
        //     frm.C_PASS2.focus();
        // }
          else if (frm.C_BANK.value == "") {
            alert("은행을 선택해주세요.");
            frm.C_BANK.focus();
        }
        else if (frm.C_BANKNUM.value == "") {
            alert("계좌번호를 입력해주세요.");
            frm.C_BANKNUM.focus();
        }
        else if (frm.C_BANKNAME.value == "") {
            alert("계좌주명을 입력하세요");
            frm.C_BANKNAME.focus();
        }

         else {
            $.ajax({
                type: "POST",
                url: "./modi_ok.php",
                data: $("#form").serialize(),
                dataType: "json",
                success: function(response) {
                    if (response.result == "1") {
                        alert(response.msg);
                        // alert("회원정보 수정 완료.");
                        location.reload();
                        // location.href = "/login.php?loginId="+response.c_id;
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

</script>
<!--wrap-->
<form name="form" id="form">
<div id="wrap" class="main new">
	<div class="user_content">
		<div class="contentTop">
			<p class="t1"><span><?=$json_balance['C_NAME']?></span> 님 환영합니다.</p>
			<p class="t2"><?=$json_balance['C_ANAME']?></p>
			<a href="../logout.php" class="logout">로그아웃</a>
		</div>
		<div class="contentBody">
			<p class="tit">내 정보</p>
			<!--item_area-->
			<div class="item_area">
				<div class="form_box line2">
					<div class="input_form">
						<p class="input_title">상위업체</p>
						<div class="w100">
							<input type="text" class="index_input01" name=""  id="" value="<?=$json_balance['C_C_ID']?>" readonly>
						</div>
					</div>
					<div class="input_form">
						<p class="input_title">업체구분</p>
						<div class="w100">
							<input type="text" class="index_input01" name=""  id="" value="<?=$json_balance["C_DIV"] == "4" ? "대리점" : "가맹점"?>" readonly>
						</div>
					</div>
				</div>
				<div class="form_box line2">
					<div class="input_form">
						<p class="input_title">업체명</p>
						<div class="w100">
							<input type="text" class="index_input01" name="C_ANAME"  id="C_ANAME"  value="<?=$json_balance['C_ANAME']?>"  >
						</div>
					</div>
					<div class="input_form">
						<p class="input_title">업체전화번호</p>
						<div class="w100">
							<input type="text" class="index_input01" name="C_ATEL"  id="C_ATEL" value="<?=$json_balance['C_ATEL']?>"  >
						</div>
					</div>
				</div>
				<div class="form_box line2">
					<div class="input_form">
						<p class="input_title">사업장구분</p>
						<div class="radio_box">
							<label class="label_01"><input name="C_ADIV" value="0"  <?=$json_balance['C_ADIV'] == "0" ? " checked " : ""?> type="radio"><span>법인사업자</span></label>
							<label class="label_01"><input name="C_ADIV" value="1"  <?=$json_balance['C_ADIV'] == "1" ? " checked " : ""?> type="radio"><span>개인</span></label>
						</div>
					</div>
					<div class="input_form">
						<p class="input_title">사업자등록번호 혹은 주민등록번호</p>
						<div class="w100">
							<input type="text" class="index_input01" name="C_AREG"  id="C_AREG"   value="<?=$json_balance['C_AREG']?>"  >
						</div>
					</div>
				</div>
				<div class="form_box">
					<div class="input_form">
						<p class="input_title">주소</p>
						<div class="w100 mb-10">
							<input type="text" value="<?=$json_balance["C_ZIP"]?>" class="index_input01"  onclick="mapopen()" name="C_ZIP" readonly  id="C_ZIP">
						</div>
						<div class="w100 mb-10">
							<input type="text" value="<?=$json_balance["C_ADDR"]?>" class="index_input01"  onclick="mapopen()" name="C_ADDR" readonly  id="C_ADDR">
						</div>
						<div class="w100">
							<input type="text" value="<?=$json_balance["C_ADDR2"]?>" class="index_input01"  name="C_ADDR2" id="C_ADDR2" placeholder="상세주소">
						</div>
					</div>
				</div>
				<div class="form_box line2">
					<div class="input_form">
						<p class="input_title">대표자명</p>
						<div class="w100">
							<input type="text" class="index_input01" id="C_NAME" name="C_NAME"  value="<?=$json_balance["C_NAME"]?>"  >
						</div>
					</div>
					<div class="input_form">
						<p class="input_title">대표자 번호</p>
						<div class="w100">
                        <input type="number" class="index_input01" name="C_HAND" maxlength='11' oninput="maxLengthCheck(this)" value="<?=$json_balance["C_HAND"]?>"  id="C_HAND" placeholder="숫자만 입력해주세요.">
						</div>
					</div>

				</div>
				<div class="form_box line2">
					<div class="input_form">
						<p class="input_title">은행명</p>
						<div class="w100">
                        <select name="C_BANK" id="C_BANK" class="phone_select  required" hname="은행명">
									<!-- <option value="">선택</option> -->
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
					<div class="input_form">
						<p class="input_title">계좌번호</p>
						<div class="w100">
							<input type="tel" name="C_BANKNUM" id="C_BANKNUM" value="<?=$json_balance['C_BANKNUM']?>"  placeholder="계좌번호를 입력해주세요" class="index_input01 numric"   onkeyup="  $(this).val($(this).val().replace(/[^0-9]/g, ""));">
						</div>
					</div>
				</div>
				<div class="form_box">
					<div class="input_form">
						<p class="input_title">예금주</p>
						<div class="w100">
							<input type="text" class="index_input01" name="C_BANKNAME"  id="C_BANKNAME" value="<?=$json_balance['C_BANKNAME']?>" >
						</div>
					</div>
				</div>
				<div class="form_box">
					<div class="input_form">
						<p class="input_title">수수료</p>
						<div class="w100">
							<input type="text" class="index_input01" name=""  id="" value="<?=$json_balance['c_sendfee']?>원" readonly>
						</div>
					</div>
				</div>
                <div class="sp50"></div>

                <div class="incont_box">
                    <input type="button" class="button01"  value="수정하기" onclick="signup_ok()">
                    <div class="sp10"></div>
                    <input type="button" class="btn_bg"  value="돌아가기" onclick="location.href='../login.php'">
                </div>

                <div class="sp50"></div>
			</div>
			<!--//item_area-->
		</div>
	</div>
</div>
</form>
<!--wrap end-->

<div id="layer" style="display:none;position:fixed;overflow:hidden;z-index:1;-webkit-overflow-scrolling:touch;">
<img src="//t1.daumcdn.net/postcode/resource/images/close.png" id="btnCloseLayer" style="cursor:pointer;position:absolute;right:-3px;top:-3px;z-index:1" onclick="closeDaumPostcode()" alt="닫기 버튼">
</div>







<script>


	$(document).ready(function(){
		$(".event_p01").mouseover(function(){
			$(this).children(".fa_cont").stop().animate({bottom: "0"}, 500)
		});
		$(".event_p01").mouseout(function(){
			$(this).children(".fa_cont").stop().animate({bottom: "-150%"}, 500)
		});
	});

function setcookie( name, value, expirehours ) {
var todayDate = new Date();
todayDate.setHours( todayDate.getHours() + expirehours );
document.cookie = name + "=" + escape( value ) + "; path=/; expires=" + todayDate.toGMTString() + ";"
}

</script>

<script language="JavaScript1.2">
isIE=document.all;
isNN=!document.all&&document.getElementById;
isN4=document.layers;
isHot=false;
function ddInit(e){

  topDog=isIE ? "BODY" : "HTML";
  hotDog=isIE ? event.srcElement : e.target;
  idx=hotDog.id.substr(hotDog.id.length-1,1);
  whichDog=isIE ? eval("document.all.divpop" + idx) : document.getElementById("divpop" + idx);
  while (hotDog.id!=hotDog.id&&hotDog.tagName!=topDog){
    hotDog=isIE ? hotDog.parentElement : hotDog.parentNode;
  }
  if (hotDog.id){
    offsetx=isIE ? event.clientX : e.clientX;
    offsety=isIE ? event.clientY : e.clientY;
    nowX=parseInt(whichDog.style.left);
    nowY=parseInt(whichDog.style.top);
    ddEnabled=true;
    document.onmousemove=dd;
  }
}
function dd(e){
  if (!ddEnabled) return;
  whichDog.style.left=isIE ? nowX+event.clientX-offsetx : nowX+e.clientX-offsetx;
  whichDog.style.top=isIE ? nowY+event.clientY-offsety : nowY+e.clientY-offsety;
  return false;
}
function ddN4(whatDog){
  if (!isN4) return;
  N4=eval(whatDog);
  N4.captureEvents(Event.MOUSEDOWN|Event.MOUSEUP);
  N4.onmousedown=function(e){
    N4.captureEvents(Event.MOUSEMOVE);
    N4x=e.x;
    N4y=e.y;
  }
  N4.onmousemove=function(e){
    if (isHot){
      N4.moveBy(e.x-N4x,e.y-N4y);
      return false;
    }
  }
  N4.onmouseup=function(){
    N4.releaseEvents(Event.MOUSEMOVE);
  }
}
function hideMe(id){
  if ( document.getElementById('chkbox'+id).checked ) {
    setCookie( "mainPop"+id, "done" , 1 );
 document.getElementById('chkbox'+id).checked = false;
  }
  if (isIE||isNN) document.getElementById('divpop'+id).style.visibility="hidden";
  else if (isN4) document.divpop.visibility="hide";
}
function setCookie( name, value, expiredays ) {
  var todayDate = new Date();
  todayDate.setDate( todayDate.getDate() + expiredays );
  document.cookie = name + "=" + escape( value ) + "; path=/; expires=" + todayDate.toGMTString() + ";"
}
document.onmousedown=ddInit;
document.onmouseup=Function("ddEnabled=false");
</script>


<script>
	$(document).ready(function(){
		$(".event_p01 img").mouseover(function(){
			$(this).children(".fa_cont").stop()
				.animate({bottom: "+=150%"}, 1000)
		});
	});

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