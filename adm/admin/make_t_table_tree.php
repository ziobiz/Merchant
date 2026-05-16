<?
echo	'<p>&nbsp;</p>';
echo	'<p>&nbsp;</p>';
echo	'<p>&nbsp;</p>';

$sl=0; $sr=$colcount-1; $st=0; $sb=count($cell)-1;
$twidth=(($sr-$sl+1)*56)+200;
		echo '<table calss="custcell" align="center" cellpadding="0"  border=0 cellspacing="0" width="'.(($sr-$sl+1)*56).'">';
		echo "\n";
			for ($j=$st; $j<=$sb; $j++)
			{ 	if($j%2 == 0) {   echo "<tr height=$tr_height>\n"; }else{ echo "<tr height=".($tr_height/2)." >\n"; } 
				for ($i=$sl; $i<=$sr; $i++)
				{	$s="{$cell[$j][$i]}";
						$legtxt=explode("|",$s);

						$gu=$legtxt[0];  
						$myid= $legtxt[1]; 
						$myname= $legtxt[2];
						$vid= $legtxt[3]; 
						$mydate= str_replace("-",".",$legtxt[4]); 
						$grant= $legtxt[5]; 
						$pv= $legtxt[6]; 
						$c_l	=$legtxt[7]; 
						$c_r	=$legtxt[8]; 
						// $pv = $legtxt[9]; 
						$low= $legtxt[10]; 
						$injung= $legtxt[11]; 
						$jjik= $legtxt[12]; 
						$mpv1= number_format($legtxt[10]); 
						$mpv2= number_format($legtxt[11]);
						$month= number_format($legtxt[12]); 

					
						// echo $pv;
						if($pv == ""){
							$pv=0;
						}
						
						
						$bgcolor=grant($grant);
						
//						if ($legtxt[9] == "female") {$t_bg = 'image/fm_occu.jpg';}
//						else $t_bg = 'image/m_occu.jpg';
						
						if ($bgcolor=="#0000ff")	$fcolor="style='color:#FFFFFF'"; else $fcolor="";

						if (($gu=="a") or ($gu=="d") or ($gu=="e")or ($gu=="f")or ($gu=="g")) 
							{
							$change_txt=$cell[$j+1][$i];
							$change_code=explode("|",$change_txt);
							}
					if($s=="") { echo "<td width=56></td>" ;} 
							
						
									

					if(($gu=="x")||($gu=="o")) {	if($j==$st) echo "<td width=70 valign='top' style='font-size:11px;letter-spacing:-1px' onclick=\"explain('$vid','$mydate','$grant','$email','$c_l','$c_r','$low','$injung','$mpv1','$mpv2','$month');\">";
									else	if($gu=="x") echo "<td width=70 valign='top' style='font-size:11px;letter-spacing:-1px' onclick=\"explain('$vid','$mydate','$grant','$email','$c_l','$c_r','$low','$injung','$mpv1','$mpv2','$month');\">";
									else	if($gu=="o") echo "<td width=70 valign='top' onclick=\"explain('$vid','$mydate','$grant','$email','$c_l','$c_r','$low','$injung','$mpv1','$mpv2','$month');\">";
										echo "<table cellpadding='0' style='border:1px $bgcolor solid ;' cellpadding='0' style='font-size:16px;'  width='70' height='50'>";
										echo "<tr height='30'><td bgcolor=$bgcolor $fcolor>$vid</td></tr>";
											echo "<tr><td style='letter-spacing:-1px'>";
											
											echo "$myname<br>".number_format($pv)."</td></tr></table></td>";  
								    }									

					if($gu=="a") { echo "<td width=56 background='image/line1.gif' align='center' valign='bottom'><img src='image/up.gif' border='0' style='cursor:hand;margin-right:12px' onclick=\"code_change('".$change_code[1]."','".$view_lines ."','".$sortfield."')\"></td>" ;}  
					if($gu=="b") { echo "<td width=56 background='image/line0.gif'></td>" ;}  
					if($gu=="c") { echo "<td width=56 background='image/line2.gif'></td>" ;}  
					if($gu=="d") { echo "<td width=56 background='image/line3.gif' align='center' valign='bottom'><img src='image/up.gif' border='0' style='cursor:hand;margin-right:12px' onclick=\"code_change('".$change_code[1]."','".$view_lines ."','".$sortfield."');\"></td>" ;}  
					if($gu=="e") { echo "<td width=56 background='image/line00.gif' valign='bottom'><img src='image/up.gif' border='0' style='cursor:hand;margin-right:12px' onclick=\"code_change('".$change_code[1]."','".$view_lines ."','".$sortfield."');\"></td>" ;}  
					if($gu=="f")  { echo "<td width=56 background='image/line4.gif' valign='bottom'><img src='image/up.gif' border='0' style='cursor:hand;margin-right:12px' onclick=\"code_change('".$change_code[1]."','".$view_lines ."','".$sortfield."')\"></td>" ;} 
					if($gu=="g")  { echo "<td width=56 background='image/line5.gif' valign='bottom'><img src='image/up.gif' border='0' style='cursor:hand;margin-right:12px' onclick=\"code_change('".$change_code[1]."','".$view_lines ."','".$sortfield."')\"></td>" ;} 
					if($gu=="q")  { echo "<td><p>".substr($s,1,100)."</p></td>" ;} 
					echo "\n"; 
				}
				echo "</tr>\n";
			}
echo "</table>";
?>