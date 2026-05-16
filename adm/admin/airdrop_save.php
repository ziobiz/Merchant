<?
    
    ini_set("upload_max_filesize","300M");
    include "com.php";
    // phpinfo();
    
    function icon($str){
        return iconv("euc-kr","utf-8",$str);
    }

    $tmp_name = $_FILES["file"]["tmp_name"];
    
    
    
    if (($handle = fopen($tmp_name, "r")) !== FALSE) {
        echo "저장 중입니다";
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $c_id = icon($data[0]);
            $c_qty = str_replace(",","",icon($data[1]));
            $c_content = icon($data[2]);
            $c_date =  icon($data[3]).":00";
            $db->get("select * from $member_table where c_id='$c_id'", $custs, $custn);
			$c_code = $custs[0]['C_CODE'];
            $c_name = $custs[0]['C_NAME'];
            if($c_code == "") continue;
            $db->get("select * from $airdrop_table where c_id='$c_id' and c_date='$c_date' and c_qty='$c_qty' ", $custs, $custn);
            if($custn>0) continue;
            $sql = "c_code='$c_code',c_id='$c_id',c_name='$c_name',c_qty='$c_qty',c_content='$c_content',c_date='$c_date',c_type=''";
            // echo $sql;exit;
            
            $db->insert($airdrop_table, $sql);
            $row++;
        }
        fclose($handle);
    }
    


?>
<script>alert("저장되었습니다.");history.back();</script>
