<meta charset="utf-8">
<?	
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

        <td>입출고번호</td>
        <td>주문번호</td>
        <td>운송장번호</td>
        <td>입출고일자</td>
        <td>입출구분</td>
        <td>출고상세번호</td>
        <td>배송구분</td>
        <td>입출고센터</td>
        <td>회원코드</td>
        <td>회원명</td>
        <td>상품코드</td>
        <td>상품명</td>
        <td>수량</td>
        <td>주소</td>
        <td>상세주소</td>
        <td>수령인명</td>
        <td>핸드폰</td>
        <td>우편번호</td>
        <td>센터명</td>
        <td>배송업체</td>
        <td>전화</td>
        <td>비고</td>
        <td>사용여부</td>
        <td>생성일시</td>
        <td>생성작업자</td>
        <td>변경일시</td>
        <td>변경작업자</td>
        
    </tr>
    <?
					
					$start = $_REQUEST["start"];
					if(empty($start)) $start = 1;
//					mysql_query("set names utf8");
					$sql = "select * from product_order where 1=1 $search_sql order by idx desc";
			
					$db->get($sql,$rs,$rn);
					
		
					$pagelistcount = $rn;
					$pagecount = 10;
					$listno = $rn-($pagelistcount*($start-1));
					
					for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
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
								$ps_array[]=array("0"=>"","3"=>"","4"=>"","5"=>"","6"=>"","7"=>"","code"=>$code,"pname"=>$ps[0]["pname"],"su"=>$pbs[0]["su"],"c_set"=>$c_set,"no"=>"no","order_code"=>$order_code);
							}else{
								foreach ($set_product as $kk => $vv) {
									$vv=explode("//",$vv);
									$s = "select * from product where 1=1 and code='$vv[0]' order by idx desc";
									$db->get($s,$ss,$sn);
									$ps_array[]=array("0"=>"","3"=>"","4"=>"","5"=>"","6"=>"","7"=>"","code"=>$vv[0],"pname"=>$ss[0]["pname"],"su"=>$vv[1],"c_set"=>$c_set,"ok"=>"ok","order_code"=>$order_code);
								}
							}

						}
						
// print_r($ps_array);
foreach ($ps_array as $kp => $vp) {
    ?>
    <tr>
        <td></td>
        <td><?=$rs[$i]["order_code"]?></td>
        <td><?=$rs[$i]["c_delnum"]?></td>
        <td><?=$rs[$i]["ddate"]?></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td><?=$ms[0]["C_CODE"]?></td>
        <td><?=$ms[0]["C_NAME"]?></td>
        <td><?=$vp["code"]?></td>
        <td><?=$vp["pname"]?></td>
        <td><?=$vp["su"]?></td>
        <td><?=$rs[$i]["r_addr"]?></td>
        <td><?=$rs[$i]["r_addr2"]?></td>
        <td><?=$rs[$i]["r_name"]?></td>
        <td><?=$rs[$i]["r_tel"]?></td>
        <td><?=$rs[$i]["r_zip"]?></td>
        <td><?=$rs[$i]["r_msg"]?></td>
        <td><?=$rs[$i]["c_delcom"]?></td>
        <td><?=$rs[$i]["buy_tel"]?></td>
        <td></td>
        <td></td>
        <td><?=$rs[$i]["c_date"]?></td>
        <td>관리자</td>
        <td><?=$rs[$i]["up_date"]?></td>
        <td>관리자</td>
        
    </tr>
    <?php
}
						$listno--;
					}
		
				?>
</table>