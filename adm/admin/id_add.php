<script language="javascript">
function saveid()
{
	var frm = document.idchange;
	
	if (frm.id.value == "")
	{
		alert('ID를 넣으세요');
		frm.id.focus();
	}
	else if (frm.pwd.value == "")
	{
		alert('비밀번호를 넣으세요');
		frm.pwd.focus();
	}
	else
	{
		frm.submit();
	}
}
</script>
		

<?
$date = date("Y-m-d");
?>
<form action="id_insert_ok.php" method="post" name="idchange">
<div class="block full">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td width="100%">
    <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td colspan="2" class="style2" align="center">관리자 ID 등록</td>
    </tr>
  <tr>
    <td width="15%" class="adcon" valign="absmiddle">등록일</td>
    <td width="85%" class="style6">&nbsp;&nbsp;<input name="date" type="text" id="date" onKeyPress="document.write(event.keyCode);event.keyCode=null;" size="12" value="<?=$date?>">
    <img src="images/date.jpg" alt="날짜 선택" onClick="openCalendar(document.all('date'));" height="20" align="absmiddle"></td>
    </tr>
  <tr>
  <tr>
    <td class="adcon">아이디</td>
    <td class="style15">&nbsp;&nbsp;<input type="text" name="id" size="20" maxlength="20"> </td>
    </tr>
  <tr>
    <td class="adcon">비밀번호</td>
    <td class="style15">&nbsp;&nbsp;<input type="text" name="pwd" size="20" maxlength="20"></td>
    </tr>
  <tr>
    <td class="adcon">담당자</td>
    <td class="style15">&nbsp;&nbsp;<input type="text" name="name" size="20" maxlength="20" value=""></td>
  </tr>
  <tr>
    <td class="adcon">연락처</td>
    <td class="style15">&nbsp;&nbsp;<input type="text" name="tel" size="20" maxlength="20" value=""></td>
  </tr>
  <tr>
    <td class="adcon">핸드폰</td>
    <td class="style15">&nbsp;&nbsp;<input type="text" name="hand" size="20" maxlength="20" value=""></td>
  </tr>
  <tr>
    <td class="adcon">권한</td>
    <td class="style15">&nbsp;&nbsp;<input type="text" name="level" size="20" maxlength="20" value=""> 모든 권한은 10/ 회원/카드는 3 으로 넣어주세요  </td>
  </tr>

  <tr>
    <td colspan="2" align="center"><input type="button" name="pradd" value="등록" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
    </tr>
</table>

    </td>
  </tr>
</table>
</form>
