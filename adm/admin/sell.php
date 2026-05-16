<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

?>
<script src="calendar.js"></script>
 <!-- All Products Block -->
			<div class="block full">

				<form action="?menu=2&sub_menu=1" method="post" name="sellfrm">
				<? $ss = $_REQUEST['searchSel'];$st = $_REQUEST['searchText'];

				$search_sel2 =  $_REQUEST['searchsel2'];
				$search_sel4 =  $_REQUEST['searchsel4'];
				$search_sel5 =  $_REQUEST['searchsel5'];

				if ($search_sel2 == "") $search_sel2 = "all";
				if ($search_sel4 == "") $search_sel4 = "all";
				if ($search_sel5 == "") $search_sel5 = "all";

				?>
				<table cellpadding="0" cellspacing="0">
				<tr>
					<td>
						<select name="searchSel">
							<option value="id" <? if($ss == "id")echo"selected";?>>회원ID</option>
							<option value="name" <? if($ss == "name")echo"selected";?>>회원명</option>
							<option value="c_order" <? if($ss == "c_order")echo"selected";?>>주문번호</option>
						</select>
					</td>
			<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;매출유형&nbsp;</td>
			<td>
				<select name="searchsel5">
					<option value="all" <?if($search_sel5=="all")echo("selected")?>>전체</option>
					<option value="1" <?if($search_sel5=="1")echo("selected")?>>카드결제</option>
					<option value="5" <?if($search_sel5=="5")echo("selected")?>>계좌이체</option>
				</select>
				<select name="searchsel2">
					<option value="all" <?if($search_sel2=="all")echo("selected")?>>전체</option>
					<option value="Request" <?if($search_sel2=="Request")echo("selected")?>>Request</option>
					<option value="Active" <?if($search_sel2=="Active")echo("selected")?>>Active</option>
					<option value="Cancle" <?if($search_sel2=="Cancle")echo("selected")?>>Cancle</option>
				</select>
				<select name="searchsel4">
					<option value="all" <?if($search_sel4=="all")echo("selected")?>>전체</option>
					<option value="new" <?if($search_sel4=="new")echo("selected")?>>new</option>
					<option value="injung" <?if($search_sel4=="injung")echo("selected")?>>injung</option>
					<option value="upgrade" <?if($search_sel4=="upgrade")echo("selected")?>>upgrade</option>
				</select>
				<?
				if(empty($_REQUEST['searchText']) && $ss != "center")$searchSql = "";
					else
					{
					$searchSql = "";

						switch($ss)
						{
						case "id":$searchSql = " and a.c_id='$st' ";break;
						case "txid":$searchSql = " and a.c_txid='$st' ";break;
						case "c_order":$searchSql = " and a.c_order='$st' ";break;
						case "name":
							$name = $st;
							$db->get("select * from $member_table where C_NAME LIKE '%$name%'", $custs, $custn);
							$name_array = array();
							foreach ($custs as $key => $value) {
								$mem_code = $value['C_CODE'];
								array_push($name_array,$mem_code);
							}

							$name_array =implode("','",$name_array);

							$searchSql = "and a.C_CODE IN ('$name_array')";
							break;
						}
					}

					$date1 = $_REQUEST['searDate'];
					$date2 = $_REQUEST['searDate2'];

					if ($date1 == "") $date1 = "2020-01-01";
					if ($date2 == "") $date2 = date("Y-m-t");

					$sdate =$date1." 00:00:00";
					$edate = $date2." 23:59:59";
					$searchSql .= "and a.c_date between '$sdate' and '$edate'";

					if ($search_sel2 != "all")	$searchSql .= "and a.c_state1='$search_sel2'";
					if ($search_sel4 != "all")	$searchSql .= "and a.c_state='$search_sel4'";
					if ($search_sel5 != "all")	$searchSql .= "and b.payment_type='$search_sel5'";

					$start = $_REQUEST[start];
					if(empty($start)) $start = 1;

					$pagelistcount = 30;
					$pagecount = 10;


					$sql1 = "select count(*) as total,sum(a.c_cash) as btotal,sum(a.c_pv) as c_pv from money_upgrade as a  left join product_order as b on a.c_order=b.order_code where 1=1 $searchSql and a.c_state1='Active'";
					// echo $sql1;

					$db->get($sql1,$rs11,$rn11);
					$total_cnt = $rs11[0]['total'];
					$total_amount = $rs11[0]['btotal'];
					$c_pv = $rs11[0]['c_pv'];
				?>


			</td>
					<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					날짜: <input type="text" name="searDate" value="<?=$_REQUEST['searDate']?>" onclick="fnPopUpCalendar(searDate,searDate,'yyyy-mm-dd')" style="width:100px;" readonly="readonly"> 부터 <input type="text" name="searDate2" value="<?=$_REQUEST['searDate2']?>" onclick="fnPopUpCalendar(searDate2,searDate2,'yyyy-mm-dd')" style="width:100px;" readonly="readonly"></td>
					<td>까지</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
					<td><input type="text" name="searchText" value="<?=$_REQUEST['searchText']?>"></td>
					<td><input type="button" value="search" onClick="searchForm()">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="button" name="pradd" value="EXCELL" style="height:25px; width:80px; color:#FFFFFF; background-color:#339933;cursor:pointer;font-weight:bold" onclick="excell_out('sell')" /> 검색매출 : <?=$total_cnt?> (<?=number_format($total_amount)?>  / <?=number_format($c_pv)?> BP)</td>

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
				<?if($_SESSION['adminid']=="padmin"){?>
				<tr><td  height="30" colspan="7" align="center">
				▶ 날짜, 사용자 ID, Staking 상태 중 하나를 클릭하시면 매출내역을 수정하실 수 있습니다.
				</td></tr><?}?>
				<tr>
					<td width="10%" class="adcon" align="center">No.</td>
					<td width="15%" class="adcon" align="center">신청일시</td>
					<td width="10%" class="adcon" align="center">사용자 ID</td>
					<td width="10%" class="adcon" align="center">사용자 이름</td>
					<td width="10%" class="adcon" align="center">금액</td>

					<td width="10%" class="adcon" align="center">주문번호</td>
					<td width="10%" class="adcon" align="center">매출유형</td>
					<td width="10%" class="adcon" align="center">매출상태</td>
					<td width="10%" class="adcon" align="center">결제타입</td>

				</tr>

				<?

					$sql = "select count(*) as total,sum(a.c_cash) as btotal from money_upgrade as a left join product_order as b on a.c_order=b.order_code where 1=1 $searchSql";


					$db->get($sql,$rs,$rn);
					$total_cnt = $rs[0]['total'];

					$start = $_REQUEST[start];
					if(empty($start)) $start = 1;

					$pagelistcount = 30;
					$pagecount = 10;


					 $slimit = ($start-1) * $pagelistcount;
					 $elimit = $pagelistcount;



					$sql = "select a.*,b.payment_type from money_upgrade as a left join product_order as b on a.c_order=b.order_code where 1=1 $searchSql order by FIELD(a.c_state1, 'Request', 'Active','Cancle'),a.c_date desc limit $slimit,$elimit ";

					//$sql = "select a.*,b.payment_type from money_upgrade as a left join product_order as b on a.c_order=b.order_code where 1=1 $searchSql order by FIELD(a.c_state1, 'Request', 'Active','Cancle'),a.c_id desc,a.c_date limit $slimit,$elimit ";

					 //echo $sql;
					$db->get($sql,$rs,$rn);

					$eth_total=0;
					$pan_total=0;
					// print_r($rs);

					for($i=0; $i<$rn; $i++)
					{




					$idx = $rs[$i]['idx'];
						// echo $idx;
					$total = $total+$rs[$i]['c_cash'];
					$code = $rs[$i]['c_code'];

					$pack_type = $rs[$i]['c_type'];
					$c_txid = $rs[$i]['c_txid'];


					if($rs[$i]['payment_type'] =="1"){
						$payment_type="카드결제";
					}else if($rs[$i]['payment_type'] =="2"){
						$payment_type="가상계좌";
					}else if($rs[$i]['payment_type'] =="3"){
						$payment_type="선결제";
					}else if($rs[$i]['payment_type'] =="4"){
						$payment_type="적립금결제";
					}else if($rs[$i]['payment_type'] =="5"){
						$payment_type="계좌이체";
					}else if($rs[$i]['payment_type'] =="11"){
						$payment_type="대신결제";
					}


					$db->get("select * from $member_table where c_code='$code'", $custs, $custn);
					$cust_name=$custs[0]['C_NAME'];
					$mdate=$custs[0]['C_DATE'];

					$db->get("select * from $board_type where c_code='$code'", $boards, $boardn);
					?>
				<tr>
					<td class="adcon" height="25" align="center"><?=$idx?></td>
					<td  class="adcon"align="center"><a href="?menu=2&sub_menu=1&in_menu=1&idx=<?=$idx?>&start=<?=$start?>" ><font color="#000000"><?=$rs[$i]['c_date']?></font></a></td>
					<td class="adcon" align="center" ><a href="?menu=2&sub_menu=1&in_menu=1&idx=<?=$idx?>&start=<?=$start?>" ><?if($boardn==0){?><font color="#ff0033"><b><?}else{?><font color="#000000"><?}?><?=$rs[$i]['c_id']?></font></a>[<?=$custs[0]['C_JIK2']?>]</td>
					<td class="adcon" align="center"><font color="#000000"><?=$cust_name?></font></a></td>
					<td class="adcon" align="center"><font color="#000000"><?=number_format($rs[$i]['c_cash'])?> (<?=number_format($rs[$i]['c_pv'])?>)</font></a></td>

					<td class="adcon" align="center"><a href="?menu=2&sub_menu=1&in_menu=1&idx=<?=$idx?>&start=<?=$start?>" ><font color="#000000"><?=$rs[$i]['c_order']?></font></a></td>
					<td class="adcon" align="center"><a href="?menu=2&sub_menu=1&in_menu=1&idx=<?=$idx?>&start=<?=$start?>" ><font color="#000000"><?=$rs[$i]['c_state']?></font></a></td>
					<td class="adcon" align="center"><a href="?menu=2&sub_menu=1&in_menu=1&idx=<?=$idx?>&start=<?=$start?>" ><font color="#000000"><?=$rs[$i]['c_state1']?></font></a></td>
					<td class="adcon" align="center"><a href="?menu=2&sub_menu=1&in_menu=1&idx=<?=$idx?>&start=<?=$start?>" ><font color="#000000"><?=$payment_type?></font></a></td>

				</tr>

				<?
						$listno--;
					}
					$url = "&menu=2&sub_menu=1&searchSel=$ss&searchText=$st&searDate=$sdate&searDate2=$edate&searchsel2=$search_sel2&searchsel3=$search_sel3&searchsel4=$search_sel4&searchsel5=$search_sel5";
				?>

				<tr><td colspan='4' align='right'>신청액 총계 (해당 페이지 내) :</td><td> &nbsp; <?=number_format($total)?>/<?=number_format($rtt_total,2)?> </td></tr>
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