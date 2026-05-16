<?

	$code = $_GET['idx'];
	$div = $_GET['div'];
	$sql = "select * from $member_table where C_CODE='$code'";
	$db->get($sql, $custs, $custn);

	$c_c_code	= $custs[0]['C_C_CODE'];
	$c_h_code	= $custs[0]['C_H_CODE'];
	$C_DIV	= $custs[0]['C_DIV'];
	$disabled="";


	//echo $c_c_code;
	$member_code		= $custs[0]['C_CODE'];
	$center_code		= $custs[0]['C_JISA'];

	$db->get("select * from cust_member where C_CODE='$c_c_code'", $cs,$cn);

	$db->get("select * from cust_member where C_CODE='$c_h_code'", $hs,$hn);



	$sql_id = "select * from center";
	$db->get($sql_id,$centers,$centern);
?>

<script src="calendar.js"></script>

<div class="block full">
<br>
<form action="member_change_ok.php" method="post" name="join_form">
<input type="hidden" name="member_code" value="<?=$member_code?>" >
<input type="hidden" name="cidflag" value="n" >
<input type="hidden" name="hidflag" value="n" >
<input type="hidden" name="confirm_cid" value="" >
<input type="hidden" name="confirm_hid" value="" >
<input type="hidden" name="old_id" value="<?=$custs[0]['C_ID']?>" >
<input type="hidden" name="old_email" value="<?=$custs[0]['C_EMAIL']?>" >
<input type="hidden" name="old_cid" value="<?=$cs[0]['C_ID']?>" >
<input type="hidden" name="old_hid" value="<?=$hs[0]['C_ID']?>" >
<input type="hidden" name="hcnt" value="<?=$check_h?>" >

<style>
	.dialog >table, td, th {
  border : 1px solid black;
  border-collapse : collapse;
};
</style>
<script language="javascript">

function sendit()
{
	var frm = document.join_form;

	 if(frm.uid.value=="") {
		alert("회원님의 아이디를 입력해 주세요.");
		frm.uid.focus();
	 }
	else
	{
		frm.submit();
	}
}

function delete_member()
{
	var frm = document.join_form;
	if(confirm("해당 회원을 탈퇴처리 하시겠습니까?"))
	{
	location.href="delete_member.php?code="+frm.member_code.value;
	}
}
</script>



