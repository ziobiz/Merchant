<?
session_start();


$file_name="주문내역";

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
	include "../lib//PHPExcel.php";
	$objPHPExcel = new PHPExcel();
	$objPHPExcel -> setActiveSheetIndex(0)

	-> setCellValue("A1", "No")
	-> setCellValue("B1", "주문일")
	-> setCellValue("C1", "주문코드")
	-> setCellValue("D1", "주문자회원번호")
	-> setCellValue("E1", "주문자아이디")
	-> setCellValue("F1", "주문자성명")
	-> setCellValue("G1", "제품명")
	-> setCellValue("H1", "제품수량")
	-> setCellValue("I1", "금액")
	-> setCellValue("J1", "BP")
	-> setCellValue("K1", "총금액")
	-> setCellValue("L1", "총BP")
	-> setCellValue("M1", "결제방식")
	-> setCellValue("N1", "상태")
	-> setCellValue("O1", "받는분 성명")
	-> setCellValue("P1", "받는분 연락처")
	-> setCellValue("Q1", "받는분 우편번호")
	-> setCellValue("R1", "받는분 주소");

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


$count=1;
$i=0;
foreach($prs as $key => $value) {
    $member_code = $value['c_code'];
    $order_code = $value['order_code'];
    $sql = "select * from cust_member where C_CODE='$member_code'  ";
    $db->get($sql, $ms, $mn);

    $sql = "select * from product_buy where c_order='$order_code'  ";
    $db->get($sql, $bs, $bn);


    if($prs[$i]['payment_type'] =="1") {
        $payment_type="카드결제";
    } elseif($prs[$i]['payment_type'] =="2") {
        $payment_type="가상계좌";
    } elseif($prs[$i]['payment_type'] =="3") {
        $payment_type="선결제";
    } elseif($prs[$i]['payment_type'] =="4") {
        $payment_type="적립금결제";
    } elseif($prs[$i]['payment_type'] =="5") {
        $payment_type="계좌이체";
    }else if($prs[$i]['payment_type'] =="11"){
        $payment_type="대신결제";
    }
    $num = 2 + $key;

    $objPHPExcel -> setActiveSheetIndex(0)

    -> setCellValue(sprintf("A%s", $num), $prn-$i)
    -> setCellValue(sprintf("B%s", $num), $value['c_date'])
    -> setCellValue(sprintf("C%s", $num), $value['order_code'])
    -> setCellValue(sprintf("D%s", $num), $value['c_code'])
    -> setCellValue(sprintf("E%s", $num), $value['c_id'])
    -> setCellValue(sprintf("F%s", $num), $value['C_NAME']);


$pname="";
foreach($bs as $k =>$v) {
    $sql = "select * from product where code='".$v['code']."'  ";
    $db->get($sql, $ps, $pb);
	$pname =$pname."\r". $ps[0]["pname"];
    // $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("G%s", $num), $ps[0]["pname"]);

    if($ps[0]['set_product']!="") {
        $set_k=explode('^&^', $ps[0]['set_product']);
        $set_c=count($set_k);

        for($j=0;$j<$set_c;$j++) {
            $sett=explode('/', $set_k[$j]);
            $sql = "select * from product where code='".$sett[0]."'  ";
            $db->get($sql, $ps1, $pb1);
			$pname=$pname."\r".$ps1[0]["pname"];
            // $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("G%s", $num), $ps1[0]["pname"]);

        }
    }
}

// echo $pname;
// echo "<bR>";
// exit;
$objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("G%s", $num), $pname);
$objPHPExcel
  ->getActiveSheet()
  ->getStyle('G'.$num)
  ->getAlignment()
  ->setWrapText(true);
  $vsu="";
        foreach($bs as $k =>$v) {
            $sql = "select * from product where code='".$v['code']."'  ";
            $db->get($sql, $ps, $pb);
			$vsu = $vsu."\r".$v["su"];

            if($ps[0]['set_product']!="") {
                $set_k=explode('^&^', $ps[0]['set_product']);
                $set_c=count($set_k);

                for($j=0;$j<$set_c;$j++) {
                    $sett=explode('/', $set_k[$j]);
					$vsu = $vsu."\r".($vsu = $v["su"]);


                }
            }
        }

		$objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("H%s", $num), $vsu);
		$objPHPExcel
  ->getActiveSheet()
  ->getStyle('H'.$num)
  ->getAlignment()
  ->setWrapText(true);
  $vprice="";
        foreach($bs as $k =>$v) {
            $sql = "select * from product where code='".$v['code']."'  ";
            $db->get($sql, $ps, $pb);
            // $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("I%s", $num), number_format($v["price"]));
			$vprice =$vprice."\r".$v["price"];
            if($ps[0]['set_product']!="") {
                $set_k=explode('^&^', $ps[0]['set_product']);
                $set_c=count($set_k);

                for($j=0;$j<$set_c;$j++) {
                    $sett=explode('/', $set_k[$j]);
					$vprice=$vprice."\r"." ";
                    // $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("I%s", $num), "");


                }
            }
        }

		$objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("I%s", $num), $vprice);
		$objPHPExcel
  ->getActiveSheet()
  ->getStyle('I'.$num)
  ->getAlignment()
  ->setWrapText(true);
  $vpv="";
        foreach($bs as $k =>$v) {
            $sql = "select * from product where code='".$v['code']."'  ";
            $db->get($sql, $ps, $pb);
			$vpv =$vpv."\r".$ps[0]["pv"];
            // $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("J%s", $num), number_format($v["pv"]));


            if($ps[0]['set_product']!="") {
                $set_k=explode('^&^', $ps[0]['set_product']);
                $set_c=count($set_k);

                for($j=0;$j<$set_c;$j++) {
                    $sett=explode('/', $set_k[$j]);
					$vpv = $vpv."\r"." ";
                    // $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("J%s", $num), "");

                }
            }
        }

		$objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("J%s", $num), $vpv);
		$objPHPExcel
  ->getActiveSheet()
  ->getStyle('J'.$num)
  ->getAlignment()
  ->setWrapText(true);
        $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("K%s", $num), number_format($value["totalPrice"]));
        $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("L%s", $num), number_format($value["pv"]));
        $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("M%s", $num), $payment_type);
        $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("N%s", $num), $value['status']);
        $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("O%s", $num), $value['r_name']);
        $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("P%s", $num), $value['r_tel']);
        $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("Q%s", $num), $value['r_zip']);
        $objPHPExcel -> setActiveSheetIndex(0)-> setCellValue(sprintf("R%s", $num), $value["r_addr"]." ".$value["r_addr2"]);




        $i++;
        $count++;
    }


