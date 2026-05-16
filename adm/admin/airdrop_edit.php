<?
	$code = $_GET['idx'];
	$sql = "select * from $airdrop_table where idx='$code'";
	$db->get($sql, $charges, $chargen);


?>
<script>

function addsell_ok()
{
	var frm = document.sellfrm;

	if (frm.c_date.value == "") {alert("등록일을 설정해주세요");}
	else if (frm.c_qty.value == "") {alert("수량 입력해주세요");}

	
	else {frm.submit();}
}

function delete_sell()
{
	if(confirm("삭제하시겠습니까?"))
	{location.href = "delete_airdrop.php?iidx="+<?=$code?>;}
}

</script>


<div class="block full">
<form name='sellfrm' method='POST' action="airdrop_edit_ok.php">
<input type="hidden" name="user_id" value="<?=$charges[0]['c_id']?>">
<input type="hidden" name="iidx" value="<?=$code?>">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
<tr>
	<td colspan="2" align="left" style="font-size:13px"><b>입금 수정</b></td>
</tr>
<tr>
	<td height="30" class="adcon">등록일</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10"><input type="text" size="20" style="height:25" name="c_date" value="<?=$charges[0]['c_date']?>"></td>
</tr>
<tr>
	<td width="15%" height="30" class="adcon">요청자 ID</td>
	<td width="85%"><img src="image/white_spacer.gif" width="10"><?=$charges[0]['c_id']?>
	</td>
</tr>
<tr>
	<td height="27" class="adcon">수량</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10">
		<input type="text" size="20" style="height:25" name="c_qty" value="<?=$charges[0]['c_qty']?>">
	</td>
</tr>

<tr>
	<td height="27" class="adcon">내용</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10">
		<input type="text" size="20" style="height:25px;width:350px;" name="c_content"  value="<?=$charges[0]['c_content']?>"  >
	</td>
</tr>

<tr><td colspan="2"height="50" align="center"><input type="button" name="pradd" value="입금 수정" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer;font-weight:bold" onclick="addsell_ok()">&nbsp;&nbsp;<input type="button" name="pradd" value="입금 삭제" style="height:25px; width:100px; color:#FFFFFF; background-color:#E8320D;cursor:pointer;font-weight:bold" onclick="delete_sell()"></td></tr>
</table>
</form>