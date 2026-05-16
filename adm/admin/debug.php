<?

$apiPayKey0 = pack("c*", 99, 59, 21, -47, 12, 68, -127, -105, 48, -15, -118, 44, -67, -35, -125, -57);
$apiPayKey1 = pack("c*", 117, 100, -2, 47, 49, 112, 5, -93, 72, 120, 0, 62, -2, -93, -34, 92);
$apiPayKey2 = pack("c*", 101, 17, -105, 25, 121, -77, 77, 31, 54, -43, -65, 22, -3, -128, 86, -121);
$apiPayKey3 = pack("c*", -116, -90, 98, 73, -2, -86, -74, 46, 62, 45, -30, -90, -26, 103, 86, -90);
$apiPayKey4 = pack("c*", 19, -98, 75, 31, 6, 87, -107, -124, -111, -70, -70, -18, 37, -87, 65, -36);
$apiPayKey5 = pack("c*", -72, 44, -72, 116, 117, 90, -71, -121, -85, 8, 62, -52, -12, -128, -38, -89);
$apiPayKey6 = pack("c*", -47, -18, -67, -39, -126, 61, -113, -58, -4, 18, 118, -53, 53, 123, 106, 112);
$apiPayKey7 = pack("c*", -111, -31, 116, 107, -83, -89, 23, -121, -54, 41, -57, -107, -127, -64, -20, -123);
$apiPayKey8 = pack("c*", -119, 44, -86, 77, -16, -60, -61, 118, 85, -63, -93, 57, -128, -96, -25, 97);
$apiPayKey9 = pack("c*", 113, 127, 55, 23, 52, 74, -106, -78, 59, -113, -117, -3, 122, -19, -93, -126);

$apiPayIV = pack("c*", 40, 8, 76, -87, 6, -51, -21, 65, 30, -102, 20, -104, 46, -3, 69, 14);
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


$plaintext = "{\"cardNo\":\"1111222233334444\",\"expiry\":\"2801\",\"payAmt\":55000,\"installment\":\"00\",\"custPhoneNo\":\"01012349999\",\"custName\":\"고객님\",\"custEmail\":\"abcd@ttt.ccc\",\"birth\":\"990123\",\"cardPwd\":\"00\",\"itemName\":\"구매상품명\"}";

echo "[" . $plaintext ."]\n";
$encrypted_text = encryptSEEDCBC($plaintext, date("YmdHis"));
echo "<br>";

echo "[" . $encrypted_text ."]\n";
?>