<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
	<tr>
		<td width="15%" class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 등록일</td>
		<td width="85%" height="25" align="left"><input name="date" type="text" id="date"  size="20" onclick="fnPopUpCalendar(date,date,'yyyy-mm-dd')" height="20" value="<?=$custs[0]['C_DATE']?>" >  날짜칸을 클릭하시면 달력이 나옵니다.</td>
	</tr>
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 아이디</td>
		<td height="25" align="left"><input type="text" name="uid" size="20" value="<?=$custs[0]['C_ID']?>" id="uid"><?=$member_code?>
		</td>
	</tr>
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 비밀번호</td>
		<td height="25" align="left"><input name="my_passwd" type="password" class="input"  value=""> <?=$custs[0]['C_PASSVIEW']?></td>
	</tr>

	<!-- <tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 핀번호</td>
		<td height="25" align="left"><input name="f_passwd" type="password" class="input"  value=""></td>
	</tr> -->
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 업체명</td>
		<td height="25" align="left"> <input name="C_ANAME" id='C_ANAME' type="text" class="input" maxlength="20" size="20"  value="<?=$custs[0]['C_ANAME']?>" ></td>
	</tr>

	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 업체전화번호</td>
		<td height="25" align="left"> <input name="C_ATEL" id='C_ATEL' type="text" class="input" maxlength="20" size="20"  value="<?=$custs[0]['C_ATEL']?>" ></td>
	</tr>

	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 사업장구분</td>
		<td height="25" align="left">
			<label><input type="radio" name="C_ADIV" value="0" id="" <?=$custs[0]["C_ADIV"] == 0 ? " checked " :  "" ?>>법인사업자</label>
			<label><input type="radio" name="C_ADIV" value="1" id="" <?=$custs[0]["C_ADIV"] == 1 ? " checked " :  "" ?>>개인사업자</label>
		</td>
	</tr>
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 사업자등록번호 혹은 주민등록번호</td>
		<td height="25" align="left"> <input name="C_AREG" id='C_AREG' type="text" class="input" maxlength="20" size="20"  value="<?=$custs[0]['C_AREG']?>" ></td>
	</tr>
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 우편번호</td>
		<td height="25" align="left"><input name="C_ZIP" id="C_ZIP" value="<?=$custs[0]['C_ZIP']?>"  onclick="map()"  type="text" class="input"   size="50"></td>
	</tr>
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 상세주소</td>
		<td height="25" align="left"><input name="C_ADDR" id="C_ADDR" value="<?=$custs[0]['C_ADDR']?>"  type="text" class="input"   size="50"></td>
	</tr>
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 나머지주소</td>
		<td height="25" align="left"><input name="C_ADDR2" id="C_ADDR2" value="<?=$custs[0]['C_ADDR2']?>"  type="text" class="input"   size="50"></td>
	</tr>
	<tr>
		<td class="style1" >&nbsp; <img src="images/arrow_orange.gif" align="absmiddle">상태</td>
		<td height="25" class="submenu" align="left">
		<select name="C_STATE" id="C_STATE" class="index_input01"  >
			<option value="">선택</option>
				<option <?=$custs[0]['C_STATE'] == "0" ? " selected " : " "?> value="0">승인검토중</option>
				<option <?=$custs[0]['C_STATE'] == "1" ? " selected " : " "?> value="1">승인거절</option>
				<option <?=$custs[0]['C_STATE'] == "2" ? " selected " : " "?> value="2">승인보류</option>
				<option <?=$custs[0]['C_STATE'] == "3" ? " selected " : " "?> value="3">승인완료</option>
		</select>
		</td>
	</tr>
	<tr>
		<td class="style1" >&nbsp; <img src="images/arrow_orange.gif" align="absmiddle">대표자명</td>
		<td height="25" class="submenu" align="left"><input type="text" size="30" value="<?=$custs[0]['C_NAME']?>" name="C_NAME"></td>
	</tr>
	<tr>
		<td class="style1" >&nbsp; <img src="images/arrow_orange.gif" align="absmiddle">대표자 연락처</td>
		<td height="25" class="submenu" align="left"><input type="text" size="30" value="<?=$custs[0]['C_HAND']?>" name="C_HAND"></td>
	</tr>
	<tr>
		<td class="style1" >&nbsp; <img src="images/arrow_orange.gif" align="absmiddle">기본상품명</td>
		<td height="25" class="submenu" align="left"><input type="text" size="30" value="<?=$custs[0]['C_PRODUCT']?>" name="C_PRODUCT"></td>
	</tr>
	<tr>
		<td class="style1" >&nbsp; <img src="images/arrow_orange.gif" align="absmiddle">업체코드</td>
		<td height="25" class="submenu" align="left"><input type="text" size="30" value="<?=$custs[0]['C_COMPANY']?>" name="C_COMPANY"></td>
	</tr>
	<tr>
		<td class="style1" >&nbsp; <img src="images/arrow_orange.gif" align="absmiddle">수기결제 URL</td>
		<td height="25" class="submenu" align="left"><input type="text" size="60" value="<?=$custs[0]['C_URL']?>" name="C_URL"></td>
	</tr>

	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> URL 타입</td>
		<td height="25" align="left">
			<span style="width:300px;display: inline-block;">
		<select name="C_TYPE" id="C_TYPE" class="index_input01  required select-chosen" hname="은행명" >
			<option  <?=$custs[0]['C_TYPE'] == "A" ? " selected " : " "?> value="A">A TYPE</option>
			<option  <?=$custs[0]['C_TYPE'] == "B" ? " selected " : " "?> value="B">B TYPE</option>
			<option  <?=$custs[0]['C_TYPE'] == "C" ? " selected " : " "?> value="C">C TYPE</option>
		</select>
	</tr>

	</tr>


	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 은행명</td>
		<td height="25" align="left">
			<span style="width:300px;display: inline-block;">
		<select name="C_BANK" id="C_BANK" class="index_input01  required select-chosen" hname="은행명" >
			<option value="">선택</option>
				<option <?=$custs[0]['C_BANK'] == "산업은행" ? " selected " : " "?> value="산업은행">산업은행</option>
				<option <?=$custs[0]['C_BANK'] == "기업은행" ? " selected " : " "?> value="기업은행">기업은행</option>
				<option <?=$custs[0]['C_BANK'] == "KB국민은행" ? " selected " : " "?> value="KB국민은행">KB국민은행</option>
				<option <?=$custs[0]['C_BANK'] == "수협은행" ? " selected " : " "?> value="수협은행">수협은행</option>
				<option <?=$custs[0]['C_BANK'] == "NH농협은행" ? " selected " : " "?> value="NH농협은행">NH농협은행</option>
				<option <?=$custs[0]['C_BANK'] == "단위농협" ? " selected " : " "?> value="단위농협">단위농협</option>
				<option <?=$custs[0]['C_BANK'] == "우리은행" ? " selected " : " "?> value="우리은행">우리은행</option>
				<option <?=$custs[0]['C_BANK'] == "SC제일은행" ? " selected " : " "?> value="SC제일은행">SC제일은행</option>
				<option <?=$custs[0]['C_BANK'] == "한국씨티" ? " selected " : " "?> value="한국씨티">한국씨티</option>
				<option <?=$custs[0]['C_BANK'] == "대구은행" ? " selected " : " "?> value="대구은행">대구은행</option>
				<option <?=$custs[0]['C_BANK'] == "부산은행" ? " selected " : " "?> value="부산은행">부산은행</option>
				<option <?=$custs[0]['C_BANK'] == "광주은행" ? " selected " : " "?> value="광주은행">광주은행</option>
				<option <?=$custs[0]['C_BANK'] == "제주은행" ? " selected " : " "?> value="제주은행">제주은행</option>
				<option <?=$custs[0]['C_BANK'] == "전북은행" ? " selected " : " "?> value="전북은행">전북은행</option>
				<option <?=$custs[0]['C_BANK'] == "경남은행" ? " selected " : " "?> value="경남은행">경남은행</option>
				<option <?=$custs[0]['C_BANK'] == "새마을금고중앙회" ? " selected " : " "?> value="새마을금고중앙회">새마을금고중앙회</option>
				<option <?=$custs[0]['C_BANK'] == "신협중앙회" ? " selected " : " "?> value="신협중앙회">신협중앙회</option>
				<option <?=$custs[0]['C_BANK'] == "상호저축은행중앙회" ? " selected " : " "?> value="상호저축은행중앙회">상호저축은행중앙회</option>
				<option <?=$custs[0]['C_BANK'] == "미래에셋대우" ? " selected " : " "?> value="미래에셋대우">미래에셋대우</option>
				<option <?=$custs[0]['C_BANK'] == "산림조합중앙회" ? " selected " : " "?> value="산림조합중앙회">산림조합중앙회</option>
				<option <?=$custs[0]['C_BANK'] == "우체국" ? " selected " : " "?> value="우체국">우체국</option>
				<option <?=$custs[0]['C_BANK'] == "하나은행" ? " selected " : " "?> value="하나은행">하나은행</option>
				<option <?=$custs[0]['C_BANK'] == "신한은행" ? " selected " : " "?> value="신한은행">신한은행</option>
				<option <?=$custs[0]['C_BANK'] == "케이뱅크" ? " selected " : " "?> value="케이뱅크">케이뱅크</option>
				<option <?=$custs[0]['C_BANK'] == "카카오뱅크" ? " selected " : " "?> value="카카오뱅크">카카오뱅크</option>
				<option <?=$custs[0]['C_BANK'] == "토스뱅크" ? " selected " : " "?> value="토스뱅크">토스뱅크</option>
				<option <?=$custs[0]['C_BANK'] == "유안타증권" ? " selected " : " "?> value="유안타증권">유안타증권</option>
				<option <?=$custs[0]['C_BANK'] == "신한금융투자" ? " selected " : " "?> value="신한금융투자">신한금융투자</option>
			</select>
			</span>
		</td>
	</tr>
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 계좌번호</td>
		<td height="25" align="left"><input name="C_BANKNUM" id="C_BANKNUM" value="<?=$custs[0]['C_BANKNUM']?>"  type="text" class="input"   size="50"></td>
	</tr>
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 예금주</td>
		<td height="25" align="left"><input name="C_BANKNAME" id="C_BANKNAME" value="<?=$custs[0]['C_BANKNAME']?>"  type="text" class="input"   size="50">
		<!-- &nbsp;&nbsp;<input type="button" value="계좌확인" style="height:22px; width:90px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" id="veri3">  -->
	</td>
	</tr>
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 수수료</td>
		<td height="25" align="left"><input name="C_FEE" id="C_FEE" value="<?=$custs[0]['C_FEE']?>"  type="text" class="input"   size="50"></td>
	</tr>
	 <tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 회원타입</td>
		<td height="25" align="left">
			<label><input type="radio" <?=$custs[0]["C_DIV"] == "1" ? " checked " : " "?> name="C_DIV" value='1'>본사</label>
			<label><input type="radio" <?=$custs[0]["C_DIV"] == "2" ? " checked " : " "?> name="C_DIV" value='2'>총판</label>
			<label><input type="radio" <?=$custs[0]["C_DIV"] == "3" ? " checked " : " "?> name="C_DIV" value='3'>지사</label>
			<label><input type="radio" <?=$custs[0]["C_DIV"] == "4" ? " checked " : " "?> name="C_DIV" value='4'>대리점</label>
			<label><input type="radio" <?=$custs[0]["C_DIV"] == "5" ? " checked " : " "?> name="C_DIV" value='5'>가맹점</label>
			<label><input type="radio" <?=$custs[0]["C_DIV"] == "6" ? " checked " : " "?> name="C_DIV" value='6'>간편가맹점</label>

		</td>
	</tr>

	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 국가번호</td>
		<td height="25" align="left"><input type="text" name="country" value="<?=$custs[0]['c_country_num']?>"></td>
	</tr>


	<tr>
		<td  class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle">회원탈퇴</td>
		<td height="25" align="left">
		<select name="C_MEMBER">
		<option value='0' <?if($custs[0]['C_MEMBER']=="0"){?>selected<?}?>>정상</option>
		<option value='1' <?if($custs[0]['C_MEMBER']=="1"){?>selected<?}?>>탈퇴</option>
		</select>
		</td>
	</tr>
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle">탈퇴일</td>
		<td height="25" align="left"><input type="text" name="C_MEMBER_DAY" value="<?=$custs[0]['C_MEMBER_DAY']?>"></td>
	</tr>

	<tr>
		<td width="127" class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 상위업체</td>
	  <td height="25" align="left">

