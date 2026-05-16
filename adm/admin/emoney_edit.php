<?
$code = $_GET['idx'];
$sql = "select * from $charge_list where idx='$code'";
$db->get($sql, $charges, $chargen);

$member_code = $charges[0]['c_code'];
$sql = "select * from $member_table where C_CODE='$member_code'";
$db->get($sql, $custs, $custn);



if($charges[0]['c_type']=="ct"){
#####

$data = "address=".$custs[0]['C_ETH'];

$ch = curl_init();
curl_setopt ($ch, CURLOPT_URL, $eth_balance);
curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt ($ch, CURLOPT_POST, 1);
curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
$result = curl_exec ($ch);
curl_close ($ch);

$eth_balance = json_decode($result,true);

if ($eth_balance['result'] > 0)   $balance_eth = $eth_balance['result'] / 1000000000000000000;
if($balance_eth=="") $balance_eth=0;

$data = "address=".$custs[0]['C_ETH']."&token=".$usdt_contract;
		 
$ch = curl_init();
curl_setopt ($ch, CURLOPT_URL, $hntc_balance);
curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt ($ch, CURLOPT_POST, 1);
curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
$result_hntc = curl_exec ($ch);
curl_close ($ch);



$hntc_balance = json_decode($result_hntc, true);
$balance_hntc = $hntc_balance['balance'];
}

if($charges[0]['c_type']=="rtt"){
#####

$data = "address=".$custs[0]['C_CTL'];

$ch = curl_init();
curl_setopt ($ch, CURLOPT_URL, $tron_balance);
curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt ($ch, CURLOPT_POST, 1);
curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
$result = curl_exec ($ch);

curl_close ($ch);
$eth_balance = json_decode($result,true);
$balance_eth = $eth_balance["balance"];


//  CTL
$data = "address=".$custs[0]['C_CTL']."&contract=".$ctl_contract;

$ch = curl_init();
curl_setopt ($ch, CURLOPT_URL, $tron_token_balance);
curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt ($ch, CURLOPT_POST, 1);
curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
$result = curl_exec ($ch);
// echo $result;
curl_close ($ch);
$eth_balance = json_decode($result,true);
$balance_hntc = floor($eth_balance["balance"]);


}

?>
<script>

function addsell_ok()
{
	var frm = document.sellfrm;

	if (frm.bdate.value == "") {alert("등록일을 설정해주세요");}
	else if (frm.total.value == "") {alert("입금수량 입력해주세요");}

	
	else {frm.submit();}
}

function delete_sell()
{
	if(confirm("삭제하시겠습니까?"))
	{location.href = "delete_deposit.php?iidx="+<?=$code?>;}
}

</script>


<div class="block full">
<form name='sellfrm' method='POST' action="deposit_edit_ok.php">
<input type="hidden" name="user_id" value="<?=$custs[0]['C_ID']?>">
<input type="hidden" name="iidx" value="<?=$code?>">
<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
<tr>
	<td colspan="2" align="left" style="font-size:13px"><b>입금 수정</b></td>
</tr>
<tr>
	<td height="30" class="adcon">등록일</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10"><input type="text" size="20" style="height:25" name="bdate" value="<?=$charges[0]['c_date']?>"></td>
</tr>
<tr>
	<td width="15%" height="30" class="adcon">요청자 ID</td>
	<td width="85%"><img src="image/white_spacer.gif" width="10"><?=$custs[0]['C_ID']?>
	</td>
</tr>
<tr>
	<td height="27" class="adcon"><?if($charges[0]['c_type']=="ct"){?>ETH<?}else{?>TRX<?}?>주소</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10">
		<?if($charges[0]['c_type']=="ct"){?><?=$custs[0]['C_ETH']?><a href="https://etherscan.io/address/<?=$custs[0]['C_ETH']?>#tokentxns" target="_blank">[내역조회]</a><?}else{?><?=$custs[0]['C_CTL']?><a href="https://tronscan.org/#/address/<?=$custs[0]['C_CTL']?>/transactions" target="_blank">[내역조회]</a><?}?>
	</td>
</tr>

<tr>
	<td height="27" class="adcon"><?if($charges[0]['c_type']=="ct"){?>ETH<?}else{?>TRX<?}?>수량</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10">
		<?=$balance_eth?> (트론이 3개 이상 있을때 처리가 가능합니다.)
	</td>
</tr>
<tr>
	<td height="30" class="adcon">코인종류</td>
	<td><img src="image/white_spacer.gif" width="10">
	<?=$charges[0]['c_type']?>
	<input type="hidden" name="coins" value="<?=$charges[0]['c_type']?>">
	<!-- <select name="coins">
	<option value='ct' <?if($charges[0]['c_type']=="ct"){?>selected<?}?>>CT</option>
	<option value='ctl' <?if($charges[0]['c_type']=="ctl"){?>selected<?}?>>CTL</option>
	</select> -->
	</td>
</tr>
<tr>

<tr>
	<td height="27" class="adcon">입금 수량</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10">
		<input type="text" size="20" style="height:25" name="total" value="<?=$charges[0]['c_qty']?>">
	</td>
</tr>


<tr>
	<td height="27" class="adcon">TXID</td>
	<td colspan="2"><img src="image/white_spacer.gif" width="10">
		<input type="text" size="20" style="height:25px;width:350px;" name="txid"  value="<?=$charges[0]['c_txid']?>"  >
	</td>
</tr>
<tr>
	<td height="30" class="adcon">입금상태</td>
	<td><img src="image/white_spacer.gif" width="10">
	<select name="c_state">
	<option value='0' <?if($charges[0]['c_state']=="0"){?>selected<?}?>>미입금</option>
	<option value='1' <?if($charges[0]['c_state']=="1"){?>selected<?}?>>입금</option>
	</select>
	</td>
</tr>

<tr><td colspan="2"height="50" align="center"><input type="button" name="pradd" value="입금 수정" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer;font-weight:bold" onclick="addsell_ok()">&nbsp;&nbsp;<input type="button" name="pradd" value="입금 삭제" style="height:25px; width:100px; color:#FFFFFF; background-color:#E8320D;cursor:pointer;font-weight:bold" onclick="delete_sell()"></td></tr>
</table>
</form>