// 가로 넓이 조정

// $objPHPExcel -> getActiveSheet() -> getColumnDimension("A") -> setWidth(6);

// $objPHPExcel -> getActiveSheet() -> getColumnDimension("B") -> setWidth(12);

// $objPHPExcel -> getActiveSheet() -> getColumnDimension("C") -> setWidth(30);

// $objPHPExcel -> getActiveSheet() -> getColumnDimension("D") -> setWidth(15);

foreach(range('A','R') as $columnID) {
    $objPHPExcel->getActiveSheet()->getColumnDimension($columnID)
        ->setAutoSize(true);
}

// 전체 가운데 정렬

// $objPHPExcel -> getActiveSheet() -> getStyle(sprintf("A1:R%s", $count)) -> getAlignment() -> setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);



// 전체 테두리 지정

$objPHPExcel -> getActiveSheet() -> getStyle(sprintf("A1:R%s", $count)) -> getBorders() -> getAllBorders() -> setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);



// 타이틀 부분

$objPHPExcel -> getActiveSheet() -> getStyle("A1:R1") -> getFont() -> setBold(true);

$objPHPExcel -> getActiveSheet() -> getStyle("A1:R1") -> getFill() -> setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB("CECBCA");

// $objPHPExcel -> getActiveSheet() -> getRowDimension(1) -> setRowHeight(23);



// 내용 지정

$objPHPExcel -> getActiveSheet() -> getStyle(sprintf("A2:D%s", $count)) -> getFill() -> setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB("F4F4F4");



// 시트 네임

$objPHPExcel -> getActiveSheet() -> setTitle("주문내역");



// 첫번째 시트(Sheet)로 열리게 설정

$objPHPExcel -> setActiveSheetIndex(0);



// 파일의 저장형식이 utf-8일 경우 한글파일 이름은 깨지므로 euc-kr로 변환해준다.

$filename = iconv("UTF-8", "EUC-KR", "주문내역".date("YmdHi"));

header("Content-Type:application/vnd.ms-excel");

header("Content-Disposition: attachment;filename=".$filename.".xls");

header("Cache-Control:max-age=0");



$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, "Excel5");

$objWriter -> save("php://output");
exit;

?>