<table width="50%" border="0" cellpadding="0" cellspacing="0">
	    <tr valign="bottom">

        <td width="139" valign="middle" nowrap="nowrap"><input name="c_username" type="text" id="sponsor_username" size="15" maxlength="15" class="input"   value="<?=$cs[0]["C_ID"]?>"><img src="images/white_spacer.gif" width="10" height="10" border="0" >		</td>

        <td width="116" align="left" valign="middle"><input type="button" value="상위업체확인" style="height:22px; width:90px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" id="chk">            </td>

        <td width="256" align="left" valign="middle" class="message1"><input type='text' name='sponsearchc' id="sponsearchc" value="<?=$cs[0]["C_NAME"]?>" readonly></td>
        </tr>
    </table>
     </td>
	</tr>


<tr>
	  <td height="25" colspan="2" bgcolor="F7F7F7" align="center"><br>
      <input type="button" style="height:25px; width:150px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" onclick="sendit();" value="정보 수정" border="1" /><img src="images/white_spacer.gif" width="15"><input type="button" style="height:25px; width:100px; color:#FFFFFF; background-color:#576F55;cursor:pointer; font-weight:bold" onclick="delete_member();" value="삭제" border="1" /></td>
	</tr>

  </table>
    <div style="display:none;width:800px;" id="dialog">
	<table style="width:100%;">
		<tr >
			<th>업체명</th>
			<th>이름</th>
			<!-- <th>직급</th> -->
			<th>연락처</th>
		</tr>
		<tbody id="user_list"></tbody>
	</table>
  </div>
