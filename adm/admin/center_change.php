<script language="javascript">
function saveid()
{
	var frm = document.idchange;
	
	if (frm.id.value == "")
	{
		alert('센터이름을 입력하세요');
		frm.id.focus();
	}
	else
	{
		frm.submit();
	}
}

function delete_center(idsx)
{
	location.href = "delete_center.php?idxs="+idsx;	
}
</script>
		
<br>
<?
$date = date("Y-m-d");
	$idx = $_GET['idx'];	
	$sql_id = "select * from center where idx = '$idx'";
	$db->get($sql_id,$rs,$rn);

?>
<form action="center_change_ok.php" method="post" name="idchange">
<input type="hidden" name="idx" value="<?=$idx?>">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td width="600">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td colspan="2" class="style2" align="center">센터정보 수정</td>
    </tr>
  <tr>
    <td width="15%" class="adcon" >등록일</td>
    <td width="85%" class="style6">&nbsp;&nbsp;<input name="date" type="text" id="date" size="12" value="<?=$date?>">
    <!-- <img src="images/date.jpg" alt="날짜 선택" onClick="openCalendar(document.all('date'));" height="20" align="absmiddle"> --></td>
  </tr>
  <tr>
    <td class="adcon">센터이름</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="id" size="20" maxlength="20" value="<?=$rs[0][c_name]?>"></td>
    </tr>
  <tr>
    <td class="adcon">아이디</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="charge" size="20" maxlength="20" value="<?=$rs[0][c_charge]?>"></td>
  </tr>
  <tr>
    <td class="adcon">연락처</td>
    <td class="style6">&nbsp;&nbsp;<input type="text" name="tel" size="20" maxlength="20" value="<?=$rs[0][c_tell]?>"></td>
  </tr>
   <!-- <tr>
	<td height="30" class="adcon">판권</td>
	<td>&nbsp;&nbsp;
	<select name="center_type">
		<option value="">판권선택</option>
		<option value="0" <?if($rs[0]['c_gubun']=="0")echo("selected")?>>판권없음</option>
		<option value="1" <?if($rs[0]['c_gubun']=="1")echo("selected")?>>대리점</option>
		<option value="2" <?if($rs[0]['c_gubun']=="2")echo("selected")?>>총판</option>
		<option value="3" <?if($rs[0]['c_gubun']=="3")echo("selected")?>>지사</option>
	</select>
	</td>
</tr> -->
  <tr>
    <td colspan="2" align="center"><br><input type="button" name="pradd" value="등록" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"> &nbsp; <input type="button" name="pradd" value="삭제" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="delete_center(<?=$idx?>)"></td>
    </tr>
</table>

    </td>
  </tr>
</table>
</form>
