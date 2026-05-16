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
				case "c_id":
				$db->get("select * from $member_table where C_ID='$search_txt'", $custs, $custn);
				$code = $custs[0]['C_CODE'];
				$sqlsearch .= "and c_code='$code'";break;
				case "c_name":
				$db->get("select * from $member_table where C_NAME='$search_txt'", $custs1, $custn1);
				$code1 = $custs1[0]['C_CODE'];
				$sqlsearch .= "and c_code='$code1'";break;
				case "c_date":$sqlsearch .= " and c_date like '%".$search_txt."%'";break;
				case "c_content":$sqlsearch .= " and c_content like '%".$search_txt."%'";break;
			}
		}
	?>
	<script>
		function excel_save(){
			var frm = document.searchwith;
			var file =frm.file.value;
			if(file == "" || file == undefined){
				alert("파일을 선택후 진행해주세요");
				return false;
			}
			frm.action ="./airdrop_save.php";
			frm.submit();
		}
	</script>
<form method="post" name="searchwith" action="?menu=2&sub_menu=3" enctype="multipart/form-data" target="repacatFrame">
<input type="hidden" name="ch_data" value="">
<input type="hidden" name="temp_data" value="">

		<table cellpadding="0" cellspacing="0">
		<tr>
		<td>검색유형</td>
			<td>
				<select name="search_sel">
					<option value="c_id" <?if($search_sel=="c_id")echo("selected")?>>ID</option>
					<option value="c_name" <?if($search_sel=="c_name")echo("selected")?>>이름</option>
					<option value="c_content" <?if($search_sel=="c_content")echo("selected")?>>내용</option>
					<option value="c_date" <?if($search_sel=="c_date")echo("selected")?>>요청일</option>
				</select>
			</td>
			<td><input type="text" name="search_txt" value="<?=$search_txt?>"></td>
			<td><input type="button" value="search" onClick="fsubmit()">&nbsp;

				<input type="button" name="pradd" value="EXCELL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="excell_out('airdrop')" />
				&nbsp;&nbsp;
				<input type="file" name="file" id="file" style="display: inline-block;width:30%;">
				<input type="button" name="pradd" value="내역등록" style="height:25px; width:80px; color:#FFFFFF; background-color:#0DA4EF;cursor:pointer;font-weight:bold" onclick="excel_save()" />
			</td>
	<?

		$sql = "select * from $airdrop_table where 1=1 $sqlsearch order by c_date desc";

		$db->get($sql,$rs,$rn);

		$g_total = 0;

		for($i=0; $i<$rn; $i++)
		{
			$g_total = $g_total + $rs[$i]['c_qty'];
		}
	?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<b>에어드랍 수량</b> 총계 &nbsp;:&nbsp; <?=number_format($g_total, 4)?>
		</td>
		</tr>
		</table>
		<script language="JavaScript">

			function fsubmit()
			{
				document.searchwith.action="?menu=2&sub_menu=3";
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
		<td class="adcon" width="8%">일시</td>
		<td class="adcon" width="10%">아이디</td>
		<td class="adcon" width="10%">이름</td>
		<td class="adcon" width="4%">수량</td>
		<td class="adcon" width="20%">내용</td>
		<!-- <td class="adcon" width="15%">txid</td> -->
	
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

	?>
	<tr>
		<td class="adcon"><?=$listno?></td>
		<td class="adcon"><a href="main.php?menu=2&sub_menu=3&in_menu=2&idx=<?=$rs[$i]['idx']?>" >
		<font color="#000000"><?=$rs[$i]['c_date']?></font></a></td>
		<td class="adcon"><a href="main.php?menu=2&sub_menu=3&in_menu=2&idx=<?=$rs[$i]['idx']?>" >
		<font color="#000000"><?=$rs[$i]['c_id']?></font></a></td>
		<td class="adcon"><a href="main.php?menu=2&sub_menu=3&in_menu=2&idx=<?=$rs[$i]['idx']?>" >
		<font color="#000000"><?=$rs[$i]['c_name']?></font></a></td>
		<td class="adcon"><?=$rs[$i]['c_qty']?></td>
		<td class="adcon"><a href="main.php?menu=2&sub_menu=3&in_menu=2&idx=<?=$rs[$i]['idx']?>" >
		<font color="#000000"><?=$rs[$i]['c_content']?></font></a></td>
		
	
	</tr>
	<?
		$listno--;
		}
		$url = "&menu=2&sub_menu=3&searchSel=$ss&searchText=$st";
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