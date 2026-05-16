<!-- All Products Block -->
<div class="block full">
                           

<form method="post" action="?menu=3&sub_menu=5" name="searchemoney">
<?
$ss = $_REQUEST[searchSel];$st = $_REQUEST[searchText];

	$sqlQuery = "";

	if(!empty($st))
	{
		$sqlQuery = "and $ss like '%$st%'";
	}
?>
<table>
<tr>
	<td align="left">
	<select name="searchSel">
		<option value="receive_id" <?if($ss=="receive_id")echo("selected")?>>Receive ID</option>
	</select>
	</td>
	<td><input type="text" name="searchText" value="<?=$_REQUEST[searchText]?>"></td>
	<td><input type="button" value="search" onClick="searchForm()">
	<input type="button" name="admember" value="P2P등록" style="height:25px; width:80px; color:#FFFFFF; background-color:#1AAFF4;cursor:pointer;font-weight:bold" onclick="member_add()" />

	<script language="JavaScript">
	
		function searchForm()
		{
			document.searchemoney.submit();
		}
		function member_add()
		{
			location.replace('main.php?menu=3&sub_menu=4&in_menu=1');
		}
	</script>
      
    </td>
</tr>
</table>
</form>
<!-- All Products Content -->
    <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
<tr>
	<td height="30" width="12%" class="adcon" align="center">No.</td>
	<td width="30%" class="adcon" align="center">Date</td>
	<td width="12%" class="adcon" align="center">Sender ID</td>
	<td width="12%" class="adcon" align="center">Amount</td>
	<td width="12%" class="adcon" align="center">Type</td>
	<td width="12%" class="adcon" align="center">Receive ID</td>
	<td width="10%" class="adcon" align="center">Del</td>
</tr>
<?
	$start = $_REQUEST[start];
	if(empty($start)) $start = 1;
	$pagelistcount = 20;
	$pagecount = 10;
	$sql = "select * from $p2p where 1=1  $sqlQuery order by idx desc";
	

	$db->get($sql,$rs,$rn);


	$listno = $rn-($pagelistcount*($start-1));
	for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
	{
			$state = $rs[$i][c_type];
		$idx = $rs[$i][idx];
		if ($rs[$i][c_type] == "") $state = "MTM";
		
		echo $rs[$i]['c_type'];
		if($rs[$i]['c_type'] == '1' ) //입금
		{
			$type = "입금";
		}
		else 
		{
			$type = "출금";
		}
?>
<tr>
	<td class="adcon" height="25" align="center"><?=$listno--?></td>
	<td class="adcon" height="25" align="center"><?=$rs[$i]['c_date']?></td>
	<td class="adcon" height="25" align="center"><?=$rs[$i]['send_id']?></td>
	<td class="adcon" height="25" align="center"><?=number_format($rs[$i]['emoney'])?></td>
	<td class="adcon" height="25" align="center"><?=$type?></td>
	<td class="adcon" height="25" align="center"><?=$rs[$i]['receive_id']?></td>
	<td class="adcon" height="25" align="center"><a href="javascript:deleteWith('<?=$rs[$i]['idx']?>')" ><font color="#000000">Del</font></a></td>
	
</tr>
<?
	}
	$url = "&menu=3&sub_menu=5&searchSel=$ss&searchText=$st";
?>
</table>
<table width="100%">
<tr>
	<td width="100%"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
</tr>
</table>
<form method=post action="emoney_m_db.php" name="updateForm">


	<input type="hidden" name="start" value="<?=$start?>">
	<input type="hidden" name="mode" value="">
	<input type="hidden" name="sidx" value="">
	<input type="hidden" name="check">
</form>

	<script>

	function updateWith(idx)
	{
		var ddname = 'etype'+idx;

	var datas =  document.getElementById(ddname);


		document.updateForm.sidx.value = idx;
		document.updateForm.mode.value = "1";
		document.updateForm.check.value = datas.value;
		document.updateForm.submit();
	}

	function deleteWith(idx)
	{
		if(confirm("삭제하시겠습니까")){
		document.updateForm.sidx.value = idx;
		document.updateForm.mode.value = "2";
		document.updateForm.submit();	
		}
	}

</script>
<!-- /전체테이블 -->
