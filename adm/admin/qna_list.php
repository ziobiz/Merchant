
	<div class="block full">

	<?			
		$sql = "select * from $qna_list order by idx desc";
		$db->get($sql,$rs,$rn);
	?>

	<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
		<thead>
		<tr>
		<td class="tdh" width="10%" height="30" align="center">Number</td>
		<td class="tdh" width="10%">Title</td>
		<td class="tdh" width="10%">Writer</td>
		<td class="tdh" width="15%">Date</td>
		<td class="tdh" width="15%">answer</td>
		<td class="tdh" width="15%">answer_date</td>
		<td class="tdh" width="10%">Delete</td>
		</tr>
		</thead>
	<?
		$start = $_REQUEST[start];
		if(empty($start)) $start = 1;
		$pagelistcount = 20;
		$pagecount = 10;
		$listno = $rn-($pagelistcount*($start-1));
		for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
		{	
		echo("<tr><td height='23' align='center'>$listno</td>
			  <td>&nbsp;<a href='?menu=1&sub_menu=2&in_menu=1&idx={$rs[$i][idx]}&gubun=$gubun&start=$start'><font color='#333333'>{$rs[$i][title]}</font></a></td>
			  <td>{$rs[$i][c_id]}</td>
			  <td>{$rs[$i][c_date]}</td>
			  <td>{$rs[$i][c_answer]}</td>
			  <td>{$rs[$i][c_answer_date]}</td>
			  <td><input type='button' value='DELETE' onclick=del({$rs[$i][idx]},'$gubun',$start,'del')></td></tr>");
		$listno--;		
		}			
		$url = "&menu=1&sub_menu=2&searchSel=$ss&searchText=$st";
	?>
	</table>

	<table width="100%">
	<tr>
		<td width="100%" height="50" class="style14"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
	</tr>
	</table>

	<script language="JavaScript">

	function del(idx)
	{
		if(confirm("삭제하시겠습니까"))
		{
		location.href = "qna_db.php?idx="+idx;
		}
	}

	</script>
								
	</div>
						  