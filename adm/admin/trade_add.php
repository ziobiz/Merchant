<? $db->get("select * from $su_list", $rs, $rn);

?>



<div class="block full">
<form name='tradefrm' method='POST' action="trade_add_ok.php">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
<tr>
	<td colspan="2" align="left" style="font-size:13px"><b>트레이드 리스트 등록</b></td>
</tr>

<tr>
	<td height="30" class="adcon">가격</td>
	<td><img src="image/white_spacer.gif" width="10">

	
		<input type="number" name="price" id="price" value="">
	</td>
</tr>
<tr>
	<td height="30" class="adcon">한계 수량</td>
	<td><img src="image/white_spacer.gif" width="10">

	
		<input type="number" name="maxAmount" id="maxAmount" value="">
	</td>
</tr>

<tr>
	<td height="30" class="adcon">코인 종류</td>
	<td><img src="image/white_spacer.gif" width="10">
	<select name="c_type">
		<option value="RTT">RTT</option>
	</select>
	</td>
</tr>



<tr><td colspan="2"height="50" align="center"><input type="button" name="pradd" value="매출 등록" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer;font-weight:bold" onclick="addsell_ok()">&nbsp;&nbsp;</td></tr>
</table>
</form>

<script>
function addsell_ok()
{
	var frm = document.tradefrm;
	
	if (frm.price.value == "") {alert("가격을 입력해주세요");}
	else if (frm.maxAmount.value == "") {alert("한계수량을 입력해주세요");}
	
	else {frm.submit();}
}

</script>