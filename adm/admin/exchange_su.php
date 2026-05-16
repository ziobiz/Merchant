<script src="calendar.js"></script>
 <!-- All Products Block -->
			<div class="block full">
                          
				<form action="?menu=4&sub_menu=2" method="post" name="sellfrm">
				<? $ss = $_REQUEST['searchSel'];$st = $_REQUEST['searchText']; 
				
				$search_sel2 =  $_REQUEST['searchsel2']; 

				if ($search_sel2 == "") $search_sel2 = "all";
				?>
				<table cellpadding="0" cellspacing="0">
				<tr>
			
			<td>&nbsp;</td>
					
				</tr>
				</table>

				<script language="JavaScript">
				<!--
					function searchForm()
					{
						document.sellfrm.submit();
					}
				//-->
				</script>

				<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
				<tr>
					<td height="30" width="10%"  class="adcon" align="center">No.</td>
					<td width="20%"  class="adcon" align="center">날짜</td>
					<td width="10%" class="adcon" align="center">사용자</td>
					<td width="10%" class="adcon" align="center">교환 BONUS</td>
					<td width="10%" class="adcon" align="center">수수료</td>
					<td width="10%" class="adcon" align="center">총 BONUS</td>
					<td width="10%" class="adcon" align="center">교환</td>
				</tr>

				<?
				

			
					$start = $_REQUEST[start];
					if(empty($start)) $start = 1;
					
					$pagelistcount = 30;
					$pagecount = 10;
					

					$sql = "select * from $exchange_bonus  order by idx desc";
					
					
					$db->get($sql,$exs,$exn);

					$listno = $exn-($pagelistcount*($start-1));
					for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$exn; $i++)
					{
					$db->get("select * from $member_table where c_code='$code'", $custs, $custn);

					?>

				<tr>
					<td class="adcon" height="25" align="center"><?=$listno?></td>

					<td  class="adcon"align="center"><?=$exs[$i]['c_date']?></font></a></td>
					<td class="adcon" align="center"><?=$exs[$i]['c_id']?></font></a></td>		
					<td class="adcon" align="center"><?=$exs[$i]['c_amount']?></font></a></td>
					<td class="adcon" align="center"><?=$exs[$i]['c_fee']?></font></a></td>
					<td class="adcon" align="center"><?=$exs[$i]['c_total']?></font></a></td>
					<td class="adcon" align="center"><?=$exs[$i]['c_qty']?> / <?=$exs[$i]['c_type']?></font></a></td>
				
				</tr>

				<?
						$listno--;
					}
					$url = "&menu=4&sub_menu=2&searchSel=$ss&searchText=$st&searDate=$sdate&searDate2=$edate&searchsel2=$search_sel2";
				?>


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
