<script src="calendar.js"></script>
<!-- 전체테이블 -->
<script>
function su_payment()
{
	var frm = document.searchmember;

	if (frm.searchText.value == "")
	{
		alert("수당 지급일을 선택해주세요");
	}
	else if (frm.total_cnt.value == "" || frm.total_cnt.value == 0)
	{
		alert("지급할 데이터가 없습니다.");
	}
	else
	{
		frm.action = "su_payment.php";
		frm.submit();
	}
}
</script>

<div class="block full">
	<?
		$st = $_REQUEST['searchText']; $st2 =$_REQUEST['searchText2'];

		if ($st == "")
		{
			$sdate = date("Y-m-d");
			$edate = date("Y-m-d");
		}
		else
		{
				 $sdate = $st;
				 $edate = $st2;
		}



		$db->get("select * from su where 1=1 and (c_date >='$sdate' and c_date <='$edate') group by c_code", $rs, $rn);


	?>
	<form action="?menu=5&sub_menu=2" method="post" name="searchmember">
	<input type='hidden' name='total_cnt' value='<?=$rn?>'>
	<input type='hidden' name='start' value="<?=$_REQUEST['start']?>">

	<table cellpadding="0" cellspacing="0">
	<tr>
		<!-- <td>
			<select name="searchSel">
				<option value="date" <? if($ss == "date")echo"selected";?>>Date</option>
			</select>
		</td> -->
		<td>검색일 범위 <input type="text" name="searchText" value="<?=$_REQUEST['searchText']?>" onclick="fnPopUpCalendar(searchText,searchText,'yyyy-mm-dd')" > 부터 <input type="text" name="searchText2" value="<?=$_REQUEST['searchText2']?>"  onclick="fnPopUpCalendar(searchText2,searchText2,'yyyy-mm-dd')" ></td>
		<td><input type="button" value="search" onClick="searchForm()">&nbsp;
		 <input type="button" name="pradd" value="EXCELL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onClick="excell_out('sudang2')"></td>
		<?
		$db->get("select sum(sil) as total from su where title_2='SAVE' and (c_date >='$sdate' and c_date <='$edate') ",$sus11, $sun11);
		$db->get("select sum(sil) as total from su where title_2='CB' and (c_date >='$sdate' and c_date <='$edate') ",$sus22, $sun22);
		$db->get("select sum(sil) as total from su where title_2='BB' and (c_date >='$sdate' and c_date <='$edate') ",$sus33, $sun33);
		$db->get("select sum(sil) as total from su where title_2='SRB' and (c_date >='$sdate' and c_date <='$edate') ",$sus44, $sun44);
		$db->get("select sum(sil) as total from su where title_2='SEB' and (c_date >='$sdate' and c_date <='$edate') ",$sus55, $sun55);
		$db->get("select sum(sil) as total from su where title_2='COB' and (c_date >='$sdate' and c_date <='$edate') ",$sus66, $sun66);


		?>
	   <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		적립금 총계 &nbsp;:&nbsp; <?=number_format($sus11[0]['total'])?> / 수당 총계 &nbsp;:&nbsp; <?=number_format($sus22[0]['total']+$sus33[0]['total']+$sus44[0]['total']+$sus55[0]['total']+$sus66[0]['total'])?> = 총합 : <?=number_format($sus11[0]['total']+$sus22[0]['total']+$sus33[0]['total']+$sus44[0]['total']+$sus55[0]['total']+$sus66[0]['total'])?>
	</tr>
	</table>

	<script language="JavaScript">

		function searchForm()
		{
			document.searchmember.submit();
		}

	</script>



	<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
	<tr>
		<td align="center" height="30" width="10%"  class="adcon">No.</td>
		<td width="10%"  class="adcon">지급일</td>
		<td width="10%"  class="adcon">회원 ID</td>
		<td width="10%"  class="adcon">회원 이름</td>
		<td width="10%" class="adcon">적립금(<?=number_format($sus11[0]['total'])?>)</td>
		<td width="10%" class="adcon">현금(<?=number_format($sus22[0]['total'])?>)</td>
		<td width="10%" class="adcon">기본급(<?=number_format($sus33[0]['total'])?>)</td>
		<td width="10%" class="adcon">성과급(<?=number_format($sus44[0]['total'])?>)</td>
		<td width="10%" class="adcon">매출수당(<?=number_format($sus55[0]['total'])?>)</td>
		<td width="10%" class="adcon">기여수당(<?=number_format($sus66[0]['total'])?>)</td>

	</tr>
	<?
		$start = $_REQUEST['start'];
		if(empty($start)) $start = 1;
		$data_cnt = $rn;
		$pagelistcount = 20;
		$pagecount = 10;
		$listno = $rn-($pagelistcount*($start-1));

		for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
		{
			$value_sb = 0;
			$value_mb = 0;
			$value_rec = 0;
			$value_days = 0;
			$value_auto = 0;
			$value_jik = 0;

			$code = $rs[$i]['c_code'];


			$db->get("select sum(sil) as total from su where c_code='$code' and title_2='SAVE' and (c_date >='$sdate' and c_date <='$edate') ",$sus1, $sun1);
			$db->get("select sum(sil) as total from su where c_code='$code' and title_2='CB' and (c_date >='$sdate' and c_date <='$edate') ",$sus2, $sun2);
			$db->get("select sum(sil) as total from su where c_code='$code' and title_2='BB' and (c_date >='$sdate' and c_date <='$edate') ",$sus3, $sun3);
			$db->get("select sum(sil) as total from su where c_code='$code' and title_2='SRB' and (c_date >='$sdate' and c_date <='$edate') ",$sus4, $sun4);
			$db->get("select sum(sil) as total from su where c_code='$code' and title_2='SEB' and (c_date >='$sdate' and c_date <='$edate') ",$sus5, $sun5);
			$db->get("select sum(sil) as total from su where c_code='$code' and title_2='COB' and (c_date >='$sdate' and c_date <='$edate') ",$sus6, $sun6);

			$totals = 0;


			$db->get("select C_ID,C_NAME from cust_member where c_code='$code'", $custs, $custn);
	?>
	<tr>
		<td class="adcon" height="25" align="center"><?=$listno?></td>
		<td class="adcon"><?=$sdate?> ~<?=$edate?></td>
		<td class="adcon"><?=$custs[0]['C_ID']?></td>
		<td class="adcon"><?=$custs[0]['C_NAME']?></td>
		<td class="adcon"><?=number_format($sus1[0]['total'])?></td>
		<td class="adcon"><?=number_format($sus2[0]['total'])?></td>
		<td class="adcon"><?=number_format($sus3[0]['total'])?></td>
		<td class="adcon"><?=number_format($sus4[0]['total'])?></td>
		<td class="adcon"><?=number_format($sus5[0]['total'])?></td>
		<td class="adcon"><?=number_format($sus6[0]['total'])?></td>
	</tr>
	<?
			$listno--;
		}
		$url = "&menu=5&sub_menu=2&searchSel=$ss&searchText=$st&searchText2=$st2";
	?>

	</table>

	<table width="100%">
	<tr>
		<td width="100%" height="50" class="style14"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
	</tr>
	</table>
			</form>
			</td>
		</tr>
		</table>
		</td>
	</tr>
</table>
<!-- /전체테이블 -->