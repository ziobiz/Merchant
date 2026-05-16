<meta charset="utf-8">
<?
$dates = explode("~", $_GET['sqlsearch']);

$date_s =$dates[0];
$date_e = $dates[1];

	switch($searchSel)
	{
		case "code":$searchSql = " and C_CODE = '$query'";break;
		case "id":$searchSql = " and C_ID = '$query'";break;
	}


	if ($searchSel == "name")
		{
		$name = $query;
		$db->get("select * from cust_member where C_NAME='$name'", $custs, $custn);
		$mem_code = $custs[0]['C_CODE'];
		$searchSql .= "and c_code='$mem_code'";
		}

?>
<table cellpadding="0" cellspacing="0" width="100%" border="1" >
	<tr>
		<td align="center">No.</td>
		<td align="center">날짜</td>
		<td align="center">코드</td>
		<td align="center">사용자</td>
		<td align="center">매출</td>
		<td align="center">RV</td>
		<td align="center">이메일</td>
		<!-- <td align="center">전체금액</td> -->
		<td align="center">구분</td>
		<!-- <td align="center">구분</td> -->
		<td align="center">구분</td>



	</tr>


<?



	$start = $_REQUEST[start];
	if(empty($start)) $start = 1;



	$sdate =$date_s." 00:00:00";
	$edate = $date_e." 23:59:59";
	$searchSql .= "and a.c_date between '$sdate' and '$edate'";


	$sql = "select * from money_upgrade as a left join product_order as b on a.c_order = b.order_code  where  1=1 $searchSql and a.c_state1='Active' order by a.c_date desc";
	//echo $sql;
	$db->get($sql,$rs,$rn);

	$pagelistcount = $rn;
	$pagecount = 10;
	$listno = $rn-($pagelistcount*($start-1));
	$total = 0;
	$total2 = 0;

	for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
	{




		$idx = $rs[$i]['idx'];
		$total = $total+$rs[$i]['c_cash'];
		$total2 = $total2+$rs[$i]['c_pv'];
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
		<td  class="adcon"align="center"><?=$rs[$i]['c_date']?></td>
		<td class="adcon" align="center" ><?=$rs[$i]['c_id']?></td>
		<td class="adcon" align="center"><font color="#000000"><?=$cust_name?></td>
		<td class="adcon" align="center"><font color="#000000"><?=number_format($rs[$i]['c_cash'])?></td>
		<td class="adcon" align="center"><font color="#000000"><?=number_format($rs[$i]['c_pv'])?></td>

		<td class="adcon" align="center"><?=$rs[$i]['c_order']?></td>
		<td class="adcon" align="center"><?=$rs[$i]['c_state']?></td>
		<td class="adcon" align="center"><?=$rs[$i]['c_state1']?></td>
		<td class="adcon" align="center"><?=$payment_type?></td>

	</tr>
<?
	$listno--;
	}

?>
<tr><td colspan=4 align="center">Total :</td><td> &nbsp; <?=number_format($total)?></td><td> &nbsp; <?=number_format($total2)?></td></tr>
</table>