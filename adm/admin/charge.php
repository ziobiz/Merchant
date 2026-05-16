
		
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

	 else if(frm.usd.value=="") {
		alert("수량을 입력해 주세요.");
		frm.usd.focus();
	 }


	else {frm.submit();}
}

</script>


<form action="charge_ok.php" method="post" name="join_form">

<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
	<tr> 
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle">아이디</td>
		<td height="25" align="left"><input type="text" name="id" size="20" value=""></td>
	</tr>
	<tr>
	<td  class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle">등록일</td>
	<td colspan="2"><input type="text" size="20" style="height:25" name="bdate" value="<?=date("Y-m-d H:i:s")?>"></td>
</tr>
	
	
	<!-- <tr> 
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> ETH수량</td>
		<td height="25" align="left"><input type="text" name="qty" value=""></td>
	</tr>
	
	

	<tr> 
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> ETH시세</td>
		<td height="25" align="left"><input type="text" name="price" size="20" value=""></td>
	</tr> -->

	<tr> 
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> USD수량</td>
		<td height="25" align="left"><input name="usd" type="text" class="input"  value=""></td>
	</tr>
	<tr> 
		<td class="style1" >&nbsp;<img src="images/arrow_orange.gif" align="absmiddle"> 코인</td>
		<td height="25" align="left"><input name="type" type="text" class="input"  value="ethv" readonly></td>
	</tr>

	<tr> 
	  <td height="25" colspan="2" bgcolor="F7F7F7" align="center"><br>
      <input type="button" style="height:25px; width:150px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" onclick="signup_ok();" value="입금등록" border="1" /><img src="images/white_spacer.gif" width="15"><input type="button" style="height:25px; width:100px; color:#FFFFFF; background-color:#576F55;cursor:pointer; font-weight:bold" onclick="location.href='main.php?menu=3&sub_menu=3'" value="취소" border="1" /></td>
	</tr> 

  </table>	
  
  </form>




	
				
	