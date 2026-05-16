<script>

function addsell_ok()
{
	var frm = document.sellfrm;

	if (frm.send_id.value == "") {alert("보내는 사람 아이디를 선택하세요.");}
	else if (frm.receive_id.value == "") {alert("받는 사람 아이디를 선택하세요.");}
	else if (frm.total.value == "") {alert("금액을 입력해주세요");}


	else {frm.submit();}
}

</script>
<style>
	.chosen-container {width:100% !important;margin-bottom:10px;}
</style>
<?
$db->get("select *  from $member_table order by C_CODE ASC", $custs, $custn);
?>
<div class="block full">
<form name='sellfrm' method='POST' action="emoney_add_ok.php">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
<tr>
	<td colspan="2" align="left" style="font-size:13px"><b>P2P등록</b></td>
</tr>
<tr>
	<td height="30" class="adcon">등록일</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10"><input type="text" size="20" style="height:25" name="bdate" value="<?=date("Y-m-d H:i:s")?>"></td>
</tr>
<tr>
	<td width="15%" height="30" class="adcon">보내는 사람 ID</td>
	<td width="85%"><img src="image/white_spacer.gif" width="10">
	<select class="phone_select C_ID" name='send_id' id="send_id" >
		<option value="">선택하세요</option>
		<?foreach ($custs as $key => $value) {
			if($value["C_DIV"] == 0){
				$C_DIV="멤버십";
			}else{
				$C_DIV="icopay";
			}
			if($value["C_ID"] =="bigboss")$sel="selected";
			else $sel="";
			?>
			<option  <?=$sel?> value="<?=$value['C_ID']?>">
			<?=$value["C_ID"]?>(<?=$value["C_NAME"]?> 생일:<?=$value["C_BIRTH"]?> 번호:<?=$value["C_HAND"]?> 추천:<?=$value["C_C_CODE"]?> 타입:<?=$C_DIV?>)
		</option>
		<?}?>
	</select>

	</td>
</tr>
<tr>
	<td width="15%" height="30" class="adcon">받는 사람 ID</td>
	<td width="85%"><img src="image/white_spacer.gif" width="10">
	<select class="phone_select C_ID" name='receive_id' id="receive_id" >
		<option value="">선택하세요</option>
		<?foreach ($custs as $key => $value) {
			if($value["C_DIV"] == 0){
				$C_DIV="멤버십";
			}else{
				$C_DIV="icopay";
			}

			?>
			<option  <?=$sel?> value="<?=$value['C_ID']?>">
			<?=$value["C_ID"]?>(<?=$value["C_NAME"]?> 생일:<?=$value["C_BIRTH"]?> 번호:<?=$value["C_HAND"]?> 추천:<?=$value["C_C_CODE"]?> 타입:<?=$C_DIV?>)
		</option>
		<?}?>
	</select>

	</td>
</tr>
<tr>
	<td height="27" class="adcon">금액</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10">
		<input type="text" size="20" style="height:25" name="total">
	</td>
</tr>
<tr>
	<td height="27" class="adcon">메모</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10">
		<input type="text" size="100" style="height:25" name="c_txid">
	</td>
</tr>

<tr><td colspan="2"height="50" align="center"><input type="button" name="pradd" value="P2P 등록" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer;font-weight:bold" onclick="addsell_ok()">&nbsp;&nbsp;</td></tr>
</table>
</form>
<script>
		$(document).ready(function () {
		$(".C_ID").chosen({
    disable_search_threshold: 10,
	search_contains:true,
    no_results_text: "내역이 없습니다",
    width: "95%"
  });
});

</script>