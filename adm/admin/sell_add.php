<? $db->get("select * from $su_list", $rs, $rn);




$db->get("select sum(c_cash) as total from $sell_table where c_id='".$_GET['id']."' and c_state1='Active' ", $sells, $selln);
?>
<script>
function addsell_ok()
{
	var frm = document.sellfrm;

	if (frm.bdate.value == "") {alert("등록일을 설정해주세요");}
	<?if($sells[0]['total'] == 0){?>
		
		//else if (frm.h_username.value == "") {alert("후원인을 입력해주세요");}
		

	<?}?>
	else if (frm.amount.value == "") {alert("매출 금액을 선택해주세요");}
	else if (frm.coin_type.value == "") {alert("코인 종류를 선택해주세요");}
	else if (frm.status.value == "") {alert("매출 상태를 설정하세요");}
	else {frm.submit();}
}

</script>

<?
	if ($_GET['id'] != "")
	{
		$db->get("select * from $member_table where C_ID='".$_GET['id']."'", $custs, $custn);
	}
?>
<div class="block full">
<form name='sellfrm' method='POST' action="sell_add_ok.php">
<input type="hidden" name="cidflag" value="n">
		<input type="hidden" name="hidflag" value="n">
		<input type="hidden" name="input_cash" value="">
		<input type="hidden" name="csponid" value="">
		<input type="hidden" name="confirm_cid" value="">
		<input type="hidden" name="confirm_hid" value="">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
<tr>
	<td colspan="2" align="left" style="font-size:13px"><b>신규매출등록</b></td>
</tr>
<tr>
	<td height="30" class="adcon">등록일</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10"><input type="text" size="20" style="height:25" name="bdate" value="<?=date("Y-m-d H:i:s")?>"></td>
</tr>
<tr>
	<td width="15%" height="30" class="adcon">구매자 ID</td>
	<td width="85%"><img src="image/white_spacer.gif" width="10"><input type="text" size="20" style="height:25" name="user_id"  value="<?=$_GET['id']?>" readonly>
	</td>
</tr>

<tr>
	<td height="30" class="adcon">구매금액(PV)</td>
	<td><img src="image/white_spacer.gif" width="10">
	<!-- <select name="amount" id="amount">
	<?foreach ($amount_array as $key => $value) {
		if($value==0) continue;?>
		<option value="<?=$key?>"><?=number_format($value)?></option>
		<?
	}?>
	</select> -->
	<input type="text" size="20" style="height:25" name="amount">
	
	<!-- <?=number_format($sells[0]['total'])?> -->
	</td>
</tr>

<tr>
	<td height="30" class="adcon"> 종류</td>
	<td><img src="image/white_spacer.gif" width="10">
	<select name="coin_type">
		<option value="KRW">KRW</option>
	</select>
	</td>
</tr>


<tr>
	<td height="30" class="adcon">매출유형</td>
	<td><img src="image/white_spacer.gif" width="10">
	<select name="status">
		
		<option value="new">new</option>
		<option value="upgrade">upgrade</option>
		<option value="injung">injung</option>
	</select>
	</td>
</tr>

<?if($sells[0]['total'] == 0){?>

			<!-- <tr>
				<td width="127" class="style1">&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 후원인</td>
				<td height="25" align="left">
					<table width="50%" border="0" cellpadding="0" cellspacing="0">
						<tr valign="bottom">

							<td width="139" valign="middle" nowrap="nowrap"><input name="h_username" type="text" id="sponsor_husername" size="15" maxlength="15" class="input" value=""><img src="images/white_spacer.gif" width="10" height="10" border="0"> </td>

							<td width="116" align="left" valign="middle"><input type="button" value="후원인확인" style="height:22px; width:90px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" onClick="check_spon_s('h')"> </td>

							<td width="256" align="left" valign="middle" class="message1"><input type='text' name='sponsearchch' value="" readonly></td>
						</tr>
					</table>
				</td>
			</tr>  -->
<!-- <tr>
	<td width="15%" height="30" class="adcon">후원좌우선택</td>
	<td width="85%"><select name='gu'>
		<option value=''>선택</option> 
		<option value='1'>LEFT</option>
		<option value='2'>RIGHT</option>
		</select>
	</td>
</tr> -->


<?}?>
<tr>
	<td height="30" class="adcon">매출상태</td>
	<td><img src="image/white_spacer.gif" width="10">
	<select name="status1">
		
		<option value="Request">Request</option>
		<option value="Active">Active</option>
		<option value="Cancle">Cancle</option>
	</select>
	</td>
</tr>

<tr><td colspan="2"height="50" align="center"><input type="button" name="pradd" value="매출 등록" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer;font-weight:bold" onclick="addsell_ok()">&nbsp;&nbsp;</td></tr>
</table>
</form>

