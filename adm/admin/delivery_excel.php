<meta charset="utf-8">
<?
session_start();
$file_name= "Icopay  주문서";
header( "Content-type: application/vnd.ms-excel" );
header( "Content-Disposition: attachment; filename=$file_name.xls" );
header( "Content-Description: PHP4 Generated Data" );
	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/com_class.php";
	include "../lib/php_page.php";
	include "../lib/php_function.php";
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

	$date_s = $query." 00:00:00";
	$date_e = $query." 23:59:59";

	switch($searchSel)
	{
		case "code":$search_sql = " and C_CODE like '%$query%'";break;
		case "id":$search_sql = " and C_ID like '%$query%'";break;
		case "name":$search_sql = " and C_NAME like '%$query%'";break;
		case "date":$search_sql = " and C_DATE between '$date_s' and '$date_e'";break;
	}
?>

<table cellpadding="0" cellspacing="0" width="100%" border="1">
    <tr>

        <td>수령인</td>
        <td>연락처</td>
        <td>배송지</td>
        <td>상품명</td>
        <td>출고수</td>
        <td>비고</td>
        <td>운송장번호</td>


    </tr>
    <?

					$start = $_REQUEST["start"];
					$order_type=$_REQUEST["order_type"];

					if(empty($start)) $start = 1;
//					mysql_query("set names utf8");
                    if($_SESSION["level"] == 9){
                        $searchSql.=" and mall_dis ='1'";
                    }else{
						if($order_type!=""){
							$searchSql.=" and mall_dis ='$order_type'";
						}
					}

					$sql = "select * from product_order where 1=1 and status='결제완료' $searchSql  order by idx desc";
                    // echo $sql;

					$db->get($sql,$rs,$rn);


					$pagelistcount = $rn;
					$pagecount = 10;
					$listno = $rn-($pagelistcount*($start-1));

					for($i=0; $i<$rn; $i++)
					{
                        $ps_array=array();
                        $member_code = $rs[$i]['c_code'];
							$order_code = $rs[$i]['order_code'];

							$sq = "select * from cust_member where 1=1 and C_CODE='$member_code' ";
							$db->get($sq,$ms,$mn);

							$sq = "select * from product_buy where 1=1 and c_order='$order_code'  order by idx desc";
							$db->get($sq,$pbs,$pbn);
							foreach ($pbs as $key => $value) {

							$code = $value['code'];
                            // if($code =="")continue;


							$s = "select * from product where 1=1 and code='$code' order by idx desc";

							$db->get($s,$ps,$pn);
							$c_set = $ps[0]['c_set'];


							$set_product = explode("^&^",$ps[0]['set_product']);
							if($c_set == 0 ){
								$ps_array[]=array("0"=>"","3"=>"","4"=>"","5"=>"","6"=>"","7"=>"","code"=>$code,"pname"=>$ps[0]["pname"],"su"=>$value["su"],"c_set"=>$c_set,"no"=>"no","order_code"=>$order_code);
							}else{
								foreach ($set_product as $kk => $vv) {
									$vv=explode("//",$vv);
									$s = "select * from product where 1=1 and code='$vv[0]' order by idx desc";
									$db->get($s,$ss,$sn);
                                    $su = $vv[1]*$value["su"];

									$ps_array[]=array("0"=>"","3"=>"","4"=>"","5"=>"","6"=>"","7"=>"","code"=>$vv[0],"pname"=>$ss[0]["pname"],"su"=>$su,"c_set"=>$c_set,"ok"=>"ok","order_code"=>$order_code);
								}

							}

						}
                        $ps_array_u=array();
                        foreach ($ps_array as $key => $value) {
                            $su_im = $ps_array_u[$value["code"]]["su"]+$value["su"];
                            $ps_array_u[$value["code"]]=array("code"=>$value["code"],"pname"=>$value["pname"],"su"=>$su_im,"c_set"=>$value["c_set"]);
                        }

						?>

    <tr>

        <td><?=$rs[$i]["r_name"]?></td>
        <td><?=$rs[$i]["r_tel"]?></td>
        <td><?=$rs[$i]["r_addr"]?> <?=$rs[$i]["r_addr2"]?> </td>
        <td style="overflow: hidden">
            <table style="width: 100%;">
            <?foreach ($ps_array_u as $key => $value) {
                       $border="";
if (count($ps_array_u) >1) {
    if (count($ps_array_u)-1 == $key) {
        $border="";
    } else {
        $border="border-bottom: thin solid #000;";
    }
}
                ?>
                <tr>
                    <td style="<?=$border?>"><?=$value["pname"]?> <?=$value["su"]?>박스</td>
                </tr>
            <?}?>
            </table>
        </td>
        <td style="overflow: hidden">
            <table style="    width: 100%;">
            <?foreach ($ps_array_u as $key => $value) {
                       $border="";
                if( count($ps_array_u) >1){
                if(count($ps_array_u)-1 == $key ){
                    $border="";
                }else{
                    $border="border-bottom: thin solid #000;";
                }
            }
                ?>
                <tr>
                <td style="<?=$border?>;border-left:1px solid #000;">1</td>
                </tr>
            <?}?>
            </table>
        </td>
        <td><?=$rs[$i]["r_msg"]?></td>
        <td></td>
    </tr>
    <?



						$listno--;
					}

				?>
</table>