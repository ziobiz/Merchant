<link rel="StyleSheet" href="dtree.css" type="text/css" />
<script src="dtree.js"></script>
<table border="0" cellpadding="0" cellspacing="0" width="100%" height='750px'>
<tr><td bgcolor="#FFFFFF" valign="top" >

<div class="dtree">
	<p><a href="javascript: d.openAll();">open all</a> | <a href="javascript: d.closeAll();">close all</a></p><br>
<?
	$db->get("select * from $board_type where c_code='$member_code' order by c_code", $rs, $rn);
	
	$i = 0;
	$maketree = array();
	

	
		$maketree[0] ="0_".$rs[0]['idx']."_".$rs[0]['c_date']."_".$rs[0]['c_type']."_".$rs[0]['c_id']."_".$membername."_".$rs[0]['c_type']."_-1";
		
	


	$pos = count($maketree);
	$cnt = count($maketree);

	for ($j=0;$j<$cnt;$j++)
	{
	
		$temp = explode("_" , $maketree[$j]);
		
		$code = $temp[1];
		
		$db->get("select * from $board_type where c_up_code='$code' order by c_nal", $boards, $boardn);
		
		for ($p=0;$p<$boardn;$p++)
		{
			 	$codes = $boards[$p]['c_code'];	 
				$db->get("select * from $board_type where c_code='$codes'", $custs, $custn);
				$maketree[$pos] = ($j+1+$p)."_".$boards[$p]['idx']."_".$boards[$p]['c_date']."_".$boards[$p]['c_type']."_".$boards[$p]['c_id']."_".$custs[0]['C_NAME']."_".$boards[0]['c_up_code']."_".$j;
							
				$pos++;	
		}

		$cnt = count($maketree);
	}
	
	
	
		$temparray = array();
	
		for ($ii=0;$ii<count($maketree);$ii++)
		{
			$temp = explode("_" , $maketree[$ii]);
			$input_data = $temp[4].".(".$temp[5]."). ".$temp[2].". ".$temp[3]." Lv";;
			$temparray[$ii] = "d.add(".$ii.",".$temp[7].",'".$input_data."','');";	
		}
?>
	<script type="text/javascript">
		<!--

		d = new dTree('d');
		
		<?
			foreach($temparray as $tree){
				echo $tree;
			}
		?>

		document.write(d);

		//-->
	</script>

</div>
</td>
</tr>
</table>
