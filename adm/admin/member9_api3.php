<meta charset="utf-8">
<?
// session_start();
$file_name= "REALTIME 엑셀";

	include "../lib/basic_class.php";
	include "../lib/config.php";
	include "../lib/common.php";
	include "../lib/com_class.php";
	include "../lib/php_page.php";
	include "../lib/php_function.php";
	include "./KISA_SEED_CBC.php";
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );
$apiPayKey0 = pack("c*", 103, -38, 85, -29, 112, -71, 41, -16, 35, 117, 64, -34, 108, -99, 101, 92);
$apiPayKey1 = pack("c*", -23, 36, 46, -50, 11, 68, 50, -86, -16, -71, -56, 88, 30, 66, 118, -23);
$apiPayKey2 = pack("c*", 13, -100, 123, 60, 11, -4, -108, -1, -76, 56, -105, 54, -44, 62, 50, 116);
$apiPayKey3 = pack("c*", -106, -34, 64, -116, 20, 96, 82, -33, -107, 45, -28, 72, 126, 74, -109, 3);
$apiPayKey4 = pack("c*", -13, -123, -11, -112, -101, 107, -69, 10, -35, 95, 69, 61, -41, -72, 46, 48);
$apiPayKey5 = pack("c*", -60, -68, 54, 59, 36, 69, -116, 92, 34, 6, 125, -116, -71, -11, 116, 60);
$apiPayKey6 = pack("c*", -99, 57, 12, 126, -77, 27, 71, -123, -90, 72, 16, 15, -84, -31, 28, 126);
$apiPayKey7 = pack("c*", 9, -94, 59, 87, 124, -25, 90, 65, 0, 6, -39, -102, -65, -29, 15, -21);
$apiPayKey8 = pack("c*", -48, -103, 64, 47, -36, 1, 41, 30, -5, -67, -36, -103, -101, -60, 36, -84);
$apiPayKey9 = pack("c*", 124, 2, 32, -126, -116, -56, -73, 44, -67, -58, -20, 42, -44, -90, 68, 38);

$apiPayIV = pack("c*", 26, 47, -79, -64, 19, -64, 15, 99, 43, 48, 50, -98, -126, -80, 118, 8);


$apiPayKey = [$apiPayKey0, $apiPayKey1, $apiPayKey2, $apiPayKey3, $apiPayKey4, $apiPayKey5, $apiPayKey6, $apiPayKey7, $apiPayKey8, $apiPayKey9];

