<script src="calendar.js"></script>

<?
	$idx = $_GET[idx];
	$db->get("select * from money_upgrade where idx='$idx'", $rs, $rn);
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
	<td height="30" class="adcon">금액</td>
	<td>
		<select name="cash">
			<option value="500" <?if($rs[0]['c_cash']=="500")echo("selected")?>>500$</option>
			<option value="1000" <?if($rs[0]['c_cash']=="1000")echo("selected")?>>1,000$</option>
			<option value="5000" <?if($rs[0]['c_cash']=="5000")echo("selected")?>>5,000$</option>
			<option value="10000" <?if($rs[0]['c_cash']=="10000")echo("selected")?>>10,000$</option>
			<option value="50000" <?if($rs[0]['c_cash']=="50000")echo("selected")?>>50,000$</option>
			<option value="100000" <?if($rs[0]['c_cash']=="100000")echo("selected")?>>100,000$</option>
		</select>
	</td>
</tr>
<tr>
	<td height="30" class="adcon">채굴 상태</td>
	<td>
		<? $state = $rs[0]['c_state'] ?>
		<select name="ststus">
			<option value="Request" <?if($state=="Request")echo("selected")?>>Request</option>
			<option value="Refund" <?if($state=="Refund")echo("selected")?>>Refund</option>
			<option value="Active" <?if($state=="Active")echo("selected")?>>Active</option>
		</select>
	</td>
</tr>
<tr>
	<td height="30" class="adcon">타입</td>
	<td>
		<select name="types">
			<option value="new" <?if($rs[0]['c_type2']=="new")echo("selected")?>>new</option>
			<option value="injung" <?if($rs[0]['c_type2']=="injung")echo("selected")?>>injung</option>
		</select>
		</td>
</tr>
<tr>
	<td height="30" class="adcon">구매자ID</td>
	<td><?=$rs[0]['c_id']?></td>
</tr>
<!-- <tr>
	<td bgcolor="#C0C0C0" class="adcon">입금구분</td>
	<td colspan="2" bgcolor="#D7D7D7"><img src="../image/white_spacer.gif" width="10">
	<select name="gu">
			<option value=""  selected="selected">입금구분</option>
			<option value="cash">현금</option>
			<option value="card">카드</option>
	</select>
	<input type="hidden" name="gu_real" value="">
	</td>
</tr> -->
<tr><td  height="50" colspan="2" align="center"><input type="button" name="pradd" value="매출 수정" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer;font-weight:bold" onclick="addsell_ok()">&nbsp;&nbsp;<!--<input type="button" name="pradd" value="카드 초기화" style="height:25px; width:100px; color:#FFFFFF; background-color:#6A815A;cursor:pointer;font-weight:bold" onclick="init_ok()">--><input type="button" name="pradd" value="삭제" style="height:25px; width:100px; color:#FFFFFF; background-color:#F61606;cursor:pointer;font-weight:bold" onclick="del_sell()"></td></tr>
</table>
<script language="javascript">
/*
function winOpen(gubun,um,cname)
{
	window.open("member_search2.php?gubun="+gubun+"&cname="+cname+"&um="+um,"member","top=100,left=200,width=370,height=500");
}

function winOpen_pr()
{
	window.open("product_search.php?","product","top=100,left=200,width=370,height=500");
}
*/
function addsell_ok()
{
	var frm = document.sell_add;

		frm.submit();
}
/*
function init_ok()
{
	var frm = document.sell_add;

	if (frm.bdate.value != "0000-00-00 00:00:00")
	{
		alert("사용된 카드는 변경할수 없습니다.");
	}
	else
	{
		location.href = "init_card.php?idx="+frm.idx.value+"&sub="+frm.subpage.value+"&start="+frm.start.value;
	}
}

function selectjisa(values)
{
	var frm = document.member_change;

	frm.jisa_name.value = values;
}

function selectygu(values)
{
		var frm = document.sell_add;
		frm.gu_real.value = values;
}

function selectysgu(values)
{
		var frm = document.sell_add;
		frm.sgu_real.value = values;
}

function calcvalue(i_su)
{
	var frm = document.sell_add;
	var cash = frm.org_cash.value;
	var calc = i_su * 	cash;

	frm.real_pv.value = frm.org_pv.value *i_su;
	frm.money.value = calc;
}
*/
function del_sell()
{
	var frm = document.sell_add;
	if(confirm("삭제하시겠습니까?"))
	{
		location.href = "delete_sell.php?idx="+frm.idx.value;
	}
}

</script>
</form>