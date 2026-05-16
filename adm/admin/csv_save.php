<?
    
    ini_set("upload_max_filesize","300M");
    include "com.php";
    // phpinfo();
    
    function icon($str){
        return iconv("euc-kr","utf-8",$str);
    }

    $tmp_name = $_FILES["file"]["tmp_name"];
    
    exit;
    
    if (($handle = fopen("./pDb/airdropWith.csv", "r")) !== FALSE) {
        echo "저장 중입니다";
        $i=0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $i++;
            $c_state = icon($data[0]);
            $c_date = icon($data[1]);
            // $c_date = str_replace(",","",icon($data[1]));
            $c_id = icon($data[2]);
            $c_qty = icon($data[4]);
            $c_addr = icon($data[5]);
            
            
            
            if($c_state == "Complete"){
                $c_txid = icon($data[6]);
                $c_e_date = icon($data[7]);
                $searchName = "/";  
                
                if(strpos($c_e_date, $searchName) !== false) {  
                    $c_e_date=explode("/",$c_e_date);
                    $c_e_date = $c_e_date[2]."-".$c_e_date["1"]."-".$c_e_date[0]." 23:59:59";
                } else {  
                    
                }  
            }else{
                $c_e_date="NULL";
                $c_txid="NULL";
            }
            $db->get("select * from $member_table where c_id='$c_id'", $custs, $custn);
			$c_code = $custs[0]['C_CODE'];
            $c_name = $custs[0]['C_NAME'];
            if($c_code == "") continue;
            $db->get("select * from withdrawal where c_id='$c_id' and c_date='$c_date' and c_qty='$c_qty' ", $custs, $custn);
            if($custn>0) continue;
            if($c_state == "Complete"){
                $sql = "c_code='$c_code',c_id='$c_id',c_date='$c_date',c_qty='$c_qty',c_fee='0',c_state='$c_state',c_total='$c_qty',c_amount='$c_qty',c_e_date='$c_e_date',c_addr='$c_addr',c_type='airdrop',c_txid='$c_txid'";
            }else{
                
                $sql = "c_code='$c_code',c_id='$c_id',c_date='$c_date',c_qty='$c_qty',c_fee='0',c_state='$c_state',c_total='$c_qty',c_amount='$c_qty',c_addr='$c_addr',c_type='airdrop'";
            }
            
            // echo $sql."<br>";
            // if($i==3){exit;}
            
            $db->insert("withdrawal", $sql);
            $row++;
        }
        fclose($handle);
    }
    


?>
<script>alert("저장되었습니다.");history.back();</script>
