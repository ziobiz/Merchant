<?php
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
include_once "../lib/basic_class.php";
include_once "../lib/config.php";
include_once "../lib/common.php";
include_once "../lib/php_function.php";

$member_id = $_POST['user_id'];
$deId      = $_POST['deId'];

if ($deId != $store_key) {
    $result = array("result" => "0", "msg" => "deId is wrong");
    echo json_encode($result);
} else {


    $DB->single("select * from $su_list", $infos, $infon, array(), "key");
    $gas       = $infos['c_gas'];
    $c_price   = $infos['c_price'];
    $c_eprice  = $infos['c_eprice'];
    $c_wlimit  = $infos['c_wlimit'];
    $c_wfee  = $infos['c_wfee'];
    $c_wplimit = $infos['c_wplimit'];
    $c_walimit = $infos["c_walimit"];
    $c_addr    = $infos['c_addr'];
    $c_level   = $infos['c_level'];
    $c_tprice  = $infos["c_tprice"];
    $c_bprice  = $infos['c_bprice'];
    $c_fprice  = $infos['c_fprice'];
    $c_mprice  = $infos['c_mprice'];
    $su_bank   = $infos['su_bank'];
    $su_bank   = $infos['su_bank'];
    $su_price  = $infos['su_price'];
    $su_limit  = $infos['su_limit'];


    $result = $infos;

    echo json_encode($result);
}
