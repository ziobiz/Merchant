<script src="calendar.js"></script>

<?
	$idx = $_GET['idx'];
	$db->get("select * from money_upgrade where idx='$idx'", $rs, $rn);

	$buyer_id = $rs[0]['c_id'];
	$db->get("select * from $member_table where C_ID='$buyer_id'", $buys, $buyn);


?>
<link rel="stylesheet" href="../lib/link.css">
<script src="../lib/common.js"> </script>
	<script type="text/javascript" language="javascript" src="calendar/Calendar.js"></script>
	<script type="text/javascript" language="javascript">
		g_cssAddr = "calendar/Calendar.css"; //Calendar.css가 다른 폴더에 있을 경우 그 경로 명시
	</script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<form name="sell_add" method="post" action="sell_change_ok.php">
<input type="hidden" name="idx" value="<?=$idx?>">
<input type="hidden" name="pack_type" value="">
<input type="hidden" name="old_state1" value="<?=$rs[0]['c_state1']?>">

<div class="block full">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
<tr>
	<td colspan="2" align="left" style="font-size:13px"><b>매출수정</b></td>
</tr>
<tr>
	<td width="15%" height="30" class="adcon" >등록일</td>
	<td width="85%"><input type="text" name="dates" value="<?=$rs[0]['c_date']?>" onclick="fnPopUpCalendar(dates,dates,'yyyy-mm-dd')"></td>
</tr>
<tr>
	<td height="30" class="adcon">구매금액</td>
	<td>

	<input type="text" name="cash"  value="<?=$rs[0]['c_cash']?>">
	</td>
</tr>
<tr>
	<td height="30" class="adcon">구매금액(PV)</td>
	<td>
	<input type="text" name="amount"  value="<?=$rs[0]['c_pv']?>">
	</td>
</tr>

<tr>
	<td height="30" class="adcon">종류</td>
	<td>
	<select name="coin_type">
		<option value="">코인선택</option>
		<option value="KRW" <?if($rs[0]['c_type2']=="KRW")echo("selected")?>>KRW</option>
	</select>
	</td>
</tr>

<tr>
	<td height="30" class="adcon">매출유형</td>
	<td>

		<? $state = $rs[0]['c_state'];

		?>
		<select name="ststus">
			<option value="new" <?if($state=="new")echo("selected")?>>new</option>
			<option value="upgrade" <?if($state=="upgrade")echo("selected")?>>upgrade</option>
			<option value="injung" <?if($state=="injung")echo("selected")?>>injung</option>
		</select>
	</td>
</tr>

<tr>
	<td height="30" class="adcon">매출상태</td>
	<td>
	<select name="status1">

		<option value="Request" <?if($rs[0]['c_state1']=="Request")echo("selected")?>>Request</option>
		<option value="Active" <?if($rs[0]['c_state1']=="Active")echo("selected")?>>Active</option>
		<option value="Cancle" <?if($rs[0]['c_state1']=="Cancle")echo("selected")?>>Cancle</option>
	</select>
	</td>
</tr>

<!-- <tr>
	<td height="30" class="adcon">Txid</td>
	<td><input type="text" name="txid" size="80" value="<?=$rs[0]['c_txid']?>">
	</td>
</tr> -->

<tr>
	<td height="30" class="adcon">구매자ID</td>
	<td><?=$buys[0]['C_ID']?></td>
</tr>
<tr>
	<td height="30" class="adcon">주문번호</td>
	<td><?=$rs[0]['c_order']?></td>
</tr>

<tr><td  height="50" colspan="2" align="center"><input type="button" name="pradd" value="매출 수정" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer;font-weight:bold" onclick="addsell_ok()">&nbsp;&nbsp;<input type="button" name="pradd" value="삭제" style="height:25px; width:100px; color:#FFFFFF; background-color:#F61606;cursor:pointer;font-weight:bold" onclick="del_sell()"></td></tr>
</table>

</form>

<script language="javascript">

function addsell_ok()
{
	var frm = document.sell_add;

		frm.submit();
}

function del_sell()
{
	var frm = document.sell_add;
	if(confirm("삭제하시겠습니까?"))
	{
		location.href = "delete_sell.php?idx="+frm.idx.value;
	}
}

</script>