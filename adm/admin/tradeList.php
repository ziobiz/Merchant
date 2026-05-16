<script src="calendar.js"></script>
 <!-- All Products Block -->
			<div class="block full">

				<form action="?menu=2&sub_menu=3" method="post" name="sellfrm">
				<? $ss = $_REQUEST['searchSel'];$st = $_REQUEST['searchText'];

				$search_sel2 =  $_REQUEST['searchsel2'];
				$search_sel4 =  $_REQUEST['searchsel4'];

				if ($search_sel2 == "") $search_sel2 = "all";
				if ($search_sel4 == "") $search_sel4 = "all";
				?>
				<table cellpadding="0" cellspacing="0">
				<tr>
					<td>
						<select name="searchSel">
							<option value="id" <? if($ss == "id")echo"selected";?>>판매자ID</option>
							<option value="c_userid" <? if($ss == "c_userid")echo"selected";?>>구매자</option>
							<option value="name" <? if($ss == "name")echo"selected";?>>회원명</option>
							
						</select>
					</td>
			<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;매출유형&nbsp;</td>
			<td>
				<select name="searchsel2">
					<option value="all" <?if($search_sel2=="all")echo("selected")?>>전체</option>
					<option value="Request" <?if($search_sel2=="Request")echo("selected")?>>Request</option>
					<option value="Active" <?if($search_sel2=="Active")echo("selected")?>>Complete</option>
					<option value="Cancle" <?if($search_sel2=="Cancle")echo("selected")?>>Cancle</option>
				</select>

				<?
				if(empty($_REQUEST['searchText']) && $ss != "center")$searchSql = "";
					else
					{
					$searchSql = "";

						switch($ss)
						{
						case "id":$searchSql = " and c_id='$st'";break;
						case "c_userid":$searchSql = " and c_userid='$st'";break;
						
						case "name":
							$name = $st;
							$db->get("select * from $member_table where C_NAME='$name'", $custs, $custn);
							$mem_code = $custs[0]['C_CODE'];
							$searchSql = "and C_CODE='$mem_code'";
							break;
				
						}
					}

					$date1 = $_REQUEST['searDate'];
					$date2 = $_REQUEST['searDate2'];

					if ($date1 == "") $date1 = "2020-01-01";
					if ($date2 == "") $date2 = date("Y-m-d");

					$sdate =$date1." 00:00:00";
					$edate = $date2." 23:59:59";
					// $searchSql .= "and c_date between '$sdate' and '$edate'";

					if ($search_sel2 != "all")	$searchSql .= "and c_state='$search_sel2'";
					
				
					$start = $_REQUEST["start"];
					if(empty($start)) $start = 1;

					$pagelistcount = 30;
					$pagecount = 10;

					
				
				?>


			</td>
					<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<!-- 날짜: <input type="text" name="searDate" value="<?=$_REQUEST['searDate']?>" onclick="fnPopUpCalendar(searDate,searDate,'yyyy-mm-dd')" style="width:100px;" readonly="readonly"> 부터 <input type="text" name="searDate2" value="<?=$_REQUEST['searDate2']?>" onclick="fnPopUpCalendar(searDate2,searDate2,'yyyy-mm-dd')" style="width:100px;" readonly="readonly"></td>
					<td>까지</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>-->
					<td><input type="text" name="searchText" value="<?=$_REQUEST['searchText']?>"></td> 
					<td>
						<input type="button" value="search" onClick="searchForm()">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<!--<input type="button" name="pradd" value="EXCELL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="excell_out('sell')" /> -->
						<input type="button" value="트레이드 추가" onclick="location.href='?menu=2&sub_menu=2&in_menu=1'" style="background-color: wheat;">
				
				</td>
	
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					
				</td>
				</tr>
				</table><br>

				<script language="JavaScript">

					function searchForm()
					{
						document.sellfrm.submit();
					}

				</script>

				<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
			
				<tr>
					<td width="10%" class="adcon" align="center">No.</td>
					<td width="15%" class="adcon" align="center">가격</td>
					<td width="10%" class="adcon" align="center">RTT 수량</td>
					<td width="10%" class="adcon" align="center">TRX 수량</td>
					<td width="15%" class="adcon" align="center">판매자 ID</td>
					<td width="15%" class="adcon" align="center">구매자 ID</td>
					<td width="15%" class="adcon" align="center">상태</td>
					

				</tr>

				<?

	
					$sql = "select count(*) as total from trade where 1=1 $searchSql";

		
					$db->get($sql,$rs,$rn);
					$total_cnt = $rs[0]['total'];
					
					$start = $_REQUEST[start];
					if(empty($start)) $start = 1;

					$pagelistcount = 30;
					$pagecount = 10;


					 $slimit = ($start-1) * $pagelistcount;
					 $elimit = $pagelistcount;


				
					if($tidx != ""){
						$searchSql.=" and tidx='$tidx'";
					}
					$sql = "select * from trade where 1=1 $searchSql order by c_date desc limit $slimit,$elimit ";
					// echo $sql;
					$db->get($sql,$rs,$rn);

					$eth_total=0;
					$pan_total=0;


					for($i=0; $i<$rn; $i++)
					{
						
					
					
					
					$idx = $rs[$i]['idx'];
					$total = $total+$rs[$i]['c_cash'];
					$code = $rs[$i]['c_code'];

					$pack_type = $rs[$i]['c_type'];
					$c_txid = $rs[$i]['c_txid'];

					
			

					$db->get("select * from $member_table where c_code='$code'", $custs, $custn);
					$cust_name=$custs[0]['C_NAME'];
					$mdate=$custs[0]['C_DATE'];
					?>
				<tr>
					<td class="adcon" height="25" align="center"><?=$idx?></td>
					<td  class="adcon"align="center"><?=$rs[$i]['c_price']?></font></td>
					<td  class="adcon"align="center"><?=$rs[$i]['c_amount']?></font></td>
					<td  class="adcon"align="center"><?=$rs[$i]['c_qty']?></font></td>
					<td  class="adcon"align="center"><?=$rs[$i]['c_id']?></font></td>
					<td  class="adcon"align="center"><?=$rs[$i]['c_userid']?></font></td>
					<td  class="adcon"align="center"><?=$rs[$i]['c_state']?></font></td>
					
					
					
					
				</tr>
			
				<?
						$listno--;
					}
					$url = "&menu=2&sub_menu=3&searchSel=$ss&searchText=$st&searDate=$sdate&searDate2=$edate&searchsel2=$search_sel2&searchsel3=$search_sel3&searchsel4=$search_sel4";
				?>

				
				</table>
		

				<table width="100%">
				<tr>
					<td width="100%" height="50" class="style14"><?=paging($total_cnt,$pagelistcount,$start,$pagecount,$url)?></td>
				</tr>
				</table>

				</form>
			</td>
		</tr>
		</table>
		</td>
	</tr>
	</table>
	</td></tr>
</table>