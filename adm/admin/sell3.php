<script src="calendar.js"></script>
 <!-- All Products Block -->
			<div class="block full">
                          
				<form action="?menu=2&sub_menu=3" method="post" name="sellfrm">
				<? $ss = $_REQUEST['searchSel'];$st = $_REQUEST['searchText']; 
				
				$search_sel2 =  $_REQUEST['searchsel2']; 

				if ($search_sel2 == "") $search_sel2 = "all";
				?>
				<table cellpadding="0" cellspacing="0">
				<tr>
			
			<td>&nbsp;</td>

					<td>
						<select name="searchSel">
							<option value="" >선택..</option>
							<option value="code" <? if($ss == "code")echo"selected";?>>회원코드</option>
							<option value="id" <? if($ss == "id")echo"selected";?>>회원ID</option>
							

						</select>
					</td>
			<td>매출유형</td>
			<td>
				<select name="searchsel2">
					<option value="all" <?if($search_sel2=="all")echo("selected")?>>전체</option>
					<option value="500" <?if($search_sel2=="1")echo("selected")?>>500</option>
					<option value="1000" <?if($search_sel2=="2")echo("selected")?>>1000</option>
					<option value="3000" <?if($search_sel2=="3")echo("selected")?>>3000</option>
					<option value="5000" <?if($search_sel2=="4")echo("selected")?>>5000</option>
					

					<option value="injung" <?if($search_sel2=="injung")echo("selected")?>>인정</option>
				</select>
			</td>

					<td>날짜:<input type="text" name="searDate" value="<?=$_REQUEST['searDate']?>" onclick="fnPopUpCalendar(searDate,searDate,'yyyy-mm-dd')" style="width:100px;" readonly="readonly"> 부터 <input type="text" name="searDate2" value="<?=$_REQUEST['searDate2']?>" onclick="fnPopUpCalendar(searDate2,searDate2,'yyyy-mm-dd')" style="width:100px;" readonly="readonly"></td>
					<td>까지</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td><input type="text" name="searchText" value="<?=$_REQUEST['searchText']?>"></td>
					<td><input type="button" value="search" onClick="searchForm()">&nbsp;<input type="button" name="pradd" value="EXCELL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="excell_out('sell')" /></td>
				</tr>
				</table>

				<script language="JavaScript">

					function searchForm()
					{
						document.sellfrm.submit();
					}

				</script>

				<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
				<tr>
					<td height="30" width="10%"  class="adcon" align="center">No.</td>
					<td width="40%"  class="adcon" align="center">날짜</td>
					<td width="10%" class="adcon" align="center">사용자</td>
					<td width="10%" class="adcon" align="center">BIT</td>
					<td width="10%" class="adcon" align="center">금액</td>
					<td width="10%" class="adcon" align="center">패키지 번호</td>
				</tr>

				<?
				if(empty($_REQUEST[searchText]) && $ss != "center")$searchSql = "";
					else
					{
					$searchSql = "";
					
					switch($ss)
					{
					case "code":$searchSql = " and c_code='$st'";break;
					case "id":$searchSql = " and c_id='$st'";break;

					}
						

					if ($ss == "name")
						{
						$name = $_REQUEST['searchText'];
						$db->get("select * from $member_table where C_NAME='$name'", $custs, $custn);
						$mem_code = $custs[0]['C_CODE'];
						$searchSql .= "and c_code='$mem_code'";
						}
					}

					$date1 = $_REQUEST['searDate'];
					$date2 = $_REQUEST['searDate2'];

					if ($date1 == "") $date1 = "2020-01-01";
					if ($date2 == "") $date2 = date("Y-m-d");

					$sdate =$date1." 00:00:00"; 
					$edate = $date2." 23:00:00";
					$searchSql .= "and c_date between '$sdate' and '$edate'";


					if ($search_sel2 != "all")	$searchSql .= "and c_cash='$search_sel2'";

			
					$start = $_REQUEST[start];
					if(empty($start)) $start = 1;
					
					$pagelistcount = 30;
					$pagecount = 10;
					

					$sql = "select * from money_upgrade  where c_state='Cancel' $searchSql order by idx desc";
					
					
					$db->get($sql,$rs,$rn);

					$listno = $rn-($pagelistcount*($start-1));
					for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
					{
					$idx = $rs[$i]['idx'];
					
					$total = $total+$rs[$i]['c_cash'];
					$code = $rs[$i]['c_code'];	
					$type = $rs[$i]['c_type'];

					$db->get("select * from $member_table where c_code='$code'", $custs, $custn);

					?>

				<tr>
					<td class="adcon" height="25" align="center"><?=$listno?></td>

					<td  class="adcon"align="center"><font color="#000000"><?=$rs[$i]['c_date']?></font></a></td>
					<td class="adcon" align="center"><font color="#000000"><?=$rs[$i]['c_id']?></font></a></td>
					
					<td class="adcon" align="center"><font color="#000000"><?=number_format($rs[$i]['c_bit'])?></font></a></td>
					<td class="adcon" align="center"><font color="#000000"><?=number_format($rs[$i]['c_cash'])?></font></a></td>
					<td class="adcon" align="center"><font color="#000000"><?=$rs[$i]['c_type']?></font></a></td>
				
				</tr>

				<?
						$listno--;
					}
					$url = "&menu=2&sub_menu=3&searchSel=$ss&searchText=$st&searDate=$sdate&searDate2=$edate&searchsel2=$search_sel2";
				?>

				<tr><td colspan=4 align='center'>해지된 금액 총계 :</td><td> &nbsp; <?=$total?></td></tr>
				</table>

				<table width="100%">
				<tr>
					<td width="100%" height="50" class="style14"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
				</tr>
				</table>

				<script language="JavaScript">
				<!--
					function mem_db(idx,mode,start)
					{
						if(mode == "up")
						{
							location.href = "mem_db.php?idx="+idx+"&start="+start+"&mode="+mode;
						}
						else if(mode == "del")
						{
							if(confirm("삭제하시겠습니까"))
							{
								location.href = "mem_db.php?idx="+idx+"&start="+start+"&mode="+mode;
							}
						}						
					}

					function memShow(idx)
					{
						window.open("mem_show.php?idx="+idx,"","top=100,left=300,width=400,height=600");
					}

				</script>

				</form>
			</td>
		</tr>
		</table>
		</td>
	</tr>
	</table>

	</td></tr>
</table>
