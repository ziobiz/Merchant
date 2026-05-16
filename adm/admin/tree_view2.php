<?php

include "com.php";
?>
<script src="calendar.js"></script>
<?
$member_code = $_GET['code'];
$sortfield = $_GET['sortfield'];
$view_lines = $_GET['line'];


$vid = $_GET['vid'];
if($_GET["type"] == "all" && $vid == ""){
	$db->get("select * from cust_member order by C_SERIAL asc",$rs,$rn);
	$vid = $rs[0]["C_CODE"];
}
if ($vid != "")$member_code = $vid;
// echo $member_code."//".$vid;
if (!$member_code && $vid == "")
{
	echo "<script>alert('Try again!'); </script>";

}




function grant($grant){
	switch ($grant){
		case "1":
			$bgcolor="#2664b6";
			break;
		case "2":
			$bgcolor="#0d1f4b";
			break;
		case "3":
			$bgcolor="#009688";
			break;
		case "4":
			$bgcolor="#cab034";
			break;
		case "5":
			$bgcolor="#FF3333";
			break;
		case "6":
			$bgcolor="#00ec2f";
			break;
			case "7":
				$bgcolor="#ec9000";
				break;
			case "8":
				$bgcolor="#000";
				break;
			case "9":
				$bgcolor="#009688";
				break;

			default:
			$bgcolor="#6b6b6b";
			break;

		}
	return $bgcolor;
}


?>
	<style>
	td,b,p,font { margin-top:0; margin-bottom:0; line-height:120%; text-align:center }
	</style>

<script language="javascript">
function backbtn()
{
	history.back(-1);
}
</script>

    <meta charset="UTF-8" />

<table align="center">
<tr><td><font color="#FF0000">*Click the picture to watch if you have more information. <br> *If you press the red arrow you can see the bottom line.</font></td></tr>
<tr><td ><input type="button" value="Back" onclick="backbtn()" style="width:100px"></td></tr>
</table>

<table align="left" style="width:100%;    text-align: left;">
<tr><td>
	<form name="form" id="form" method="get" style="text-align: left;">
	User Code :  <input type="text" name="code" value="<?=$member_code?>">
	LINE :
	<select name="line" style="padding:5px;">
	<?for($i=1;$i<30;$i++){?>
		<option <?=$view_lines == $i ? " selected " : "" ?> value="<?=$i?>"><?=$i?></option>
	<?}?>
	</select>
	<input type="hidden" name="sortfield" value="6">
	날짜: <input type="text" name="searDate" value="<?=$_REQUEST['searDate']?>" onclick="fnPopUpCalendar(searDate,searDate,'yyyy-mm-dd')" style="width:100px;" readonly="readonly"> 부터 <input type="text" name="searDate2" value="<?=$_REQUEST['searDate2']?>" onclick="fnPopUpCalendar(searDate2,searDate2,'yyyy-mm-dd')" style="width:100px;" readonly="readonly">
	<input type="submit" value="검색">
	</form>
</td></tr>

</table>
<br>
<table border="0" align="center">
<tr>
<td width="10" bgcolor="#6b6b6b">&nbsp;</td><td><?=($jik2_array[0])?></td>
<td width="10" bgcolor="#2664b6">&nbsp;</td><td><?=($jik2_array[1])?></td>
<td width="10" bgcolor="#0d1f4b">&nbsp;</td><td><?=($jik2_array[2])?></td>
<td width="10" bgcolor="#009688">&nbsp;</td><td><?=($jik2_array[3])?></td>
<td width="10" bgcolor="#cab034">&nbsp;</td><td><?=($jik2_array[4])?></td>
<td width="10" bgcolor="#FF3333">&nbsp;</td><td><?=($jik2_array[5])?></td>
<td width="10" bgcolor="#00ec2f">&nbsp;</td><td><?=($jik2_array[6])?></td>
<td width="10" bgcolor="#ec9000">&nbsp;</td><td><?=($jik2_array[7])?></td>

