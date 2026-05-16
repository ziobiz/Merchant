<?

	include "com.php";
    $recom01 = htmlspecialchars(addslashes($_POST["recom01"]));

            $db->get("select * from $member_table where C_CODE='$recom01' or C_ID='$recom01' or C_NAME LIKE '%$recom01%' or C_ANAME LIKE '%$recom01%' or C_HAND LIKE '%$recom01%'   ", $custs, $custn);

    // $code = $custs['C_CODE'];
    // $name = $custs['C_NAME'];
    // $cid = $custs['C_ID'];
    // $jisa = $custs['C_JISA'];
    if($custn == "0"){
        $result = array("result"=>"0","msg"=>"이름 혹은 회원번호를 확인해주세요");
        echo json_encode($result);
        exit;
    }else{
    $list=array();
    foreach ($custs as $key => $value) {
        $jik=$jik_array[$value["C_JIK"]];
        // print_r($value);$jik_array
        $list[]=array("name"=>$value['C_NAME'],"id"=>$value["C_ID"],"C_ANAME"=>$value['C_ANAME'],"hand"=>$value['C_HAND']);
    }
    $result = array("result"=>"1","msg"=>"Complete","name"=>$name,"code"=>$code,"cid"=>$cid,"jisa"=>$jisa,"list"=>$list);
    echo json_encode($result);
    exit;
}
?>