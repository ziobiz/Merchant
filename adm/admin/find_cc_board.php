<?

		$cc_code = $c_c_code;		
		
		
			while ($cc_code != "" )
			{
				
				$db->get("select * from $member_table where C_CODE='$cc_code'", $check_custs2, $check_custn2);
				$cc_code = $check_custs2[0]['C_C_CODE'];
					
				$db->get("select * from $board_type where c_code='$cc_code' order by idx desc", $board2_upss, $board2_upn);
				// echo "select * from $board_type where c_code='$cc_code' order by idx";
				// echo "<br>";
				if ($board2_upn > 0)
				{	
					$board_up_idx = $board2_upss[0]['idx'];
					break;
				}

				 
					 if ($cc_code == "" || $cc_code == "0") break;		
		} 
		// echo "///";
		// echo $board_up_idx;exit;
		


?>