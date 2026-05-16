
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
							<option value="name" <?if($ss == "name")echo"selected";?>>타이틀</option>
							<!-- <option value="charge" <?if($ss == "charge")echo"selected";?>>담당자</option> -->
						</select>					</td>
					<td width="144"><input type="text" name="searchText" value="<?=$_REQUEST[searchText]?>"></td>
					<td width="42"><input type="button" value="검색" onClick="searchForm()"></td>
                    <td width="100" align="right"><input type="button" value="슬라이드 배너 등록" onClick="center_add()"></td>
				</tr>
				</table>
				<table id="ecom-products" class="table table-bordered table-striped table-vcenter">
				<tr>
					<td height="30" width="72"  class="adcon">번호</td>
					<td width="115"  class="adcon">타이틀</td>
					<td width="115"  class="adcon">PC이미지</td>
					<td width="115"  class="adcon">M이미지</td>
					<td width="143" class="adcon">유효기간</td>
					<td width="143" class="adcon">순서</td>
					<td width="143" class="adcon">구분</td>
					<td width="143" class="adcon">생성일</td>
					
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
					$sql = "select * from slide where 1=1 $searchSql order by ord desc";
					$db->get($sql,$rs,$rn);

					$pagelistcount = 20;
					$pagecount = 10;
					$listno = $rn-($pagelistcount*($start-1));
					for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
					{
					if($rs[$i]['gubun']==0){
						$gubun="상단";
					}else if($rs[$i]['gubun']==1){
						$gubun="중단";
					}else{
						$gubun="하단";
					}
				?>
				<tr>
					<td class="adcon" height="25"><?=$listno?></td>
					<td class="adcon"><a href="javascript:update_pr(<?=$rs[$i]['idx']?>)"><font color="#000000"><?=$rs[$i]['title']?></font></a></td>
					<td class="adcon"><img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$rs[$i]["file"]?>" alt="" srcset="" style="width:175px;"></td>
					<td class="adcon"><img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$rs[$i]["m_file"]?>" alt="" srcset="" style="width:175px;"></td>
					<td class="adcon"><a href="javascript:update_pr(<?=$rs[$i]['idx']?>)"><font color="#000000"><?=$rs[$i]['ex_date1']?> ~ <?=$rs[$i]['ex_date2']?></font></a></td>
					<td class="adcon"><a href="javascript:update_pr(<?=$rs[$i]['idx']?>)"><font color="#000000"><?=$rs[$i]['ord']?></font></a></td>
					<td class="adcon"><a href="javascript:update_pr(<?=$rs[$i]['idx']?>)"><font color="#000000"><?=$gubun?></font></a></td>
					<td class="adcon"><a href="javascript:update_pr(<?=$rs[$i]['idx']?>)"><font color="#000000"><?=$rs[$i]['regDate']?></font></a></td>
					<!-- <td class="adcon"><a href="javascript:update_pr(<?=$rs[$i]['idx']?>)"><font color="#000000"><?=$center_text?></font></a></td> -->
				</tr>
				<?
						$listno--;
					}
					$url = "&menu=4&sub_menu=4&ssearchSel=$ss&searchText=$st";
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