</form>

<script src="//t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
<script>
		function maxLengthCheck(object){
    if(object.value.length>object.maxLength){
    object.value=object.value.slice(0,object.maxLength);
    }
}
	$(document).ready(function () {
		$("#veri3").on("click", function () {

var numbering = /[0-9]{4}/;
// var patten =/([0-9,\-]{3,6}\-[0-9,\-]{2,6}\-[0-9,\-])/;
var C_BANK = $("#C_BANK").val();
var C_BANKNUM = $("#C_BANKNUM").val();
var C_BANKNAME = $("#C_BANKNAME").val();
var name = $("#name").val();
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
	url: "./check_bank.php",
	data: {"C_BANK":C_BANK,"C_BANKNUM":C_BANKNUM,"C_BANKNAME":C_BANKNAME,"name":name},
	dataType: "json",
	success: function (response) {
		if(response.result==1){
			alert(response.msg);
			return false;
		}else{
			alert(response.msg);
			return false;
		}
	}
});

});
$(".veri1").on("click", function () {
			var name = $("#name ").val();
			var C_BIRTH = $("#C_BIRTH").val();
			var C_JUMIN = $("#C_JUMIN").val();
			var type = $(this).attr("valid.type");
			if(name == "" || name == undefined){
				alert("이름을 입력하세요");
				$("#name").focus();
				return false;
			}
			if(type == 1){
			if(C_BIRTH == "" || C_BIRTH == undefined){
				alert("생년월일을 입력하세요");
				$("#C_BIRTH").focus();
				return false;
			}


            var birth_pattern =/([0-9]{2}(0[1-9]|1[0-2])(0[1-9]|[1,2][0-9]|3[0,1]))/;
            if (!birth_pattern.test(C_BIRTH) || C_BIRTH.length != 6) {
                alert("생년월일은 6자리 숫자 EX)901203 처럼 입력해주세요");
                $("#C_BIRTH").focus();
                return false;
            }
		}else{
			if(C_JUMIN			 == "" || C_JUMIN == undefined){
				alert("주민등록번호를 입력하세요");
				$("#C_JUMIN").focus();
				return false;
			}
		}
			$.ajax({
				type: "POST",
				url: "./verify.php",
				data: {"name":name,"C_BIRTH":C_BIRTH,"C_JUMIN":C_JUMIN,"type":type},
				dataType: "json",
				success: function (response) {
					if(response.result==1){
						alert(response.msg);
						return false;
					}else{
						alert(response.msg);
						return false;
					}
				}
			});

		});
