<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );


include_once "../lib/basic_class.php";
include_once "../lib/config.php";
include_once "../lib/common.php";
include_once "../lib/php_function.php";

$Type    = htmlspecialchars(addslashes($_REQUEST['Type']));
$deId    = htmlspecialchars(addslashes($_REQUEST['deId']));
$user_id = htmlspecialchars(addslashes($_POST['userid']));
$date    = htmlspecialchars(addslashes($_POST["date"]));
$idx     = htmlspecialchars(addslashes($_POST["idx"]));
$num     = htmlspecialchars(addslashes($_POST["num"]));
$end     = htmlspecialchars(addslashes($_POST["end"]));
$sdate   = htmlspecialchars(addslashes($_POST["sdate"]));
$edate   = htmlspecialchars(addslashes($_POST["edate"]));
$a_key   = htmlspecialchars(addslashes($_POST["a_key"]));
$year	= htmlspecialchars(addslashes($_POST['year']));
$month	= htmlspecialchars(addslashes($_POST['month']));
if(strlen($month) == 1){
    $month = "0".$month;
}

if ($deId != $store_key) {
    $result = array("result" => "0", "msg" => "deId is wrong");
    echo json_encode($result);
} else {

    $DB->single("select * from $member_table where C_ID=:id ", $custs, $custn, array("id" => $user_id), "key");
    $member_code = $custs['C_CODE'];
    $C_DIV = $custs['C_DIV'];
    $C_C_CODE    = $custs['C_C_CODE'];

    $data_list = array();

    if ($Type == "sell") {
        $k   = 0;
        $sql = "select * from $sell_table where c_code=:code   order by idx desc";
        $DB->get($sql, $sells, $selln, array("code" => $member_code), "key");
        for ($i = 0; $i < $selln; $i++) {
            $data_list[$k] = array("date" => $sells[$i]['c_date'], "price" => $sells[$i]['c_price'], "price" => $sells[$i]['c_price'], "con" => number_format($sells[$i]['c_bit'], 4) . $sells[$i]['c_type2'], "cash" => $sells[$i]["c_cash"], "idx" => $sells[$i]["idx"], "c_state1" => $sells[$i]["c_state1"], "txid" => $sells[$i]["c_txid"]);
            $k++;
        }

        echo json_encode($data_list);

    } else if ($Type == "prepayment") {
        $k   = 0;
        $sql = "select * from prepayment where c_code=:code   and c_type='0' order by idx desc";
        $DB->get($sql, $sells, $selln, array("code" => $member_code), "key");
        for ($i = 0; $i < $selln; $i++) {
            $data_list[$k] = $sells[$i];
            $k++;
        }

        echo json_encode($data_list);

    }
    else if ($Type == "overview"){
        $start = date("Y-m-01 00:00:00");
        $end = date("Y-m-t 23:59:59");
        $addQuery = " c_code =:code";
        $sql      = "select * from product_order where $addQuery and (status <>'주문취소' && status <>'결제실패' && status <>'전체반품' && status <>'일부반품')    order by idx desc";
        $DB->get($sql, $sells, $selln, array("code" => $member_code), "key");



        $k=0;
        $total_price=0;
        $count_su=0;
        foreach ($sells as $key => $value) {
            $order_code = $value["order_code"];
            $sql      = "select * from product_buy where  c_order='$order_code' order by idx desc";
            $DB->get($sql, $sss, $sssn, array("code" => $member_code), "key");
            foreach ($sss as $key2 => $value2) {
                    if ($value["status"] !="주문취소" && $value["status"] !="전체반품" && $value["status"] !="일부반품"&& $value["status"] !="결제실패") {
                        $total_price=$total_price+$value2['prices'];
                    }
                $code=  $value2['code'];
                $sql = "select * from product where code=:code  order by idx desc";
                $DB->get($sql, $ss2, $ssn2, array("code" => $code), "key");
                $count_su=$count_su+$value2["su"];

            }
            $data_list["list"][$k]=$value;
            $data_list["list"][$k]["count_cash"]=$value["totalPrice"];
            $data_list["list"][$k]["count_su"]=$count_su;
            $data_list["list"][$k]["count_pv"]=$value["pv"];
            $data_list["list"][$k]["pr_img"] = $ss2[0]["pr_img"];
            $data_list["list"][$k]["pname"]  = $ss2[0]["pname"];
            $data_list["list"][$k]["cont"]   = $ss2[0]["cont"];
            $k++;
        }

        $DB->single("select sum(c_pv) as c_pv from $sell_table   where c_code =:code   and c_state<>'injung' and ( c_date>='$start' and c_date <='$end') ",$rs,$rb,array("code"=>$member_code),"key");
        $c_pv = $rs["c_pv"];
// exit;
        $DB->single("select * from $sell_table where c_code =:code  and c_state<>'injung' order by c_date desc ",$rs,$rb,array("code"=>$member_code),"key");
        $last_date = $rs["c_date"];

        $date=date("Y-m-01");


        $data_list["last_date"]=$last_date;
        $data_list["now_pv"]=$c_pv;
        $data_list["total"]=$k;
        $data_list["total_price"]=$total_price;
        $data_list["last_total"]=$last_total;
        echo json_encode($data_list);
        exit;
    }
    else if ($Type == "sign_buy"){

        $addQuery = " c_code =:code";
        $sql      = "select * from product_order where $addQuery  order by idx desc";
        // echo $member_code."/";
        // echo $sql;
        $DB->get($sql, $sells, $selln, array("code" => $member_code), "key");
        $k=0;
        $total_price=0;
        foreach ($sells as $key => $value) {
            $order_code = $value["order_code"];
            $sql      = "select * from product_buy where  c_order='$order_code' order by idx desc";
            $DB->get($sql, $sss, $sssn, array("code" => $member_code), "key");
            $data_list["order"][$k]=$value;
            foreach ($sss as $key2 => $value2) {
                $code=  $value2['code'];
                $sql = "select * from product where code=:code  order by idx desc";
                $DB->get($sql, $ss2, $ssn2, array("code" => $code), "key");
                $data_list["list"][$k]=$value2;


                $data_list["list"][$k]["pr_img"] = $ss2[0]["pr_img"];
                $data_list["list"][$k]["pname"]  = $ss2[0]["pname"];
                $data_list["list"][$k]["cont"]   = $ss2[0]["cont"];
              $k++;
            }
        }

        echo json_encode($data_list);
        exit;
    }
    else if($Type=="team"){
        $start_time = strtotime("$year-$month-01 00:00:00");
        $end_time = strtotime(date("$year-$month-t 23:59:59"));
        $start_date = ("$year-$month-01 00:00:00");
        $end_date = (date("$year-$month-t 23:59:59"));

        $k=0;
        for($i=1;$i<=3;$i++){

            $start = date('Y-m-d H:i:s',strtotime($start_date."-$i month"));
            $end = date('Y-m-t H:i:s',strtotime($end_date."-$i month"));
            $data_list[$k]["date"]=$start;
            $k++;
        }

        echo json_encode($data_list);
        exit;
    }
    else if ($Type == "orderList") {

        $num      = htmlspecialchars(addslashes(trim($_POST["num"])));
        $sdate    = htmlspecialchars(addslashes(trim($_POST["sdate"])));
        $edate    = htmlspecialchars(addslashes(trim($_POST["edate"])));
        $status   = htmlspecialchars(addslashes(trim($_POST["status"])));
        $caseType = htmlspecialchars(addslashes(trim($_POST["caseType"])));
        $cancle = htmlspecialchars(addslashes(trim($_POST["cancle"])));

        $addQuery = " c_code =:code";
        $k        = 0;
        if($cancle == 1){

            if($sdate != "" && $edate != ""){
                $sql      = "select * from product_order where $addQuery   and (c_date >='$sdate 00:00:00' and c_date <='$edate 23:59:59') and ( status <>'전체반품' && status <>'일부반품' && status <>'결제실패')  order by idx desc limit $num";
            }else{
                $sql      = "select * from product_order where $addQuery    and ( status <>'주문접수' && status <>'전체반품' && status <>'일부반품' && status <>'결제실패')  order by idx desc limit 10";
            }
        }else{
            if($sdate != "" && $edate != ""){
                $sql      = "select * from product_order where $addQuery   and (c_date >='$sdate 00:00:00' and c_date <='$edate 23:59:59') and (status <>'주문취소' && status <>'전체반품' && status <>'일부반품' && status <>'결제실패')  order by idx desc limit $num";
            }else{
                $sql      = "select * from product_order where $addQuery    and (status <>'주문취소' && status <>'주문접수' && status <>'전체반품' && status <>'일부반품' && status <>'결제실패')  order by idx desc limit 10";
            }
        }



        $DB->get($sql, $sells, $selln, array("code" => $member_code), "key");
        for ($i = 0; $i < $selln; $i++) {
            $data_list[$k] = $sells[$i];
            $order_code    = $sells[$i]["order_code"];
            $sql           = "select * from product_buy where c_order=:order_code  order by idx desc";
            $DB->get($sql, $ss, $sn, array("order_code" => $order_code), "key");
            // $i=0;
            if ($sn >= 2) {
                $text = " 외 " . ($sn - 1) . "개";
            } else {
                $text = "";
            }
            // echo $order_code;exit;
            $code = $ss[0]["code"];
            // echo $code;
            $sql = "select * from product where code=:code  order by idx desc";
            $DB->get($sql, $sss, $ssn, array("code" => $code), "key");
            if ($sells[$i]["status"] == "주문취소" || $sells[$i]["status"] == "전체반품" || $sells[$i]["status"] == "주문접수" || $sells[$i]["status"] == "결제실패") {
                // $totalPrice_sum = $totalPrice_sum + $sells[$i]["totalPrice"];
                // $totalJp_sum    = $totalJp_sum + $sells[$i]["totalJp"];
            } else {
                $totalPrice_sum = $totalPrice_sum + $sells[$i]["totalPrice"];
                $totalJp_sum    = $totalJp_sum + $sells[$i]["totalJp"];
            }

            $data_list[$k]["pr_img"] = $sss[0]["pr_img"];
            $data_list[$k]["pname"]  = $sss[0]["pname"];
            $data_list[$k]["cont"]   = $sss[0]["cont"];
            $data_list[$k]["text"]   = $text;
            $k++;
        }
        $data_list["totalPrice_sum"] = $totalPrice_sum;
        $data_list["totalJp_sum"]    = $totalJp_sum;

        echo json_encode($data_list);

    } else if ($Type == "charge") {
        $k         = 0;
        $coin_type = strtolower($_POST["coin_type"]);
        // echo $coin_type;
        $sql = "select * from $charge_list where c_code=:code   and c_type=:coin_type order by idx desc";
        $DB->get($sql, $sells, $selln, array("code" => $member_code, "coin_type" => $coin_type), "key");
        for ($i = 0; $i < $selln; $i++) {
            $data_list[$k] = array("c_qty" => $sells[$i]['c_qty'], "c_date" => $sells[$i]['c_date'], "txid" => $sells[$i]["c_txid"]);
            $k++;
        }

        echo json_encode($data_list);

    } else if ($Type == "shop") {
        $cate1 = htmlspecialchars(addslashes($_POST["cate1"]));
        $cate2 = htmlspecialchars(addslashes($_POST["cate2"]));
        $cate3 = htmlspecialchars(addslashes($_POST["cate3"]));
        $order = htmlspecialchars(addslashes($_POST["order"]));
        $tag   = htmlspecialchars(addslashes($_POST["tag"]));
        $p_title   = htmlspecialchars(addslashes($_POST["p_title"]));
        $order   = htmlspecialchars(addslashes($_POST["order"]));
        $page   = htmlspecialchars(addslashes($_POST["page"]));
        $main   = htmlspecialchars(addslashes($_POST["main"]));

        if ($cate1 != "") {
            $addQuery .= " and  p.code1 = '$cate1' ";
        }

        if ($cate2 != "") {
            $addQuery .= " and  p.code2 = '$cate2' ";
        }

        if ($cate3 != "") {
            $addQuery .= " and  p.code3 = '$cate3' ";
        }
        if ($tag != "sign") {
            // if ($tag == "1") {
            //     $addQuery .= " and  p.tag1 = '1' ";
            // }
            if ($tag == "2") {
                $addQuery .= " and  p.tag2 = '1' ";
            }
            if ($tag == "3") {
                $addQuery .= " and  p.tag3 = '1' ";
            }
            // if ($tag == "4") {
            //     $addQuery .= " and  p.tag4 = '1' ";
            // }
        }
        if ($p_title != "") {
            $addQuery .= " and  p.pname LIKE '%$p_title%' ";
        }
        if($C_DIV ==1){
            $addQuery.=" and (p.code1 <> '21' or p.code2 <> '04')";

        }
if($member_code  == "") {
    $addQuery.=" and (p.code1 <> '20')";
}else{
    if($C_DIV == 1) {
        $addQuery.=" and (p.code1 <> '22')";
    }

    if($user_type != 0) {
        $addQuery.=" and (p.code1 <> '22')";
    }


    if($C_DIV == 0) {
        $addQuery.=" and (p.code1 <> '20')";
    }
}


// if( $sells[$i]["code1"] ==21  &&  $sells[$i]["code2"] ==04 ){
//     if ($C_DIV != 0) {
//         continue;
//     }
//   }
// if($member_code  == ""){
// if( $sells[$i]["code1"] !=20  )continue;


// }else{
// if($C_DIV == 1 && $sells[$i]["code1"] ==22 )continue;
// if($user_type != 0 && $sells[$i]["code1"] ==22 )continue;

// if($C_DIV == 0 && $sells[$i]["code1"] ==20  )continue;
// }


        // if( $sells[$i]["code1"] ==21  &&  $sells[$i]["code2"] ==04 ){
        //     if ($C_DIV != 0) {
        //         continue;
        //     }
        //   }





        if($order == "like"){
            $orderQuery = " order by like_count desc,p.idx desc";
        }else if($order == "sell"){
            $orderQuery = " order by buy_count desc";
        }else if($order == "high"){
            $orderQuery = " order by p.price+0 desc";
        }else if($order == "low"){
            $orderQuery = " order by p.price+0 asc";
        }else if($order == "code1"){
            $orderQuery = " order by p.code1 asc";
        }
        $sql ="SELECT p.*,
        (SELECT COUNT(*) FROM product_like WHERE code = p.code) AS like_count,
          (SELECT COUNT(*) FROM product_buy WHERE code = p.code) AS buy_count,
          (SELECT `view` FROM cate WHERE code1 = p.code1 limit 1) as `view`,
          (SELECT `c_div` FROM cate WHERE code1 = p.code1 limit 1) as `c_div`
  FROM product AS p where 1=1 and p.`div`='1'  $addQuery having `view`=1    $orderQuery ;";
    // echo $sql;
       $DB->get($sql, $rs, $rn, array(), "key");
        $count = $rn;

		$list = 9;
		$block = 7;
		$pageNum = ceil($count/$list); // 총 페이지

		$blockNum = ceil($pageNum/$block); // 총 블록
		$nowBlock = ceil($page/$block);
		$endblock = ceil($count/$block);

		$s_page = ($nowBlock * $block) - ($block - 1);

		if ($s_page <= 1) {
			$s_page = 1;
		}
		$e_page = $nowBlock*$block;

		if ($pageNum <= $e_page) {
			$e_page = $pageNum;
		}

		$s_point = ($page-1) * $list;
		$e_point = $page*$list;


        if($main ==""){
            $orderQuery.=" limit $s_point,$list";
        }else{

        }
    $sql ="SELECT p.*,
      (SELECT COUNT(*) FROM product_like WHERE code = p.code) AS like_count,
        (SELECT COUNT(*) FROM product_buy WHERE code = p.code) AS buy_count,
        (SELECT `view` FROM cate WHERE code1 = p.code1 limit 1) as `view`,
        (SELECT `c_div` FROM cate WHERE code1 = p.code1 limit 1) as `c_div`
FROM product AS p where 1=1 and p.`div`='1'   $addQuery having `view`=1  $orderQuery ;";



        // $sql ="select *,b.c_usercode as userCode from product as a left join product_buy as b on a.idx =b.code where a.idx <> '' and a.`div`='1' $addQuery order by a.idx desc ";
        // echo $sql;
        $DB->get($sql, $sells, $selln, array(), "key");
        for ($i = 0; $i < $selln; $i++) {


            $code1=$sells[$i]["code1"];
            if ($tag != "sign") {
                // $sql = "select * from cate where code1 ='$code1' ";
                // $DB->get($sql, $rs, $rn, array(), "key");
                // if ($rs[0]["view"] == 0) {
                //     continue;
                // }
                // if ($rs[0]["c_div"] == 0) {
                //     continue;
                // }
            }
            $shop_array["list"][$i] = $sells[$i];
        }
        $shop_array["s_page"]=$s_page;
		$shop_array["e_page"]=$e_page;
		$shop_array["endblock"]=$endblock;
		$shop_array["pageNum"]=$pageNum;
		$shop_array["count"]=$count;
        echo json_encode($shop_array);

    } else if ($Type == "shopCate") {
        $cate1 = $_POST["cate1"];
        $cate2 = $_POST["cate2"];
        $cate3 = $_POST["cate3"];

        if ($cate1 != "") {
            $addQuery .= " and  code1 = '$cate1' ";
        }

        if ($cate2 != "") {
            $addQuery .= " and  code2 = '$cate2' ";
        }

        if ($cate3 != "") {
            $addQuery .= " and  code3 = '$cate3' ";
        }
        $sql = "select * from product where idx <> ''   and `div`='1'  $addQuery order by rand() ";
        // $sql ="select *,b.c_usercode as userCode from product as a left join product_buy as b on a.idx =b.code where a.idx <> '' and a.`div`='1' $addQuery order by a.idx desc ";
        // echo $sql;
        $DB->get($sql, $sells, $selln, array(), "key");
        for ($i = 0; $i < $selln; $i++) {
            $shop_array[$i] = array($sells[$i]);
        }

        echo json_encode($shop_array);

    } else if ($Type == "cart") {

        $code_array = $_POST["code_array"];

        $sql = "select * from product where code in ( $code_array )   order by idx desc ";

        // $sql ="select *,b.c_usercode as userCode from product as a left join product_buy as b on a.idx =b.code where a.idx <> '' and a.`div`='1' $addQuery order by a.idx desc ";

        $DB->get($sql, $sells, $selln, array(), "key");
        for ($i = 0; $i < $selln; $i++) {
            // echo "Asd";
            $shop_array[$i] = ($sells[$i]);
        }

        echo json_encode($shop_array);
        exit;
    } else if ($Type == "new") {

        $sql = "select * from product where idx <> ''   and `div`='1'  $addQuery order by idx desc limit 3";
        // $sql ="select *,b.c_usercode as userCode from product as a left join product_buy as b on a.idx =b.code where a.idx <> '' and a.`div`='1' $addQuery order by a.idx desc ";
        // echo $sql;
        $DB->get($sql, $sells, $selln, array(), "key");
        for ($i = 0; $i < $selln; $i++) {
            $shop_array[$i] = array($sells[$i]);
        }

        echo json_encode($shop_array);

    } else if ($Type == "lot") {

        $sql = "select * from product where idx <> ''   and `div`='1'  and lot='1' $addQuery order by idx desc ";
        // $sql ="select *,b.c_usercode as userCode from product as a left join product_buy as b on a.idx =b.code where a.idx <> '' and a.`div`='1' $addQuery order by a.idx desc ";
        // echo $sql;
        $DB->get($sql, $sells, $selln, array(), "key");
        for ($i = 0; $i < $selln; $i++) {
            $shop_array[$i] = array($sells[$i]);
        }
        echo json_encode($shop_array);
    } else if ($Type == "shopAll") {
        $cate1 = $_POST["cate1"];

        if ($cate1 != "") {
            $addQuery .= " and  code1 = '$cate1' ";
        }

        if ($cate2 != "") {
            $addQuery .= " and  code2 = '$cate2' ";
        }

        if ($cate3 != "") {
            $addQuery .= " and  code3 = '$cate3' ";
        }
        $sql = "select * from product where idx <> ''   and `div`='1'  $addQuery order by idx desc ";
        // $sql ="select *,b.c_usercode as userCode from product as a left join product_buy as b on a.idx =b.code where a.idx <> '' and a.`div`='1' $addQuery order by a.idx desc ";
        // echo $sql;
        $DB->get($sql, $sells, $selln, array(), "key");
        for ($i = 0; $i < $selln; $i++) {
            $sql = "select * from product_buy where code ='" . $sells[$i]['idx'] . "'   and c_usercode <> '' order by idx desc ";

            $DB->get($sql, $ps, $pn, array(), "key");

            if ($pn > 0) {
                continue;
            }
            $shop_array[$i] = array("idx" => $sells[$i]["idx"], "pname" => $sells[$i]["pname"]);
        }

        echo json_encode($shop_array);

    } else if ($Type == "shopView") {

        $code = $_POST["code"];

        $sql = "select * from product where code = '$code'   $addQuery order by idx desc ";

        $DB->get($sql, $sells, $selln, array(), "key");
        for ($i = 0; $i < $selln; $i++) {

            $DB->single("select count(*) as total from product_like where c_code=:member_code and code = :code  ", $rs, $rn,array("member_code"=>$member_code,"code"=>$code),"key");

            $DB->single("select count(*) as total from product_like where code = :code  ", $rs2, $rn2,array("code"=>$code),"key");
            $sells[$i]["myLike"]=$rs["total"];
            $sells[$i]["allLike"]=$rs2["total"];
            $shop_array = array($sells[$i]);
        }

        echo json_encode($shop_array);

    } else if ($Type == "shopViewMy") {

        $idx = $_POST["idx"];
        if ($user_id == "a11") {
            $sql = "select * from product where idx = :idx    $addQuery order by idx desc ";
            $DB->get($sql, $sells, $selln, array("idx" => $idx), "key");
        } else {
            $sql = "select * from product where idx = :idx   and c_usercode ='$member_code' $addQuery order by idx desc ";
            $DB->get($sql, $sells, $selln, array("idx" => $idx), "key");
        }

        for ($i = 0; $i < $selln; $i++) {
            $shop_array = array($sells[$i]);
        }

        echo json_encode($shop_array);

    } else if ($Type == "buyList") {

        $mode = $_POST["mode"];

        if ($mode == "buy") {
            $sql = "select *,b.pname from product_buy as a left join product as b on b.idx=a.code where a.c_code ='$member_code'  order by a.idx desc ";
        } else {
            $sql = "select *,b.pname from product_buy as a left join product as b on b.idx=a.code where a.c_usercode ='$member_code'  order by a.idx desc ";
        }
        // echo $sql;
        $DB->get($sql, $sells, $selln, array("member_code" => $member_code), "key");
        for ($i = 0; $i < $selln; $i++) {
            $shop_array[$i] = array($sells[$i]);
        }

        echo json_encode($shop_array);

    } else if ($Type == "uploadList") {

        $mode = $_POST["mode"];

        if ($user_id == "a11") {
            $sql = "select * from product    order by idx desc ";
            $DB->get($sql, $sells, $selln, array(), "key");
        } else {
            $sql = "select * from product  where c_usercode ='$member_code'    order by idx desc ";
            $DB->get($sql, $sells, $selln, array("member_code" => $member_code), "key");
        }
        for ($i = 0; $i < $selln; $i++) {
            $shop_array[$i] = array($sells[$i]);
        }

        echo json_encode($shop_array);

    } else if ($Type == "pList") {

        $idx = $_POST["idx"];

        $sql = "select *,b.pname from product_buy as a left join product as b on b.idx=a.code where a.c_code ='$member_code'  order by a.idx desc ";
        // echo $sql;
        $DB->get($sql, $sells, $selln, array("member_code" => $member_code), "key");
        for ($i = 0; $i < $selln; $i++) {
            $shop_array = array($sells[$i]);
        }

        echo json_encode($shop_array);

    } else if ($Type == "cate") {

        $cate1 = $_POST["cate1"];
        $cate2 = $_POST["cate2"];
        $cate3 = $_POST["cate3"];
        $sql   = "select * from cate where view='1'   group by code1 ";
        $DB->get($sql, $sells, $selln, array(), "key");
        for ($i = 0; $i < $selln; $i++) {
            $cate1_array[$i] = array("code" => $sells[$i]["code1"], "text" => $sells[$i]["cate1"]);
        }
                if ($cate1 != "") {
                    $sql = "select * from cate where view='1' and code1='$cate1'  and code2 <> ''    ";
                }else{
                    $sql = "select * from cate where view='1'  and code2 <> ''    ";
                }
        // echo $sql;
        $DB->get($sql, $sells, $selln, array(), "key");

        for ($i = 0; $i < $selln; $i++) {
            $cate2_array[$i] = array("code" => $sells[$i]["code2"], "text" => $sells[$i]["cate2"], "code1" => $sells[$i]["code1"], "text1" => $sells[$i]["cate1"]);
        }


        $sql   = "select * from cate where view='1'   group by code1 ";
        $DB->get($sql, $sells, $selln, array(), "key");
        for ($i = 0; $i < $selln; $i++) {
            $cate1_all_array[$i] = array("code" => $sells[$i]["code1"], "text" => $sells[$i]["cate1"]);
        }

        $sql = "select * from cate where view='1'  and code2 <> ''    ";

        // echo $sql;
        $DB->get($sql, $sells, $selln, array(), "key");

        for ($i = 0; $i < $selln; $i++) {
            $cate2_all_array[$i] = array("code" => $sells[$i]["code2"], "text" => $sells[$i]["cate2"], "code1" => $sells[$i]["code1"], "text1" => $sells[$i]["cate1"]);
        }


        $sql = "select * from cate  where code3 <> ''    ";
        $DB->get($sql, $sells, $selln, array(), "key");
        for ($i = 0; $i < $selln; $i++) {
            $cate3_array[$i] = array("code" => $sells[$i]["code3"], "text" => $sells[$i]["cate3"], "code2" => $sells[$i]["code2"], "text2" => $sells[$i]["cate2"], "code1" => $sells[$i]["code1"], "text1" => $sells[$i]["cate1"]);
        }

        $res = array("cate1" => $cate1_array, "cate2" => $cate2_array,"cate1_all" => $cate1_all_array, "cate2_all" => $cate2_all_array, "cate3" => $cate3_array);
        // print_r($res);
        echo json_encode($res);

    } else if ($Type == "sell_wait") {

        $k   = 0;
        $sql = "select * from $sell_table where c_code=:code   and c_state1='Request' order by idx desc";

        $DB->get($sql, $sells, $selln, array("code" => $member_code), "key");
        for ($i = 0; $i < $selln; $i++) {
            $data_list[$k] = array("date" => substr($sells[$i]['c_date'], 0, 10), "price" => $sells[$i]['c_price'], "price" => $sells[$i]['c_price'], "con" => number_format($sells[$i]['c_bit'], 4) . $sells[$i]['c_type2'], "cash" => $sells[$i]["c_cash"], "idx" => $sells[$i]["idx"], "c_state1" => $sells[$i]["c_state1"], "txid" => $sells[$i]["c_txid"]);
            $k++;
        }

        echo json_encode($data_list);
        exit;

    } else if ($Type == "sellinfo") {
        $sql = "select * from $sell_table where c_code=:code   and idx=:idx and  c_state1='Request' order by idx desc";
        $DB->single($sql, $sells, $selln, array("code" => $member_code, "idx" => $idx), "key");
        $data_list = $sells;
        echo json_encode($data_list);
        exit;
    } else if ($Type == "exhs") {
        $k   = 0;
        $sql = "select * from $g50_list where c_code=:code   and c_date between '$sdate' and '$edate' order by idx desc";
        $DB->get($sql, $sells, $selln, array("code" => $member_code), "key");
        for ($i = 0; $i < $selln; $i++) {
            $data_list[$k] = array("idx" => $sells['idx'], "date" => $sells[$i]['c_date'], "cash" => $sells[$i]['c_amount'] . "(" . $sells[$i]['c_g50_price'] . ")", "con" => $sells[$i]['c_coin_qty'] . " :" . $sells[$i]['c_coin_type'] . "(" . $sells[$i]['c_coin_price'] . ")");
            $k++;
        }

        echo json_encode($data_list);

    } else if ($Type == "tradeList") {
        $k   = 0;
        $sql = "select * from tradeInfo where c_show <> '1'   order by price+0 asc";
        $DB->get($sql, $sells, $selln);
        for ($i = 0; $i < $selln; $i++) {
            $sql1 = "select sum(c_amount) as sellTotal from trade where tidx='" . $sells[$i]['idx'] . "'   ";

            $DB->get($sql1, $sells1, $selln1);
            $sql2 = "select sum(c_amount) as buyTotal from trade where tidx='" . $sells[$i]['idx'] . "'   and c_userid <> ''";
            // echo $sql;
            $DB->get($sql2, $sells2, $selln2);

            $sellTotal = $sells1[0]["sellTotal"];
            $buyTotal  = $sells2[0]["buyTotal"];

            $data_list[$k] = array("idx" => $sells[$i]['idx'], "price" => $sells[$i]['price'], "maxAmount" => $sells[$i]['maxAmount'], "buyTotal" => $buyTotal
                , "sellTotal" => $sellTotal);
            $k++;
        }

        echo json_encode($data_list);

    } else if ($Type == "tradeSell") {
        $idx = $_POST["idx"];
        $k   = 0;
        $sql = "select * from trade where tidx=:idx and c_state ='Request' and c_id <>'$user_id'    order by idx asc";
        $DB->get($sql, $sells, $selln, array("idx" => $idx));
        for ($i = 0; $i < $selln; $i++) {
            $data_list[$k] = array("idx" => $sells[$i]['idx'], "price" => $sells[$i]['c_price'], "amount" => $sells[$i]['c_amount'], "qty" => $sells[$i]['c_qty'], "buyTotal" => $buyTotal, "sellTotal" => $sellTotal);
            $k++;
        }

        echo json_encode($data_list);

    } else if ($Type == "tradeUserList") {

        $idx = $_POST["idx"];
        $k   = 0;
        $sql = "select * from trade where  c_id ='$user_id' or c_userid='$user_id'    order by idx asc";

        $DB->get($sql, $sells, $selln, array("idx" => $idx));
        for ($i = 0; $i < $selln; $i++) {
            if ($sells[$i]["c_id"] == $user_id) {
                $div = "sell";
            } else {
                $div = "buy";
            }

            $data_list[$k] = array("idx" => $sells[$i]['idx'], "price" => $sells[$i]['c_price'], "amount" => $sells[$i]['c_amount'], "qty" => $sells[$i]['c_qty'], "div" => $div, "c_state" => $sells[$i]["c_state"], "c_date" => $sells[$i]["c_date"]);
            $k++;
        }

        echo json_encode($data_list);

    }

    else if ($Type == "with")
		{
            $page = htmlspecialchars(addslashes($_POST["page"]));
			$sql = "select * from $with_list where c_code=:code order by idx desc";
			// echo $sql;
			$DB->get($sql, $sells, $selln,array("code"=>$member_code),"key");




            $count = $rn;

            $list = 10;
            $block = 7;
            $pageNum = ceil($count/$list); // 총 페이지

            $blockNum = ceil($pageNum/$block); // 총 블록
            $nowBlock = ceil($page/$block);
            $endblock = ceil($count/$block);

            $s_page = ($nowBlock * $block) - ($block - 1);

            if ($s_page <= 1) {
                $s_page = 1;
            }
            $e_page = $nowBlock*$block;

            if ($pageNum <= $e_page) {
                $e_page = $pageNum;
            }

            $s_point = ($page-1) * $list;
            $e_point = $page*$list;

            $sql = "select * from $with_list where c_code=:code order by idx desc limit $s_point,$list" ;
			// echo $sql;
			$DB->get($sql, $sells, $selln,array("code"=>$member_code),"key");

			$k=0;
			foreach ($sells as $key => $value) {
                $total=$total+$value["c_amount"];
				$data_list["list"][$k]=$value;
				$k++;
			}
            $data_list["total"]=$total;
            $data_list["s_page"]=$s_page;
            $data_list["e_page"]=$e_page;
            $data_list["endblock"]=$endblock;
            $data_list["pageNum"]=$pageNum;
            $data_list["count"]=$count;
			echo json_encode($data_list);
			exit;
		}
    else if ($Type == "witha") {
        $k         = 0;
        $coin_type = strtoupper($_POST["coin_type"]);
        $sql       = "select * from $with_list where c_code=:code   and c_type =:coin_type order by idx desc";
        $DB->get($sql, $sells, $selln, array("code" => $member_code, "coin_type" => $coin_type), "key");
        for ($i = 0; $i < $selln; $i++) {

            $data_list[$k] = array("date" => $sells[$i]['c_date'], "qty" => number_format($sells[$i]['c_amount']), "total" => $sells[$i]["c_amount"] . "(" . $sells[$i]["c_total"] . "" . $sells[$i]["c_type"] . ")", "fee" => $sells[$i]["c_fee"], "addr" => $sells[$i]['c_addr'], "state" => $sells[$i]['c_state'], "c_id" => $sells[$i]["c_id"], "txid" => $sells[$i]["c_txid"]);
            $k++;
        }

        echo json_encode($data_list);

    }
    else if ($Type == "magazine") {
        // echo "asd";
        $gubun = "magazine";
        $page = htmlspecialchars(addslashes(trim(($_POST["page"]))));
        $title = htmlspecialchars(addslashes(trim(($_POST["title"]))));
        $country = htmlspecialchars(addslashes(trim(($_POST["country"]))));
        if($country != ""){
            $addQuery=" and country ='$country'";
        }
        if($title != ""){
            $addQuery=" and (title  LIKE '%$title%' or content  LIKE '%$title%' or country  LIKE '%$title%')";
        }

        $DB->get("select * from $notice where gubun ='$gubun' $addQuery   order by idx desc", $rs, $rn, array("code" => $member_code), "key");
        $count = $rn;

		$list = 5;
		$block = 7;
		$pageNum = ceil($count/$list); // 총 페이지

		$blockNum = ceil($pageNum/$block); // 총 블록
		$nowBlock = ceil($page/$block);
		$endblock = ceil($count/$block);

		$s_page = ($nowBlock * $block) - ($block - 1);

		if ($s_page <= 1) {
			$s_page = 1;
		}
		$e_page = $nowBlock*$block;

		if ($pageNum <= $e_page) {
			$e_page = $pageNum;
		}

		$s_point = ($page-1) * $list;
		$e_point = $page*$list;



        $DB->get("select * from $notice where gubun ='$gubun' $addQuery   order by idx desc limit $s_point,$list", $notices, $noticen, array("code" => $member_code), "key");

        for ($i = 0; $i < $noticen; $i++) {

            $data_list["list"][$i] = $notices[$i];

        }

        $DB->get("select country from $notice where gubun ='$gubun'  group by country", $rs, $rn);
        $country_array=array();
        foreach ($rs as $key => $value) {
            array_push($country_array,$value["country"]);
        }


        $data_list["s_page"]=$s_page;
		$data_list["country_array"]=$country_array;
		$data_list["e_page"]=$e_page;
		$data_list["endblock"]=$endblock;
		$data_list["pageNum"]=$pageNum;
		$data_list["count"]=$count;
        echo json_encode($data_list);
        exit;

    }
    else if ($Type == "notice") {
        // echo "asd";
        $gubun = htmlspecialchars(addslashes(trim(($_POST["gubun"]))));
        if ($gubun == "1on1") {

            $DB->get("select * from $notice where gubun ='$gubun' and writer='$user_id'   order by idx2 desc", $notices, $noticen, array("code" => $member_code), "key");
        } else {

            $DB->get("select * from $notice where gubun ='$gubun'   order by idx desc", $notices, $noticen, array("code" => $member_code), "key");
        }
        $kk = 0;
        for ($i = 0; $i < $noticen; $i++) {

            $data_list[$i + $kk] = $notices[$i + $kk];
            if ($gubun == "1on1") {
                $idx2 = $notices[$i + $kk]["idx"];
                $DB->get("select * from $notice where idx2 ='$idx2' and idx <> '$idx2'  order by idx desc", $ns, $nn, array("code" => $member_code), "key");

                if ($nn > 0) {
                    $kk++;
                    $data_list[$i + $kk] = $ns[0];
                }
            }
        }

        echo json_encode($data_list);
        exit;

    } else if ($Type == "pop") {
        $gubun = htmlspecialchars(addslashes(trim(($_POST["gubun"]))));
        $DB->get("select * from $notice where gubun ='notice' and c_popup='1'   order by idx desc", $notices, $noticen, array("code" => $member_code), "key");

        for ($i = 0; $i < $noticen; $i++) {
            $data_list[$i] = $notices[$i];
        }

        echo json_encode($data_list);

    } else if ($Type == "slide") {
        $gubun = htmlspecialchars(addslashes(trim(($_POST["gubun"]))));
        $today = date("Y-m-d");
        $sql   = "select * from slide where gubun ='$gubun' and (ex_date1 <='$today' and ex_date2 >='$today')  order by ord asc";
        // echo $sql;
        $DB->get($sql, $notices, $noticen, array("code" => $member_code), "key");
        for ($i = 0; $i < $noticen; $i++) {
            $data_list[$i] = $notices[$i];
        }

        echo json_encode($data_list);

    } else if ($Type == "noticeview") {
        $idx = $_POST['idx'];
        $DB->get("select * from $notice where idx='$idx'   order by idx desc", $notices, $noticen, array(), "key");

        $i         = 0;
        $data_list = $notices[$i];

        echo json_encode($data_list);

    } else if ($Type == "noticeUp") {
        $idx = $_POST['idx'];

        $DB->update("hit=hit+1 where idx='$idx'   ", array(), "key", "board");
        echo "asd";
        $i         = 0;
        $data_list = $notices[$i];

        echo json_encode($data_list);

    } else if($Type == "orderView"){
        $ordNo = htmlspecialchars(addslashes($_POST["ordNo"]));
        $type = htmlspecialchars(addslashes($_POST["type"]));
        if($type =="last_gift"){
            $sql_su = "select * from product_order where payment_type='11' and status='주문접수'  order by idx desc ";
            $DB->get($sql_su, $ns, $nn, array(), "key");
        }else{
            $sql_su = "select * from product_order where order_code='$ordNo'  order by idx desc ";
            $DB->get($sql_su, $ns, $nn, array(), "key");
        }


        $data_list = $ns[0];
        echo json_encode($data_list);
        exit;
    }

    else if ($Type == "rec") {

        $DB->get("select * from cust_member where C_C_CODE=:C_C_CODE   order by idx desc", $notices, $noticen, array("C_C_CODE" => $C_C_CODE), "key");

        for ($i = 0; $i < $noticen; $i++) {
            $c_code = $notices[$i]["C_CODE"];

            $DB->get("select * from cust_member where C_C_CODE=:c_code   order by idx desc", $ns, $nn, array("C_C_CODE" => $c_code), "key");
            $C_C_CNT = $noticen;
            $now     = date('Y-m-d H:i:s', time());

            $sdate = date("Y-m-01 00:00:00");
            $edate = date("Y-m-t 23:59:59");

            $sdate2 = date('Y-m-01 H:i:s', strtotime($now . "-1 month"));
            $edate2 = date('Y-m-t H:i:s', strtotime($now . "-1 month"));

            $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code = :code    and  ", $buys, $buyn, array("code" => $member_code), "key");
            $totalPrice = $buys["totalPrice"];
            $totalJp    = $buys["totalJp"];

            $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code = :code    and (c_date >='$sdate' and c_date <='$edate')", $p_buys, $p_buyn, array("code" => $member_code), "key");
            $p_totalPrice = $p_buys["totalPrice"];
            $p_totalJp    = $p_buys["totalJp"];

            $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code = :code    and (c_date >='$sdate2' and c_date <='$edate2')", $n_buys, $n_buyn, array("code" => $member_code), "key");
            $n_totalPrice = $n_buys["totalPrice"];
            $n_totalJp    = $n_buys["totalJp"];

            $data_list[$i] = array("C_NAME" => $notices[$i]['C_NAME'], "date" => $notices[$i]['date'], "idx" => $notices[$i]['idx'], "totalPrice" => $totalPrice, "totalJp" => $totalJp, "p_totalPrice" => $p_totalPrice, "p_totalJp" => $p_totalJp, "n_totalPrice" => $n_totalPrice, "n_totalJp" => $n_totalJp, "C_C_CNT" => $C_C_CNT);
        }

        echo json_encode($data_list, JSON_UNESCAPED_UNICODE);

    } else if ($Type == "comm") {

        $DB->get("select * from $notice  order by idx desc", $notices, $noticen, array("code" => $member_code), "key");

        for ($i = 0; $i < $noticen; $i++) {
            $c_code = $notices[$i]["C_CODE"];
            $now    = date('Y-m-d H:i:s', time());

            $sdate = date("Y-m-01 00:00:00");
            $edate = date("Y-m-t 23:59:59");

            $sdate2 = date('Y-m-01 H:i:s', strtotime($now . "-1 month"));
            $edate2 = date('Y-m-t H:i:s', strtotime($now . "-1 month"));

            $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code = :code    and (c_date >='$sdate' and c_date <='$edate')  ", $buys, $buyn, array("code" => $member_code), "key");
            $totalPrice = $buys["totalPrice"];
            $totalJp    = $buys["totalJp"];

            $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code = :code    and (c_date >='$sdate' and c_date <='$edate')  ", $buys, $buyn, array("code" => $member_code), "key");
            $totalPrice = $buys["totalPrice"];
            $totalJp    = $buys["totalJp"];

            $data_list[$i] = array("title" => $notices[$i]['title'], "date" => $notices[$i]['date'], "idx" => $notices[$i]['idx']);
        }

        echo json_encode($data_list, JSON_UNESCAPED_UNICODE);

    } else if ($Type == "commview") {
        $idx = $_POST['item'];
        $DB->get("select * from $notice where idx='$idx'   order by idx desc", $notices, $noticen, array("code" => $member_code), "key");

        $i         = 0;
        $data_list = array("title" => $notices[$i]['title'], "date" => $notices[$i]['date'], "idx" => $notices[$i]['idx'], "con" => $notices[$i]['content']);

        echo json_encode($data_list, JSON_UNESCAPED_UNICODE);

    } else if ($Type == "mainSell") {
        $idx = $_POST['item'];
        $DB->get("select DATE_FORMAT(c_date,'%Y-%m') m,sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code=:code   group by m order by idx desc   ", $notices, $noticen, array("code" => $member_code), "key");

        // echo "select MID(c_date,'%Y-%m') m,sum(totalPrice) as totalPrice,sum(totalJp) as totalJp from product_order where c_code='$member_code' group by m order by idx desc   ";
        // print_r($notices);
        $k = 0;
        for ($i = 0; $i < $noticen; $i++) {

            $data_list[$k] = array("totalPrice" => $notices[$i]['totalPrice'], "date" => $notices[$i]['m'], "totalJp" => $notices[$i]['totalJp']);
            $k++;
        }
        echo json_encode($data_list, JSON_UNESCAPED_UNICODE);

    } else if ($Type == "point") {
        $idx = $_POST['item'];
        $DB->get("select * from $bonus_table where c_code=:code and title_2 ='SP'   order by idx desc limit $num", $notices, $noticen, array("code" => $member_code), "key");
        $k = 0;
        for ($i = 0; $i < $noticen; $i++) {
            $sdate = substr($notices[$i]['c_date'], 0, 10) . " 00:00:00";
            $edate = substr($notices[$i]['c_date'], 0, 10) . " 23:59:59";

            $i = 0;
            $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp,sum(c_usepoint) as c_usepoint from product_order where c_code = :code      and (c_date >='$sdate' and c_date <='$edate')  ", $buys, $buyn, array("code" => $member_code), "key");
            $DB->single("select sum(totalPrice) as totalPrice,sum(totalJp) as totalJp,sum(c_usepoint) as c_usepoint from product_order where c_usercode = :code      and (c_date >='$sdate' and c_date <='$edate')  ", $psells, $pselln, array("code" => $member_code), "key");

            $totalPrice    = $buys["totalPrice"];
            $totalJp       = $buys["totalJp"];
            $c_usepoint    = $buys["c_usepoint"];
            $data_list[$k] = array("sil" => $notices[$i]['sil'], "date" => $notices[$i]['c_date'], "idx" => $notices[$i]['idx'], "con" => $notices[$i]['content'], "c_usepoint" => $c_usepoint);
            $k++;
        }
        echo json_encode($data_list, JSON_UNESCAPED_UNICODE);

    } else if ($Type == "su1") {
        $num    = $_POST['num'];
        $sql_su = "SELECT sum(if(title_2='PB',sil,0)) as PB,sum(if(title_2='CB',sil,0)) as CB,sum(if(title_2='JB',sil,0)) as JB,sum(if(title_2='UB',sil,0)) as UB,sum(if(title_2='UB2',sil,0)) as UB2,sum(if(title_2='HB',sil,0)) as HB,sum(sil) as sil,c_date FROM $bonus_table where c_code =:code   and title_2 <>'SP'  group by c_date order by c_date desc limit $num";

        $DB->get($sql_su, $totals_all, $totaln_all, array("code" => $member_code), "key");
        $k = 0;
        for ($i = 0; $i < $totaln_all; $i++) {
            $sdate  = substr($totals_all[$i]['c_date'], 0, 10) . " 00:00:00";
            $edate  = substr($totals_all[$i]['c_date'], 0, 10) . " 23:59:59";
            $sql_su = "SELECT sum(totalJp) as totalJp,sum(totalPrice) as totalPrice from product_order where c_code=:code   and (c_date >='$sdate' and c_date <='$edate')";
            $DB->get($sql_su, $ss, $sn, array("code" => $member_code), "key");
            $sql_su = "SELECT * from cust_member where C_CODE=:code ";
            $DB->get($sql_su, $ms, $mn, array("code" => $member_code), "key");

            $totalJp    = $ss[0]["totalJp"];
            $totalPrice = $ss[0]["totalPrice"];
            $level      = $ms[0]["C_JIK"];
            $rank       = $ms[0]["C_JIK2"];

            $PB  = 0;
            $CB  = 0;
            $JB  = 0;
            $UB  = 0;
            $UB2 = 0;
            $HB  = 0;
            if ($totals_all[$i]['c_pay_id'] != "") {
                $con_1 = $totals_all[$i]['title_1'] . "(" . $totals_all[$i]['c_pay_id'] . ")";
            } else {
                $con_1 = $totals_all[$i]['title_1'];
            }
            $title = $totals_all[$i]['title_2'];

            $PB  = $totals_all[$i]['PB'];
            $CB  = $totals_all[$i]['CB'];
            $JB  = $totals_all[$i]['JB'];
            $UB  = $totals_all[$i]['UB'];
            $UB2 = $totals_all[$i]['UB2'];
            $HB  = $totals_all[$i]['HB'];

            /*
            if($totals_all[$i]['c_date']=="2021-04-05"){
            $DB->get("select sum(c_rank/c_price) as RANK_n from su2 where c_code=:code and c_rank>0 and c_date='2021-04-05'", $les, $len);
            $RANK=$RANK+$les[0]['RANK_n'];
            }
             */

            $data_list[$k] = array("date" => $totals_all[$i]['c_date'], "cash" => $totals_all[$i]['sil'], "con" => $con_1, "title" => $title, "PB" => $PB, "CB" => $CB, "JB" => $JB, "UB" => $UB, "UB2" => $UB2, "HB" => $HB, "totalJp" => $totalJp, "totalPrice" => $totalPrice, "level" => $level, "rank" => $rank);
            $k++;
        }

        echo json_encode($data_list);

    } else if ($Type == "SAVE") {
        $today  = date("Y-m-d");
        $start  = date("Y-m-d");
        // $start  = date("Y-m-d", strtotime($today . " -15 day"));
        $start2 = date("Y-01-01 00:00:00");
        $end2   = date("Y-12-t 23:59:59");
        $ss = date("Y-m-d", strtotime($today." -15 day"));
        // $start = date("Y-m-d", strtotime($day." -1 day"));
        $sql_su = "select sum(sil) as total from $bonus_table where title_2='SAVE' and c_date <='$ss' and c_code ='$member_code' and (c_type <>'minus' || isnull(c_type))  ";
        // echo $sql_su;
        $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");
        $av_point = $rs[0]["total"];

        $sql_su = "select sum(sil) as total from $bonus_table where title_2='SAVE' and c_code ='$member_code' and  c_type = 'MINUS'  ";
        $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");
        $minus_point = $rs[0]["total"];

		$DB->single("select sum(totalPrice+c_charge) as total,sum(pv) as pv,sum(usepoint) as stotal from product_order where c_code = :code and (status <>'주문취소' && status <>'결제실패' && status <>'전체반품' && status <>'일부반품') and payment_type ='4'  ",$ps,$pn,array("code"=>$member_code),"key");

        $av_point=$av_point-$minus_point-$ps["total"];


        $sql_su = "select sum(sil) as total from $bonus_table where title_2='SAVE' and c_code ='$member_code' and (c_type <>'minus' || isnull(c_type))  ";
        // echo $sql_su;
        $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");
        $save_point = $rs[0]["total"];






        $sql_su   = "select sum(sil) as total from $bonus_table where title_2='SAVE' and c_code ='$member_code' and (c_date >='$start') and (c_type <>'minus' || isnull(c_type)) ";
        $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");
        $fu_point = $rs[0]["total"];



        $sql_su = "select * from $bonus_table where title_2='SAVE' and c_code ='$member_code' and (c_date >='$start') and (c_type <>'minus' || isnull(c_type)) order by idx desc ";
        $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");

        $k = 0;
        // foreach ($rs as $key => $value) {

        //         $data_list["list"][$k] = array("c_date" => $value['c_date'], "sil" => $value['sil'], "div" => 1);
        //         $k++;

        // }
        $sql_su = "select * from $bonus_table where title_2='SAVE' and c_code ='$member_code' and (c_date <='$start') and (c_type <>'minus' || isnull(c_type)) order by idx desc ";

        $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");

        // $k=0;
        foreach ($rs as $key => $value) {
            // if ($value['c_date'] >= substr($start2,0,10) && $value["c_date"] <= substr($end2,0,10)) {
                $sql = "SELECT  c_date FROM $sell_table where c_order ='".$value["title_3"]."' ";
                $DB->get($sql, $pays, $payn);


                $data_list["list"][$k] = array("c_date" => $value['c_date'], "sil" => $value['sil'], "div" => 2,"pro_date"=>$pays[0]["c_date"]);
                $k++;
            // }
        }

        $sql_su = "select * from product_order where payment_type='4' and c_code ='$member_code' and (c_date >='$start2' and c_date <='$end2') and (status <>'주문취소'  && status <>'결제실패' && status <>'전체반품' && status <>'일부반품' && status <>'결제실패') order by idx desc ";
        $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");

        // $k=0;
        foreach ($rs as $key => $value) {
            $data_list["list"][$k] = array("c_date" => $value['c_date'], "sil" => $value['totalPrice']+$value['c_charge'],"pv"=>$value["pv"], "div" => 3);
            $k++;
        }

        $sql_su = "select * from $bonus_table where title_2='SAVE' and c_code ='$member_code' and c_type = 'MINUS' order by idx desc ";
        $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");

        // $k=0;
        foreach ($rs as $key => $value) {

            // if ($value['c_date'] >= substr($start2,0,10) && $value["c_date"] <= substr($end2,0,10)) {

                $data_list["list"][$k] = array("c_date" => $value['c_date'], "sil" => $value['sil'], "div" => 4);
                $k++;
            // }
        }

        foreach ((array) $data_list["list"] as $key => $value) {
            $sort[$key] = $value['c_date'];
        }





        array_multisort($sort, SORT_DESC, $data_list["list"]);
        $sql = "SELECT  * FROM $bonus_table where c_code='$member_code'  and title_2 ='PRO'  ";
        // echo $sql;
        $DB->get($sql, $pays, $payn);

        $data_list["payn"]=$payn;
        $data_list["av_point"] = $av_point;
        $data_list["fu_point"] = $fu_point;
        $data_list["save_point"] = $save_point;


        $data_list["use_point"] = $ps["total"];
        echo json_encode($data_list);
        exit;

} else if ($Type == "SAVE2") {
    $today  = date("Y-m-d");
    $start  = date("Y-m-d");
    // $start  = date("Y-m-d", strtotime($today . " -15 day"));
    $start2 = date("Y-01-01 00:00:00");
    $end2   = date("Y-12-t 23:59:59");
    // $start = date("Y-m-d", strtotime($today." -15 day"));




    $sql_su = "select * from $bonus_table where title_2='SAVE' and c_code ='$member_code' and title_1 not like '%Promotion Bonus%' and (c_type <>'minus' || isnull(c_type)) order by idx desc ";
    // $sql_su = "select * from $bonus_table where title_2='SAVE' and c_code ='$member_code'   and (c_type <>'minus' || isnull(c_type)) order by idx desc ";

    $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");

    // $k=0;
    foreach ($rs as $key => $value) {
        // if ($value['c_date'] >= substr($start2,0,10) && $value["c_date"] <= substr($end2,0,10)) {
            $pname="";
            $sql = "SELECT  c_date,c_idx FROM $sell_table where c_order ='".$value["title_3"]."' ";

            $DB->get($sql, $pays, $payn);
            $s_id = $pays[0]["c_id"];
            $sql = "SELECT  b.pname FROM product_buy as a left join product as b on a.code =b.code where a.c_order ='".$value["title_3"]."' ";
            $DB->get($sql, $pays, $payn);
            foreach ($pays as $kkk => $vvvv) {
                $pname=$pname.$vvvv['pname'].",";
            }
            $pname = substr($pname,0,-1);
            // $pname = $pays[0]["pname"];
            $data_list["list"][$k] = array("c_date" => $value['c_date'],"pname"=>$pname, "sil" => $value['sil'], "div" => 2,"pro_date"=>$pays[0]["c_date"],"s_id"=>$s_id,"c_pay_id"=>$value['c_pay_id']);
            $k++;
        // }
    }

    $sql_su = "select * from product_order where  c_code ='$member_code' and c_usepoint+0 >0 and (status <>'주문취소'  && status <>'결제실패' && status <>'전체반품' && status <>'일부반품' && status <>'결제실패') order by idx desc ";
    $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");

    // $k=0;
    foreach ($rs as $key => $value) {
        $pname="";
        $sql = "SELECT  b.pname FROM product_buy as a left join product as b on a.code =b.code where a.c_order ='".$value["order_code"]."' ";
        // echo $sql;
        $DB->get($sql, $pays, $payn);
        foreach ($pays as $kkk => $vvvv) {
            $pname=$pname.$vvvv['pname'].",";
        }
        $pname = substr($pname,0,-1);
        $data_list["list"][$k] = array("c_date" => $value['c_date'], "sil" => $value['c_usepoint'],"pv"=>$value["pv"], "div" => 3,"pname"=>$pname);
        $k++;
    }

    $sql_su = "select * from $bonus_table where title_2='SAVE' and c_code ='$member_code' and c_type = 'MINUS' order by idx desc ";
    $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");

    // $k=0;
    foreach ($rs as $key => $value) {

        // if ($value['c_date'] >= substr($start2,0,10) && $value["c_date"] <= substr($end2,0,10)) {

            $data_list["list"][$k] = array("c_date" => $value['c_date'], "sil" => $value['sil'], "div" => 4);
            $k++;
        // }
    }

    foreach ((array) $data_list["list"] as $key => $value) {
        $sort[$key] = $value['c_date'];
    }





    array_multisort($sort, SORT_DESC, $data_list["list"]);
    $sql = "SELECT  * FROM $bonus_table where c_code='$member_code'  and title_2 ='PRO'  ";
    // echo $sql;
    $DB->get($sql, $pays, $payn);

    $data_list["payn"]=$payn;
    $data_list["av_point"] = $av_point;
    $data_list["fu_point"] = $fu_point;


    $data_list["use_point"] = $ps["total"];
    echo json_encode($data_list);
    exit;
} else if ($Type == "member_point") {
    $today  = date("Y-m-d");
    $start  = date("Y-m-d");
    // $start  = date("Y-m-d", strtotime($today . " -15 day"));
    $start2 = date("Y-01-01 00:00:00");
    $end2   = date("Y-12-t 23:59:59");
    // $start = date("Y-m-d", strtotime($today." -15 day"));



    $sql_su = "select * from $member_table where C_C_CODE ='$member_code' order by C_CODE desc ";
    // echo $sql_su;
    $DB->get($sql_su, $ms, $mn, array("code" => $member_code), "key");
    $k=0;
    foreach ($ms as $km => $vm) {
    $member_code = $vm["C_CODE"];
    // $member_code = 10001000;
      $sql_su = "select * from $bonus_table where title_2='SAVE' and c_code ='$member_code' and title_1 not like '%Promotion Bonus%' and (c_type <>'minus' || isnull(c_type)) order by idx desc ";
    // $sql_su = "select * from $bonus_table where title_2='SAVE' and c_code ='$member_code'   and (c_type <>'minus' || isnull(c_type)) order by idx desc ";
    // echo $sql_su;
    // echo "<br>";
    $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");

    // $k=0;
    // foreach ($rs as $key => $value) {
    //         $pname="";
    //         $sql = "SELECT  c_date,c_idx FROM $sell_table where c_order ='".$value["title_3"]."' ";

    //         $DB->get($sql, $pays, $payn);
    //         $s_id = $pays[0]["c_id"];
    //         $sql = "SELECT  b.pname FROM product_buy as a left join product as b on a.code =b.code where a.c_order ='".$value["title_3"]."' ";
    //         $DB->get($sql, $pays, $payn);
    //         foreach ($pays as $kkk => $vvvv) {
    //             $pname=$pname.$vvvv['pname'].",";
    //         }
    //         $pname = substr($pname,0,-1);
    //         // $pname = $pays[0]["pname"];
    //         $data_list["list"][$k] = array("c_date" => $value['c_date'],"pname"=>$pname, "sil" => $value['sil'], "div" => 2,"pro_date"=>$pays[0]["c_date"],"s_id"=>$s_id);

    // }

    $sql_su = "select * from product_order where  c_code ='$member_code'  and (status <>'주문취소'  && status <>'결제실패' && status <>'전체반품' && status <>'일부반품' && status <>'결제실패') order by idx desc ";
    $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");

    // $k=0;
    foreach ($rs as $key => $value) {
        $pname="";
        $sql = "SELECT  b.pname FROM product_buy as a left join product as b on a.code =b.code where a.c_order ='".$value["order_code"]."' ";
        // echo $sql;
        $DB->get($sql, $pays, $payn);
        foreach ($pays as $kkk => $vvvv) {
            $pname=$pname.$vvvv['pname'].",";
        }
        $pname = substr($pname,0,-1);
        $data_list["list"][$k] = array("c_date" => $value['c_date'], "sil" => $value['c_usepoint'],"pv"=>$value["pv"], "div" => 3,"pname"=>$pname);
        $k++;
    }

    // $sql_su = "select * from $bonus_table where title_2='SAVE' and c_code ='$member_code' and c_type = 'MINUS' order by idx desc ";
    // $DB->get($sql_su, $rs, $rn, array("code" => $member_code), "key");

    // foreach ($rs as $key => $value) {


    //         $data_list["list"][$k] = array("c_date" => $value['c_date'], "sil" => $value['sil'], "div" => 4);
    //         $k++;

    // }
# code...
}
    foreach ((array) $data_list["list"] as $key => $value) {
        $sort[$key] = $value['c_date'];
    }





    array_multisort($sort, SORT_DESC, $data_list["list"]);
    $sql = "SELECT  * FROM $bonus_table where c_code='$member_code'  and title_2 ='PRO'  ";
    // echo $sql;
    $DB->get($sql, $pays, $payn);

    $data_list["payn"]=$payn;
    $data_list["av_point"] = $av_point;
    $data_list["fu_point"] = $fu_point;


    $data_list["use_point"] = $ps["total"];
    echo json_encode($data_list);
    exit;
}
    else if($Type=="bonusSum"){
        $start_time = ("$year-$month-01");
        $end_time = (date("$year-$month-t"));

        $k=0;
        $sql = "SELECT  sum(if(title_2 = 'RB', sil, 0)) as RB ,sum(if(title_2 = 'TB', sil, 0)) as TB,sum(if(title_2 = 'EB', sil, 0)) as EB,sum(if(title_2 = 'RANK', sil, 0)) as `RANK` FROM $bonus_table where c_code='$member_code' and (c_date >='$start_time' and c_date <='$end_time') and title_2 <>'SAVE'";

        // echo $sql;
        $DB->get($sql, $rs, $rn);
        for($i=0;$i<$rn;$i++)
        {
            $data_list=$rs[$i];
            $k++;
        }

        echo json_encode($data_list);
        exit;
    }
    else if($Type=="bonus_list"){
        $page = htmlspecialchars(addslashes($_POST["page"]));
        $start = $date."-01";
        $end = date("Y-m-t",strtotime($start));

        $sql = "SELECT  sum(sil) as total FROM $bonus_table where c_code='$member_code' and (c_date >='$start' and c_date <='$end') and (title_2 <>'SAVE' and title_2 <> 'MINUS' )";

        $DB->get($sql, $rs, $rn);
        $now_bonus = $rs[0]["total"];
        $sql = "SELECT  sum(sil) as total FROM $bonus_table where c_code='$member_code' and (c_date >='$start' and c_date <='$end') and title_2='SAVE' and (c_type <> 'MINUS' )";
        // echo $sql;
        $DB->get($sql, $rs, $rn);
        $now_save = $rs[0]["total"];
        $sql = "SELECT  sum(sil) as total FROM $bonus_table where c_code='$member_code' and (c_date >='$start' and c_date <='$end') and c_type ='MINUS' ";
        $DB->get($sql, $rs, $rn);
        $now_minus = $rs[0]["total"];

        $data_list["now_bonus"] = $now_bonus;
        $data_list["now_save"] = $now_save;
        $data_list["now_minus"] = $now_minus;
        $k=0;

        $sql = "SELECT  * FROM $bonus_table where c_code='$member_code' and (c_date >='$start' and c_date <='$end') and title_2 <>'SAVE' order by c_date desc,idx desc  ";
        // echo $sql;
        $DB->get($sql, $rs, $rn);
        $count = $rn;

		$list = 10;
		$block = 7;
		$pageNum = ceil($count/$list); // 총 페이지

		$blockNum = ceil($pageNum/$block); // 총 블록
		$nowBlock = ceil($page/$block);
		$endblock = ceil($count/$block);

		$s_page = ($nowBlock * $block) - ($block - 1);

		if ($s_page <= 1) {
			$s_page = 1;
		}
		$e_page = $nowBlock*$block;

		if ($pageNum <= $e_page) {
			$e_page = $pageNum;
		}

		$s_point = ($page-1) * $list;
		$e_point = $page*$list;


        $sql = "SELECT  * FROM $bonus_table where c_code='$member_code' and (c_date >='$start' and c_date <='$end') and title_2 <>'SAVE' order by c_date desc,idx desc  limit $s_point,$list";
        // echo $sql;
        $DB->get($sql, $rs, $rn);
        for($i=0;$i<$rn;$i++)
        {
            $data_list["list"][$k]=$rs[$i];
            if($rs[$i]["title_1"] == "Promotion Bonus"){
                $sql = "SELECT  c_date FROM $sell_table where c_order ='".$rs[$i]["title_3"]."' ";
                $DB->get($sql, $pays, $payn);
                $data_list["list"][$k]["pro_date"]=$pays[0]["c_date"];
                // $data_list["list"][$k]["pro_date"]=$sql;

            }

            $DB->single("select * from $member_table where C_ID=:code  ", $ccs, $ccn, array("code" => $rs[$i]['c_pay_id']), "key");
            $cname=$ccs['C_NAME'];
            $data_list["list"][$k]["name"]=$cname;
            $k++;
        }

        $sql = "SELECT  * FROM $bonus_table where c_code='$member_code' and (c_date >='$start' and c_date <='$end') and title_2 ='PRO'  ";
        $DB->get($sql, $pays, $payn);
        $data_list["payn"]=$payn;
        $data_list["s_page"]=$s_page;
		$data_list["e_page"]=$e_page;
		$data_list["endblock"]=$endblock;
		$data_list["pageNum"]=$pageNum;
		$data_list["count"]=$count;
        echo json_encode($data_list);
        exit;
    }
    else if($Type=="bonus"){

        $start_time = ("$year-$month-01");
        $end_time = (date("$year-$month-t"));

        $k=0;
        $sql = "SELECT  * FROM $bonus_table where c_code='$member_code' and (c_date >='$start_time' and c_date <='$end_time') and title_2 <>'SAVE'";
        // echo $sql;
        $DB->get($sql, $rs, $rn);
        for($i=0;$i<$rn;$i++)
        {
            $data_list[$k]=$rs[$i];



            $k++;
        }

        echo json_encode($data_list);
        exit;
    }
    else if ($Type == "bonus1") {

        $k = 0;

        $sql_su1 = "SELECT (c_db/c_price) as DB,(c_sb/c_price) as SB,(c_mb/c_price) as MB,(c_rank/c_price) as RANK,(c_center/c_price) as CENTER,(c_sil/c_price) as total,c_date FROM su2 where c_code =:code   and c_sil>0 order by c_date desc";

        $DB->get($sql_su1, $totals_all, $totaln_all, array("code" => $member_code), "key");

        for ($i = 0; $i < $totaln_all; $i++) {
            $DB     = 0;
            $SB     = 0;
            $MB     = 0;
            $RANK   = 0;
            $CENTER = 0;

            $DB     = $totals_all[$i]['DB'];
            $SB     = $totals_all[$i]['SB'];
            $MB     = $totals_all[$i]['MB'];
            $RANK   = $totals_all[$i]['RANK'];
            $CENTER = $totals_all[$i]['CENTER'];
            $total  = $totals_all[$i]['total'];

            $data_list[$k] = array("date" => $totals_all[$i]['c_date'], "cash" => $totals_all[$i]['sil'], "con" => $con_1, "title" => $title, "DB" => $DB, "SB" => $SB, "MB" => $MB, "RANK" => $RANK, "CENTER" => $CENTER, 'total' => $total);
            $k++;
        }

        $sql_su = "SELECT sum(if(title_2='DB',sil,0)) as DB,sum(if(title_2='SB',sil,0)) as SB,sum(if(title_2='MB',sil,0)) as MB,sum(if(title_2='RANK',sil,0)) as RANK,sum(if(title_2='CENTER',sil,0)) as CENTER,sum(sil) as sil,c_date FROM $bonus_table where c_code =:code   and c_type ='pando' group by c_date order by c_date desc";

        $DB->get($sql_su, $totals_all, $totaln_all, array("code" => $member_code), "key");

        for ($i = 0; $i < $totaln_all; $i++) {
            $DB     = 0;
            $SB     = 0;
            $MB     = 0;
            $RANK   = 0;
            $CENTER = 0;
            if ($totals_all[$i]['c_pay_id'] != "") {
                $con_1 = $totals_all[$i]['title_1'] . "(" . $totals_all[$i]['c_pay_id'] . ")";
            } else {
                $con_1 = $totals_all[$i]['title_1'];
            }
            $title = $totals_all[$i]['title_2'];

            $DB     = $totals_all[$i]['DB'];
            $SB     = $totals_all[$i]['SB'];
            $MB     = $totals_all[$i]['MB'];
            $RANK   = $totals_all[$i]['RANK'];
            $CENTER = $totals_all[$i]['CENTER'];

            /*
            if($totals_all[$i]['c_date']=="2021-04-05"){
            $DB->get("select sum(c_rank/c_price) as RANK_n from su2 where c_code=:code and c_rank>0 and c_date='2021-04-05'", $les, $len);
            $RANK=$RANK+$les[0]['RANK_n'];
            }
             */

            $data_list[$k] = array("date" => $totals_all[$i]['c_date'], "cash" => $totals_all[$i]['sil'], "con" => $con_1, "title" => $title, "DB" => $DB, "SB" => $SB, "MB" => $MB, "RANK" => $RANK, "CENTER" => $CENTER);
            $k++;
        }

        echo json_encode($data_list);

    } else if ($Type == "rec") {
        $DB->get("select * from $member_table where C_C_CODE=:code  ", $ccs, $ccn, array("code" => $member_code), "key");

        for ($i = 0; $i < $ccn; $i++) {

            $member_code = $ccs[$i]['C_CODE'];
            $DB->get("select sum(c_cash) as total, sum(c_bit) as btotal from $sell_table  where c_code = :code   ", $moneys_all, $moneyn_all, array("code" => $member_code), "key");

            $s_total = $moneys_all[0]['total'];
            $stype   = 0;
            if ($s_total >= 300) {
                $stype = 1;
            }

            if ($s_total >= 1000) {
                $stype = 2;
            }

            if ($s_total >= 3000) {
                $stype = 3;
            }

            if ($s_total >= 5000) {
                $stype = 4;
            }

            if ($s_total >= 10000) {
                $stype = 5;
            }

            if ($s_total >= 30000) {
                $stype = 6;
            }

            if ($s_total >= 50000) {
                $stype = 7;
            }

            $data_list[$i] = array("date" => $ccs[$i]['C_DATE'], "userid" => $ccs[$i]['C_ID'], "name" => $ccs[$i]['C_NAME'], "level" => $stype, "lowcnt" => $ccs[$i]['C_C_CNT'], "lowacc" => $ccs[$i]['C_C_ACC'], "pv" => $moneys_all[0]['total']);
        }

        echo json_encode($data_list);

    }

}
