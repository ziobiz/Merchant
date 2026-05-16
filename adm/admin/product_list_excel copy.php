<?
session_start();
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

$file_name="주문내역";
include "../lib//PHPExcel.php";
$objPHPExcel = new PHPExcel();


// header("Content-Type:   application/vnd.ms-excel; charset=utf-8");
// header("Content-Disposition: attachment; filename=$file_name.xls");
// header("Expires: 0");
// header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
// header("Cache-Control: private",false);
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/com_class.php";
	include "../lib/php_page.php";
	include "../lib/php_function.php";
	$ss = $_REQUEST["ss"];
	$st = $_REQUEST["st"];
	$status = $_REQUEST["status"];
	$c_dis = $_REQUEST["c_dis"];
	$status_chk = $_REQUEST["status_chk"];
	$date1 = $_REQUEST["date1"];
	$date2 = $_REQUEST["date2"];
	$order_type = $_REQUEST["order_type"];


?>
<style>
  table {
    width: 100%;
    border: 1px solid #444444;
    border-collapse: collapse;
  }
  th, td {
    border: 1px solid #444444;
  }

	td {
		mso-number-format:"\@";

	}

</style>
	<table id="ecom-products" class="table table-bordered table-striped table-vcenter">

	<tr>
		<td width="3%" align="center">No</td>
		<td width="10%" align="center">주문일</td>
		<td width="10%">주문코드</td>
		<td width="7%">주문자회원번호</td>
		<td width="7%">주문자아이디</td>
		<td width="5%">주문자성명</td>

		<td width="7%">제품명</td>
		<td width="7%">제품수량</td>
		<td width="7%">금액</td>
		<td width="7%">pv</td>
		<td width="7%">총금액</td>
		<td width="7%">총PV</td>

		<td width="15%">결제방식</td>
		<td width="15%">상태</td>
		<td width="15%">받는분 성명</td>
		<td width="10%">받는분 연락처</td>
		<td width="10%">받는분 우편번호 </td>
		<td width="10%">받는분 주소</td>

		<!--td width="10%">메모</td-->
	</tr>


	<?

	// $print = $_POST["print"];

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
				case "date":$searchSql = " and c_date between '$date_s' and '$date_e'";break;
			}
		}
		$date1 = $_REQUEST['searDate'];
					$date2 = $_REQUEST['searDate2'];

					if ($date1 == "") $date1 = "2020-01-01";
					if ($date2 == "") $date2 = date("Y-m-t");
					$sdate =$date1." 00:00:00";
					$edate = $date2." 23:59:59";
					$searchSql .= "and C_DATE between '$sdate' and '$edate'";
		$start = $_REQUEST["start"];
		if(empty($start)) $start = 1;
		if($status != "전체"){
			$searchSql=$searchSql." and status='$status' ";
		}
		if($c_dis != ""){
			$searchSql=$searchSql." and c_dis='$c_dis' ";
		}
		if($_SESSION["level"] == 9){
			$searchSql.=" and mall_dis ='1'";
		}

		if($order_type!=""){
			$searchSql.=" and mall_dis ='$order_type'";
		}

		$db->get("select * from product_order where 1=1  $searchSql     order by idx desc", $prs, $prn);


	$i=0;
		foreach($prs as $key => $value)
		{

			// $sql = "select * from product_order where idx='$value'  ";
			// $db->get($sql, $valuern);
			$member_code = $value['c_code'];
			$order_code = $value['order_code'];
			$sql = "select * from cust_member where C_CODE='$member_code'  ";
			$db->get($sql, $ms, $mn);

			$sql = "select * from product_buy where c_order='$order_code'  ";
			$db->get($sql, $bs, $bn);


			if($prs[$i]['payment_type'] =="1"){
				$payment_type="카드결제";
			}else if($prs[$i]['payment_type'] =="2"){
				$payment_type="가상계좌";
			}else if($prs[$i]['payment_type'] =="3"){
				$payment_type="선결제";
			}else if($prs[$i]['payment_type'] =="4"){
				$payment_type="적립금결제";
			}else if($prs[$i]['payment_type'] =="5"){
				$payment_type="계좌이체";
			}else if($prs[$i]['payment_type'] =="11"){
				$payment_type="대신결제";
			}
	?>
	<tr>
		<td><?=($prn-$i)?></td>
		<td><?=$value["c_date"]?></td>
		<td><?=$value["order_code"]?></td>
		<td><?=$value["c_code"]?></td>
		<td><?=$value["c_id"]?></td>
		<td><?=$ms[0]["C_NAME"]?></td>



		<td>
			<table>
				<?
				foreach($bs as $k =>$v){
					$sql = "select * from product where code='".$v['code']."'  ";
					$db->get($sql, $ps, $pb);

				?>
					<tr>
						<td><?=$ps[0]["pname"]?></td>
					</tr>

					<?
					if($ps[0]['set_product']!=""){
						$set_k=explode('^&^',$ps[0]['set_product']);
						$set_c=count($set_k);

						for($j=0;$j<$set_c;$j++){
							$sett=explode('/',$set_k[$j]);
							$sql = "select * from product where code='".$sett[0]."'  ";
							$db->get($sql, $ps1, $pb1);

					?>
					<tr>
						<td><?=$ps1[0]["pname"]?></td>
					</tr>
					<?
						}
					}
					?>
				<?}?>
			</table>
		</td>
		<td>
			<table>
				<?foreach($bs as $k =>$v){
					$sql = "select * from product where code='".$v['code']."'  ";
					$db->get($sql, $ps, $pb);
				?>
					<tr>
						<td><?=$v["su"]?></td>
					</tr>

					<?
					if($ps[0]['set_product']!=""){
						$set_k=explode('^&^',$ps[0]['set_product']);
						$set_c=count($set_k);

						for($j=0;$j<$set_c;$j++){
							$sett=explode('/',$set_k[$j]);


					?>
					<tr>
						<td><?=$sett[2]*$v["su"]?></td>
					</tr>
					<?
						}
					}
					?>
				<?}?>
			</table>

		</td>
		<td>
			<table>
				<?foreach($bs as $k =>$v){
					$sql = "select * from product where code='".$v['code']."'  ";
					$db->get($sql, $ps, $pb);

					?>
					<tr>
						<td><?=number_format($v["price"])?></td>
					</tr>

					<?
					if($ps[0]['set_product']!=""){
						$set_k=explode('^&^',$ps[0]['set_product']);
						$set_c=count($set_k);

						for($j=0;$j<$set_c;$j++){
							$sett=explode('/',$set_k[$j]);


					?>
					<tr>
						<td></td>
					</tr>
					<?
						}
					}
					?>
				<?}?>
			</table>

		</td>
		<td>
			<table>
				<?foreach($bs as $k =>$v){
					$sql = "select * from product where code='".$v['code']."'  ";
					$db->get($sql, $ps, $pb);

					?>
					<tr>
						<td><?=number_format($v["pv"])?></td>
					</tr>

					<?
					if($ps[0]['set_product']!=""){
						$set_k=explode('^&^',$ps[0]['set_product']);
						$set_c=count($set_k);

						for($j=0;$j<$set_c;$j++){
							$sett=explode('/',$set_k[$j]);


					?>
					<tr>
						<td></td>
					</tr>
					<?
						}
					}
					?>
				<?}?>
			</table>

		</td>

		<td><?=number_format($value["totalPrice"])?></td>
		<td><?=number_format($value["pv"])?></td>
		<td><?=$payment_type?></td>
		<td><?=$value['status']?></td>
		<td><?=$value["r_name"]?></td>
		<td><?=$value["r_tel"]?></td>
		<td><?=$value["r_zip"]?></td>
		<td><?=$value["r_addr"]?> <?=$value["r_addr2"]?></td>
	</tr>
	<?
	$i++;
			$listno--;
		}
		$url = "&menu=6&sub_menu=1&searchSel=$ss&searchText=$st&searDate=$sdate&searDate2=$edate
		&status=$status&c_dis=$c_dis";

	?>
	</table>

	<input type="hidden" name="p_total" value="<?=$k?>">

