<meta charset="utf-8">
<?
$file_name= "Icopay  주문리스트";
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

	$query1=$_POST['searDate'];
	$query2=$_POST['searDate2'];


	if($query1!="" && $query2!=""){
		$date_s = $query1." 00:00:00";
		$date_e = $query2." 23:59:59";
	}else{
		$date_s = date("Y-m-d")." 00:00:00";
		$date_e = date("Y-m-d")." 23:59:59";
	}




	$search_sql = " and c_date between '$date_s' and '$date_e'";


?>

<table cellpadding="0" cellspacing="0" width="100%" border="1">
    <tr>

        <td>No</td>
        <td>날짜</td>
        <td>아이디</td>
        <td>이름</td>
        <td>콜드브루</td>
		<td>스페셜</td>
        <td>금액</td>
        <td>결제방식</td>
		<td>비고</td>


    </tr>
    <?

					$start = $_REQUEST["start"];
					if(empty($start)) $start = 1;
//					mysql_query("set names utf8");
					$sql = "select * from product_order where mall_dis='0' and (status<>'결재실패' && status<>'주문접수') $search_sql order by idx";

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

							$sq = "select * from product_buy where 1=1 and c_order='$order_code'  order by code";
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
									$s = "select * from product where 1=1 and code='$vv[0]' order by code desc";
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
							<td><?=$i?></td>
							<td><?=substr($rs[$i]["c_date"],0,10)?></td>
							<td><?=$rs[$i]["c_id"]?></td>
							<td><?=$rs[$i]["r_name"]?></td>

							<?
							$im_s1=0;
							$im_s2=0;
							foreach ($ps_array_u as $key => $value) {
									   $border="";

								if($value["pname"]=="크리스빈 레몬밤 콜드브루"){
									$im_s1=$value["su"];
								}else if($value["pname"]=="레몬밤 크리스빈 스페셜 "){

									$im_s2=$value["su"];
								}

							?>
							<?}?>

							<td><?=$im_s1?></td>
							<td><?=$im_s2?></td>


							<td><?=number_format($rs[$i]["totalPrice"])?></td>
							<td><?if($rs[$i]["payment_type"]==1){?>신용카드<?}else{?>계좌이체<?}?></td>
							<td><?if($rs[$i]["status"]=="직접수령"){?><?=$rs[$i]["status"]?><?}?></td>
						</tr>
						<?



						$listno--;
					}

				?>
</table>