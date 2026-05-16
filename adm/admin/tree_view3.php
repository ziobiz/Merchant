<?
	Header("Content-Type: text/html; charset=utf-8");		

	include_once( "../lib/basic_class.php") ;
	include_once( "../lib/config.php");
	include_once( "../lib/common.php");


$member_code = $_GET['code'];
$sortfield = 7;
$vid = $_GET['vid'];

$viewLine=15;




function grant($grant){
	switch ($grant){
		case "0":
			$bgcolor="#CDE1E2";
			break;
		case "1":
			$bgcolor="#009900";
			break;
		case "2":
			$bgcolor="#0066FF";
			break;
		case "3":
			$bgcolor="#9933CC";
			break;
		case "4":
			$bgcolor="#9933CC";
			break;
		case "5":
			$bgcolor="#FF3333";
			break;
			default:
			$bgcolor="#CDE1E2";
			break;

		}
	return $bgcolor;
}

?>
	<style>
	td,b,p,font { margin-top:0; margin-bottom:0; line-height:120%; text-align:center }
	.custcell{ text-align:center; font-size:11px;}
	</style>

<script language="javascript">
function backbtn()
{
	history.back(-1);
}
</script>

<table align="center">
<tr><td><font color="#FF0000">*Click the picture to watch if you have more information. <br> *If you press the red arrow you can see the bottom line.</font></td></tr>
<tr><td ><input type="button" value="Back" onclick="backbtn()" style="width:100px"></td></tr>
</table>
<br>
<table border="0" align="center">
<tr>
<td width="10" bgcolor="#CDE1E2">&nbsp;</td><td><?=($jik3_array[0])?></td>
<td width="10" bgcolor="#009900">&nbsp;</td><td><?=($jik3_array[1])?></td>
<td width="10" bgcolor="#0066FF">&nbsp;</td><td><?=($jik3_array[2])?></td>
</tr>
</table>
<?php 
$td_width=80;
$tr_height=50;
$line_cnt=10;
$cell[0][0]="";  $cell[0][1]=""; $cell[1][0]=""; $cell[1][1]=""; $colcount=2;	$rowcount=2;
$iscodechk="n";
$JIK='';
	
if ($member_code != "" && $vid == ""){
	$sql = "select * from $board_type where c_code='$member_code'";

	$db->get($sql, $mys, $myn);	
} else if ($vid != "")
{
	$sql = "select * from $board_type where idx='$vid'";	
	$db->get($sql, $mys, $myn);		
}
		
$pos = 0;		
$db_tree_type = 6;
	
