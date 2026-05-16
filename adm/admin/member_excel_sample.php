<?php
/**
 * PHPExcel
 *
 * Copyright (c) 2006 - 2015 PHPExcel
 *
 * This library is free software; you can redistribute it and/or
 * modify it under the terms of the GNU Lesser General Public
 * License as published by the Free Software Foundation; either
 * version 2.1 of the License, or (at your option) any later version.
 *
 * This library is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the GNU
 * Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public
 * License along with this library; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA
 *
 * @category   PHPExcel
 * @package    PHPExcel
 * @copyright  Copyright (c) 2006 - 2015 PHPExcel (http://www.codeplex.com/PHPExcel)
 * @license    http://www.gnu.org/licenses/old-licenses/lgpl-2.1.txt	LGPL
 * @version    ##VERSION##, ##DATE##
 */

/** Error reporting */
// error_reporting(E_ALL);
// ini_set('display_errors', TRUE);
// ini_set('display_startup_errors', TRUE);
date_default_timezone_set('Asia/Seoul');
include "./com.php";
if (PHP_SAPI == 'cli')
	die('This example should only be run from a Web Browser');

/** Include PHPExcel */
require_once dirname(__FILE__) . '/excel/Classes/PHPExcel.php';


// Create new PHPExcel object
$objPHPExcel = new PHPExcel();



// Set document properties
$objPHPExcel->getProperties()->setCreator("Icopay ")
							 ->setLastModifiedBy("Icopay ")
							 ->setTitle("회원 샘플")
							 ->setSubject("회원 샘플")
							 ->setDescription("샘플")
							 ->setKeywords("샘플")
							 ->setCategory("샘플");


// Add some data

$sql = "select * from $member_table order by C_DATE DESC ";
$db->get($sql,$rs,$rn);
$i=2;

$objPHPExcel->setActiveSheetIndex(0)
->setCellValue('A1', '코드')
->setCellValue('B1', '이름')
->setCellValue('C1', '현재실적')
->setCellValue('D1', '수정실적');

// print_r($rs);exit;
foreach ($rs as $key => $value) {

    if($value['C_PV_M1'] == ""){
        $C_PV_M1=0;
    }else{
        $C_PV_M1=$value['C_PV_M1'];
    }

    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A'.$i, $value['C_CODE'])
            ->setCellValue('B'.$i, $value['C_NAME'])
            ->setCellValue('C'.$i, number_format($C_PV_M1))
            ->setCellValue('D'.$i, "");
            $i++;
}


for($col = 'A'; $col !== 'F'; $col++) {
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

// Rename worksheet
$objPHPExcel->getActiveSheet()->setTitle('일괄업로드 샘플파일');


// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);


// Redirect output to a client’s web browser (Excel5)
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="일괄업로드 샘플파일.xls"');
header('Cache-Control: max-age=0');

header('Cache-Control: max-age=1');

header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header ('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
exit;