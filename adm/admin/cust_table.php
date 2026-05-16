<meta charset="utf-8">
<?
	$date_s = $query." 00:00:00";
	$date_e = $query." 23:59:59";
	$jik2_key = $_REQUEST["jik2_key"];
	$div = $_REQUEST["div"];
	$searDate = $_REQUEST["searDate"];
	$searDate2 = $_REQUEST["searDate2"];
	switch($searchSel)
	{
		case "code":$search_sql = " and C_CODE like '%$query%'";break;
		case "id":$search_sql = " and C_ID like '%$query%'";break;
		case "name":$search_sql = " and C_NAME like '%$query%'";break;
		case "date":$search_sql = " and C_DATE between '$date_s' and '$date_e'";break;
	}
?>
				<table cellpadding="0" cellspacing="0" width="100%" border="1" >
				<tr>
					<td ">상위업체명</td>
					<td ">상위업체사업자번호</td>
					<td ">업체구분</td>
					<td ">업체명</td>
					<td ">업체전화번호</td>
					<td ">사업자구분</td>
					<td ">사업자번호</td>
					<td ">우편번호</td>
					<td ">주소</td>
					<td ">상세주소</td>
					<td ">대표자명</td>
					<td ">대표폰번호</td>
					<td ">로그인ID</td>
					<td ">비밀번호</td>
					<td ">계좌은행</td>
					<td ">계좌번호</td>
					<td ">계좌주명</td>
					<td ">이체수수료</td>


				</tr>
				<?
if(empty($_REQUEST['searchText']))$searchSql = "";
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
		case "C_NAME":$searchSql = " and C_NAME like '%$st%'";break;
		case "C_ANAME":$searchSql = " and C_ANAME like '%$st%'";break;

	}
}

$date1 = $_REQUEST['searDate'];
			$date2 = $_REQUEST['searDate2'];

			if ($date1 == "") $date1 = "2020-01-01";
			if ($date2 == "") $date2 = date("Y-m-t");
			$sdate =$date1." 00:00:00";
			$edate = $date2." 23:59:59";
			$searchSql .= "and C_DATE between '$sdate' and '$edate' ";
// if($div != "99" && $div != ""){
	// }
$searchSql .= "and C_DIV='$div'";
if($jik2_key != ""){
	$searchSql.= " and C_STATE='$jik2_key'";
}
					$start = $_REQUEST[start];
					if(empty($start)) $start = 1;
//					mysql_query("set names utf8");
					$sql = "select * from cust_member where 1=1 $searchSql   order by C_CODE desc";
	// echo $sql;
					$db->get($sql,$rs,$rn);


					$pagelistcount = $rn;
					$pagecount = 10;
					$listno = $rn-($pagelistcount*($start-1));
					$db->get("select * from $su_list", $infos, $infon);
					// print_R($infos);
					$chk = $_POST["chk"];
					for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
					{
						$member_code = $rs[$i]["C_CODE"];
						// $sql = "select * from $member_table where 1=1 and C_CODE='$member_code' ";
						// $db->get($sql,$rs,$rn);

						$C_C_CODE = $rs[$i]["C_C_CODE"];

						$sql = "select * from $member_table where 1=1 and C_CODE='$C_C_CODE' ";
						$db->get($sql,$cs,$cn);


						if($rs[$i]["C_STATE"] =="0"){
							$C_STATE="승인검토중";
						}else if($rs[$i]["C_STATE"] =="1"){
							$C_STATE="승인거절";
						}else if($rs[$i]["C_STATE"] =="2"){
							$C_STATE="승인보류";
						}else if($rs[$i]["C_STATE"] =="3"){
							$C_STATE="승인완료";
						}
						if($rs[$i]["C_DIV"] =="1"){
							$C_DIV="본사";
						}else if($rs[$i]["C_DIV"] =="2"){
							$C_DIV="총판";
						}else if($rs[$i]["C_DIV"] =="3"){
							$C_DIV="지사";
						}else if($rs[$i]["C_DIV"] =="4"){
							$C_DIV="대리점";
						}else if($rs[$i]["C_DIV"] =="5"){
							$C_DIV="가맹점";
						}




				?>
				<tr>
					<td ><?=$cs[0]["C_ANAME"]?></td>
					<td ><?=$cs[0]["C_AREG"]?></td>
					<td ><?=$C_DIV?></td>
					<td ><?=$rs[$i]["C_ANAME"]?></td>
					<td ><?=$rs[$i]["C_ATEL"]?></td>
					<td ><?=$C_ADIV?></td>
					<td ><?=$rs[$i]["C_AREG"]?></td>
					<td ><?=$rs[$i]["C_ZIP"]?></td>
					<td ><?=$rs[$i]["C_ADDR"]?></td>
					<td ><?=$rs[$i]["C_ADDR2"]?></td>
					<td ><?=$rs[$i]["C_NAME"]?></td>
					<td ><?=$rs[$i]["C_HAND"]?></td>
					<td ><?=$rs[$i]["C_ID"]?></td>
					<td ><?=$rs[$i]["C_PASSVIEW"]?></td>

					<td ><?=$rs[$i]["C_BANK"]?></td>
					<td ><?=$rs[$i]["C_BANKNUM"]?></td>
					<td ><?=$rs[$i]["C_BANKNAME"]?></td>
					<td ><?=$infos[0]["c_sendfee"]?></td>
				</tr>
				<?
						$listno--;
					}

				?>
				</table>