if($myn > 0)
{
	$iscodechk= "y";
	$db_code 		= $mys[0]['idx'];
	$db_id			= $mys[0]['c_id'];
	$db_my_code		= $mys[0]['c_code'];
	$db_c_c_code	= $mys[0]['c_up_code'];
	$db_c_h_code	= $mys[0]['c_up_code'];
	$db_serial		= $mys[0]['idx'];
	$db_cl		= $mys[0]['c_l_acc'];
	$db_cr		= $mys[0]['c_r_acc'];
	
	$dates = explode(" ", $mys[$i]['c_date']);
	$db_date		= $dates[0];
	$db_tree_type	=	substr($db_tree_type,0,7)."*******";


		$db->get("select sum(c_bit) as btotal from $sell_table where c_code='$db_my_code' and c_type2 !='injung' ", $sells3, $selln3);
		$db->get("select * from $member_table where c_code='$db_my_code' ", $custs, $custn);
		
		$db_name	= $custs[0]['C_NAME'];
		$db_pv		= $sells3[0]['btotal'];


		$db_jik = $mys[0]['c_jik2'];

		//echo $db_jik;
		/*
		if ($my_volume >= 5000) $db_jik = 5;
		else if ($my_volume >= 3000) $db_jik = 4;
		else if ($my_volume >= 1000) $db_jik = 3;
		else if ($my_volume >= 500) $db_jik = 2;
		else if ($my_volume >= 300) $db_jik = 1;
		*/

		$country = "kr";

		if ($custs[0]['c_country_num'] == "1")   $country = "us";
		if ($custs[0]['c_country_num'] == "55")	$country = "brazil";
		if ($custs[0]['c_country_num'] == "63")$country = "philippiness";
		if ($custs[0]['c_country_num'] == "65")$country = "Singapore";
		if ($custs[0]['c_country_num'] == "66")$country = "Thailand";
		if ($custs[0]['c_country_num'] == "7")$country = "Russia";
		if ($custs[0]['c_country_num'] == "81")$country = "jp";
		if ($custs[0]['c_country_num'] == "82")$country = "kr";
		if ($custs[0]['c_country_num'] == "84")$country = "vietnam";
		if ($custs[0]['c_country_num'] == "852")$country = "hk";
		if ($custs[0]['c_country_num'] == "855")$country = "Cambodia";
		if ($custs[0]['c_country_num'] == "974")$country = "Qatar";

	$cust[$pos]= array($db_code,$db_name,$db_id,$db_date,$db_jik ,$db_pv,$db_c_c_code,$db_c_h_code,($db_tree_type.$db_serial),0,$db_cl,$db_cr);

	$pos= $pos +1;
	$session_membercode = $db_code ;
	
			

		$cnt = count($cust);
		$check_cnt = 0;
		$grade = 0;
		for ($j=0;$j<$cnt;$j++)
		{
			
			
			$my_idx= $cust[$j][0];
			$leg_step = $cust[$j][9] + 1;
			
			if ($my_idx != "")
			{
			

			$db->get("select * from $board_type where c_up_code='$my_idx' order by c_gu ",$updatas, $updatan);


				for($jj=0;$jj<$updatan;$jj++)
				{
				
					$db_code 		= $updatas[$jj]['idx'];
				
					$db_id			= $updatas[$jj]['c_id'];
					$db_c_c_code	= $updatas[$jj]['c_up_code'];
					$db_c_h_code	= $updatas[$jj]['c_up_code'];
					$db_serial		= $updatas[$jj]['idx'];
					$db_date		= $updatas[$jj]['c_date'];
					$db_tree_type	=	substr($db_tree_type,0,7)."*******";
					$user_code  = $updatas[$jj]['c_code'];
					$db_cl		= $updatas[$jj]['c_l_acc'];
					$db_cr		= $updatas[$jj]['c_r_acc'];

		$db->get("select * from $member_table where c_code='$user_code' ", $custs, $custn);
		
		$db_name	= $custs[0]['C_NAME'];

		$db->get("select sum(c_bit) as btotal from $sell_table where c_code='$user_code'  and c_state1='Active' ", $sells3, $selln3);
	
		$my_volume		= $sells3[0]['btotal'];

		
		$db_pv = $my_volume;
		$db_jik = $updatas[$jj]['c_jik2'];
		//echo $db_jik;
		/*
		if ($my_volume >= 5000) $db_jik = 5;
		else if ($my_volume >= 3000) $db_jik = 4;
		else if ($my_volume >= 1000) $db_jik = 3;
		else if ($my_volume >= 500) $db_jik = 2;
		else if ($my_volume >= 300) $db_jik = 1;
		*/




		$cust[$pos]= array($db_code,$db_name,$db_id,$db_date,$db_jik ,$db_pv,$db_c_c_code,$db_c_h_code,($db_tree_type.$db_serial), $leg_step,$db_cl,$db_cr);
					
		$pos++;	
				}
			}


			$cnt = count($cust);
	
			if ($leg_step == 15) break;
		}


	
if($iscodechk=="n"){echo "<script>alert('do not  history'); </script>";exit;}
if(!$vid) $vid=$session_membercode;

$rcount = $pos;
for ($j=0;$j<$rcount ;$j++)	{	 if($cust[$j][0]==$vid){ 
																
									if($cust[$j][1]=="") $del="o"; else $del="x";
									$custcode=$cust[$j][0];
									$custname=$cust[$j][1];
									$custid=$cust[$j][2];
									$custdate=$cust[$j][3];
									$custgrant=$cust[$j][4];
									$custemail=$cust[$j][5];
									$c_l=$cust[$j][10];
									$c_r=$cust[$j][11];
									
									$cell[0][1]=( $del."|".$custcode."|".$custname."|".$custid."|".$custdate."|".$custgrant."|".$custemail."|".$c_l."|".$c_r);
									FindTree( $custcode, 1);
									break; 
									} 
				
					}



	
	$k=0;
	for($j=($rowcount-1) ;$j>=1;$j--)
	{	
		if(!($j%2 == 0))
		{	for($i=$colcount-1;$i>=0;$i--)
			{	if($cell[($j)][$i]=="d") 
					$k=$i; 
				else if($cell[($j)][$i]=="a") 
					{	ExChangeLines($i, ($j)-1, (int) (($k-$i) / 2) );   
					  	$k= 0;
					} 
				else if(($k>0)&&($cell[($j)][$i]=="")) $cell[($j)][$i]="b";
			}
		}
	}

 include "make_t_table_tree.php";

}


