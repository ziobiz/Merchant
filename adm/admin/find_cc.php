<?

		$cc_code = $su_code;		
		
		
			while ($cc_code != "" )
			{
				$db->get("select * from $member_table where C_CODE='$cc_code'", $check_custs2, $check_custn2);
				$cc_code = $check_custs2[0]['C_C_CODE'];
					
				$db->get("select * from $member_table where c_code='$cc_code' order by idx", $board2_upss, $board2_upn);
			
				if ($board2_upss[0]['C_JIK2'] > 0)
				{	
					$pay_jik_code = $cc_code;
					break;
				}

				 
					 if ($cc_code == "" || $cc_code == "0") break;		
		} 


?>