</table>
<!-- /전체테이블 -->
<?

// 가로 넓이 조정

$objPHPExcel -> getActiveSheet() -> getColumnDimension("A") -> setWidth(6);

$objPHPExcel -> getActiveSheet() -> getColumnDimension("B") -> setWidth(12);

$objPHPExcel -> getActiveSheet() -> getColumnDimension("C") -> setWidth(30);

$objPHPExcel -> getActiveSheet() -> getColumnDimension("D") -> setWidth(15);



// 전체 가운데 정렬

$objPHPExcel -> getActiveSheet() -> getStyle(sprintf("A1:D%s", $count)) -> getAlignment() -> setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);



// 전체 테두리 지정

$objPHPExcel -> getActiveSheet() -> getStyle(sprintf("A1:D%s", $count)) -> getBorders() -> getAllBorders() -> setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);



// 타이틀 부분

$objPHPExcel -> getActiveSheet() -> getStyle("A1:D1") -> getFont() -> setBold(true);

$objPHPExcel -> getActiveSheet() -> getStyle("A1:D1") -> getFill() -> setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB("CECBCA");

// $objPHPExcel -> getActiveSheet() -> getRowDimension(1) -> setRowHeight(23);



// 내용 지정

$objPHPExcel -> getActiveSheet() -> getStyle(sprintf("A2:D%s", $count)) -> getFill() -> setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB("F4F4F4");



// 시트 네임

$objPHPExcel -> getActiveSheet() -> setTitle("트와이스");



// 첫번째 시트(Sheet)로 열리게 설정

$objPHPExcel -> setActiveSheetIndex(0);



// 파일의 저장형식이 utf-8일 경우 한글파일 이름은 깨지므로 euc-kr로 변환해준다.

$filename = iconv("UTF-8", "EUC-KR", "트와이스_TWICE");



// 브라우저로 엑셀파일을 리다이렉션

header("Content-Type:application/vnd.ms-excel");

header("Content-Disposition: attachment;filename=".$filename.".xls");

header("Cache-Control:max-age=0");



$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, "Excel5");

$objWriter -> save("php://output");
exit;

?>