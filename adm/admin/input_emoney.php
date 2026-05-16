<script language="javascript">
function inventoryok()
{
	var frm = document.selladd;
	
	if (frm.e_type.value == "")
	{
		alert('유형을 선택해주세요');
		return false;	
	}
		 frm.submit();
}

function inventoryok2()
{
	var frm = document.selladd2;
	
	if (frm.tr_id.value == "")
	{
		alert('아이디를 입력하세요');
		return false;	
	}
	else if (frm.tr_cash.value == "")
	{
		alert('금액을 입력하세요');
		return false;	
	}
	else {

		 frm.submit();
	}
}

function inventoryok3()
{
	var frm = document.selladd3;
	
	if (frm.pt_id.value == "")
	{
		alert('아이디를 입력하세요');
		return false;	
	}
	else if (frm.pt_cash.value == "")
	{
		alert('포인트를 입력하세요');
		return false;	
	}
	else {

		 frm.submit();
	}
}

</script>
    <form action="input_emoney_ok.php" method="post" name="selladd">

     <table id="ecom-products" class="table table-bordered table-striped table-vcenter"> 
      <tr><td width="100%">
     <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
  <tr>
    <td width="15%" class="adcon" height="25"><b> </b></td>
    <td width="85%" colspan="2" class="style15"> 이머니 입/출금</td>
    </tr>
  <tr>
    <td class="adcon"><b>받는사람ID</b></td>
    <td colspan="2" class="style15">&nbsp;<input type="text" name="uid" size="30" maxlength="50"></td>
  </tr>

  <tr>
    <td class="adcon"><b>금액</b></td>
    <td colspan="2" class="style15">&nbsp;<input type="text" name="cash" size="20" maxlength="10"></td>
  </tr>
  <tr>
    <td class="adcon"><b>타입</b></td>
    <td colspan="2" class="style15">&nbsp;
    <select name="e_type" >
    <option value="">선택하세요</option>
    <option value="1">입금</option>
   
    </select>
    </td>
  </tr>

  <tr>
    <td class="adcon"></td>
    <td colspan="2" class="style15"></td>
  </tr>
  <tr>
    <td colspan="3" align="center"><input type="button" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" onClick="inventoryok();" value="전송" border="1"></td>
    </tr>
</table>
</td></tr></table>
</form>
