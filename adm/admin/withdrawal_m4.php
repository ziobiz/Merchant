<!-- All Products Block -->
<div class="block full">

<table cellpadding="0" cellspacing="0" width="1200">
<tr>
	<td valign="top">
	<?
		$search_sel = $_REQUEST[search_sel];
		$search_txt = $_REQUEST[search_txt];
		$url = "&search_sel=$search_sel&search_txt=$search_txt";

		$sqlsearch = "";
		if(empty($search_txt))$sqlsearch = "";
		else
		{
			$searchSql = "";
			switch($search_sel)
			{
				case "C_ID":
				$db->get("select * from $member_table where C_ID='$search_txt'", $custs, $custn);
				$code = $custs[0]['C_CODE'];
				$sqlsearch .= "and c_code='$code'";break;
				case "C_NAME":
				$db->get("select * from $member_table where C_NAME='$search_txt'", $custs1, $custn1);
				$code1 = $custs1[0]['C_CODE'];
				$sqlsearch .= "and c_code='$code1'";break;
				case "C_DATE":$sqlsearch .= " and c_date like '%".$search_txt."%'";break;
			}
		}
	?>
<form method="post" name="searchwith" action="?menu=3&sub_menu=4">
<input type="hidden" name="ch_data" value="">
<input type="hidden" name="temp_data" value="">

		<table cellpadding="0" cellspacing="0">
		<tr>
		<td>검색유형</td>
			<td>
				<select name="search_sel">
					<option value="C_ID" <?if($search_sel=="C_ID")echo("selected")?>>ID</option>
					<option value="C_NAME" <?if($search_sel=="C_NAME")echo("selected")?>>이름</option>
					<option value="C_DATE" <?if($search_sel=="C_DATE")echo("selected")?>>요청일</option>
			</td>
			<td><input type="text" name="search_txt" value="<?=$search_txt?>"></td>
			<td><input type="button" value="search" onClick="fsubmit()">&nbsp;

				<input type="button" name="pradd" value="EXCELL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="excell_out('pay3')" />

				<input type="button" name="pradd" value="입금등록" style="height:25px; width:80px; color:#FFFFFF; background-color:#0DA4EF;cursor:pointer;font-weight:bold" onclick="location='?menu=3&sub_menu=4&in_menu=1'" />
			</td>
	<?

		$sql = "select * from $charge_list where 1=1 $sqlsearch order by c_state,c_date desc";

		$db->get($sql,$rs,$rn);

		$g_total = 0;

		for($i=0; $i<$rn; $i++)
		{
			$g_total = $g_total + $rs[$i]['c_qty'];
		}
	?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<b>입금된 금액</b> 총계 &nbsp;:&nbsp; <?=number_format($g_total, 4)?>
		</td>
		</tr>
		</table>
		<script language="JavaScript">

			function fsubmit()
			{
				document.searchwith.submit();
			}

		</script>
		</form>
	</td>
</tr>
<tr>
 <!-- All Products Content -->
        <table id="ecom-products" class="table table-bordered table-striped table-vcenter" width="100%">
	<tr>
		<td class="adcon" width="5%">No.</td>
		<td class="adcon" width="10%">신청일</td>
		<td class="adcon" width="10%">회원이름</td>
		<td class="adcon" width="10%">회원아이디</td>
		<td class="adcon" width="4%">코인</td>
		<td class="adcon" width="8%">요청금액</td>
		<td class="adcon" width="15%">txid</td>
		<td class="adcon" width="10%">완료일</td>
		<td class="adcon" width="10%">상태</td>
	</tr>
	<?
		$start = $_REQUEST['start'];
		if(empty($start)) $start = 1;
		$pagelistcount = 30;
		$pagecount = 10;

		$listno = $rn-($pagelistcount*($start-1));

		for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
		{
			$code = $rs[$i]['c_code'];

			$db->get("select * from $member_table where C_CODE='$code'", $custs, $custn);
			if($rs[$i]["c_state"] == "0"){
				$state ="미입금";
			}else{
				$state ="입금처리";
			}
	?>
	<tr>
		<td class="adcon"><?=$listno?></td>
		<td class="adcon"><a href="main.php?menu=3&sub_menu=4&in_menu=2&idx=<?=$rs[$i]['idx']?>" >
		<font color="#000000"><?=$rs[$i]['c_date']?></font></a></td>
		<td class="adcon"><a href="main.php?menu=3&sub_menu=4&in_menu=2&idx=<?=$rs[$i]['idx']?>" >
		<font color="#000000"><?=$custs[0]['C_NAME']?></font></a></td>
		<td class="adcon"><a href="main.php?menu=3&sub_menu=4&in_menu=2&idx=<?=$rs[$i]['idx']?>" >
		<font color="#000000"><?=$custs[0]['C_ID']?></font></a></td>
		<td class="adcon"><?=$rs[$i]['c_type']?></td>
		<td class="adcon"><a href="main.php?menu=3&sub_menu=4&in_menu=2&idx=<?=$rs[$i]['idx']?>" >
		<font color="#000000"><?=$rs[$i]['c_qty']?></font></a></td>
		<td class="adcon"><?=$rs[$i]['c_txid']?></td>
		<td class="adcon"><?=$rs[$i]['e_date']?></td>
		<td class="adcon"><?=$state?></td>
	</tr>
	<?
		$listno--;
		}
		$url = "&menu=3&sub_menu=4&searchSel=$ss&searchText=$st";
	?>
	</table>
	<table width="100%">
	<tr>
		<td width="100%" class="style14"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
	</tr>
	</table>
	</td>
</tr>
</table>
<form method="post" action="withdrawal_m_db.php" name="updateForm">
	<input type="hidden" name="start" value="<?=$start?>">
	<input type="hidden" name="mode" value="">
	<input type="hidden" name="sidx" value="">
	<input type="hidden" name="ethselect" value="">
	<input type="hidden" name="check">
	<input type="hidden" name="memo">
</form>
<script language="JavaScript">

	function updateWith(idx,types,ethselect)
	{
		if (confirm("승인하시겠습니까?"))
		{
		document.updateForm.sidx.value = idx;
		document.updateForm.mode.value = types;
		document.updateForm.ethselect.value = ethselect;
		document.updateForm.submit();
		}
	}
	function deleteWith(idx,start)
	{
		if(confirm("삭제하시겠습니까?"))
		{
			location.href = "withdrawal_m_db.php?sidx="+idx+"&start="+start+"&mode=delete";
		}
	}

</script>