<script src="calendar.js"></script>

  <!-- All Products Content -->
  <div class="block full">

						  <table cellpadding="0" cellspacing="0" >
						  <td>
						  <form action="?menu=6&sub_menu=2" method="post" name="searchmember">
						  <input type='hidden' name='starts' value='<?=$_REQUEST['start']?>'>
						  <? $ss = $_REQUEST['searchSel'];$st = $_REQUEST['searchText'];?>
						  <tr>
						  <td>
							  <select name="searchSel">
								  <option value="" >Select</option>
								  <option value="name" <?if($ss == "name")echo"selected";?>>회원명</option>
									<option value="order_code" <?if($ss == "order_code")echo"selected";?>>주문번호</option>
									<option value="hand" <?if($ss == "hand")echo"selected";?>>연락처</option>
									<option value="c_card" <?if($ss == "c_card")echo"selected";?>>카드번호</option>
								  <!--option value="id" <?if($ss == "id")echo"selected";?>>ID</option-->
								  <!-- <option value="code" <?if($ss == "code")echo"selected";?>>제품코드</option> -->
								  <!-- <option value="date" <?if($ss == "date")echo"selected";?>>주문일</option> -->
							  </select>
						  </td>
						  <td><input type="text" name="searchText" value="<?=$_REQUEST[searchText]?>"></td>
						  <td style="width:100%">
						  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					날짜: <input type="text" name="searDate" value="<?=$_REQUEST['searDate']?>" onclick="fnPopUpCalendar(searDate,searDate,'yyyy-mm-dd')" style="width:100px;" readonly="readonly"> 부터 <input type="text" name="searDate2" value="<?=$_REQUEST['searDate2']?>" onclick="fnPopUpCalendar(searDate2,searDate2,'yyyy-mm-dd')" style="width:100px;" readonly="readonly">
						  <input type="button" value="search" onClick="searchForm()">

						  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						  <input type="button" name="pradd" value="EXCELL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="excell_out('delivery')">
						  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						  <select name="allstate" id="allstate" style="padding: 5px;">
							<option value="">선택해주세요</option>
							<?foreach ($del_array as $key => $value) {?>

							<option value="<?=$key?>"><?=$value?></option>
							<?}?>

							</select>
							&nbsp;&nbsp;&nbsp;&nbsp;
						  <input type="button" name="pradd" value="일괄수정" style="height:25px; width:80px; color:#FFFFFF; background-color:#03AAF1;cursor:pointer;font-weight:bold" onclick="del_chn()" />
						   </td>
						  </tr>
						  </table>
					  	<br>
						  <script language="JavaScript">
						  <!--
							  function searchForm()
							  {
								  document.searchmember.submit();
							  }
						  </script>
									</form>
						  <table id="ecom-products" class="table table-bordered table-striped table-vcenter">

						  <tr>
							  <td width="5%" align="center">No.</td>
							  <td width="10%" align="center">주문일</td>
							  <td width="5%">회원코드</td>
							  <td width="5%">회원이름</td>
							  <td width="5%">주문코드</td>
							  <!--td width="10%">제품이름</td-->
							  <td width="7%">제품총액</td>
							  <!-- <td width="7%">Jp총액</td> -->
							  <td width="7%">포인트 사용 금액</td>
							  <td width="15%">받는사람 주소</td>
							  <td width="10%">받는사람 연락처</td>
							  <td width="10%">받는사람 이름</td>
							  <td width="10%">결제방식</td>
							  <td width="7%">상태</td>
							  <!--td width="10%">메모</td-->
						  </tr>
						  <tr>
						  <td width="5%" align="center"></td>
							  <td width="10%" align="center"></td>
							  <td width="5%"></td>
							  <td width="5%"></td>
							  <td width="5%"></td>
							  <td width="7%"></td>
							  <td width="7%"></td>
							  <td width="7%"></td>
							  <td width="15%"></td>
							  <td width="10%">운송회사</td>
							  <td width="10%">운송장번호</td>
							  <td width="7%"  colspan="2">배송상태</td>
						  </tr>
						  <form name="delform" id="delform" method="post">
						  <?
							  if(empty($_REQUEST[searchText]))$searchSql = "";
							  else
							  {
								  $searchSql = "";

								  if ($ss == "date")
								  {
									  $date_s = $st." 00:00:00";
									  $date_e = $st." 23:59:59";
								  }

								  switch($ss)
								  {
									case "code":$searchSql = " and code like '%$st%'";break;
									case "order_code":$searchSql = " and order_code like '%$st%'";break;
									case "c_card":$searchSql = " and c_card like '%$st%'";break;
									case "name":
										$db->get("select * from $member_table where C_NAME='$st'  ", $cs, $cn);
										$c_code=$cs[0]["C_CODE"];
										$searchSql   = " and c_code like '%$c_code%'";
										break;
									case "hand":
										$db->get("select * from $member_table where C_HAND='$st'  ", $cs, $cn);
										$c_code=$cs[0]["C_CODE"];
										$searchSql   = " and c_code like '%$c_code%'";
										break;
									case "date":$searchSql = " and date between '$date_s' and '$date_e'";break;
								  }
							  }
					  		$date1 = $_REQUEST['searDate'];
					$date2 = $_REQUEST['searDate2'];

					if ($date1 == "") $date1 = "2020-01-01";
					if ($date2 == "") $date2 = date("Y-m-t");
					$sdate =$date1." 00:00:00";
					$edate = $date2." 23:59:59";
					$searchSql .= "and C_DATE between '$sdate' and '$edate'";
							  $start = $_REQUEST[start];
							  if(empty($start)) $start = 1;


							  $db->get("select * from product_order where 1=1 $searchSql and (status='출고중' or status='출고완료' or status='배송완료') order by idx desc", $prs, $prn);

							  $pagelistcount = 20;
							  $pagecount = 10;
							  $listno = $prn-($pagelistcount*($start-1));
							  $k=0;
							  for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$prn; $i++)
							  {
								  $member_code = $prs[$i]["c_code"];
								  $db->get("select * from $member_table where C_CODE='$member_code' ", $custs, $custn);
								  if($prs[$i]['payment_type'] =="1"){
									  $payment_type="카드결제";
								  }else if($prs[$i]['payment_type'] =="2"){
									  $payment_type="가상계좌";
								  }else if($prs[$i]['payment_type'] =="3"){
									  $payment_type="선결제";
								  }else if($prs[$i]['payment_type'] =="4"){
									  $payment_type="MTV";
								  }else if($prs[$i]['payment_type'] =="5"){
									$payment_type="계좌이체";
								}else if($prs[$i]['payment_type'] =="11"){
									$payment_type="대신결제";
								}
						  ?>
						  <tr>
							  <td class="adcon" height="25" align="center"><?=$listno?></td>
							  <td class="adcon" align="center"><a href="main.php?menu=6&sub_menu=2&in_menu=2&idx=<?=$prs[$i]['idx']?>" ><font color="#000000"><?=$prs[$i]['c_date']?></font></a></td>
							  <td class="adcon"><a href="main.php?menu=6&sub_menu=2&in_menu=2&idx=<?=$prs[$i]['idx']?>" ><font color="#000000"><?=$prs[$i]['c_code']?></font></a></td>
							  <td class="adcon"><?=$custs[0]['C_NAME']?></td>
							  <td class="adcon"><?=$prs[$i]['order_code']?></td>
							  <td class="adcon"><?=number_format($prs[$i]['totalPrice'])?></td>
							  <!-- <td class="adcon"><?=number_format($prs[$i]['totalJp'])?></td> -->
							  <td class="adcon"><?=number_format($prs[$i]['c_usepoint'])?></td>
							  <td class="adcon">(<?=$prs[$i]['r_zip']?>) <?=$prs[$i]['r_addr']?> <?=$prs[$i]['r_addr2']?></td>
							  <td class="adcon"><?=$prs[$i]['r_name']?></td>

							  <td class="adcon"><?=$prs[$i]['r_tel']?></td>
							  <td class="adcon"><?=$prs[$i]['status']?></td>
							  <td class="adcon"><?=$payment_type?></td>
						  </tr>
						  <tr>
						  <td width="5%" align="center"></td>
							  <td width="10%" align="center"></td>
							  <td width="5%"></td>
							  <td width="5%"></td>
							  <td width="5%"></td>
							  <td width="7%"></td>
							  <td width="7%"></td>
							  <td width="7%"></td>
							  <td width="15%"></td>
							  <td width="10%">
								  <select class="QA_select" name="c_delcom<?=$prs[$i]['idx']?>" id="c_delcom">
									<option value=""  <?=$prs[$i]["c_delcom"] == "" ? "selected "  : ""?> >미선택</option>
									<option <?=$prs[$i]["c_delcom"] == "CJ대한통운" ? "selected "  : ""?>value="CJ대한통운" >CJ대한통운</option>
									<option <?=$prs[$i]["c_delcom"] == "롯데택배" ? "selected "  : ""?>value="롯데택배">롯데택배</option>
									<option <?=$prs[$i]["c_delcom"] == "한진택배" ? "selected "  : ""?>value="한진택배">한진택배</option>
									<option <?=$prs[$i]["c_delcom"] == "우체국택배" ? "selected "  : ""?>value="우체국택배">우체국택배</option>
									<option <?=$prs[$i]["c_delcom"] == "로젠택배" ? "selected "  : ""?>value="로젠택배">로젠택배</option>
								</select>
						    </td>
							  <td width="10%"><input type="text" name="c_delnum<?=$prs[$i]['idx']?>" size="50" value="<?=$prs[$i]['c_delnum']?>"></td>

							  <td width="7%" colspan="2">

								<select class="status_sel" name="status<?=$prs[$i]['idx']?>" id="status<?=$prs[$i]['idx']?>">
								  <?foreach ($del_array as $key => $value) {?>
									<option value="<?=$key?>"<?if($prs[$i]['status'] == "$key")echo" selected ";?>><?=$value?></option>
								  <?}?>

								</select>

							  </td>
						  </tr>
						  <input type="hidden" name="p_idx<?=$k?>" value="<?=$prs[$i]["idx"]?>">
						  <input type="hidden" name="old_status<?=$prs[$i]['idx']?>" value="<?=$prs[$i]["status"]?>">
						  <input type="hidden" name="order_code<?=$prs[$i]['idx']?>" value="<?=$prs[$i]["order_code"]?>">
						  <?
								  $listno--;
							  $k++;}
							  $url = "&menu=6&sub_menu=2&searchSel=$ss&searchText=$st&searDate=$sdate&searDate2=$edate";

						  ?>
						  </table>
						  <input type="hidden" name="p_total" value="<?=$k?>">

						  <table width="100%">
						  <tr>
							  <td width="100%" height="50" class="style14"><?=paging($prn,$pagelistcount,$start,$pagecount,$url)?></td>
						  </tr>
						  </table>

						  <script language="JavaScript">
						  $(document).ready(function () {
		$("#allstate").on("change", function () {
			var val =$(this).val();
			if(val == "" || val == undefined){
				return false;
			}
			$(".status_sel").val(val).prop("selected", true);
			// $(",status_sel")
		});
	});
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

						  function del_chn()
						  {
							  if(!confirm("해당 페이지 배송정보를 일괄 수정 하시겠습니까? 확인을 누르면 수정됩니다")){
								  return false;
							  }
							  document.delform.action="./delivery_change_all.php";
							  document.delform.submit();
							//   location.href = "main.php?menu=6&sub_menu=2&in_menu=1";
						  }
						  function pr_add()
						  {
							  location.href = "main.php?menu=6&sub_menu=2&in_menu=1";
						  }

						  function sell_add(strID,type)
						  {
							  location.href = "main.php?menu=2&sub_menu=2&id="+strID;
						  }

						  function memShow(idx)
						  {
							  window.open("mem_show.php?idx="+idx,"","top=100,left=300,width=400,height=600");
						  }

						  function change_member(idx)
						  {
							  location.replace('main.php?menu=1&sub_menu=2&in_menu=1&idx='+idx+"&starts="+document.searchmember.starts.value);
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
					  <!-- /전체테이블 -->