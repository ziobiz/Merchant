
<script language="javascript">

function trx_out()
{
	var  frm = document.idchange;

	if (frm.trx_addr.value == "")
	{
		alert("출금할 주소를 입력하세요");
	}
	else if (frm.trx_amount.value == "")
	{
		alert("출금할 trx 수량을 입력하세요");
	}
	else if (frm.trx_pass.value == "")
	{
		alert("관리자 비빌번호");
	}
	else
	{
		if(!confirm("정말 출금하시겠습니까? 출금전 지갑주소를 다시 확인해주세요")){
			return false;
		}
		frm.action ="trx_out.php";
		frm.submit();
	}
}

function eth_out()
{
	var  frm = document.idchange;


	if (frm.eth_addr.value == "")
	{
		alert("출금할 주소를 입력하세요");
	}
	else if (frm.eth_amount.value == "")
	{
		alert("출금할 수량을 입력하세요");
	}
	else if (frm.eth_pass.value == "")
	{
		alert("관리자 비빌번호");
	}
	else
	{
		if(!confirm("정말 출금하시겠습니까? 출금전 지갑주소를 다시 확인해주세요")){
			return false;
		}
		frm.action ="eth_out.php";
		frm.submit();
	}
}


function ct_out()
{
	var  frm = document.idchange;

	if (frm.ct_addr.value == "")
	{
		alert("출금할 주소를 입력하세요");
	}
	else if (frm.ct_amount.value == "")
	{
		alert("출금할 ct 수량을 입력하세요");
	}
	else if (frm.ct_pass.value == "")
	{
		alert("관리자 비빌번호");
	}
	else
	{
		if(!confirm("정말 출금하시겠습니까? 출금전 지갑주소를 다시 확인해주세요")){
			return false;
		}
		frm.action ="ct_out.php";
		frm.submit();
	}
}


function ethurl()
{
	var  frm = document.idchange;


	frm.action ="?menu=4&sub_menu=3";
	frm.submit();

}

function saveid()
{
	var  frm = document.idchange;


	frm.action ="su_update.php";
	frm.submit();

}
</script>




<?




$db->get("select * from $su_list", $infos, $infon);
$adminid = $_SESSION["adminid"];


$db->get("select * from $su_list", $infos, $infon);

$gas=$infos[0]['c_gas'];




?>

<form method="post" name="idchange">

<div class="block full">

<table id="ecom-products" class="table table-bordered table-striped table-vcenter">

	<!-- <tr>
        <td width="15%" class="admiddle1" >ETH Price </td>
        <td width="85%"><input type="text" name="c_price" value="<?=$infos[0]['c_price']?>"><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr> -->
	<!-- <tr>
        <td width="15%" class="admiddle1" >BTC Price </td>
        <td width="85%"><input type="text" name="c_bprice" value="<?=$infos[0]['c_bprice']?>"><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr> -->
	<tr>
        <td width="15%" class="admiddle1" >본사 수수료 </td>
        <td width="85%"><input type="text" name="c_bfee" value="<?=$infos[0]['c_bfee']?>" size=40><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >총판 수수료 </td>
        <td width="85%"><input type="text" name="c_cfee" value="<?=$infos[0]['c_cfee']?>" size=40><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >지사 수수료 </td>
        <td width="85%"><input type="text" name="c_jfee" value="<?=$infos[0]['c_jfee']?>" size=40><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >대리점 수수료 </td>
        <td width="85%"><input type="text" name="c_dfee" value="<?=$infos[0]['c_dfee']?>" size=40><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >가맹점 수수료 </td>
        <td width="85%"><input type="text" name="c_gfee" value="<?=$infos[0]['c_gfee']?>" size=40><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>

	<tr>
        <td width="15%" class="admiddle1" >이체 수수료 </td>
        <td width="85%"><input type="text" name="c_sendfee" value="<?=$infos[0]['c_sendfee']?>" size=40><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >(A) 대리점 승인완료시 URL </td>
        <td width="85%"><input type="text" name="c_durl" value="<?=$infos[0]['c_durl']?>" size=100 ><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >(A) 가맹점 승인완료시 URL</td>
        <td width="85%"><input type="text" name="c_gurl" value="<?=$infos[0]['c_gurl']?>" size=100><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:poin size=100ter" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >(B) 대리점 승인완료시 URL </td>
        <td width="85%"><input type="text" name="c_durlb" value="<?=$infos[0]['c_durlb']?>" size=100 ><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >(B) 가맹점 승인완료시 URL</td>
        <td width="85%"><input type="text" name="c_gurlb" value="<?=$infos[0]['c_gurlb']?>" size=100 ><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >(C) 대리점 승인완료시 URL </td>
        <td width="85%"><input type="text" name="c_durlc" value="<?=$infos[0]['c_durlc']?>" size=100 ><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >(C) 가맹점 승인완료시 URL</td>
        <td width="85%"><input type="text" name="c_gurlc" value="<?=$infos[0]['c_gurlc']?>" size=100 ><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >이메일 주소</td>
        <td width="85%"><input type="text" name="c_email1" value="<?=$infos[0]['c_email1']?>" size="100" ><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >이메일 주소</td>
        <td width="85%"><input type="text" name="c_email2" value="<?=$infos[0]['c_email2']?>" size="100" ><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >이메일 주소</td>
        <td width="85%"><input type="text" name="c_email3" value="<?=$infos[0]['c_email3']?>" size="100" ><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<tr>
        <td width="15%" class="admiddle1" >관리자 연락처</td>
        <td width="85%"><input type="text" name="c_admintel" value="<?=$infos[0]['c_admintel']?>" ><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr>
	<!-- <tr>
        <td width="15%" class="admiddle1" >소비자몰 회사 은행 </td>
        <td width="85%"><input type="text" name="su_bank" value="<?=$infos[0]['su_bank']?>" size=40><input type="button" name="pradd" value="업데이트" style="height:25px; width:100px; color:#FFFFFF; background-color:#6699CC;cursor:pointer" onclick="saveid()"></td>
		</td>
    </tr> -->




</table>

</form>


