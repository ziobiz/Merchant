<?php
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
include_once "../lib/basic_class.php";
include_once "../lib/config.php";
include_once "../lib/common.php";
include_once "../lib/php_function.php";

$member_id = $_POST['user_id'];
$deId      = $_POST['deId'];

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
$c_bfee  = $infos['c_bfee'];
$c_cfee  = $infos['c_cfee'];
$c_jfee  = $infos['c_jfee'];
$c_gfee  = $infos['c_gfee'];
$c_dfee  = $infos['c_dfee'];
$c_durl  = $infos['c_durl'];
$c_gurl  = $infos['c_gurl'];
$c_sendfee  = $infos['c_sendfee'];
$c_admintel  = $infos['c_admintel'];
$c_durlb  = $infos['c_durlb'];
$c_gurlb  = $infos['c_gurlb'];
$c_durlc  = $infos['c_durlc'];
$c_gurlc  = $infos['c_gurlc'];
$c_email1  = $infos['c_email1'];
$c_email2  = $infos['c_email2'];
$c_email3  = $infos['c_email3'];

if($member_id == ""){
    $result = array(
        "c_bfee"=>$c_bfee,
        "c_cfee"=>$c_cfee,
        "c_jfee"=>$c_jfee,
        "c_gfee"=>$c_gfee,
        "c_dfee"=>$c_dfee,
        "c_sendfee"=>$c_sendfee,
        "c_email1"=>$c_email1,
        "c_email2"=>$c_email2,
        "c_email3"=>$c_email3,
    );

    echo json_encode($result);
    exit;
}


