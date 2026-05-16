<?
	$idx = $_GET[idx];	
	$sql_id = "select * from admanager where idx = '$idx'";
	$db->get($sql_id,$rs,$rn);
  // echo ("<script>alert(333)</script>");
// <script> 태그가 그냥 문자열로 변환되고, 스크립트가 실행되지 않는다.
// echo ( htmlspecialchars("<script>alert(333)</script>") );
?>
		
<div class="block full">
<form action="id_change_ok.php" method="post" name="idchange">
<input type="hidden" name="idx" value="<?=$idx?>">

<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td width="600">
   <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td colspan="2" class="style2" align="center"> ID 수정</td>
    </tr>
  <tr>
    <td colspan="2" class="style2" height="20"></td>
    </tr>
    
  <tr>
    <td width="15%" class="adcon">등록일</td>
    <td width="85%"  class="style6">&nbsp;&nbsp;<input name="date" type="text" id="date" onKeyPress="document.write(event.keyCode);event.keyCode=null;" size="12" value="<?=$rs[0][date]?>">
    <img src="images/date.jpg" alt="날짜 선택" onClick="openCalendar(document.all('date'));" height="20" align="absmiddle"></td>
    </tr>
  <tr>
    <td class="adcon">아이디</td>
    <td class="style6">&nbsp;&nbsp;<?=$rs[0][uid]?></td>
    </tr>
  <tr>
    <td class="adcon">비밀번호</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="pwd" size="20" maxlength="20" value=""></td>
    </tr>
  <tr>
    <td class="adcon">담당자</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="name" size="20" maxlength="20"  value="<?=$rs[0]['name']?>"></td>
  </tr>
  <tr>
    <td class="adcon">연락처</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="tel" size="20" maxlength="60" value="<?=$rs[0]['tel']?>"></td>
  </tr>
  <tr>
    <td class="adcon">핸드폰</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="hand" size="20" maxlength="60" value="<?=$rs[0]['hand']?>"></td>
  </tr>
  <tr>
    <td class="adcon">레벨</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="level" size="20" maxlength="20" value="<?=$rs[0]['level']?>"></td>
  </tr>

  <tr>
    <td colspan="2" align="center"><br><input type="button" name="pradd" value="수정" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer;font-weight:bold" onClick="saveok(1)">&nbsp;&nbsp;&nbsp;
      <input type="button" name="pradd2" value="삭제" style="height:25px; width:100px; color:#FFFFFF; background-color:#6A815A;cursor:pointer;font-weight:bold" onclick="iddel()" /></td>
  </tr>
</table>

    </td>
  </tr>
</table>
<script language="javascript">
function saveok()
{
	var frm = document.idchange;
	
	if (frm.pwd.value == "")
	{
		alert('비밀번호를 넣으세요');
		frm.pwd.focus();
	}
	else
	{
		frm.submit();
	}
}

function iddel()
{
	var frm = document.idchange;
	if(confirm("삭제하시겠습니까"))
	{
		location.href = "delete_id.php?idx="+frm.idx.value;
	}
}
</script>

</form>
