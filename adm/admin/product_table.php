<?
session_start();
$s_date = $query . " 00:00:00";
$e_date = $query . " 23:59:00";

?>
<style>

	td {
		mso-number-format:"\@";

	}
</style>
<table cellpadding="0" cellspacing="0" width="100%" border="1">
    <tr>
        <td colspan="7" align="center"><?=$query?></td>
    </tr>

    <tr>
        <td height="30" width="5%" class="adcon">No</td>
        <td width="10%" class="adcon">등록일</td>
        <td width="10%" class="adcon">제품코드</td>
        <td width="30%" class="adcon">제품이름</td>
        <td width="25%" class="adcon">제품내용</td>
        <!-- <td width="10%" class="adcon">이미지</td> -->
        <td width="5%" class="adcon">판매원가</td>
        <td width="5%" class="adcon">BP</td>
        <td width="5%" class="adcon">상태</td>
        <td width="5%" class="adcon">순서</td>
        <td width="5%" class="adcon">세트상품</td>
        <!-- <td width="10%" class="adcon">수정/삭제</td> -->
    </tr>

    <?
if (empty($_REQUEST[searchText])) {
    $searchSql = "";
} else {
    $searchSql = "";
    switch ($ss) {
        case "title":$searchSql = " and pname like '%$st%'";
            break;
        case "content":$searchSql = " and cont like '%$st%'";
            break;
    }
}
$start = $_REQUEST['start'];

if (empty($start)) {
    $start = 1;
}

if($_SESSION["level"] == 9){
    $sql = "select * from cate where c_div='1' group by code1";
    $db->get($sql,$rs,$rn);
    $array=array();
    foreach ($rs as $key => $value) {
        array_push($array,$value['code1']);
    }
    $array = join($array,"','");
    $addQuery="and code1 IN ('$array')"	;
}


$sql = "select * from product where 1=1   $searchSql $addQuery order by c_order asc";
// echo $sql;
// exit;
$db->get($sql, $rs, $rn);

$pagelistcount = 20;
$pagecount     = 10;
$listno        = $rn - ($pagelistcount * ($start - 1));
$k             = 0;

for ($i = 0; $i < $rn; $i++) {
    $real_src = $rs[$i]["pr_img"];
    $code1    = $rs[$i]["code1"];
    $code2    = $rs[$i]["code2"];
    $code3    = $rs[$i]["code3"];
    if ($rs[$i]["div"] == "0") {
        $div = "미등록";
    } else {
        $div = "등록";
    }
    if ($rs[$i]["lot"] == "0") {
        $lot = "";
    } else {
        $lot = "V";
    }
    if ($rs[$i]["c_set"] == "0") {
        $c_set = "";
    } else {
        $c_set = "V";
    }
    $sql_c = "select * from cate where code1='$code1' and code2='$code2' and code3='$code3'";
    $db->get($sql_c,$cates,$caten);
	print_r($cates);
    //$images = explode("/",$real_src);
    ?>

    <tr>
        <td class="adcon" height="25"><?=$listno?></td>
        <td class="adcon"><?=$rs[$i][date]?></td>
        <!-- <td class="adcon"><?=$rs[$i][c_userid]?></td> -->
        <!-- <td class="adcon"><?=$rs[$i][company]?></td> -->
        <td class="adcon"><?=$rs[$i][code]?></td>
        <td class="adcon"><?=$rs[$i][pname]?></td>
        <td class="adcon"><?=$rs[$i][cont]?></td>
        <!-- <td class="adcon"><img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?=$real_src?>" width="70" height="50"></td> -->
        <td class="adcon"><?=$rs[$i]["price"]?></td>
        <td class="adcon"><?=$rs[$i]["pv"]?></td>
        <!-- <td class="adcon"><?=$rs[$i][dprice]?></td> -->
        <!-- <td class="adcon"><?=$rs[$i][dprice]?></td> -->
        <!-- <td class="adcon"><?=$rs[$i][pv]?></td> -->
        <td class="adcon"><?=$div?></td>
        <td class="adcon"><?=$rs[$i]["c_order"]?>
        </td>
        <td class="adcon"><?=$c_set?></td>

    </tr>
    <?
    $listno--;
}

?>

</table>