function ExChangeLines($col, $row, $incn)
{  	global $cell;
	for($j=$row;$j>=0;$j--)	{	$cell[$j][$col+$incn]=	$cell[$j][$col];
					$cell[$j][$col]="";
				}
	if($cell[$row+1][$col+$incn]=="b") $cell[$row+1][$col+$incn]="c"; else $cell[$row+1][$col+$incn]="f";
}



function FindTree( $code, $step)
{ 	global $cust;
	global $sortfield;
	global $viewLine;
	global $rcount;
	global $cell;
	global $colcount;
	global $rowcount;
	$nal=0;

	for ($j=0;$j<$rcount ;$j++) { 
		if($cust[$j][$sortfield]==$code)
					{				

									$nal=$nal+1;
									if($nal==1) $str="e";
									if($nal>1)	{	$colcount=$colcount+2;
												for($m=0;$m<$rowcount;$m++){       $cell[$m][$colcount-1]="";  $cell[$m][$colcount-2]="";                    }
												



												for($k=$colcount-1;$k>=0;$k--)	{	$str=$cell[(($step*2)-1)][$k];
																		if($str=="e"){ $cell[(($step*2)-1)][$k]="a"; break; }
																		if($str=="d"){ $cell[(($step*2)-1)][$k]="g"; break; }
																	}
												$str="d";
											}
									if($cust[$j][1]=="") $del="o"; else $del="x";  
																		$custcode=$cust[$j][0];
									$custname=$cust[$j][1];
									$custid=$cust[$j][2];
									$custdate=$cust[$j][3];
									$custgrant=$cust[$j][4];
									$custpv=$cust[$j][5];
									$c_l=$cust[$j][10];
									$c_r=$cust[$j][11];

									// echo $custid."/".$custpv."<br>";
									$cell[$step*2][$colcount-1]=( $del."|".$custcode."|".$custname."|".$custid."|".$custdate."|".$custgrant."|".$custpv."|".$c_l."|".$c_r);

									$cell[$step*2-1][$colcount-1]=$str;
									if ($step<=$viewLine){
									FindTree( $custcode, $step+1);
									}

								            if($rowcount<(($step*2)+1)) {	$rowcount=(($step*2) + 1);
													for($t=0;$t<$colcount;$t++) $cell[$rowcount][$t]="";
												      }
					}
				}

			
}


?>

<div id="explaintext" style="POSITION: absolute;display:block;width:240;height:50;Z-INDEX:3;filter:alpha(opacity=70);"></div>

<script>
function explain(num1,num2,num3,num4,num5,num6)
{
	x = event.x + 10 + document.body.scrollLeft;
	y  = event.y + 10 + document.body.scrollTop;

	if (!num1) num1="&nbsp;";
	if (!num2) num2="&nbsp;";
	if (!num4) num4="&nbsp;";
	if (!num3) num3="&nbsp;";

	
	in_html="<table cellpadding='0' cellspacing='0' BORDER=1 bordercolordark=#FFFFFF bgcolor='#F0F8FF' bordercolor='#3399FF' width='240' style='font-size:12px'>";
	in_html +="<tr><td width='80'>User ID</td><td>"+num1+"</td></tr>";
<!--	in_html +="<tr><td width='80'>User Name</td><td>"+num7+"</td></tr>"; -->
	in_html +="<tr><td width='80'>Date</td><td>"+num2+"</td></tr>";
	<!-- in_html +="<tr><td width='80'>Package</td><td>"+num3+"</td></tr>"; -->
	<!-- in_html +="<tr><td width='80'>Low Count</td><td>"+num5+":"+num6+"</td></tr>"; -->
	in_html +="</table>";
	document.all.explaintext.innerHTML=in_html;
	document.all.explaintext.style.left=x;
	document.all.explaintext.style.top=y;
	document.all.explaintext.style.padding=1;
	document.all.explaintext.style.spacing=2;
	document.all.explaintext.style.background="";
	document.all.explaintext.style.display="block";
}
function code_change(code)
{

	location.href="?vid="+code;
}
</script>