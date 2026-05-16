<!-- 전체테이블 -->
<table border="0" cellpadding="0" cellspacing="0" width="100%">
<tr>
	<td style="padding-left:10">
	<!-- 중간공간-->
	<!-- /중간공간-->
	<?
		$gubun = $_REQUEST[gubun];
		switch($gubun)
		{
			case "notice": $btitle = "Notice";break;
			case "test": $btitle = "Testimonalis";break;
			case "faq": $btitle = "FAQ's";break;
			case "free": $btitle = "Free Board";break;
			case "remi": $btitle = "Confirm Remittance";break;
			default : $btitle = "Notice";$gubun = "notice";break;
		}
	?>
	<table cellpadding="0" cellspacing="0">
	<tr>
		<td>
		<table cellpadding="0" cellspacing="0" width="830">
		<tr>
			<td height="30" bgcolor="#215574" align="center" style="color:#ffffff"><b><?=$sub_title?></b></td>
		</tr>
		<tr>
			<td>
			<?

				$start = $_REQUEST[start];
				if(empty($start)) $start = 1;
				$pagelistcount = 20;
				$pagecount = 10;
				$sql = "select * from board_h  order by idx desc";
				$db->get($sql,$rs,$rn);
			?>
			<table>
			<tr>
				<td height="10"></td>
			</tr>
			</table>
			<table cellpadding="0" cellspacing="0" width="800">
			<tr>
				<td class="tdh" width="50" height="30">Number</td>
				<td class="tdh" width="500">Title</td>
				<td class="tdh" width="80">Writer</td>
				<td class="tdh" width="50">country</td>
				<td class="tdh" width="80">Date</td>
				<td class="tdh" width="40">Delete</td>
			</tr>
			<?
				$listno = $rn-($pagelistcount*($start-1));
				for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
				{	
					echo("<tr><td height='23' align='center'>$listno</td><td>&nbsp;<a href='?menu=0&sub_menu=1&in_menu=2&idx={$rs[$i][idx]}&gubun=$gubun&start=$start'><font color='#333333'>{$rs[$i][title]}</font></a></td><td align='center'>{$rs[$i][writer]}</td><td align='center'>{$rs[$i][country]}</td><td align='center'>{$rs[$i][date]}</td><td><img src='images/sdel.gif' border='0' onclick=del({$rs[$i][idx]},'$gubun',$start,'del') class='imgc'></td></tr><tr><td height='1' colspan='6' bgcolor='#e3e3e3'></td></tr>");
					$listno--;		
				}				
			?>
			<tr><td height="2" bgcolor="#009FB7" colspan="6"></td></tr>
			</table>
			<table width="800">
			<tr>
				<td align="right"><a href="?menu=<?=$menu?>&sub_menu=2&in_menu=1"><img src="images/ewrite.gif" border="0"></a></td>
			</tr>
			</table>
			<table width="800">
			<tr>
				<td align="center"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
			</tr>
			</table>
			<script language="JavaScript">
			<!--
				function del(idx,gubun,start,mode)
				{
					if(confirm("삭제하시겠습니까"))
					{
						location.href = "board_db.php?idx="+idx+"&gubun="+gubun+"&start="+start+"&mode="+mode;
					}
				}
			//-->
			</script>
			</td>
		</tr>
		</table>
		</td>
	</tr>
	</table>

	</td></tr>
</table>
<!-- /전체테이블 -->
