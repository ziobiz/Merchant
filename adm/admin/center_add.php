<script language="javascript">
function saveid()
{
	var frm = document.idchange;
	
	if (frm.id.value == "")
	{
		alert('센터이름을 입력하세요');
		frm.id.focus();
	}
	else {frm.submit();}
}
</script>
		
<br>
<?
$date = date("Y-m-d");
?>
<form action="center_insert_ok.php" method="post" name="idchange">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td width="600">
    <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td colspan="2" class="style2" align="center" width="999">센터 등록</td>
    </tr>
  <tr>
    <td width="15%" class="adcon" >등록일</td>
    <td width="85%" class="style6">&nbsp;&nbsp;<input name="date" type="text" id="date" onKeyPress="document.write(event.keyCode);event.keyCode=null;" size="12" value="<?=$date?>">
    <!-- <img src="images/date.jpg" alt="날짜 선택" onClick="openCalendar(document.all('date'));" height="20" align="absmiddle"> --></td>
    </tr>
  <tr>
  <tr>
    <td class="adcon">센터이름</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="id" size="20" maxlength="20"> </td>
    </tr>
  <tr>
    <td class="adcon">아이디</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="charge" size="20" maxlength="20" value=""></td>
  </tr>
  <tr>
    <td class="adcon">연락처</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="tel" size="20" maxlength="20" value=""></td>
  </tr>
  <!-- <tr>
	<td height="30" class="adcon">판권</td>
	<td>&nbsp;&nbsp;
	<select name="center_type">
		<option value="">판권선택</option>
		<option value="0">판권없음</option>
		<option value="1">대리점</option>
		<option value="2">총판</option>
		<option value="3">지사</option>
	</select>
	</td>
</tr> -->
  <tr>
    <td colspan="2" align="center"><br><input type="button" name="pradd" value="등록" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
    </tr>
</table>

    </td>
  </tr>
</table>
</form>
