<!-- All Products Block -->
<div class="block full">
                            
				<form action="?menu=5&sub_menu=1" method="post" name="searchid">
				<?$ss = $_REQUEST[searchSel];$st = $_REQUEST[searchText];?>
				<table cellpadding="0" cellspacing="0">
				<tr>
					<td>
						<select name="searchSel">
<!--						<option value="jisa" <?if($ss == "jisa")echo"selected";?>>지사</option> -->
							<option value="id" <?if($ss == "id")echo"selected";?>>ID</option>
						</select>
					</td>
					<td><input type="text" name="searchText" value="<?=$_REQUEST[searchText]?>"></td>
					<td><input type="button" value="search" onClick="searchForm()"></td>
				</tr>
				</table>

				<script language="JavaScript">
					function searchForm()
					{
						document.searchid.submit();
					}
					
				</script>

			<!-- All Products Content -->
            <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
				<tr>
					<td height="30" width="10%"  class="adcon" align="center">번호</td>
					<td width="15%"  class="adcon">등록일</td>
					<td width="15%" class="adcon">ID</td>
					<!-- <td width="15%" class="adcon">비밀번호</td> -->
					<td width="15%" class="adcon">담당자</td>
					<td width="15%" class="adcon">핸드폰</td>
					<td width="15%" class="adcon">Level</td>
				<?
					if(empty($_REQUEST[searchText]))
					$searchSql = "";
					
					else
					{
						
					switch($ss)
						{
						case "jisa":$searchSql = " and jisa like '%$st%'";break;
						case "id":$searchSql = " and uid like '%$st%'";break;
						}
					}
					
					$start = $_REQUEST[start];
					if(empty($start)) $start = 1;
					$sql = "select * from admanager where 1=1 $searchSql order by idx desc";
					
					$db->get($sql,$rs,$rn);

					$pagelistcount = 20;
					$pagecount = 10;
					$listno = $rn-($pagelistcount*($start-1));
					for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
					{
//						$lang_name = iconv("EUC-KR", "UTF-8",$rs[$i][name]);
				?>
				<tr>
					<td class="adcon" height="25" align="center"><?=$listno?></td>
					<td class="adcon" ><a href="main.php?menu=4&sub_menu=1&in_menu=1&idx=<?=$rs[$i][idx]?>"><font color="#000000"><?=$rs[$i][date]?></font></a></td>
					<td class="adcon" ><a href="main.php?menu=4&sub_menu=1&in_menu=1&idx=<?=$rs[$i][idx]?>"><font color="#000000"><?=$rs[$i][uid]?></font></a></td>
					<!-- <td class="adcon" ><?=$rs[$i][pass]?></td> -->
					<td class="adcon" ><?=$rs[$i][name]?></td>
					<td class="adcon" ><?=$rs[$i][hand]?></td>
					<td class="adcon" ><?=$rs[$i][level]?></td>
				</tr>
				<?
						$listno--;
					}
					$url = "&menu=5&sub_menu=1&searchSel=$ss&searchText=$st";
				?>
				</table>
				<table width="100%">
				<tr>
					<td width="100%" height="50"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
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
				//-->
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
<!-- /전체테이블 -->