$("#chk").on("click", function () {
			var sponsor_username = $("#sponsor_username").val();
		if(sponsor_username == "" || sponsor_username == undefined){
			alert("매니저 이름혹은 회원번호를 입력해주세요");
			$("#sponsor_username").focus();
			return false;
		}
		$.ajax({
			type: "POST",
			url: "./user_check.php",
			data: {"recom01":sponsor_username},
			dataType: "json",
			success: function (response) {
				if(response.result == 0){
						$("#sponsor_username").val("");
						$("#sponsearchc").val("");
					alert(response.msg);
				}else{
					$(".list").remove();
					var htm="";
					$.each(response.list, function (index, value) {
						 htm = htm+"<tr style='cursor:pointer;' class='list' valid.id='"+value.id+"' valid.name='"+value.C_ANAME+"' style='height: 40px;'><td>"+value.C_ANAME+"</td><td>"+value.name+"</td><td>"+value.hand+"</td></tr>";
					});

					$("#user_list ").append(htm);
					$(".list").off("click").on("click", function () {

						$("#sponsor_username").val($(this).attr("valid.id"));
						$("#sponsearchc").val($(this).attr("valid.name"));
						$( "#dialog" ).dialog("close");
					});
					// $( "#dialog" ).dialog();
					$( "#dialog" ).dialog({
						minWidth : 600
					});
				}
			}
		});
		});
	});
    //본 예제에서는 도로명 주소 표기 방식에 대한 법령에 따라, 내려오는 데이터를 조합하여 올바른 주소를 구성하는 방법을 설명합니다.
    function map() {
        new daum.Postcode({
            oncomplete: function(data) {
                // 팝업에서 검색결과 항목을 클릭했을때 실행할 코드를 작성하는 부분.

                // 도로명 주소의 노출 규칙에 따라 주소를 표시한다.
                // 내려오는 변수가 값이 없는 경우엔 공백('')값을 가지므로, 이를 참고하여 분기 한다.
                var roadAddr = data.roadAddress; // 도로명 주소 변수
                var extraRoadAddr = ''; // 참고 항목 변수

                // 법정동명이 있을 경우 추가한다. (법정리는 제외)
                // 법정동의 경우 마지막 문자가 "동/로/가"로 끝난다.
                if(data.bname !== '' && /[동|로|가]$/g.test(data.bname)){
                    extraRoadAddr += data.bname;
                }
                // 건물명이 있고, 공동주택일 경우 추가한다.
                if(data.buildingName !== '' && data.apartment === 'Y'){
                   extraRoadAddr += (extraRoadAddr !== '' ? ', ' + data.buildingName : data.buildingName);
                }
                // 표시할 참고항목이 있을 경우, 괄호까지 추가한 최종 문자열을 만든다.
                if(extraRoadAddr !== ''){
                    extraRoadAddr = ' (' + extraRoadAddr + ')';
                }

                // 우편번호와 주소 정보를 해당 필드에 넣는다.
                document.getElementById('C_ZIP').value = data.zonecode;
                document.getElementById("C_ADDR").value = roadAddr;
                document.getElementById("C_ADDR2").focus();

            }
        }).open();
    }
</script>