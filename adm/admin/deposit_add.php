<script>

function addsell_ok()
{
	var frm = document.sellfrm;

	if (frm.user_id.value == "") {alert("아이디를 입력하세요.");}
	else if (frm.bdate.value == "") {alert("등록일을 설정해주세요");}
	else if (frm.total.value == "") {alert("입금수량 입력해주세요");}
	else if (frm.coins.value == "") {alert("코인종류 선택해주세요");}
	
	else {frm.submit();}
}

</script>


<div class="block full">
<form name='sellfrm' method='POST' action="deposit_add_ok.php">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
<tr>
	<td colspan="2" align="left" style="font-size:13px"><b>입금등록</b></td>
</tr>
<tr>
	<td height="30" class="adcon">등록일</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10"><input type="text" size="20" style="height:25" name="bdate" value="<?=date("Y-m-d H:i:s")?>"></td>
</tr>
<tr>
	<td width="15%" height="30" class="adcon">요청자 ID</td>
	<td width="85%"><img src="image/white_spacer.gif" width="10"><input type="text" size="20" style="height:25" name="user_id"  value="">
	</td>
</tr>
<tr>
	<td height="27" class="adcon">입금수량</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10">
		<input type="text" size="20" style="height:25" name="total">
	</td>
</tr>
<tr>
	<td height="30" class="adcon">코인종류</td>
	<td><img src="image/white_spacer.gif" width="10">
	<select name="coins">
	<option value='trx'>TRX</option>
	</select>
	</td>
</tr>
<tr>
	<td height="30" class="adcon">상태</td>
	<td><img src="image/white_spacer.gif" width="10">
	<select name="status">
	<!-- <option value='0' <?if($charges[0]['c_state']=='0'){?>selected<?}?>>미입금</option> -->
	<option value='1' <?if($charges[0]['c_state']=='1'){?>selected<?}?>>입금완료</option>
	</select>
	</td>
</tr>
<tr><td colspan="2"height="50" align="center"><input type="button" name="pradd" value="입금 등록" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer;font-weight:bold" onclick="addsell_ok()">&nbsp;&nbsp;</td></tr>
</table>
</form>