
<script language="JavaScript">

	function change_pr(idx)
	{
		location.href='main.php?menu=6&sub_menu=3&in_menu=2&idx='+idx;
	}

	function del_pr(value)
	{
		if(confirm("삭제하시겠습니까?"))
		{
			location.href = "delete_pr.php?idx="+value;
		}
	}
	function pr_ig_add(idx)
	{
		location.href='main.php?menu=6&sub_menu=1&in_menu=3&idx='+idx;
	}

	function searchForm()
	{
		document.productfrm.submit();
	}


	function pr_add()
	{
		location.href='main.php?menu=6&sub_menu=3&in_menu=1';
	}


	  function showPopup(idx) { window.open('main.php?menu=6&sub_menu=1&in_menu=6&idx='+idx, "제품성분", "width=700, height=500, left=100, top=50"); }


</script>

                        <!-- All Products Block -->
                        <div class="block full">

<?
if($_REQUEST["code1"] != "" ){
	$code1= $_REQUEST["code1"];
}else{
	$code1="";
}

?>


				<form action="?menu=6&sub_menu=3" method="post" id="form" name="productfrm">
				<? $ss = $_REQUEST[searchSel];$st = $_REQUEST[searchText];?>
				<table cellpadding="0" cellspacing="0" style="width:1000px;">
				<tr>
					<td width="300">
					<span style="width:200px;display:inline-block;">
						<select class="phone_select select-chosen" name='code1' >
							<option value=''>선택</option>
							<?
								$db->get("select code1,cate1,c_div from $cate  group by code1", $codes, $coden);
							for ($i = 0; $i < count($codes); $i++) {
								$pro_code = $codes[$i]['code1'];
								$c_div = $codes[$i]['c_div'];
								$tt="";
								if($c_div ==1){$tt="(소비자몰)";}
								?>
								<option value='<?= $pro_code ?>' <? if ($code1 == $pro_code) { ?>selected<? } ?>><?= $codes[$i]['cate1'] ?><?=$tt?></option>
							<? } ?>
						</select>
					</span>
						<select name="searchSel">
							<option value="title" <? if($ss == "title")echo"selected";?>>제품명</option>
							<option value="content" <? if($ss == "content")echo"selected";?>>제품내용</option>
						</select>					</td>
					<td width="144"><input type="text" name="searchText" value="<?=$_REQUEST[searchText]?>"></td>
					<td width="42"><input type="button" value="검색" onClick="searchForm()"></td>
					<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
                    <td width="500" >
					<input type="button" name="pradd" value="EXCELL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="excell_out('product')" />
					<input type="button" name="pradd" value="제품등록" style="height:25px; width:80px; color:#FFFFFF; background-color:#03AAF1;cursor:pointer;font-weight:bold" onclick="pr_add()" />
					<input type="button" name="pradd" value="순서일괄수정" style="height:25px; width:100px; color:#FFFFFF; background-color:#03AAF1;cursor:pointer;font-weight:bold" onclick="order_chn()" />
					</td>
				</tr>
				</table>



                            <!-- All Products Content -->
                            <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
                                <!--thead-->
                                    <tr>
										<td height="30" width="5%"  class="adcon">No</td>
										<td width="10%" class="adcon">등록일</td>
										<td width="10%" class="adcon">제품코드</td>
										<td width="10%" class="adcon">제품이름</td>
										<td width="10%" class="adcon">카테고리</td>
										<td width="25%" class="adcon">제품내용</td>
										<td width="10%" class="adcon">이미지</td>
										<td width="5%"	class="adcon">판매원가</td>
										<td width="5%"	class="adcon">BP</td>
										<td width="10%" class="adcon">상태</td>
										<td width="10%" class="adcon">재고</td>
										<td width="10%" class="adcon">순서</td>
										<td width="10%" class="adcon">세트상품</td>
										<td width="10%" class="adcon">수정/삭제</td>
									</tr>
                                <!--/thead-->

								<?
									if(empty($_REQUEST[searchText]))$searchSql = "";
									else
									{
										$searchSql = "";
										switch($ss)
										{
											case "title":$searchSql = " and pname like '%$st%'";
											break;
											case "content":$searchSql = " and cont like '%$st%'";
											break;
										}
									}
									$start = $_REQUEST['start'];
									if($code1 != ""){
										$searchSql .= " and code1 = '$code1'";
									}
									if(empty($start)) $start = 1;
									if($_SESSION["level"] == 9){
										$sql = "select * from cate where c_div='1' group by code1";
										$db->get($sql,$rs,$rn);
										$array=array();
										foreach ($rs as $key => $value) {
											array_push($array,$value['code1']);
										}
										$array = join($array,"','");
										$addQuery="and code1 IN ('$array')"	;
									}

									$sql = "select * from product where 1=1   $searchSql $addQuery order by c_order asc";
									$db->get($sql,$rs,$rn);

									$pagelistcount = 20;
									$pagecount = 10;
									$listno = $rn-($pagelistcount*($start-1));
									$k=0;
									for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
									{
										$real_src = $rs[$i][pr_img];
										$code1 = $rs[$i][code1];
										$code2 = $rs[$i][code2];
										$code3 = $rs[$i][code3];
										if($rs[$i]["div"] == "0"){
											$div="미등록";
										}else{
											$div="등록";
										}
										if($rs[$i]["lot"] == "0"){
											$lot="";
										}else{
											$lot="V";
										}
										if($rs[$i]["c_set"] == "0"){
											$c_set="";
										}else{
											$c_set="V";
										}
										$sql_c = "select * from cate where code1='$code1' ";
										$db->get($sql_c,$cates,$caten);


										//$images = explode("/",$real_src);
									?>
									<tr>
										<td class="adcon" height="25" ><?=$listno?></td>
										<td class="adcon"><?=$rs[$i][date]?></td>
										<!-- <td class="adcon"><?=$rs[$i][c_userid]?></td> -->
										<!-- <td class="adcon"><?=$rs[$i][company]?></td> -->
										<td class="adcon"><?=$rs[$i][code]?></td>
										<td class="adcon"><?=$rs[$i][pname]?></td>
										<td class="adcon"><?=$cates[0]["cate1"]?></td>
										<td class="adcon"><?=$rs[$i][cont]?></td>
										<td class="adcon"><img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$real_src?>" width="70" height="50"></td>
										<td class="adcon"><?=$rs[$i]["price"]?></td>
										<td class="adcon"><?=$rs[$i]["pv"]?></td>

										<!-- <td class="adcon"><?=$rs[$i][dprice]?></td> -->
										<!-- <td class="adcon"><?=$rs[$i][dprice]?></td> -->
										<!-- <td class="adcon"><?=$rs[$i][pv]?></td> -->
										<td class="adcon"><?=$div?></td>
										<td class="adcon"><?=$rs[$i]["jaego"]?></td>
										<td class="adcon">
											<input type="text" name="order<?=$rs[$i]['idx']?>" value="<?=$rs[$i]["c_order"]?>">
											<input type="hidden" name="idx<?=$k?>" value="<?=$rs[$i]["idx"]?>">
										</td>
										<td class="adcon"><?=$c_set?></td>

										<td>
										<input type="button" style="height:20px; width:50px; color:#FFFFFF; background-color:#6699CC; cursor:pointer; font-weight:bold" onclick="change_pr(<?=$rs[$i][idx]?>);" value="수정" border="1">&nbsp;
										<input type="button" style="height:20px; width:50px; color:#FFFFFF; background-color:#6A815A; cursor:pointer; font-weight:bold" onclick="del_pr(<?=$rs[$i][idx]?>);" value="삭제" border="1">
										</td>
									</tr>
									<?
										$listno--;
										$k++;
										}
										$code1="";
										$url = "&menu=6&sub_menu=3&searchSel=$ss&searchText=$st&code1=$code1";
									?>
                            </table>
										<input type="hidden" name="p_total" value="<?=$k?>">


							<table width="100%">
							<tr>
								<td width="100%" height="50" class="style14"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
							</tr>
							</table>
							</form>
                            <!-- END All Products Content -->
                        </div>
                        <!-- END All Products Block -->
                    </div>
                    <!-- END Page Content -->


              <script>
				  function order_chn(){
					document.productfrm.action="product_order.php";
					document.productfrm.submit();
				  }


				</script>