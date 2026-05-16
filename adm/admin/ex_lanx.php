<script>
function inventoryok()
{
	var frm = document.selladd;
	if (frm.uid.value == "")
	{
		alert("아이디를 입력하세요");	
	}
	else
	{
			 frm.submit();
	}
}

</script>


    <form action="ex_ok.php" method="post" name="selladd">

<table cellpadding="0" cellspacing="0" width="900">
		<tr>
			<td height="30" bgcolor="#215574" align="center" style="color:#ffffff"><b><?=$sub_title?></b></td>
		</tr>
		</table>
	<br>
    <table width="900" border="1" bgcolor="#FFFFFF" bordercolor="#000000"> 
      <tr><td width="900">
    <table width="900" border="0">
  <tr>
    <td width="144" class="adcon" height="25"><b> </b></td>
    <td width="446" colspan="2" class="style6"> Lanx 교환</td>
    </tr>
  <tr>
    <td class="adcon"><b>회원 ID</b></td>
    <td colspan="2" class="style6">&nbsp;<input type="text" name="uid" size="20" ></td>
  </tr>

  <tr>
    <td class="adcon"><b>수량</b></td>
    <td colspan="2" class="style6">&nbsp;<input type="text" name="cash" size="20" ></td>
  </tr>
  </tr>

  <tr>
    <td class="adcon"></td>
    <td colspan="2" class="style6"></td>
  </tr>
  <tr>
    <td colspan="3" align="center"><br><input type="button" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer; font-weight:bold" onClick="inventoryok();" value="전송" border="1"></td>
    </tr>
</table>
</td></tr></table>
</form><br><br>

<table cellpadding="0" cellspacing="0" width="900">
<tr>
    <td height="30" bgcolor="#215574" align="center" style="color:#ffffff"><b><?=$sub_title?></b></td>
</tr>
<tr><td height="10"></td>
</tr>
</table>
<form method="post" action="?menu=4&sub_menu=4" name="searchemoney">
<?
$ss = $_REQUEST['searchSel'];$st = $_REQUEST['searchText'];

	$sqlQuery = "";

	if(!empty($st))
	{
		$sqlQuery = "and $ss = '$st'";
	}
	
	

?>
<table>
<tr>
	<td align="left">
	<select name="searchSel" >
		<option value="c_id" <? if($ss=="c_id")echo("selected")?>>회원 IID</option>
	</select>
	</td>
	<td><input type="text" name="searchText" value="<?=$_REQUEST['searchText']?>"></td>
	<td><input type="button" value="검색" onClick="searchForm()">
				<script language="JavaScript">
				<!--
					function searchForm()
					{
						document.searchemoney.submit();
					}
				

				//-->
				
				
				</script>
    

    
    </td>
</tr>
</table>
</form>
<table cellpadding="0" cellspacing="1" width="700" bgcolor="#e1e1e1">
<tr>
	<td height="30" width="50" class="adcon">No.</td>
	<td width="150" class="adcon">Date</td>
	<td width="100" class="adcon">user id</td>
	<td width="100" class="adcon">Qty</td>
	<td width="50" class="adcon">Del</td>
</tr>
<?
	$start = $_REQUEST[start];
	if(empty($start)) $start = 1;
	$pagelistcount = 20;
	$pagecount = 10;
	$sql = "select * from $lanx_ex_diot where 1=1 $sqlQuery order by idx desc";
	


	
	$db->get($sql,$rs,$rn);


	$listno = $rn-($pagelistcount*($start-1));
	for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
	{
		
		$idx = $rs[$i]['idx'];


?>
<tr>
	<td class="adcon" height="25" align="center"><?=$listno--?></td>
	<td class="adcon" height="25" align="center"><?=$rs[$i]['c_date']?></td>
	<td class="adcon" height="25" align="center"><?=$rs[$i]['c_id']?></td>
	<td class="adcon" height="25" align="center"><?=number_format($rs[$i]['c_qty'])?></td>

	<td class="adcon" height="25" align="center"><a href="#" onClick="deleteWith(<?=$rs[$i]['idx']?>)"><font color="#000000">Del</font></a></td>
	
</tr>
<?
	}
	$url = "&menu=4&sub_menu=4&searchSel=$ss&searchText=$st";
?>
</table>
<table cellpadding="0" cellspacing="1" width="900">
<tr>
	<td align="center"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
</tr>
</table>
<form method="post"  name="updateForm">


	<input type="hidden" name="start" value="<?=$start?>">
	<input type="hidden" name="mode" value="">
	<input type="hidden" name="sidx" value="">
	<input type="hidden" name="check">
</form>

	<script>

	function shop_mod(idx)
	{
		location.href = "?menu=4&sub_menu=4&idx="+idx;
	}
	
	
	function updateWith(idx)
	{
	



		document.updateForm.sidx.value = idx;
		document.updateForm.mode.value = "1";
		document.updateForm.check.value = datas.value;
		document.updateForm.submit();
	}

	function deleteWith(idx)
	{
		document.updateForm.sidx.value = idx;
		document.updateForm.mode.value = "2";
		document.updateForm.action="ex_m_db.php";
		document.updateForm.submit();
		
	}

</script>
<!-- /전체테이블 -->
