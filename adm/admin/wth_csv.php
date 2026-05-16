<?
    
    ini_set("upload_max_filesize","300M");
    include "com.php";
    // phpinfo();
    
    function icon($str){
        return iconv("euc-kr","utf-8",$str);
    }

    $tmp_name = $_FILES["file"]["tmp_name"];
    $name = explode(".",$_FILES["file"]["name"]);
    if($name[count($name)-1] != "csv"){?>
        <script>alert("csv파일만 가능합니다"); history.back();</script> 
        <?
        exit;
    }
    
    if (($handle = fopen($tmp_name, "r")) !== FALSE) {
        echo "저장 중입니다";
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $idx = icon($data[0]);
            $c_id = icon($data[3]);
			$c_txid = icon($data[10]);
            
            $db->get("select * from $member_table where c_id='$c_id'", $custs, $custn);
			$c_code = $custs[0]['C_CODE'];
            $c_name = $custs[0]['C_NAME'];
            if($c_code == "" || $c_txid == "") continue;
            $db->get("select * from $with_list where idx='$idx' and c_state='Request' ", $custs, $custn);
            if($custn==0) continue;
            
            $date = date("Y-m-d H:i:s");
            $sql = "c_txid='$c_txid',c_e_date='$date',c_state='Complete' where idx='$idx'";
            
			$db->update($with_list, $sql);
            // $db->insert(withdrawal, $sql);
            $row++;
        }
        fclose($handle);
    }
    


?>
<script>alert("저장되었습니다.");history.back();</script>
