<?

// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

include "com.php";

require_once "./excel/Classes/PHPExcel.php";
$objPHPExcel = new PHPExcel();

require_once "./excel/Classes/PHPExcel/IOFactory.php";
// print_r($_FILES);exit;
$filename = $_FILES["file"]['tmp_name'];



ini_set('memory_limit', '1024M');
try {

 

    // 업로드 된 엑셀 형식에 맞는 Reader객체를 만든다.

    $objReader = PHPExcel_IOFactory::createReaderForFile($filename);

 

    // 읽기전용으로 설정

    $objReader->setReadDataOnly(true);

 

    // 엑셀파일을 읽는다

    $objExcel = $objReader->load($filename);

 

    // 첫번째 시트를 선택

    $objExcel->setActiveSheetIndex(0);

 

    $objWorksheet = $objExcel->getActiveSheet();

    $rowIterator = $objWorksheet->getRowIterator();

 

    foreach ($rowIterator as $row) {

               $cellIterator = $row->getCellIterator();

               $cellIterator->setIterateOnlyExistingCells(false);

    }

 

    $maxRow = $objWorksheet->getHighestRow();

 

    // echo $maxRow . "<br>";

 
	$k=0;
    for ($i = 2 ; $i <= $maxRow ; $i++) {


               $a = $objWorksheet->getCell('A' . $i)->getValue(); // A열

               $b = $objWorksheet->getCell('B' . $i)->getValue(); // B열 
 
               $c = $objWorksheet->getCell('C' . $i)->getValue(); // C열 

               $d = $objWorksheet->getCell('D' . $i)->getValue(); // D열


               // 날짜 형태의 셀을 읽을때는 toFormattedString를 사용한다.

            //    $h = PHPExcel_Style_NumberFormat::toFormattedString($h, 'YYYY-MM-DD');

		
			
			$d = str_replace(",","",$d);
		if($d == "" )continue;
		// if($d <=0)continue;
		
		$sql ="C_PV_M1 ='$d' where C_CODE ='$a'";
		// echo $b."/".$c."/";
		// echo $sql;
		// echo "<br>";
		$k++;
		$db->update('cust_member',$sql );
		
    
          
      }
	//   echo "asd";
	// js("alert('수정되었습니다.');");
	  js("alert('수정되었습니다.');location.href='main.php?menu=1&sub_menu=1';");
	  echo "asd";
//    echo $maxRow-1 . " Data inserting finished !";

 

} catch (exception $e) {
    echo '엑셀파일을 읽는도중 오류가 발생하였습니다.!';
}

?>
