<style type="text/css">
.adcon{font-size:11px;background-color:#FFFFFF;height:20px;text-align:center; color:#000000;}
</style>
<script language="JavaScript">

	function update_pr(idx)
	{
		location.replace('main.php?menu=4&sub_menu=4&in_menu=2&idx='+idx);
	}
	function searchForm()
	{
		document.centerfrm.submit();
	}

	function center_add()
	{
		location.replace('main.php?menu=4&sub_menu=4&in_menu=1');
	}
	

</script>

<table border="0" cellpadding="0" cellspacing="0" width="100%">
<tr>
	<td style="padding-left:10">
<div class="block full">
	<table cellpadding="0" cellspacing="0" width="100%">
	<tr>
		<td>
	
		
		
		<table cellpadding="0" cellspacing="0" width="100%">
		<tr>
			<td>
				<form action="?menu=4&sub_menu=4" method="post" name="centerfrm">
				<? $ss = $_REQUEST['searchSel'];$st = $_REQUEST['searchText'];?>
				<table cellpadding="0" cellspacing="0">
				<tr>
					<td width="63">
						<select name="searchSel">
							<option value="name" <?if($ss == "name")echo"selected";?>>센터명</option>
							<option value="charge" <?if($ss == "charge")echo"selected";?>>담당자</option>
						</select>					</td>
					<td width="144"><input type="text" name="searchText" value="<?=$_REQUEST[searchText]?>"></td>
					<td width="42"><input type="button" value="검색" onClick="searchForm()"></td>
                    <td width="100" align="right"><input type="button" value="센터등록" onClick="center_add()"></td>
				</tr>
				</table>
				<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
				<tr>
					<td height="30" width="72"  class="adcon">번호</td>
					<td width="115"  class="adcon">등록일</td>
					<td width="115"  class="adcon">센터명</td>
					<td width="143" class="adcon">아이디</td>
					<td width="143" class="adcon">연락처</td>
					
				</tr>
				<?
					if(empty($_REQUEST['searchText']))$searchSql = "";
					else
					{
						$searchSql = "";
						switch($ss)
						{
							case "charge":$searchSql = " and c_charge like '%$st%'";break;
							case "name":$searchSql = " and c_name like '%$st%'";break;
						}
					}
					$start = $_REQUEST[start];
					if(empty($start)) $start = 1;
					$sql = "select * from center where 1=1 $searchSql order by idx desc";
					$db->get($sql,$rs,$rn);

					$pagelistcount = 20;
					$pagecount = 10;
					$listno = $rn-($pagelistcount*($start-1));
					for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
					{
						$center_type = $rs[$i]['c_gubun'];
						if($center_type == "1") { $center_text = "대리점"; }
						else if($center_type == "2") { $center_text = "총판"; }
						else if($center_type == "3") { $center_text = "지사"; }
						else { $center_text = "판권없음"; }
				?>
				<tr>
					<td class="adcon" height="25"><?=$listno?></td>
					<td class="adcon"><a href="javascript:update_pr(<?=$rs[$i]['idx']?>)"><font color="#000000"><?=$rs[$i]['c_date']?></font></a></td>
					<td class="adcon"><a href="javascript:update_pr(<?=$rs[$i]['idx']?>)"><font color="#000000"><?=$rs[$i]['c_name']?></font></a></td>
					<td class="adcon"><a href="javascript:update_pr(<?=$rs[$i]['idx']?>)"><font color="#000000"><?=$rs[$i]['c_charge']?></font></a></td>
					<td class="adcon"><a href="javascript:update_pr(<?=$rs[$i]['idx']?>)"><font color="#000000"><?=$rs[$i]['c_tell']?></font></a></td>
					<!-- <td class="adcon"><a href="javascript:update_pr(<?=$rs[$i]['idx']?>)"><font color="#000000"><?=$center_text?></font></a></td> -->
				</tr>
				<?
						$listno--;
					}
					$url = "&menu=4&sub_menu=4&searchSel=$ss&searchText=$st";
				?>
				</table>
				<table width="930">
				<tr>
					<td height="50" align="center"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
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
							if(confirm("삭제하시겠습니까?"))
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
