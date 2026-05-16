<?
// error_reporting( E_ALL );
// ini_set( "display_errors", 1 );

include "com.php";	
$pre_type = htmlspecialchars(addslashes($_POST["pre_type"]));
$c_card = htmlspecialchars(addslashes($_POST["c_card"]));
$c_sign = htmlspecialchars(addslashes($_POST["c_sign"]));
$c_pass = htmlspecialchars(addslashes($_POST["c_pass"]));
$c_authDateTime = htmlspecialchars(addslashes($_POST["c_authDateTime"]));
$amount = htmlspecialchars(addslashes($_POST["amount"]));
$c_card2 = htmlspecialchars(addslashes($_POST["c_card2"]));
$c_sign2 = htmlspecialchars(addslashes($_POST["c_sign2"]));
$c_authDateTime2 = htmlspecialchars(addslashes($_POST["c_authDateTime2"]));
$amount2 = htmlspecialchars(addslashes($_POST["amount2"]));
$c_sign3 = htmlspecialchars(addslashes($_POST["c_sign3"]));
$c_authDateTime3 = htmlspecialchars(addslashes($_POST["c_authDateTime3"]));
$amount3 = htmlspecialchars(addslashes($_POST["amount3"]));
$c_sign4 = htmlspecialchars(addslashes($_POST["c_sign4"]));
$c_authDateTime4 = htmlspecialchars(addslashes($_POST["c_authDateTime4"]));
$amount4 = htmlspecialchars(addslashes($_POST["amount4"]));


$c_order = htmlspecialchars(addslashes($_POST["c_order"]));
$pr_type = htmlspecialchars(addslashes($_POST["pr_type"]));
$idx = htmlspecialchars(addslashes($_POST["idx"]));
// echo $idx;exit;
if($pr_type == "add"){
    if($pre_type == 1){
        $c_card =$c_card;
        $c_sign =$c_sign;
        $c_pass =$c_pass;
        $c_authDateTime =$c_authDateTime;
        $amount =$amount;
    }else if($pre_type == 5){
        $c_card =$c_card2;
        $c_sign =$c_sign2;
        $c_pass =$c_pass2;
        $c_authDateTime =$c_authDateTime2;
        $amount =$amount2;
    }else if($pre_type == 4){
        $c_card =$c_card3;
        $c_sign =$c_sign3;
        $c_pass =$c_pass3;
        $c_authDateTime =$c_authDateTime3;
        $amount =$amount3;
    }else if($pre_type == 99){
        $c_card =$c_card4;
        $c_sign =$c_sign4;
        $c_pass =$c_pass4;
        $c_authDateTime =$c_authDateTime4;
        $amount =$amount4;
    }
    $sql_pr = "select * from product_order where idx = '$idx'";
	$db->get($sql_pr,$rs,$rn);

    $mem_code = $rs[0]['c_code']; 
    $db->get("select *  from $member_table where C_CODE = '$mem_code'", $custs, $custn); 
    $C_ID = $custs[0]["C_ID"];

    
    $c_date=date("Y-m-d H:i:s");
    $upsql = "
    c_code ='$mem_code',
    c_id ='$C_ID',
    c_order ='$c_order',
    amount ='".$amount."',
    c_card ='".$c_card."',
    c_pass ='".$c_pass."',
    c_date ='$c_date',
    c_sign ='$c_sign',
    c_authDateTime ='$c_authDateTime',
    
    c_bank ='$c_bank',
    c_name ='$c_name',
    c_bankdate ='$c_bankdate',
    c_type ='$pre_type'
 ";
    // echo $upsql;exit;

    $db->insert("prepayment", $upsql);			
    $result = array("result"=>1,"msg"=>"Su");
    echo json_encode($result);
    exit;
}else if($pr_type == "list"){
    $db->get("select *  from prepayment where c_order = '$c_order'", $rs, $rn); 
    $array=array();
    foreach ($rs as $key => $value) {
        $array[] = $value;
    }
    echo json_encode($array);
    exit;
    
}
?>