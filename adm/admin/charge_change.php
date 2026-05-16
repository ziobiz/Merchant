<?
	$idx = $_GET[idx];	
	$sql_id = "select * from $charge_list where idx = '$idx'";
	$db->get($sql_id,$rs,$rn);
	$code = $rs[0]['c_code'];

	$db->get("select * from $member_table where C_CODE='$code'", $rss, $rnn);
	$c_id=$rss[0]['C_ID'];
	
	$date=date("Y-m-d H:i:s");
?>
		
<script src="calendar.js"></script>
		
<div class="block full">
<br>

<script language="javascript">

function signup_ok() 
{
	var frm = document.join_form;
	  		
	 if(frm.id.value=="") {
		alert("아이디를 입력해 주세요.");
		frm.id.focus();
	 }
	 else if(frm.qty.value=="") {
		alert("수량을 입력해 주세요.");
		frm.qty.focus();
	 }
	 else if(frm.price.value=="") {
		alert("시세를 입력해 주세요.");
		frm.price.focus();
	 }
	 else if(frm.usd.value=="") {
		alert("수량을 입력해 주세요.");
		frm.usd.focus();
	 }
	else {frm.submit();}
}
</script>

<form action="charge_update.php" method="post" name="join_form">
<input type="hidden" name="idx" value="<?=$rs[0]['idx']?>">

<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
	<tr> 
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle">아이디</td>
		<td height="25" align="left"><input type="text" name="id" size="20" value="<?=$c_id?>"></td>
	</tr>
	<tr> 
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> ETH수량</td>
		<td height="25" align="left"><input type="text" name="qty" value="<?=$rs[0]['c_qty']?>"></td>
	</tr>
	<tr> 
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> ETH시세</td>
		<td height="25" align="left"><input type="text" name="price" size="20" value="<?=$rs[0]['c_price']?>"></td>
	</tr>
	<tr> 
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> USD수량</td>
		<td height="25" align="left"><input name="usd" type="text" class="input"  value="<?=$rs[0]['c_usd']?>"></td>
	</tr>
	<tr> 
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 코인</td>
		<td height="25" align="left"><input name="type" type="text" class="input"  value="<?=$rs[0]['c_type']?>"></td>
	</tr>
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 등록일</td>
		<td  height="25" align="left"><input type="text" size="20" style="height:25" name="bdate" value="<?=$rs[0]['c_date']?>"></td>
	</tr>
	<tr>
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 입금주소</td>
		<td  height="25" align="left"><input type="text" size="50" style="height:25" name="address" value="<?=$rss[0]['C_ETH']?>"></td>
	</tr>
<?if($_SESSION['adminid']=="padmin"){?>
	<tr> 
	  <td height="25" colspan="2" bgcolor="F7F7F7" align="center"><br>
      <input type="button" style="height:25px; width:150px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" onclick="signup_ok();" value="입금수정" border="1" /><img src="images/white_spacer.gif" width="15"><input type="button" style="height:25px; width:100px; color:#FFFFFF; background-color:#576F55;cursor:pointer; font-weight:bold" onclick="iddel()" value="삭제" border="1" /></td>
	</tr> 
<?}?>
</table>	
</form>

<script type="text/javascript">
  <!--
	function iddel()
{
	var frm = document.join_form;
	if(confirm("삭제하시겠습니까"))
	{
		location.href = "charge_del.php?idx="+frm.idx.value;
	}
}
</script>