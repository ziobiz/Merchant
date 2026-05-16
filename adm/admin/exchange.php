<!-- All Products Block -->
<div class="block full">

<table cellpadding="0" cellspacing="0" width="1200">
<tr>
	<td valign="top">
	<?
		$ss = $_REQUEST['search_sel'];
		$search_txt = $_REQUEST['search_txt'];
		$url = "&search_sel=$search_sel&search_txt=$search_txt";

		$sqlsearch = "";
		if(empty($search_txt))$sqlsearch = "";
		else
		{
			$searchSql = "";

			switch($ss)
			{
				case "C_ID":$sqlsearch  .= " and c_id like '%".$search_txt."%'";break;
				case "C_NAME":
				$db->get("select * from $member_table where C_NAME='$search_txt'", $custs, $custn);
				$code = $custs[0]['C_CODE'];
				$sqlsearch .= "and c_code='$code'";break;
				case "C_DATE":$sqlsearch .= " and c_date like '%".$search_txt."%'";break;
			}
		}

		$ethselect_pr=$_GET['ethselect_pr'];
	?>
		<script>
		function excel_save(){
			var frm = document.searchwith;
			var file =frm.file.value;
			if(file == "" || file == undefined){
				alert("파일을 선택후 진행해주세요");
				return false;
			}
			frm.action ="./wth_csv.php";
			frm.submit();
		}
	</script>
<form method="post" name="searchwith" action="?menu=2&sub_menu=2" enctype="multipart/form-data">
<input type="hidden" name="ch_data" value="">
<input type="hidden" name="temp_data" value="">

		<table cellpadding="0" cellspacing="0">
		<tr>
		<td>검색유형</td>
			<td>
				<select name="search_sel">
					<option value="C_ID" <?if($ss=="C_ID")echo("selected")?>>ID</option>
					<option value="C_NAME" <?if($ss=="C_NAME")echo("selected")?>>이름</option>
					<option value="C_DATE" <?if($ss=="C_DATE")echo("selected")?>>요청일</option>
			</td>
			<td><input type="text" name="search_txt" value="<?=$search_txt?>"></td>
			
			<td><input type="button" value="search" onClick="fsubmit()">&nbsp;</td>
			
			<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<!-- <input type="file" name="file" id="file" style="display:inline-block;width:50%;">
			<input type="button" name="pradd" value="업데이트" style="height:25px; width:80px; color:#FFFFFF; background-color:#e74c3c;cursor:pointer;font-weight:bold;" onclick="excel_save()" />

				<input type="button" name="pradd" value="EXCELL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="excell_out('pay')" />
				
				<? if($_SESSION['adminid']=="padmin"){?>
				<input type="button" name="pradd" value="출금등록" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="location='?menu=2&sub_menu=2&in_menu=1'" /><?}?> -->
			</td>
	<?
		$sql = "select * from exchange  where 1=1 $sqlsearch order by c_date desc";

		$db->get($sql,$rs,$rn);

		$g_total = 0;
		$g_real_total = 0;
		for($i=0; $i<$rn; $i++)
		{
			$g_total = $g_total + $rs[$i]['c_total'];
			$g_real_total = $g_real_total + $rs[$i]['c_qty'];
		}
	?>
		<!-- <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<b>출금 요청금액</b> 총계 &nbsp;:&nbsp; <?=number_format($g_total,4)?>&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;
			<b>실제 출금될 금액</b> 총계 &nbsp;:&nbsp; <?=number_format($g_real_total,4)?>
		</td> -->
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
		
		<td class="admiddle1" width="5%">No.</td>
		<td class="admiddle1" width="13%">신청일</td>
		<td class="admiddle1" width="10%">회원이름</td>
		<td class="admiddle1" width="10%">회원아이디</td>
		<td class="admiddle1" width="4%">코인</td>
		<td class="admiddle1" width="8%">요청금액</td>
		<!-- <td class="admiddle1" width="8%">수수료</td> -->
		<td class="admiddle1" width="8%">교환수량</td>
		<!-- <td class="admiddle1" width="22%">코인주소</td> -->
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

			$db->get("select * from $member_table where C_CODE='$code'", $custs, $custn)
	?>
		<?
		if($_SESSION['adminid']!="main"){
		
		if ($rs[$i]['c_txid'] == "" || $rs[$i]['c_txid'] == "0"){
			$pending = $rs[$i]['c_pending'];
			$pending = -1;
			$action = $pending == 0 ? "authwith" : "updateWith";
			$action_desc = $pending == 0 ? "[처리중]" : "[승인]";
		?>

		<tr>
		<td class="adcon" colspan="6">
		<!-- <input type="text" name="txid<?=$rs[$i]['idx']?>"  id="txid<?=$rs[$i]['idx']?>" size="50"> -->


		<!-- <a href="#" onClick="updateWith('<?=$rs[$i]['idx']?>',3,1)"><?if($ethselect_pr=="1"){?><font color="#cc0000"><?}?><font color="#000000">[승인인정]</font></a>&nbsp;&nbsp;&nbsp;&nbsp; -->
		<!-- <a href="#" onClick="updateWith('<?=$rs[$i]['idx']?>',1,1)"><?if($ethselect_pr=="1"){?><font color="#cc0000"><?}?><font color="#000000">[승인]</font></a>&nbsp;&nbsp; -->
		
		

		</td>
		<td colspan="2">
		<a href="#" onClick="deleteex('<?=$rs[$i]['idx']?>',2)"><font color="#000000">[삭제]</font></a>
		</td>


		</tr>

		<?
		}
		}
		?>
	
	<tr>		
		<td class="adcon"><?=$listno?></td>
		<td class="adcon"><?=$rs[$i]['c_date']?></td>
		<td class="adcon"><?=$custs[0]['C_NAME']?></td>
		<td class="adcon"><?=$rs[$i]['c_id']?></td>
		<td class="adcon"><?=$rs[$i]['c_type']?></td>
		<td class="adcon"><?=$rs[$i]['c_amount']?></td>
		
		<td class="adcon"><?=$rs[$i]['c_total']?></td>
		
	</tr>
	<?
		$listno--;
		}
		$url = "&menu=2&sub_menu=2&searchSel=$ss&searchText=$st";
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
	<input type="hidden" name="txid_c">
</form>
<script language="JavaScript">
	function authwith(idx,types,ethselect)
	{

	}

	function updateWith(idx,types,ethselect)
	{
		if (confirm("승인하시겠습니까?"))
		{
		document.updateForm.sidx.value = idx;
		document.updateForm.mode.value = types;
		document.updateForm.ethselect.value = ethselect;
		var permit_id = $("#txid"+idx).val();
		
		document.updateForm.txid_c.value = permit_id;
		document.updateForm.submit();
		}
	}
	function deleteex(idx,start)
	{
		if(confirm("삭제하시겠습니까?"))
		{
			location.href = "exchange_del.php?sidx="+idx+"&start="+start+"&mode=delete";
		}
	}

</script>
