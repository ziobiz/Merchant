<div class="block full">

    <?			
		$start = $_REQUEST[start];
		if(empty($start)) $start = 1;
		$pagelistcount = 20;
		$pagecount = 10;
		$gubun = $board_array[$sub_menu];
        
		// print_r($board_array);
        
		$sql = "select * from  $notice where gubun='$gubun'  order by idx2 desc,date asc";
		
		$db->get($sql,$rs,$rn);
	?>

    <table id="ecom-products" class="table table-bordered table-striped table-vcenter">
        <thead>
            <tr>
                <td class="tdh" width="10%" height="30" align="center">Number</td>
                <td class="tdh" width="45%" align='center'>Title</td>
                <td class="tdh" width="10%" align='center'>Writer</td>
                <td class="tdh" width="10%" align='center'>구분</td>
                <td class="tdh" width="15%" align='center'>Date</td>
                <td class="tdh" width="10%" align='center'>Delete</td>
            </tr>
        </thead>
        <?
		$listno = $rn-($pagelistcount*($start-1));
		for($i=$pagelistcount*($start-1); $i<$pagelistcount*$start && $i<$rn; $i++)
		{	?>
        <tr>
            <td height='23' align='center'><?=$listno?></td>
            <td align='center'>&nbsp;<a href='?menu=0&sub_menu=<?=$sub_menu?>&in_menu=2&idx=<?=$rs[$i][idx]?>&gubun=<?=$gubun?>&start=<?=$start?>'>
                    <font color='#333333'><?if($gubun =="1on1" && $rs[$i]["idx"] != $rs[$i]["idx2"]){?>┗<?}?><?=$rs[$i]["title"]?></font>
                </a></td>
            <td align='center'><?=$rs[$i]["writer"]?></td>
            <td align='center'><?=$rs[$i]["country"]?></td>
            <td align='center'><?=$rs[$i]["date"]?></td>
            <td align='center'><input type='button' value='DELETE' onclick="del(<?=$rs[$i]['idx']?>,'<?=$gubun?>',<?=$start?>,'del')"></td>
        </tr>
        <?$listno--;		
		}				
	?>
    </table>

    <table width="100%">
        <tr>
            <td align="right"><input type="button" value="write"
                    onclick="location='?menu=<?=$menu?>&sub_menu=<?=$sub_menu?>&in_menu=1';"></td>
        </tr>
    </table>

    <?
    $url="&menu=0&sub_menu=4";
    ?>

    <table width="800">
			<tr>
				<td align="center"><?=paging($rn,$pagelistcount,$start,$pagecount,$url)?></td>
			</tr>
			</table>

    <script language="JavaScript">
    function del(idx) {
        if (confirm("삭제하시겠습니까")) {
            location.href = "board_db.php?idx=" + idx + "&menu=<?=$_GET['menu']?>" + "&sub_menu=<?=$_GET['sub_menu']?>";
        }
    }
    </script>

</div>