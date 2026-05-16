<script src="calendar.js"></script>

<?
	$idx = $_GET["idx"];
	$db->get("select * from tradeInfo where idx='$idx'", $rs, $rn);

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
<form name="sell_add" method="post" action="trade_change_ok.php">
<input type="hidden" name="idx" value="<?=$idx?>">
<input type="hidden" name="pack_type" value="">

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
	<td height="30" class="adcon">가격</td>
	<td>
		<input type="text" name="price"  value="<?=$rs[0]['price']?>">
	</td>
</tr>
<tr>
	<td height="30" class="adcon">한계수량</td>
	<td>
		<input type="text" name="maxAmount"  value="<?=$rs[0]['maxAmount']?>">
	</td>
</tr>

<tr>
	<td height="30" class="adcon">코인 종류</td>
	<td>
	<select name="c_type">
		<option value="">코인선택</option>
		<option value="RTT" <?if($rs[0]['c_type']=="RTT")echo("selected")?>>RTT</option>
		<!-- <option value="pando" <?if($rs[0]['c_type2']=="pando")echo("selected")?>>pando</option> -->
	</select>
	</td>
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
		location.href = "delete_trade.php?idx="+frm.idx.value;
	}
}

</script>