<!-- <td width="10" bgcolor="#9933CC">&nbsp;</td><td><?=($jik_array[3])?></td> -->
<!-- <td width="10" bgcolor="#ff3333">&nbsp;</td><td><?=($jik_array[4])?></td> -->



</tr>
</table>



<?


$sdate=$_REQUEST['searDate'];
$edate=$_REQUEST['searDate2'];

if($sdate!=""){

	$query_date="and c_date between '$sdate 00:00:00' and '$edate 23:59:59'";
}
$td_width=80;
$tr_height=50;

$viewLine=14;

$cell[0][0]="";  $cell[0][1]=""; $cell[1][0]=""; $cell[1][1]=""; $colcount=2;	$rowcount=2;
$iscodechk="n";
$JIK='';



			$db->get("select * from $member_table where c_code='$member_code' order by C_SERIAL", $rs, $rn);

if($rn> 0)
{
			$db_code 		= $rs[0]['C_CODE'];
			$db_name 		=$rs[0]['C_NAME'];// iconv("UTF-8", "EUC-KR", ) ;
			$db_id			= $rs[0]['C_ID'];
//			$db_date		= $rs[0]['C_DATE'];
			$db_c_c_code	= $rs[0]['C_C_CODE'];
			$db_c_h_code	= $rs[0]['C_H_CODE'];

			$db_serial		= $rs[$i]['C_SERIAL'];

			$db_mpv1		= $rs[0]['C_PVM1'];
			$db_mpv2		= $rs[0]['C_PVM2'];
			$db_month		= $rs[0]['C_M_LOW'];
			

			
			


			$db->get("select sum(c_pv) as total,c_date from $sell_table where c_code='$db_code' and c_state1='Active' $query_date and c_state<>'injung'", $sells, $selln);
			//echo "select sum(c_pv) as total,c_date from $sell_table where c_code='$db_code' and c_state1='Active' $query_date and c_state<>'injung'"."<br>";

			$db_pv = $sells[0]['total'];
			$datas  = explode(" ",$sells[0]['c_date']);
			$db_date = $datas[0];

			$db_tree_type	=	substr($db_tree_type,0,7)."*******";



			if ( ($db_code) == ($memberid))
			{
				$session_membercode = $db_code;
				$iscodechk = "y";

			}

			$cust[0]= array($db_code,$db_name,$db_id,$db_date,$db_jik ,$db_pv,$db_c_c_code,$db_c_h_code,($db_tree_type.$db_serial),0,$db_mpv1,$db_mpv2,$db_month);


		$cnt = count($cust);
		$check_cnt = 0;
		$grade = 0;
		$pos = 1;
		for ($j=0;$j<$cnt;$j++)
		{


			$my_idx= $cust[$j][0];
			$leg_step = $cust[$j][9] + 1;


			if ($my_idx != "")
			{

			if ($sortfield == "6")	$db->get("select * from $member_table where C_C_CODE='$my_idx'",$updatas, $updatan);
			else if ($sortfield == "7")	$db->get("select * from $member_table where C_H_CODE='$my_idx' order by C_NAL",$updatas, $updatan);


				for($jj=0;$jj<$updatan;$jj++)
				{

					$db_code 		= $updatas[$jj]['C_CODE'];

					$db_id			= $updatas[$jj]['C_ID'];
					$db_c_c_code	= $updatas[$jj]['C_C_CODE'];
					$db_c_h_code	= $updatas[$jj]['C_H_CODE'];
					$db_serial		= $updatas[$jj]['C_SERIAL'];
					$db_date= $updatas[$jj]['C_DATE'];
					$db_tree_type	=	substr($db_tree_type,0,7)."*******";

					$db_mpv1		= $updatas[$jj]['C_PVM1'];
					$db_mpv2		= $updatas[$jj]['C_PVM2'];
					$db_month		= $updatas[$jj]['C_M_LOW'];

					


					$db->get("select sum(c_pv) as btotal, c_date as date from $sell_table where c_code='$db_code' and c_state1='Active' $query_date and c_state<>'injung'", $sells3, $selln3);

					//echo "select sum(c_pv) as btotal, c_date as date from $sell_table where c_code='$db_code' and c_state1='Active' $query_date and c_state<>'injung'"."<br>";
					$my_volume		= $sells3[0]['btotal'];

			$datas  = explode(" ",$sells3[0]['date']);
			$db_date = $datas[0];

					$db_name	=  $updatas[$jj]['C_NAME'];
					$db_jik 	= $updatas[$jj]['C_JIK2'];



					$cust[$pos]= array($db_code,$db_name,$db_id,$db_date,$db_jik ,$my_volume,$db_c_c_code,$db_c_h_code,($db_tree_type.$db_serial), $leg_step,$db_mpv1,$db_mpv2,$db_month);

					$pos++;
				}
			}


			$cnt = count($cust);

			if ($leg_step == $view_lines) break;
		}



	 $vid=$member_code;


$ccount= 9;
$rcount = $pos;
for ($j=0;$j<$rcount ;$j++)	{	 if($cust[$j][0]==$vid){

									if($cust[$j][1]=="") $del="o"; else $del="x";
									$custcode=$cust[$j][0];
									$custname=$cust[$j][1];
									$custid=$cust[$j][2];
									$custdate=$cust[$j][3];
									$custgrant=$cust[$j][4];
									$custpv=$cust[$j][5];
									$country =$cust[$j][11];
									$mpv1 =$cust[$j][10];
									$mpv2 =$cust[$j][11];
									$month =$cust[$j][12];


									$cell[0][1]=( $del."|".$custcode."|".$custname."|".$custid."|".$custdate."|".$custgrant."|".$custpv."|".$c_l."|".$c_r."|".$country."|".$mpv1."|".$mpv2."|".$month );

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
									$custmpv1 =$cust[$j][10];
									$custmpv2 =$cust[$j][11];
									$custmonth =$cust[$j][12];

									// echo $custid."/".$custpv."<br>";

									$cell[$step*2][$colcount-1]=( $del."|".$custcode."|".$custname."|".$custid."|".$custdate."|".$custgrant."|".$custpv."|".$c_l."|".$c_r."|".$country."|".$custmpv1."|".$custmpv2."|".$custmonth);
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
function sub_table()
{
 // self.close();
 document.getElementById("details").style.display="none";
}



function explain(num1,num2,num3,num4,num5,num6,num7,num8,num9,num10,num11)
{
	x = event.x + 10 + document.body.scrollLeft;
	y  = event.y + 10 + document.body.scrollTop;

	//if (!num1) num1="   Է ";
	//if (!num2) num2="   Է ";
	//if (!num4) num4="   Է ";
	//if (!num3) num3=" ̵  ";

	in_html="<table cellpadding='0' cellspacing='0' BORDER=0 bordercolordark=#FFFFFF bgcolor='#F0F8FF' bordercolor='#3399FF' width='240' style='font-size:12px' id='details'>";
	in_html +="<tr><td width='80' height='30'>회원ID</td><td>"+num1+"</td></tr>";
	in_html +="<tr><td width='80' height='30'>등록일</td><td>"+num2+"</td></tr>";
	in_html +="<tr><td width='80' height='30'>이번달</td><td>"+num9+"</td></tr>";
	in_html +="<tr><td width='80' height='30'>전달</td><td>"+num10+"</td></tr>";
	in_html +="<tr><td width='80' height='30'>전달실적</td><td>"+num11+"</td></tr>";
	in_html +="<tr><td width='80' height='35'></td><td><input type='button' value='Close' onclick='sub_table()'></td></tr>";
	in_html +="</table>";
	document.all.explaintext.innerHTML=in_html;
	document.all.explaintext.style.left=x;
	document.all.explaintext.style.top=y;
	document.all.explaintext.style.padding=1;
	document.all.explaintext.style.spacing=2;
	document.all.explaintext.style.background="";
	document.all.explaintext.style.display="block";
}
function code_change(code,line,field)
{
location.href="?vid="+code+"&line="+line+"&sortfield="+field;
}
</script>