function encryptSEEDCBC($data, $reqdtm) {
    global $apiPayKey;
    global $apiPayIV;
    $cipher = 'seed-cbc';
    $options = 0;

    $idx_str = substr($reqdtm, 11, 1);
    $key = $apiPayKey[$idx_str];
    $iv = $apiPayIV;

    $encrypted_data = openssl_encrypt($data, $cipher, $key, $options, $iv);

    if ($encrypted_data === false) {
        die('암호화 실패: ' . openssl_error_string());
    }

    return $encrypted_data;
}

    $db->get("select * from $su_list", $infos, $infon);
    $chk = $_POST["chk"];
    $type = $_POST["type"];
    $i=0;
    $k=0;
    foreach ($chk as $key => $value) {
        $member_code = $value;
        $sql = "select * from $member_table where 1=1 and C_CODE='$member_code' ";
        $db->get($sql,$rs,$rn);

        $C_C_CODE = $rs[0]["C_C_CODE"];

        $sql = "select * from $member_table where 1=1 and C_CODE='$C_C_CODE' ";
        $db->get($sql,$cs,$cn);


        if($rs[0]["C_ADIV"] == 0){
            $C_ADIV="B";
        }else{
            $C_ADIV="I";
        }





        $C_BANK = $bank_array2[$rs[0]["C_BANK"]];



        $rand = date("mHis");
        $rand=str_shuffle($rand);
        $data=array(
            "compMngId"=>"ICO",
            "compHighId"=>$cs[0]["C_COMPANY"],
            "compHighNm"=>$cs[0]["C_ANAME"],
            "compHighBizNo"=>$cs[0]["C_AREG"],
            // "compHighNm"=>"테스트총판",
            // "compHighBizNo"=>"1231212345",
            "compNm"=>$rs[0]["C_ANAME"],
            "telNo"=>$rs[0]["C_ATEL"],
            "bizType"=>$C_ADIV,
            "bizNo"=>$rs[0]["C_AREG"],
            "postNo"=>$rs[0]["C_ZIP"],
            "addr"=>$rs[0]["C_ADDR"],
            "addrDtl"=>$rs[0]["C_ADDR2"],
            "ceoNm"=>$rs[0]["C_NAME"],
            "ceoPhoneNo"=>$rs[0]["C_HAND"],
            "loginId"=>$rs[0]["C_ID"],
            "loginPwd"=>$rs[0]["C_PASSVIEW"],
            "bankCode"=>$C_BANK,
            "bankAcctNo"=>$rs[0]["C_BANKNUM"],
            "acctNm"=>$rs[0]["C_BANKNAME"],
            "wdrCmsn"=>$infos[0]["c_sendfee"],
            "payCnclType"=>20,
            "simplePayUseYn"=>"Y",
            "payLimitArray"=>[0,0,0,0],
            "timeLimitArray"=>[0,0],
            "webSameCardLimitArray"=>[0,0,0],
            "tmnSameCardLimitArray"=>[0,0,0],
            "webPayRstrcArray"=>["N","","",""],
            "tmnPayRstrcArray"=>["N","","",""],
            "dailyWdrLimit"=>0,
            "calcInfo"=>array(
                "cycleCode"=>40,
                "hour"=>00,
                "exceptCode"=>"",
                "exceptTarget"=>"",
                "restartHour"=>"",
                "wdrType"=>30,
                "wdrCycle"=>"01",
                "wdrMinAmt"=>0,
                "wdrHoldYn"=>"N"
            )
            ,
            "webPayYn"=>"Y",
            // "tmnAgencyInfo"=>array(
            //     "agencyCode"=>"WZP",
            //     "tmnId"=>"sp_onthe1m",
            //     "onlineKey"=>"ap5vF4yx4CBQH9gArk5mjgFbERRaq/1IEr9DM4eX2MCbyMLXsz++YVQwGSDFvmB5C3IEiXPL+fHv15xh2ywUPQ==",
            //     "cryptKey"=>"",
            //     "mthInstYn"=>"Y",
            //     "maxMthInst"=>"06"
            // ),
            // "webAgencyInfo"=>array(
            //     "agencyCode"=>"WZP",
            //     "tmnId"=>"sp_onthe0m",
            //     "onlineKey"=>"LtbgtMg/mxzQ7KtcaNstT/luwrSIpbIGMM8jel2VpOartt4tbR7pKUgk6R5uOgUGvIhC5deHsb8CcrNMCcGQDQ==",
            //     "cryptKey"=>"",
            //     "mthInstYn"=>"Y",
            //     "maxMthInst"=>"06"
            // ),
            "bothAgencyInfo"=>array(
                "agencyCode"=>"WZP",
                "tmnId"=>"sp_onthe1m",
                "onlineKey"=>"ap5vF4yx4CBQH9gArk5mjgFbERRaq/1IEr9DM4eX2MCbyMLXsz++YVQwGSDFvmB5C3IEiXPL+fHv15xh2ywUPQ==",
                "cryptKey"=>"",
                "mthInstYn"=>"N",
                "maxMthInst"=>"00"
            ),
            // "itemNm"=>$rs[0]["C_PRODUCT"],
            "itemNm"=>"공산품",
            "cmsnArray"=>[$infos[0]["c_bfee"],$infos[0]["c_cfee"],$infos[0]["c_jfee"],$infos[0]["c_dfee"]]


        );
        // print_r($data);exit;
        // $array = json_encode($array,JSON_UNESCAPED_UNICODE);
        $url ="https://api.soonpay.co.kr/api/v1/company";
        // $url ="https://tapi.soonpay.co.kr/api/v1/company";
        $XAPISECRET="27de5c53-29e4-4f86-a80d-08b2b891a45a";
        $compId="ICO";
        $XTRANDTTM=date("YmdHis");
        $data = json_encode($data,JSON_UNESCAPED_UNICODE);

        $data = encryptSEEDCBC($data, $XTRANDTTM);
        // echo $data;exit;
        $headers = array(
            "X-TRAN-DTTM: $XTRANDTTM",
            "X-API-SECRET: $XAPISECRET",
            "content-type:  application/json;charset=UTF-8",

        );

        // echo "asd";
        // echo $rand;exit;



        // echo $data;
        $ch = curl_init();
        curl_setopt ($ch, CURLOPT_URL, $url);
        // curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
        curl_setopt ($ch, CURLOPT_POST, 1);

        curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec ($ch);
        curl_close ($ch);
        $res = json_decode($result,true);
        // print_r($res);
        // exit;
        if($res["code"] == 0000){
        $C_COMPANY = $res["response"]["compId"];
        $C_URL = "https://api.soonpay.co.kr/pay/".$res["response"]["compId"];
        $sql = "C_COMPANY 		= '$C_COMPANY',C_URL='$C_URL',C_STATE='3'

        where C_CODE='$member_code'";

        $db->update('cust_member',$sql );
        $i++;
    }else{
        $k++;
    }



                    $listno--;
                    // exit;
                }
                if($type=="mem"){
                    $url="sub_menu=8";
                }else if($type =="gan"){
                    $url="sub_menu=9";
                }
                ?>
                <script>
                    alert("등록완료 <?=$i?> 건 실패 : <?=$k?> 건");
                    location.href="./main.php?menu=1&<?=$url?>";
                </script>

