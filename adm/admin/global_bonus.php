
<script src="calendar.js"></script>
<script>
function calc_jik()
{
	var frm	 = document.globalfrm;
	$(".cal_btn").hide();
	if (frm.date1.value == "")
	{
		alert("날짜를 선택하세요");
		$(".cal_btn").show();
	}
	else
	{
			frm.action = "calc_jik.php";
			frm.submit();
	}
}

function calc_recommend()
{

	var frm	 = document.globalfrm;
	$(".cal_btn").hide();
	if (frm.date2.value == "")
	{
		alert("날짜를 선택하세요");
		$(".cal_btn").show();
	}

	else
	{
			frm.action = "calc_recommend.php";
			frm.submit();
	}

}

function calc_pan()
{
	var frm	 = document.globalfrm;
	$(".cal_btn").hide();
	if (frm.date3.value == "")
	{
		alert("날짜를 선택하세요");
		$(".cal_btn").show();
	}
	else
	{
			frm.action = "calc_share.php";
			frm.submit();
	}

}

function calc_with()
{
	var frm	 = document.globalfrm;
	$(".cal_btn").hide();
	if (frm.date4.value == "")
	{
		alert("날짜를 선택하세요");
		$(".cal_btn").show();
	}
	else
	{
			frm.action = "calc_with.php";
			frm.submit();
	}

}
</script>

	<br>
<form action="" method="post" name="globalfrm">

<div class="block full">





<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
	<tr>
		<td width="10%"  class="adcon" align="center"><b>판권수당정산</b></td>
		<td width="90%"   class="style15">&nbsp;

		<input name="date2" type="text" id="date2"  size="12" value="" class='text_box1' onclick="fnPopUpCalendar(date2,date2,'yyyy-mm-dd')">
		<input type="button" class='cal_btn' style="height:25px; width:110px; color:#FFFFFF; background-color:#6699FF;cursor:pointer; font-weight:bold" onClick="calc_recommend();" value="판권" border="1"> (익일정산)</td>
	</tr>
  </table>



  <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
	<tr>
		<td width="10%"  class="adcon" align="center"><b>판매수익</b></td>
		<td width="90%"   class="style15">&nbsp;

		<input name="date3" type="text" id="date3"  size="12" value="" class='text_box1' onclick="fnPopUpCalendar(date3,date3,'yyyy-mm-dd')">
		<input type="button" class='cal_btn' style="height:25px; width:110px; color:#FFFFFF; background-color:#6699FF;cursor:pointer; font-weight:bold" onClick="calc_pan();" value="판매수익정산" border="1"> (매월 2일정산)</td>
	</tr>
  </table>

  <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
	 <tr>
		<td width="10%"  class="adcon" align="center"><b>직급정산</b></td>
		<td width="90%"   class="style15">&nbsp;
		<input name="date1" type="text" id="date1"  size="12" value="" class='text_box1'  onclick="fnPopUpCalendar(date1,date1,'yyyy-mm-dd')">
		<input type="button" class='cal_btn' style="height:25px; width:110px; color:#FFFFFF; background-color:#6699FF;cursor:pointer; font-weight:bold" onClick="calc_jik();" value="팀실적" border="1"> (익일정산)</td>
	</tr>
</table>

  <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
	<tr>
		<td width="10%"  class="adcon" align="center"><b>출금</b></td>
		<td width="90%"   class="style15">&nbsp;

		<input name="date4" type="text" id="date4"  size="12" value="" class='text_box1' onclick="fnPopUpCalendar(date4,date4,'yyyy-mm-dd')">
		<input type="button" class='cal_btn' style="height:25px; width:110px; color:#FFFFFF; background-color:#6699FF;cursor:pointer; font-weight:bold" onClick="calc_with();" value="출금정산" border="1"> (매월 14일정산)</td>
	</tr>
  </table>






</form>

<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
	<tr>
		<td height="30" width="10%"  class="adcon" align="center">No.</td>
		<td width="30%"  class="adcon" align="center">마감일</td>
		<td width="30%"  class="adcon" align="center">마감 내용</td>
		<td width="30%"  class="adcon" align="center">마감시간</td>
	</tr>
	<?
		if(empty($_REQUEST[searchText]))$searchSql = "";
		else
		{
			$searchSql = "";
			switch($ss)
			{
				case "date":$searchSql = " and C_DATE like '%$st%'";break;
//				case "name":$searchSql = " and C_NAME like '%$st%'";break;
			}
		}
		$start = $_REQUEST[start];
		if(empty($start)) $start = 1;
		$sql = "select * from calc_list order by idx desc";
		$db->get($sql,$rs,$rn);

		$pagelistcount = 20;
		$pagecount = 10;
		$listno = $rn-($pagelistcount*($start-1));
		for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
		{
			$date =$rs[$i][C_DATE];
	?>

	<tr>
		<td class="adcon" height="25" align="center"><?=$listno?></td>
		<td class="adcon" align="center"><?=$rs[$i]['c_date']?></td>
		<td class="adcon" align="center"><?=$rs[$i]['c_title']?></td>
		<td class="adcon" align="center"><?=$rs[$i]['calc_date']?></td>
	</tr>

	<?
			$listno--;
		}
		$url = "&menu=5&sub_menu=1&searchSel=$ss&searchText=$st";
	?>
</table>

<table width="100%">
<tr>
	<td width="100%" height="50" class="style14"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
</tr>
</table>

