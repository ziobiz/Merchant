
    <?
		$db->get("select sum(c_cash) as total from money_upgrade", $moneys, $moneyn);
		$db->get("select sum(c_cash) as total from money_upgrade where c_type='injung'", $moneys2, $moneyn2);
		$db->get("select sum(sil) as total from su", $sus, $sun);
		
/*						$db->get("select sum(sil) as total from su where   title_2='CB' ", $sus1, $sun1);
						$db->get("select sum(sil) as total from su where   title_2='DB' ", $sus2, $sun2);
						$db->get("select sum(sil) as total from su where  title_2='SB' ", $sus3, $sun3);
						$db->get("select sum(sil) as total from su where title_2='RANK' ", $sus4, $sun4);
						
						$db->get("select sum(sil) as total from su where  title_2='MB'  ", $sus5, $sun5);
						$db->get("select sum(sil) as total from su where title_2='MB2' ", $sus6, $sun6);
						$db->get("select sum(sil) as total from su where  title_2='MB3' ", $sus7, $sun7);
						$db->get("select sum(sil) as total from su where  title_2='MB4'  ", $sus8, $sun8);
	*/	

	
		
		$per = $sus[0][total] * 100 / ($moneys[0][total]-$moneys2[0][total]); 
		
		$per = round($per,2);
		
		/*
		$su1 = round($sus1[0][total],1);
		$su2 = round($sus2[0][total],1);
		$su3 = round($sus3[0][total],1);
		$su4 = round($sus4[0][total],1);

		$su1_per =  $su1* 100 / $moneys[0][total]; 
		$su2_per = $su2 * 100 / $moneys[0][total]; 
		$su3_per = $su3* 100 / $moneys[0][total]; 
		$su4_per = $su4 * 100 / $moneys[0][total]; 
		
		$su1_per = round($su1_per, 2);
		$su2_per = round($su2_per, 2);
		$su3_per = round($su3_per, 2);
		$su4_per = round($su4_per, 2);
	
		$su5_per = round($matching,1) * 100 / $moneys[0][total]; 
		$su5_per = round($su5_per ,1);
		$db->get("select sum(sil) as total from su where  title_2='GCB1'  ",$gsus1, $gsun1);
		$db->get("select sum(sil) as total from su where   title_2='GDB1'  ",$gsus2, $gsun2);
		$db->get("select sum(sil) as total from su where   title_2='GSB1'  ",$gsus3, $gsun3);
		$db->get("select sum(sil) as total from su where   title_2='GRANK1'  ",$gsus4, $gsun4);
		
		$db->get("select sum(sil) as total from su where   title_2='GMB' and title_4='GST1'  ",$gsus5, $gsun5);
		$db->get("select sum(sil) as total from su where   title_2='GMB2' and title_4='GST1'  ",$gsus6, $gsun6);
		$db->get("select sum(sil) as total from su where   title_2='GMB3' and title_4='GST1'  ",$gsus7, $gsun7);
		$db->get("select sum(sil) as total from su where   title_2='GMB4' and title_4='GST1'  ",$gsus8, $gsun8);
		
		// 글로벌 2St
		$db->get("select sum(sil) as total from su where   title_2='GCB2'  ",$g2sus1, $g2sun1);
		$db->get("select sum(sil) as total from su where   title_2='GDB2'  ",$g2sus2, $g2sun2);
		$db->get("select sum(sil) as total from su where   title_2='GSB2'  ",$g2sus3, $g2sun3);
		$db->get("select sum(sil) as total from su where   title_2='GRANK2'  ",$g2sus4, $g2sun4);
		
		$db->get("select sum(sil) as total from su where   title_2='GMB' and title_4='GST2'  ",$g2sus5, $g2sun5);
		$db->get("select sum(sil) as total from su where   title_2='GMB2' and title_4='GST2'  ",$g2sus6, $g2sun6);
		$db->get("select sum(sil) as total from su where   title_2='GMB3' and title_4='GST2'  ",$g2sus7, $g2sun7);
		$db->get("select sum(sil) as total from su where   title_2='GMB4' and title_4='GST2'  ",$g2sus8, $g2sun8);
		
		
		// 글로벌 3St
		$db->get("select sum(sil) as total from su where   title_2='GCB3'  ",$g3sus1, $g3sun1);
		$db->get("select sum(sil) as total from su where   title_2='GDB3'  ",$g3sus2, $g3sun2);
		$db->get("select sum(sil) as total from su where   title_2='GSB3'  ",$g3sus3, $g3sun3);
		$db->get("select sum(sil) as total from su where   title_2='GRANK3'  ",$g3sus4, $g3sun4);
		
		$db->get("select sum(sil) as total from su where   title_2='GMB' and title_4='GST3'  ",$g3sus5, $g3sun5);
		$db->get("select sum(sil) as total from su where   title_2='GMB2' and title_4='GST3'  ",$g3sus6, $g3sun6);
		$db->get("select sum(sil) as total from su where   title_2='GMB3' and title_4='GST3'  ",$g3sus7, $g3sun7);
		$db->get("select sum(sil) as total from su where   title_2='GMB4' and title_4='GST3'  ",$g3sus8, $g3sun8);
						

		$global_1st =  $gsus1[0][total] + $gsus2[0][total] + $gsus3[0][total] + $gsus4[0][total]+ $gsus5[0][total]+ $gsus6[0][total]+ $gsus7[0][total]+ $gsus8[0][total];
		$global_2st =  $g2sus1[0][total] + $g2sus2[0][total] + $g2sus3[0][total] + $g2sus4[0][total]+ $g2sus5[0][total]+ $g2sus6[0][total]+ $g2sus7[0][total]+ $g2sus8[0][total];
		$global_3st =  $g3sus1[0][total] + $g3sus2[0][total] + $g3sus3[0][total] + $g3sus4[0][total]+ $g3sus5[0][total]+ $g3sus6[0][total]+ $g3sus7[0][total]+ $g3sus8[0][total];
		
		
		$gper1 = ($global_1st) * 100 / $moneys[0][total]; 
		$gper2 = ($global_2st) * 100 / $moneys[0][total]; 
		$gper3 = ($global_3st) * 100 / $moneys[0][total]; 
		
		
		$gper1 = round($gper1, 1);	
		$gper2 = round($gper2, 1);	
		$gper3 = round($gper3, 1);	
		
		*/
	?><div class="block full">
    <table border="0" cellpadding="0" width="500">
    <tr><td class="adcon" width="200"> 총매출</td><td>&nbsp; <?=number_format($moneys[0][total])?></td></tr>
    <tr><td height="1" colspan="2" bgcolor="#999999"></td></tr>
    <tr><td class="adcon" width="200"> 인정매출</td><td>&nbsp; <?=number_format($moneys2[0][total])?></td></tr>
    <tr><td height="1" colspan="2" bgcolor="#999999"></td></tr>
    <tr><td class="adcon" width="200"> 실매출</td><td>&nbsp; <?=number_format($moneys[0][total]-$moneys2[0][total])?></td></tr>
    <tr><td height="1" colspan="2" bgcolor="#999999"></td></tr>

    <tr><td class="adcon" width="200"> 지급된 총수당</td><td>&nbsp;<?=number_format($sus[0][total])?> &nbsp; (<?=$per?>) %</td></tr>
    <tr><td height="1" colspan="2" bgcolor="#999999"></td></tr>

    
    </table>            
    <?
	?>
