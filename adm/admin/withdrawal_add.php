<script>

function addsell_ok()
{
	var frm = document.sellfrm;

	if (frm.user_id.value == "") {alert("아이디를 입력하세요.");}
	else if (frm.bdate.value == "") {alert("등록일을 설정해주세요");}
	else if (frm.total.value == "") {alert("출금수량 선택해주세요");}
	else if (frm.addr.value == "") {alert("주소를 입력하세요.");}
	else if (frm.status.value == "") {alert("상태를 설정하세요");}
	
	else {frm.submit();}
}

</script>


<div class="block full">
<form name='sellfrm' method='POST' action="withdrawal_add_ok.php">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
<tr>
	<td colspan="2" align="left" style="font-size:13px"><b>출금등록</b></td>
</tr>
<tr>
	<td height="30" class="adcon">등록일</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10"><input type="text" size="20" style="height:25" name="bdate" value="<?=date("Y-m-d H:i:s")?>"></td>
</tr>
<tr>
	<td width="15%" height="30" class="adcon">구매자 ID</td>
	<td width="85%"><img src="image/white_spacer.gif" width="10"><input type="text" size="20" style="height:25" name="user_id"  value="<?=$_GET['id']?>">
	</td>
</tr>

<tr>
	<td height="27" class="adcon">출금수량</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10">
		<input type="text" size="20" style="height:25" name="total">
	</td>
</tr>
<tr>
	<td height="27" class="adcon">출금주소</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10">
		<input type="text" size="20" style="height:25" name="addr"  value=""  >
	</td>
</tr>
<tr>
	<td height="30" class="adcon">상태</td>
	<td><img src="image/white_spacer.gif" width="10">
	<select name="status">
	<option value='Request'>Request</option>
	<option value='Complete'>Complete</option>
	</select>
	</td>
</tr>

<tr><td colspan="2"height="50" align="center"><input type="button" name="pradd" value="출금 등록" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer;font-weight:bold" onclick="addsell_ok()">&nbsp;&nbsp;</td></tr>
</table>
</form>