if ($deId != $store_key) {
    $result = array("result" => "0", "msg" => "deId is wrong");
    echo json_encode($result);
} else {

    //  $url      = "https://openapi.dooribit.com/sapi/v1/ticker?symbol=RTC1559TRX";
    //  $agent      = 'Mozilla/5.0 (compatible; MSIE 9.0; Windows NT 6.0; Trident/5.0)';

    //  $ch = curl_init();
    //  curl_setopt($ch, CURLOPT_URL, $url);
    //  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //  curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    //  curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    //  curl_setopt($ch, CURLOPT_REFERER, $url);
    //  curl_setopt($ch, CURLOPT_USERAGENT, $agent);
    //  curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    //  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

    //  $res2 = curl_exec($ch);

    //  curl_close($ch);

    //  $eth_o = json_decode($res2, true);
    //  $rtt_price = round(($eth_o['last']),4);



    $DB->single("select * from $member_table where C_ID=:id ", $custs, $custn, array("id" => $member_id), "key");
    $C_CODE = $custs["C_CODE"];
    $C_SERIAL = $custs["C_SERIAL"];
    $C_DEL = $custs["C_DEL"];
    $C_DATE = $custs["C_DATE"];
    $C_NAME = $custs["C_NAME"];
    $C_JISA = $custs["C_JISA"];
    $C_HAND = $custs["C_HAND"];
    $C_ID = $custs["C_ID"];
    $C_PASS = $custs["C_PASS"];
    $C_JIK = $custs["C_JIK"];
    $C_JIK2 = $custs["C_JIK2"];
    $C_JIK3 = $custs["C_JIK3"];
    $C_JIK_IN = $custs["C_JIK_IN"];
    $C_EMAIL = $custs["C_EMAIL"];
    $c_country_num = $custs["c_country_num"];
    $C_FIN_PASS = $custs["C_FIN_PASS"];
    $C_C_CNT = $custs["C_C_CNT"];
    $C_C_CNT2 = $custs["C_C_CNT2"];
    $C_C_ACC = $custs["C_C_ACC"];
    $C_KIND = $custs["C_KIND"];
    $C_C_ID = $custs["C_C_ID"];
    $C_C_CODE = $custs["C_C_CODE"];
    $C_H_ID = $custs["C_H_ID"];
    $C_H_CODE = $custs["C_H_CODE"];
    $C_NAL = $custs["C_NAL"];
    $c_country = $custs["c_country"];
    $C_CAMPPRICE = $custs["C_CAMPPRICE"];
    $C_CAMPRICEETH = $custs["C_CAMPRICEETH"];
    $C_CAMPDATE = $custs["C_CAMPDATE"];
    $C_SU = $custs["C_SU"];
    $C_Edate = $custs["C_Edate"];
    $C_CHANGE = $custs["C_CHANGE"];
    $C_OLD_EMAIL = $custs["C_OLD_EMAIL"];
    $C_EMAILDATE = $custs["C_EMAILDATE"];
    $C_C_LOW = $custs["C_C_LOW"];
    $C_JDATE = $custs["C_JDATE"];
    $C_ETHBAL = $custs["C_ETHBAL"];
    $C_ZIP = $custs["C_ZIP"];
    $C_ADDR = $custs["C_ADDR"];
    $C_ADDR2 = $custs["C_ADDR2"];
    $C_LOW_JIK = $custs["C_LOW_JIK"];
    $C_JIK_DATE = $custs["C_JIK_DATE"];
    $C_BANK = $custs["C_BANK"];
    $C_BANKNUM = $custs["C_BANKNUM"];
    $C_BANKNAME = $custs["C_BANKNAME"];
    $C_BIRTH = $custs["C_BIRTH"];
    $C_JUMIN = $custs["C_JUMIN"];
    $c_dis = $custs["c_dis"];
    $c_agree1 = $custs["c_agree1"];
    $c_agree2 = $custs["c_agree2"];
    $C_SUNAME = $custs["C_SUNAME"];
    $C_SUREG = $custs["C_SUREG"];
    $C_ACTIVE = $custs["C_ACTIVE"];
    $C_DIV = $custs["C_DIV"];
    $C_METHOD = $custs["C_METHOD"];
    $C_MEMBER = $custs["C_MEMBER"];
    $C_MEMBER_DAY = $custs["C_MEMBER_DAY"];
    $login_sess = $custs["login_sess"];
    $C_ANAME = $custs["C_ANAME"];
    $C_ATEL = $custs["C_ATEL"];
    $C_ADIV = $custs["C_ADIV"];
    $C_FEE = $custs["C_FEE"];
    $C_PRODUCT = $custs["C_PRODUCT"];
    $C_AREG = $custs["C_AREG"];
    $C_STATE = $custs["C_STATE"];
    $C_URL = $custs["C_URL"];
    $C_TYPE = $custs["C_TYPE"];



    $DB->single("select * from $member_table where C_CODE=:C_C_CODE ", $res, $ren, array("C_C_CODE" => $C_C_CODE), "key");
    $C_C_NAME = $res["C_NAME"];


    $level == "" ? $level = 0 : $level = $level;


    // include "total_su.php";



    // $bonus_array=array("BB"=>$sus_total1["total"],"NB"=>$sus_total2["total"],"SB"=>$sus_total3["total"],"MB"=>$sus_total4["total"],"GB"=>$sus_total5["total"] );

    $result = array(
        "C_CODE"=>$C_CODE,
        "c_admintel"=>$c_admintel,
        "c_sendfee"=>$c_sendfee,
        "c_durl"=>$c_durl,
        "c_gurl"=>$c_gurl,
        "C_URL"=>$C_URL,

        "C_DEL"=>$C_DEL,
        "C_DATE"=>$C_DATE,
        "C_NAME"=>$C_NAME,
        "C_JISA"=>$C_JISA,
        "C_HAND"=>$C_HAND,
        "C_ID"=>$C_ID,

        "C_JIK"=>$C_JIK,
        "C_JIK2"=>$C_JIK2,
        "C_JIK3"=>$C_JIK3,
        "C_JIK_IN"=>$C_JIK_IN,
        "C_EMAIL"=>$C_EMAIL,
        "c_country_num"=>$c_country_num,
        "C_FIN_PASS"=>$C_FIN_PASS,
        "C_C_CNT"=>$C_C_CNT,
        "c_durlb"=>$c_durlb,
        "c_gurlb"=>$c_gurlb,
        "c_durlc"=>$c_durlc,
        "c_gurlc"=>$c_gurlc,
        "C_TYPE"=>$C_TYPE,
        "C_C_CNT2"=>$C_C_CNT2,
        "C_C_ACC"=>$C_C_ACC,
        "C_KIND"=>$C_KIND,
        "C_C_ID"=>$C_C_ID,
        "C_C_CODE"=>$C_C_CODE,
        "C_H_ID"=>$C_H_ID,
        "C_H_CODE"=>$C_H_CODE,
        "C_NAL"=>$C_NAL,
        "c_country"=>$c_country,
        "C_CAMPPRICE"=>$C_CAMPPRICE,
        "C_CAMPRICEETH"=>$C_CAMPRICEETH,
        "C_CAMPDATE"=>$C_CAMPDATE,
        "C_SU"=>$C_SU,
        "C_Edate"=>$C_Edate,
        "C_CHANGE"=>$C_CHANGE,
        "C_OLD_EMAIL"=>$C_OLD_EMAIL,
        "C_EMAILDATE"=>$C_EMAILDATE,
        "C_C_LOW"=>$C_C_LOW,
        "C_JDATE"=>$C_JDATE,
        "C_ETHBAL"=>$C_ETHBAL,
        "C_ZIP"=>$C_ZIP,
        "C_ADDR"=>$C_ADDR,
        "C_ADDR2"=>$C_ADDR2,
        "C_LOW_JIK"=>$C_LOW_JIK,
        "C_JIK_DATE"=>$C_JIK_DATE,
        "C_BANK"=>$C_BANK,
        "C_BANKNUM"=>$C_BANKNUM,
        "C_BANKNAME"=>$C_BANKNAME,
        "C_BIRTH"=>$C_BIRTH,
        "C_JUMIN"=>$C_JUMIN,
        "c_dis"=>$c_dis,
        "c_agree1"=>$c_agree1,
        "c_agree2"=>$c_agree2,
        "C_SUNAME"=>$C_SUNAME,
        "C_SUREG"=>$C_SUREG,
        "C_ACTIVE"=>$C_ACTIVE,
        "C_DIV"=>$C_DIV,
        "C_METHOD"=>$C_METHOD,
        "C_MEMBER"=>$C_MEMBER,
        "C_MEMBER_DAY"=>$C_MEMBER_DAY,
        "login_sess"=>$login_sess,
        "C_ANAME"=>$C_ANAME,
        "C_ATEL"=>$C_ATEL,
        "C_ADIV"=>$C_ADIV,
        "C_FEE"=>$C_FEE,
        "C_PRODUCT"=>$C_PRODUCT,
        "C_AREG"=>$C_AREG,
        "C_STATE"=>$C_STATE,
        "c_email1"=>$c_email1,
        "c_email2"=>$c_email2,
        "c_email3"=>$c_email3,

    );

    echo json_encode($result);
}
