/*트림*/
var TRIM_PATTERN = /(^\s*)|(\s*$)/g; // 내용의 값을 빈공백을 trim하기 위한것(앞/뒤)

String.prototype.trim = function()
{
	return this.replace(TRIM_PATTERN, "");
};

String.prototype.IsNumber = function()
{
	return this.replace(/[^0-9]/gi,"");
}


/*이미지 창 띄우기*/
function imgUp(ihid,idiv,iidx,iwid,ihei,cwid,chei,iroot)
{
	var url = "?ihid="+ihid+"&idiv="+idiv+"&iidx="+iidx+"&iwid="+iwid+"&ihei="+ihei+"&cwid="+cwid+"&chei="+chei+"&iroot="+iroot;
	window.open("/img_upload.php"+url,"","top=100,left=100,width=600,height=700");
}
function popupWindow(url,width,height,top,left)
{
	var oOption = "width="+width+",height="+height+",top="+top+",left="+left+"location=no,toolbar=no,menubar=no";
	window.open(url,'',oOption);
}
/*플래쉬*/
function flash(source,width,height)
{
	document.write('<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="'+width+'" height="'+height+'">      <param name="movie" value="' + source + '"><param name="quality" value="high"><param name="wmode" value="transparent"><embed src="' + source + '" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="' + width + '" height="' + height + '"></embed></object>');
}/*
function commas(str)//콤마찍기
{
	var reg = /(^[+-]?\d+)(\d{3})/;
	str += '';
	while(reg.test(str))
	{
		str = str.replace(reg,'$1'+ ',' + '$2');
	}
	return str;
}*/
function checkForm(etype,ename,alertText)
{
	for (i=0; i<document.forms[0].elements.length; i++)
	{
		ele = document.forms[0].elements[i];
		if ((ele.type == etype) && (ele.name == ename) && (ele.checked == true)) return true;
	}
	alert (alertText);
	return false;
}
function versionCheck(evnt)
{
	if(evnt.stopPropagation)
	{
		return "NS";
	}
	else
	{
		return "IE";
	}
}
/*이메일체크*/
function checkMail(str)
{
	var pattern = /^[0-9a-zA-Z]([-_\.]?[0-9a-zA-Z])*@[0-9a-zA-Z]([-_\.]?[0-9a-zA-Z])*\.[a-zA-Z]{2,3}$/i
	return pattern.test(str);
}
/*숫자체크--숫자시 false 문자시 true*/
function chkNumbering(str)
{
	var pattern =/[^0-9]/gi;
	return pattern.test(str);
}
function chkChar(str)
{
	var pattern =/[^a-zA-Z]/gi;
	return pattern.test(str);
}

//spacial char
function chkSpacial(str)
{
	var pattern = /\W|\s/g;
	return pattern.test(str)
}
//attachEvent, addEventLisener;
function addEvent(obj,ent,func)
{
	ie_ns();
	if(browser == "ie")
	{
		ent = ent.replace("","on");
		obj.attachEvent(ent,func);
	}
	else
	{
		obj.addEventLisener(ent,func,false);
	}
}//detachEvent, removeEventLisener;
function delEvent(obj,ent,func)
{
	ie_ns();
	if(browser == "ie")
	{
		ent = ent.replace("","on");
		obj.detachEvent(ent,func);
	}
	else
	{
		obj.removeEventLisener(ent,func,false);
	}
}

var browser = null;

function ie_ns()
{
	return browser = (navigator.userAgent.indexOf('MSIE') != -1) ? "ie" : "ns";
}

function setPng24(obj)
{
	obj.width=obj.height=1;
	obj.className=obj.className.replace(/\bpng24\b/i,'');
	obj.style.filter =
	"progid:DXImageTransform.Microsoft.AlphaImageLoader(src='"+ obj.src +"',sizingMethod='image');"
	obj.src='';
	return '';
}
//구글 번역기

var member_type = '';
function check_spon(type){

   var frm  = document.join_form;

	member_type = type;
	if (frm.c_username.value != "" && type == "c")
	{
	   var ul = "check_spon.php?id="+frm.c_username.value+"&type="+type;
	//    member_type = type;
	   load(ul);
	}
	if (type == "h")
	{

	   var ul = "check_spon.php?id="+frm.h_username.value+"&type="+type;
	//    member_type = type;
	   load(ul);
	}
}
function check_spon_s(type){

	var frm  = document.sellfrm;
	member_type=type;
	 if(type == "c" && frm.c_username.value != ""){
		 var ul = "check_spon.php?id="+frm.c_username.value+"&type="+type;
		 member_type = type;
		 load_s(ul);
	 }else{
		 var ul = "check_spon.php?id="+frm.h_username.value+"&type="+type;
		 member_type = type;
		 load_s(ul);
	 }

 }
function load(url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = viewMessage;
     httpRequest.send(null);
}
function load_s(url){
	httpRequest = getXMLHttpRequest();
	httpRequest.open("GET", url, true);
	httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
	httpRequest.onreadystatechange = viewMessage_s;
	httpRequest.send(null);
}

function viewMessage_s(e){

	var frm = document.sellfrm;
	if(httpRequest.readyState == 4)
   {
		  if(httpRequest.status == 200)
		  {
//                 alert(httpRequest.responseText);
				   if(member_type == "c"){
						 if(httpRequest.responseText == 0)
					   {
								  frm.c_username.value = "";
								  frm.cidflag.value = "n";
								  frm.confirm_cid.value = "";
								  frm.sponsearchc.value= "";

								  frm.c_username.focus();

						 }

						 else{
							   frm.confirm_cid.value = frm.c_username.value;
							   frm.cidflag.value = "y";
							  frm.sponsearchc.value= httpRequest.responseText;
						 }
					   }else{
						   if(httpRequest.responseText == 0)
						   {
									  frm.h_username.value = "";
									  frm.cidflag.value = "n";
									  frm.confirm_cid.value = "";
									  frm.sponsearchch.value= "";

									  frm.h_username.focus();

							 }

							 else{
								   frm.confirm_cid.value = frm.h_username.value;
								   frm.cidflag.value = "y";
								  frm.sponsearchch.value= httpRequest.responseText;
							 }
					   }

		  }
		  else
		 {
				  alert("Unavailable : "+httpRequest.status);
		  }
	}
}

function viewMessage(){
	 var frm = document.join_form;
     if(httpRequest.readyState == 4)
	{
           if(httpRequest.status == 200)
		   {
//                 alert(httpRequest.responseText);

					if(member_type == "h"){

						if(httpRequest.responseText == 0)
						{
								   frm.h_username.value = "";
								   frm.cidflag.value = "n";
								   frm.confirm_cid.value = "";
								   frm.sponsearchc.value= "";

								   frm.h_username.focus();

						  }

						  else{
								frm.confirm_cid.value = frm.h_username.value;
								frm.cidflag.value = "y";
							   frm.sponsearchch.value= httpRequest.responseText;
						  }
					}else{
						if(httpRequest.responseText == 0)
						{
								   frm.c_username.value = "";
								   frm.cidflag.value = "n";
								   frm.confirm_cid.value = "";
								   frm.sponsearchc.value= "";

								   frm.c_username.focus();

						  }

						  else{
								frm.confirm_cid.value = frm.c_username.value;
								frm.cidflag.value = "y";
							   frm.sponsearchc.value= httpRequest.responseText;
						  }
					}


           }
		   else
		  {
                   alert("Unavailable : "+httpRequest.status);
           }
     }
}


function getXMLHttpRequest(){
     if(window.ActiveXObject){
        try{
                return new ActiveXObject("Msxml2.XMLHTTP");
        }catch(e){
                try{
                        return new ActiveXObject("Microsoft.XMLHTTP");
                }catch(e1){
                        return(null);
                }
        }
     }else if(window.XMLHttpRequest){
           return new XMLHttpRequest();
     }else{
           return null;
     }
}

function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
}

function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_swapImage() { //v3.0
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}

function check_id()
{
	var frm = document.join_form;




	if (frm.s_username.value != "")
	{
			var url = "check_id.php?uid="+frm.s_username.value;

			idload(url);
	}
}

function idload(_url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = check_id_xml_ok;
     httpRequest.send(null);
}


function check_id_xml_ok()
{
	var frm = document.join_form;

	if(httpRequest.readyState == 4)
	{
		if(httpRequest.status == 200)
		{
//			alert(httpRequest.responseText);
			if(httpRequest.responseText == 1)
			{
				frm.s_username.value = "";
				frm.userid_confrom.value = "n";
				alert("do not used.");
				frm.s_username.focus();

			}
			else
			{
				alert("in used.");
				frm.userid_confrom.value = "y";

			}
		}
	}
}

function check_office(){

	var frm = document.join_form;

	if (frm.office.value == ""){
		alert('Enter Backoffice Name');
		return false;
	}
	if (!checkchar(frm.office.value))
	{
		frm.office.value = "";
		alert("Must have at least 5-12 characters");
		return false;
	}

			var url = "check_office.php?uid="+frm.office.value;
			idload_office(url);

}

function idload_office(_url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = check_office_xml_ok;
     httpRequest.send(null);
}
function check_office_xml_ok()
{
	var frm = document.join_form;

	if(httpRequest.readyState == 4)
	{
		if(httpRequest.status == 200)
		{
//			alert(httpRequest.responseText);
			if(httpRequest.responseText == 1)
			{
				frm.officeflag.value = "y";
				frm.url.value = frm.office.value;
				document.getElementById('officname').innerHTML = "<span><img src='image/accept.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>Verified!   </b></font></span>";
			}
			else
			{
				frm.office.value = "";
				frm.officeflag.value = "n";
				document.getElementById('officname').innerHTML = "<img src='image/delete.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'> <span class='warning'>Your display name is already in use. Please select a new one.</span>";
				frm.s_username.focus();
			}
		}
	}
}



function check_pw(tb){
	var frm  = document.join_form;
	var id   = null;
	var td = null;

	id   = frm.s_password;
	td   = "s_pwtd";


	if(byteCheck(id.value) > 0){
		if(wrestTrim(id).length < 5 )
		{
			document.getElementById(td).innerHTML = "<div><span class='datum'><font color='#FF3300'>*</font> Must have at least 5 characters.</span></div>";
		id.value = "";
			//id.focus();
			check_cpw(tb);
			return;
		}
		else if(byteCheck(id.value) < 5 ){
			document.getElementById(td).innerHTML = "<div><span class='datum'><font color='#FF3300'>*</font> Must have at least 5 characters.</span></div>";
			id.value = "";
			//id.focus();
			check_cpw(tb);
			return;
		}
		else if(wrestAlphaNumeric(id) == "f"){
			document.getElementById(td).innerHTML = "<div><span class='datum'><font color='#FF3300'>*</font> Letters or numbers only. 5-12 characters. No symbol, space or punctuation. Case sensitive.</span></div>";
			id.value = "";
			//id.focus();
			check_cpw(tb);
		return;
	}
		else
		{
			document.getElementById(td).innerHTML = "<div><span class='table_content'><img src='../../images/accept.gif' width='20' height='18' border='0' /><img src='../../images/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>Available!  </b></font></span></div>";
		}
	}
}

function check_cpw(tb){
	var frm  = document.join_form;
	var id   = null;
	var cid   = null;
	var td = null;
	cid   = frm.s_password_verify.value;
	td   = "s_cpwtd";
	id   = frm.s_password.value;


	if(byteCheck(cid) > 0){
	if(cid == id){
			document.getElementById(td).innerHTML = "<div><span class='table_content'><img src='../../images/accept.gif' width='20' height='18' border='0' /><img src='../../images/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>Acceptable!  </b></font></span></div>";
		}
		else
		{
			document.getElementById(td).innerHTML = "<div><span class='datum'><font color='#FF3300'>*</font> Passwords do not match</span></div>";
			cid = "";
			check_pw(tb);
			//id.focus();
			return;
		}
	}
}


function byteCheck(code){
 //바이트수에 따른 입력
var code_byte = 0;
    for (var inx = 0; inx < code.length; inx++) {
        var oneChar = escape(code.charAt(inx));
        if ( oneChar.length == 1 ) {
            code_byte ++;
        } else if (oneChar.indexOf("%u") != -1) {
           code_byte += 2;
        } else if (oneChar.indexOf("%") != -1) {
            code_byte += oneChar.length/3;
        }
    }
    return code_byte;
}


function wrestTrim(fld)
{
    var pattern = /(^\s*)|(\s*$)/g; // \s 공백 문자
    fld.value = fld.value.replace(pattern, "");
    return fld.value;
}

function wrestAlphaNumeric(fld)
{
	var wrestFld = null;
	if (!wrestTrim(fld)) return;
	var pattern = /(^[a-zA-Z0-9]+$)/;
	if (!pattern.test(fld.value))
	{
	   if (wrestFld == null)
	   {
	       //wrestMsg = wrestItemname(fld) + " : 영문 또는 숫자가 아닙니다.\n";
	       //wrestFld = fld;
	       return "f";
	   }
	}
}

function validateJoin()
{
	var frm = document.join_form;

	if (frm.input_cash.value =="")
	{
		alert('Enter Product');
		frm.su.focus();
	}
	else if (frm.c_username.value == "" )
	{
		alert('Enter Sponsor ID');
	}
	else if ( frm.h_username.value == "")
	{
		alert('Enter Manager ID');
	}
	else if (frm.firstname.value == "" || frm.lastname.value == "")
	{
		alert('Enter Firstname or Last Name');
		frm.firstname.focus();
	}
	else if (wrestTrim(frm.s_username).length < 4)
	{
		alert('Must Have at leat 4 characters');
		frm.su.focus();
	}
	else if (frm.money_total.value == 0 || frm.money_total.value == "")
	{
		alert('Not enough money');
		frm.su.focus();
	}
	else if (frm.userid_confrom.value == "n")
	{
		alert('Enter Availability Userid');
		frm.su.focus();
	}
	else if (frm.confirm_cid.value == "")
	{
		alert('Enter Sponsor ID');
		frm.c_username.focus();
	}
	else if (frm.confirm_hid.value == "")
	{
		alert('Enter Manager ID');
		frm.h_username.focus();
	}
	else if (frm.s_password.value == "")
	{
		alert('Enter Password');
		frm.s_password.focus();
	}
	else if (frm.s_password.value !=  frm.s_password_verify.value)
	{
		alert('Enter Verify Password');
		frm.s_password.focus();
	}
	else if (frm.jisa.value == "")
	{
		alert('Enter Branch');
		frm.su.focus();
	}
	else
	{
		frm.submit();
	}
}

function CheckBtn_req(req_type)
{
	var frm = document.payout_form;

	if (req_type == "m")
	{
		frm.type.value = "m";
		frm.fee.value = 0;
		document.getElementById("mail").style.display="";
		document.getElementById("wire").style.display="none";
		document.getElementById("card").style.display="none";
	}
	else if (req_type == "w")
	{
		frm.type.value = "w";
		frm.fee.value = 20;
		document.getElementById("mail").style.display="none";
		document.getElementById("wire").style.display="";
		document.getElementById("card").style.display="none";
	}
	else if (req_type == "c")
	{
		frm.type.value = "c";
		frm.fee.value = 5;
		document.getElementById("mail").style.display="none";
		document.getElementById("wire").style.display="none";
		document.getElementById("card").style.display="";

	}
}

var opt;
function check_id_trans(_opt){

	var frm  = document.w_manage_form;
	var id   = null;
	var sh_id = null;
	opt = "trans";

	if(_opt=="s")				id   = frm.s_username;
	if(_opt=="s")				sh_id = "sidsearch";


  if(id.value.replace(/(^\s*)|(\s*$)/g,"") == ""){

       alert("Please Enter username");

       document.getElementById(sh_id).innerHTML = "<div></div>";

       return;

   }

	if((id.value.replace(/(^\s*)|(\s*$)/g,"") != "" ) || (id.value.replace(/(^\s*)|(\s*$)/g,"") != ""))
		{
			if(wrestAlphaNumeric(id) == "f"){
				 alert("Only letters and numbers are allowed.");
				 id.value = "";
				 document.getElementById(sh_id).innerHTML = "<div></div>";
				 id.focus();
				 return;
			}
			if(byteCheck(id.value) < 4 ){
				 alert("Must have at least 5 characters ");
				 id.value = "";
				 document.getElementById(sh_id).innerHTML = "<div></div>";
				 id.focus();
				 return;
			}
		if(id.value.search(/\W|\s/g) > -1){
			   alert("Only letters and numbers are allowed.");
			   id.value = "";
			   document.getElementById(sh_id).innerHTML = "<div></div>";
			   id.focus();
			   return;
			}
  }

   var ul = "check_id.php?uid="+id.value+"&opt="+opt;
   idload_trans(ul);
}



function idload_trans(_url){

     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = viewMessageId_trans;
     httpRequest.send(null);
}

function viewMessageId_trans()
{
        var frm = document.w_manage_form;

		if(httpRequest.readyState == 4){
          if(httpRequest.status == 200)
			  {
//						alert(httpRequest.responseText);
                  if( httpRequest.responseText == 0)
					  {

							frm.id_check.value ="0";
                        	frm.s_username.value = "";
                        document.getElementById('sidsearch').innerHTML = "<div><span class='table_content'><img src='../../images/delete.gif' width=20 height=18 border=0 /><img src='../../images/white_spacer.gif' width=5 height=2 border=0 /><font color='#CC0000'><b>Not Valid! </b></font></span></div>";
	                        frm.s_username.focus();
                  }
				  else
				{
						frm.id_check.value ="1";
                       	 document.getElementById('sidsearch').innerHTML = "<div><span class='table_content'><img src='../../images/accept.gif' width='20' height='18' border='0' /><img src='../../images/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>Available!  </b></font></span></div>";

                  }

           }
		   else
		  {

                   alert("Unavailable : "+httpRequest.status);

           }

     }

}

function requestcheck(type)
{
	var form = document.payout_form;

	var cash = 0;

	if (form.real_cash.value <= 30  )
	{
		alert('No fund available to payout');
		return;
	}

	if (type == 1)
	{
		cash = form.real_cash.value - form.amount.value;
		if (cash < 0){alert('No fund available to payout');form.amount.focus();form.amount.value = "";}
		else if (form.b_cust.value == ""){alert('Enter Recipient`s Name');form.name.focus();}
		else if (form.addr.value == ""){alert('Enter Address');form.addr.focus();}
		else if (form.city.value == ""){alert('Enter City');form.city.focus();}
		else if (form.state.value == ""){alert('Enter State');form.state.focus();}
		else if (form.zip.value == ""){alert('Enter ZIP');form.zip.focus();}
		else if (form.country.value == ""){alert('Enter Country');form.country.focus();}
		else if (form.amount.value ==""){alert('Enter Amount');form.amount.focus();}
		else{form.submit();}
	}
	else if (type == 2)
	{

		cash = form.real_cash.value - form.amount.value - form.fee.value;

		if (cash < 0){alert('No fund available to payout');form.amount.focus(); form.amount.value = "";}
		else if (form.holder.value == ""){alert('Enter Holder name of financial institution');form.holder.focus();}
		else if (form.branch.value == ""){alert('Enter Branch');form.branch.focus();}
		else if (form.br_addr.value == ""){alert('Enter Branch Address');form.br_addr.focus();}
//		else if (form.state2.value == ""){alert('Enter State');form.state2.focus();}
		else if (form.swift.value == ""){alert('Enter Swift Code');form.swift.focus();}
		else if (form.holder.value == ""){alert('Enter Account holder');form.holder.focus();}
		else if (form.acc_no.value == ""){alert('Enter Bank Account Number');form.account.focus();}
		else if (form.routing.value == ""){alert('Enter Bank Routing Number');form.routing.focus();}
		else if (form.amount.value ==""){alert('Enter Amount');form.amount.focus();}
		else{form.submit();}
	}
	else if (type == 3)
	{
		cash = form.real_cash.value - form.amount.value - form.fee.value;
		if (cash < 0){alert('No fund available to payout');form.amount_c.focus(); form.amount.value = "";}
		else if (form.c_c_num.value != form.c_num.value)
		{
			alert('Enter Confirm cash Card Number');
			form.c_c_num.focus();
		}
		else if (form.c_num.value == "")
		{
			alert('Enter Card Number');
			form.c_num.focus();
		}
		else if (form.c_c_num.value == ""){alert('Enter Confirm cash Card Number');form.branch2.focus();}
		else if (form.amount.value ==""){alert('Enter Amount');form.amount.focus();}
		else{form.submit();}
	}
}

function checkchar	(value)
{
	var regexp =/[~!@\#$%^&*\()\=+_<>]/gi;

	if (regexp.test(value))
	{
		return true;
	}
	else
	{
		return false;
	}

}


 function numcheck(nun)
 {
	var frm = document.all;
	var regexp = /^[0-9]{4,20}$/;

	if (!regexp.test(data))
	{
		frm.userid.value ="";
		frm.passwd.value ="";
	}
}

/*  엑셀 출력*/
function excell_print(target, query)
{
	window.open("excell.php?target="+target+"&query=" + query,"","top=100,left=300,width=800,height=600");
}
function excell_print2(target, query, query2)
{
	window.open("excell.php?target="+target+"&query=" + query+"&query2=" + query2,"","top=100,left=300,width=800,height=600");
}
	function excell_out(type)
	{
		if (type == "pay")
		{
			var frm = document.searchwith;
			//var query = "excell.php?name=pay&checks="+frm.ccheck.value+"&search="+frm.search_sel.value+"&sqlsearch="+frm.search_txt.value;
			var query = "excell.php?name=pay&search="+frm.search_sel.value+"&sqlsearch="+frm.search_txt.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}
		if (type == "bank")
		{
			var frm = document.searchwith;
			//var query = "excell.php?name=pay&checks="+frm.ccheck.value+"&search="+frm.search_sel.value+"&sqlsearch="+frm.search_txt.value;
			var query = "excell.php?name=bank&search="+frm.search_sel.value+"&sqlsearch="+frm.search_txt.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}
		if (type == "pay2")
		{
			var frm = document.searchwith;
			var query = "excell.php?name=pay2&search="+frm.search_sel.value+"&sqlsearch="+frm.search_txt.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}
		if (type == "pay3")
		{
			var frm = document.searchwith;
			//var query = "excell.php?name=pay&checks="+frm.ccheck.value+"&search="+frm.search_sel.value+"&sqlsearch="+frm.search_txt.value;
			var query = "excell.php?name=pay3&search="+frm.search_sel.value+"&sqlsearch="+frm.search_txt.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}
		else if (type == "sudang")
		{
			var frm = document.searchmember;
			var query = "excell.php?name="+type+"&search="+frm.searchSel.value+"&sqlsearch="+frm.searchText.value+"&sqlsearch2="+frm.searchText2.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}
		else if (type == "sudang2")
		{
			var frm = document.searchmember;
			var query = "excell.php?name="+type+"&sqlsearch="+frm.searchText.value+"&sqlsearch2="+frm.searchText2.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}
		else if (type == "product")
		{
			var frm = document.productfrm;
			var query = "excell.php?name="+type+"&search="+frm.searchSel.value+"&sqlsearch="+frm.searchText.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}
		else if (type=="cust")
		{
			var frm = document.searchmember;
			var query = "excell.php?name=cust&type="+frm.searchText.value+"&search="+frm.searchSel.value+"&jik2_key="+frm.jik2_key.value+"&div="+frm.div.value+"&searDate="+frm.searDate.value+"&searDate2="+frm.searDate2.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}
		else if (type=="cust2")
		{
			var frm = document.searchmember;
			var query = "excell.php?name=cust2&type="+frm.searchText.value+"&search="+frm.searchSel.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}
		else if (type=="search")
		{
			var frm = document.searchmember;
			var query = "excell.php?name=search&searchText="+frm.searchText.value+"&search="+frm.searchSel.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}
		else if (type=="delivery")
		{
			var frm = document.searchmember;
			var query = "excell.php?name=delivery&searchText="+frm.searchText.value+"&search="+frm.searchSel.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}
		else if (type=="charge")
		{
			var frm = document.searchwith;
			var query = "excell.php?name=charge&search="+frm.search_sel.value+"&sqlsearch="+frm.search_txt.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}else if (type=="airdrop")
		{
			var frm = document.searchwith;
			var query = "excell.php?name=airdrop&search="+frm.search_sel.value+"&sqlsearch="+frm.search_txt.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
		}
		else if (type == "sell")
		{
			var frm = document.sellfrm;

			if (frm.searDate.value =="" && frm.searDate2.value =="")
			{
				alert('날짜를 선택 하세요');
			}
			else
			{
			var query = "excell.php?name="+type+"&sqlsearch="+frm.searDate.value+"~"+frm.searDate2.value+"&type="+frm.searchsel2.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
			}

		}else if (type == "email")
		{
			var frm = document.searchmember;

			if (frm.searDate.value =="" && frm.searDate2.value =="")
			{
				alert('날짜를 선택 하세요');
			}
			else
			{
			var query = "excell.php?name="+type+"&sqlsearch="+frm.searDate.value+"~"+frm.searDate2.value;
			window.open(query,"","top=100,left=300,width=800,height=600");
			}

		}

	}


// 영업사원 조회
function winOpen(gubun,um,cname,table)
{
	var frm ="";
	if (table == "cust"){	 frm = document.join_form;}
	if (table == "sell"){	 frm = document.selladd;}
	if (table == "product"){	 frm = document.selladd;}

	window.open("member_search.php?jisa="+frm.jisa.value+"&deri="+frm.deri.value+"&table="+table,"member","top=100,left=200,width=500,height=500");
}
// 수급자 조회
function winOpen2(gubun,um,cname, talbe_db)
{
	var frm ="";
	if (talbe_db == "cust"){	 frm = document.join_form;}
	if (talbe_db == "sell"){	 frm = document.selladd;}
	if (talbe_db == "product"){	 frm = document.selladd;}

window.open("member_search2.php?jisa="+frm.jisa.value+"&deri="+frm.deri.value+"&table="+talbe_db,"member","top=100,left=200,width=450,height=500");
}

// 제품선택
function select_prname(talbe_db)
{
	var frm ="";
	if (talbe_db == "cust"){	 frm = document.join_form;}
	if (talbe_db == "sell"){	 frm = document.selladd;}
	if (talbe_db == "product"){	 frm = document.selladd;}
	if (talbe_db == "inven"){	 frm = document.selladd;}

	var name = frm.product.value;

	if (name == "")
	{
		alert('품목을 선택하세요');
		Exit;
	}
	window.open("product_search.php?pr="+name+"&table="+talbe_db,"order","top=100,left=200,width=370,height=500");
}
//  지사 선택
function select_deri(table)
{
	var frm ="";
	if (table == "cust"){	 frm = document.join_form;}
	if (table == "sell"){	 frm = document.selladd;}
	if (table == "product"){	 frm = document.selladd;}

	var jisa = frm.jisa.value;
	if (jisa == "")
	{
		alert('지사를 선택 하세요');
		Exit;
	}

	window.open("jisa_search.php?jisa="+jisa+"&table="+table,"order","top=100,left=200,width=370,height=500");
}

function calcvalue(i_su)
{
	var frm = document.selladd;
	var cash = frm.amount.value;
	var calc = i_su * 	cash;

	frm.real_cash.value = calc;
}

// 제품 추가시 테이블 형태로 추가
function Add(){
var f = document.selladd;
var t = document.getElementById("t");

		   if(isNaN(f.InsertIndex.value) || t.rows.length > 6) return;
		   if(parseInt(f.InsertIndex.value, 10) < 1) f.InsertIndex.value = 1;
		   if(parseInt(f.InsertIndex.value, 10) > t.rows.length) f.InsertIndex.value = t.rows.length;

			var field_name = "t_pr"+ Number(f.tb_cnt.value);
		   var tr	   = t.insertRow(f.InsertIndex.value);
		   tr.insertCell().innerHTML = "<input type='text' value='"+f.product.value+"' size='10' name='"+field_name+"' readonly>";

		   var field_name2 = "t_name"+ Number(f.tb_cnt.value);
		   var td = tr.insertCell();
		   td.innerHTML = "<input type='text' value='"+f.prname.value+"' size='10' name='"+field_name2+"' readonly>";

			var field_name3 = "t_code"+ Number(f.tb_cnt.value);
		   var td2 = tr.insertCell();
		   td2.innerHTML = "<input type='text' value='"+f.prcode.value+"' size='10' name='"+field_name3+"' readonly>";

			var field_name4 = "t_serial"+ Number(f.tb_cnt.value);
		   var td3 = tr.insertCell();
		   td3.innerHTML = "<input type='text' value='"+f.serial.value+"' size='10' name='"+field_name4+"' readonly>";

			var field_name5 = "t_su"+ Number(f.tb_cnt.value);
		   var td4 = tr.insertCell();
		   td4.innerHTML = "<input type='text' value='"+f.su.value+"' size='10' name='"+field_name5+"' readonly>";

			var field_name6 = "t_cash"+ Number(f.tb_cnt.value);
		   var td5 = tr.insertCell();
		   td5.innerHTML = "<input type='text' value='"+f.real_cash.value+"' size='10' name='"+field_name6+"' readonly>";


		   var td6 = tr.insertCell();
		   td6.innerHTML = "<input type='button' value='Delete' OnClick='Del(this,"+f.real_cash.value+");'>";

			f.total_amount.value = Number(f.total_amount.value) + Number(f.real_cash.value);

			f.product.value = "";
			f.prcode.value 	= "";
			f.prname.value 	= "";
			f.serial.value 	= "";
			f.su.value 		= "";
			f.real_cash.value 	= "";
			f.tb_cnt.value = Number(f.tb_cnt.value) +1;

}

function Del(button, value){
var f = document.selladd;
var t = document.getElementById("t");

	   var tr = button.parentNode.parentNode;
	   for(var i=0; i<t.rows.length; i++) {
	   	if(t.rows[i] == tr){
		f.total_amount.value = Number(f.total_amount.value) - value;
	    t.deleteRow(i);
	   }
	   }

}

function postWinOpen(data) {
	window.open("post_search.php?method="+data, "","scrollbars=yes, width=500, height=400");
}

function input_type(key)
{
	var frm = document.join_form;

	if (key == 8)
	{
		frm.jumin1.focus();
	}
	else if (frm.jumin1.value.length == 6)
	{
		frm.jumin2.focus();
	}
}



function webpass_submit(){
	var frm = document.frmwebpass;
	var mycash = Number(frm.mycash.value);

	if (mycash < 18)
	{
		alert('not enough money');
		return false;
	}
	else
	{
		frm.submit();
	}

}

function change_profile()
{
	frm = document.frmprofile;

/*	if (frm.sc_qna.value ==""){
		alert('Enter Security Question');
		return false;
	}
	if (frm.sc_ans.value ==""){
		alert('Enter Security Answer');
		return false;
	}
	*/


		frm.submit();
}


function change_pass2(type)
{
	var frm = "";

	if (type == "1"){ frm = document.frmlogpass2; }

	var pass = wrestTrim(frm.scur_pass);
	var old_pass 	= wrestTrim(frm.soldpass);

		if (frm.scur_pass.value == "" && type == "1")
		{
			alert('Enter Current Password');
			return false;
		}
		if (old_pass  != pass)
		{
			frm.cur_pass.value = "";
			alert('The current password is incorrect.');
			return false;
		}

		if (frm.snew_pass.value=="")
		{
			alert('Enter New Password');
			return false;
		}

		if (frm.snew_pass.value.length < 4){
			alert('Must have at least 5 characters');
			return false;

		}
		if (frm.scon_pass.value=="")
		{
			alert('Enter Confirm Password');
			return false;
		}

		if (frm.snew_pass.value != frm.scon_pass.value)
		{
			alert('New Password is wrong');
			frm.snew_pass.value = "";
			frm.scon_pass.value = "";
			return false;
		}


	   frm.submit();
}

function payment()
{	var frm = document.paymentfrm;

	/*

document.getElementById("paybtn").disabled=true;



	if (frm.pay_type.value == ""){
		alert('Select Payment method');
document.getElementById("paybtn").disabled=false;
		return false;
	}

/*	if (frm.pay_type.value == "liberty"){

		alert('Was not ready yet');
		return false;
	}
*/
/*
if (frm.pay_type.value == "Voucher"){
		if (frm.evoucher.value ==""){
	alert("Enter E-VOUCHER CODE");
document.getElementById("paybtn").disabled=false;
			return false;
		}

		if (frm.confirm_voucher.value =="n"){
			alert("Check E-VOUCHER CODE");
document.getElementById("paybtn").disabled=false;
			return false;
		}



	}
*/
		frm.action = "joinform_insert.php";
		frm.submit();
}

function check_mail(){

	var frm = document.join_form;

	if (frm.email.value == ""){
		alert('Enter email');
		return false;
	}

	if (checkMail(frm.email.value) == false){
		frm.email.value = "";
		alert('Mail format invalid.');
		document.getElementById('check_email').innerHTML = "";
		frm.confirm_email.value = "n";
		return false;
	}

	var url = "check_email.php?uid="+frm.email.value;
	idload_email(url);

}

function idload_email(_url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = check_email_xml_ok;
     httpRequest.send(null);
}
function check_email_xml_ok()
{
	var frm = document.join_form;

	if(httpRequest.readyState == 4)
	{
		if(httpRequest.status == 200)
		{
//			alert(httpRequest.responseText);
			if(httpRequest.responseText == 1)
			{
				frm.confirm_email.value = "y";
				document.getElementById('check_email').innerHTML = "<span><img src='image/accept.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b> Available   </b></font></span>";
			}
			else
			{
				frm.confirm_email.value = "n";
				document.getElementById('check_email').innerHTML = "<img src='image/delete.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'> <font color='#FF0000'><b>Not Valid!</font>";
				frm.v_code.focus();
			}
		}
	}
}
function terms()
{
	window.open("terms.php","","top=100,left=100,width=700,height=500,scrollbars=1" );
}



function check_terms()
{
	var frm = document.join_form;

	if (frm.terms.checked == true){
		frm.terms_check.value = "y";
	}
	else{
		frm.terms_check.value = "n";
	}
}

function check_ptype(type){
	var frm = document.paymentfrm;

	frm.pay_type.value = type;
	if (type == "liberty") {document.getElementById("voucher").style.display="none";}
	if (type == "Voucher") {document.getElementById("voucher").style.display="";}


}


function check_voucher(){

	var frm = document.paymentfrm;

	if (frm.evoucher.value == ""){
		alert('Enter E-Voucher Code');
		return false;
	}

/*	if (frm.e_num.value == ""){
		alert('Enter E-Voucher Number');
		return false;
	}
	if (checkchar(frm.e_num.value))
	{
		frm.e_num.value = "";
		alert("Must have characters");
		return false;
	}

*/
	if (checkchar(frm.evoucher.value))
	{
		frm.evoucher.value = "";
		alert("Must have characters");
		return false;
	}

	if (frm.lr_amnt.value == ""){
		alert("Select Amount");
		return false;
	}
	var url = "check_voucher.php?uid="+frm.evoucher.value+"&cash="+frm.lr_amnt.value;
	idload_voucher(url);

}

function idload_voucher(_url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = check_voucher_xml_ok;
     httpRequest.send(null);
}
function check_voucher_xml_ok()
{
	var frm = document.paymentfrm;

	if(httpRequest.readyState == 4)
	{
		if(httpRequest.status == 200)
		{
//			alert(httpRequest.responseText);
			if(httpRequest.responseText == 1)
			{
				frm.confirm_voucher.value = "y";
				frm.lr_amnt.value = '120';
				document.getElementById('con_voucher').innerHTML = "<span><img src='image/accept.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b> Available   </b></font></span>";
			}
			else
			{
				frm.confirm_voucher.value = "n";
				document.getElementById('con_voucher').innerHTML = "<img src='image/delete.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'> <font color='#FF0000'><b>Not Valid!</font>";
				frm.evoucher.focus();
			}
		}
	}
}

function create_voucher()
{
	var frm = document.voucherfrm;
	frm.v_code.value = "";
/*	var data=new Array('Q','W','E','R','T','Y','U','I','O','P','A','S','D','F','G','H','J','K','L','Z','X','C','V','B','N','M','1','2','3','4','5','6','7','8','9','0');


for (i=0 ;i < Math.floor(Math.random()*9)+15 ;i++){

//숫자 0-9, 문자A-Z, 특수문자? 랜덤선택

frm.v_code.value = frm.v_code.value + data[Math.floor(Math.random()*37)];

}
*/
var chars = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXTZabcdefghiklmnopqrstuvwxyz";
var string_length = 20;
var randomstring = '';
for (var i=0; i<string_length; i++) {
	var rnum = Math.floor(Math.random() * chars.length);
	randomstring += chars.substring(rnum,rnum+1);
}

frm.v_code.value = randomstring;
}

function select_amount(values){
	var frm = document.paymentfrm;

	frm.lr_amnt.value = values;
}


function check_fpass(frm_type){
	var frm = "";

	frm_type_org = frm_type;
	if (frm_type == 1) { frm = document.voucherfrm}
	if (frm_type == 2) { frm = document.upgrade_form}
	if (frm_type == 3) { frm = document.frmWithdraw}
	if (frm_type == 4) { frm = document.transfrm}
	if (frm_type == 5) { frm = document.frmWithdraw}

	if (frm.fpass.value == ""){
		alert('Enter Security Password');
		return false;
	}

	var url = "check_fpass.php?uid="+frm.member_code.value+"&fpass="+frm.fpass.value;
		idload_fpass(url);
}


function idload_fpass(_url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = check_fpass_xml_ok;
     httpRequest.send(null);
}
function check_fpass_xml_ok()
{

	if (frm_type_org == 1) { frm = document.voucherfrm;}
	if (frm_type_org == 2) { frm = document.upgrade_form;}
	if (frm_type_org == 3) { frm = document.frmWithdraw;}
	if (frm_type_org == 4) { frm = document.transfrm;}
	if (frm_type_org == 5) { frm = document.frmWithdraw;}

	if(httpRequest.readyState == 4)
	{
		if(httpRequest.status == 200)
		{
//			alert(httpRequest.responseText);
			if(httpRequest.responseText == 1)
			{
				frm.confirm_fpass.value = "y";
				document.getElementById('fpassword').innerHTML = "<span><img src='image/accept.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b> Available   </b></font></span>";
			}
			else
			{
				frm.confirm_fpass.value = "n";
				frm.fpass.value = "";
				document.getElementById('fpassword').innerHTML = "<img src='image/delete.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'> <font color='#FF0000'><b>Not Valid!</font>";
			}
		}
	}
}


function calc_global()
{
	var frm	 = document.globalfrm;

	if (frm.date.value == "" && frm.date2.value == "")
	{
		alert('정산일를 선택하세요');
		return false;
	}

	var url = "calc_global.php?sdate="+frm.date.value+"&edate="+frm.date2.value;
	load_global(url);

}

function load_global(_url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = check_global_xml_ok;
     httpRequest.send(null);
}
function check_global_xml_ok()
{
	var frm = document.globalfrm;

	if(httpRequest.readyState == 4)
	{

		if(httpRequest.status == 200)
		{
				var data =httpRequest.responseText;
				var datas = data.split(":");

				document.getElementById('cnt_cust4').innerHTML = "<span><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>"+datas[3]+"</b></font></span>";
				document.getElementById('cnt_cust5').innerHTML = "<span><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>"+datas[1]+"</b></font></span>";
				document.getElementById('total_cash').innerHTML = "<span><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>$ "+Number(datas[0])+"</b></font></span>";
//				document.getElementById('payment4').innerHTML = "<span><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>$ "+datas[4]+"</b></font></span>";
//				document.getElementById('payment5').innerHTML = "<span><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>$ "+datas[2]+"</b></font></span>";

				frm.payment4.value = datas[4];
				frm.payment5.value = datas[2];
		}
	}
}

function global_bonus()
{
	var frm = document.globalfrm;
	if (frm.date.value == "" && frm.date2.value == "")
	{
		alert('정산일자를 선택하세요');
		return false;
	}

	frm.submit();

}

function cust_payment()
{
	var frm = document.globalfrm;
	if (frm.userid.value == "" )
	{
		alert('회원 아이디를 입력하세요');
		return false;
	}

	var url = "calc_global_person.php?id="+frm.userid.value+"&cash="+frm.payment.value;
	load_global_person(url);

}


function load_global_person(_url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = check_global_person_xml_ok;
     httpRequest.send(null);
}
function check_global_person_xml_ok()
{
	var frm = document.globalfrm;

	if(httpRequest.readyState == 4)
	{

		if(httpRequest.status == 200)
		{
			if(httpRequest.responseText == 1)
			{
				frm.userid.value = "";
				alert('수당이 지급되었습니다.');
			}
			else if (httpRequest.responseText == 0)
			{
				alert('해당 아이디가 없습니다.');
			}
		}
	}
}

function logcheck(){
	var frm = document.loginForm;

	if (frm.logid.value == "")
	{
		alert("Enter user id");
		return false;
	} else if (frm.logpwd.value == ""){
		alert("Enter Password ");
		return false;

	}
	else {
		frm.submit();
	}


}


function select_trans(type)
{
	var frm =  document.transfrm;

	if (type == 1){
		document.getElementById("MTB").style.display="";
		document.getElementById("BTB").style.display="none";
		document.getElementById("MTH").style.display="none";
		frm.trs_type.value = "MTB";
	}

	if (type == 2){
		document.getElementById("MTB").style.display="none";
		document.getElementById("BTB").style.display="";
		document.getElementById("MTH").style.display="none";
		frm.trs_type.value = "BTB";
	}

	if (type == 3){
		document.getElementById("MTB").style.display="none";
		document.getElementById("BTB").style.display="none";
		document.getElementById("MTH").style.display="";
		frm.trs_type.value = "MTH";
	}

}

function check_member(type){
   var frm  = document.transfrm;
   var id = "";
   var c_id = "";
   var check_id= "";
   if (type == "2") {id = frm.c_username.value; c_id = frm.confirm_cid.value; check_id = frm.c_username;}
   if (type == "4") {id = frm.c_username2.value; c_id = frm.confirm_cid2.value; check_id = frm.c_username2;;}

	if (type == "2")
	{
		if (frm.c_username.value == frm.member_id.value){
			alert('Can not transfer');
			frm.c_username.value = "";
			return false;
		}
	}

  if(id.replace(/(^\s*)|(\s*$)/g,"") == ""){
       alert("Enter User ID");
   }
	else
	{
  	 if((id.replace(/(^\s*)|(\s*$)/g,"") != "" && c_id == "x") || (c_id != "x" && c_id != id && id.replace(/(^\s*)|(\s*$)/g,"") != ""))
	 {
        if(wrestAlphaNumeric(check_id) == "f"){
             alert("No symbol, space or punctuation.");
             frm.check_id.value = "";
             frm.check_id.focus();
             return;
        }
        if(byteCheck(id) < 4 ){
             alert("5-12 characters");
             frm.check_id.value = "";
             frm.check_id.focus();
             return;
        }
        if(id.search(/\W|\s/g) > -1){
           alert("No symbol, space or punctuation.");
           frm.check_id.value = "";
           frm.check_id.focus();
           return;
        }
   	}
	   var ul = "check_spon.php?uid="+id+"&type=c";
	   member_pos_type = type;
	   load_member(ul);
	}
}

function load_member(url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = viewMessage_member;
     httpRequest.send(null);
}


function viewMessage_member(){
	 var frm = document.transfrm;
     if(httpRequest.readyState == 4){
           if(httpRequest.status == 200){
//                  alert(httpRequest.responseText);
                  if(httpRequest.responseText == 0 ){
					  if (member_pos_type == "2") {
                           frm.c_username.value = "";
                           frm.cidflag.value = "n";
						   frm.confirm_cid.value = "";
                           document.getElementById('sponsearchc').innerHTML = "<div><span ><img src='image/delete.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#CC0000'><b>Unavailable!  </b></font></span></div>";

                           frm.c_username.focus();
					  }
					  else if (member_pos_type == "4") {
                           frm.c_username2.value = "";
                           frm.cidflag.value = "n";
						   frm.confirm_cid.value = "";
                           document.getElementById('sponsearchh2').innerHTML = "<div><span><img src='image/delete.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#CC0000'><b>Unavailable!  </b></font></span></div>";
							alert('Check Your Placement');
                           frm.h_username.focus();
						}
                  }else{
					   if (member_pos_type == "2") {
                      frm.confirm_cid.value = frm.c_username.value;
                       frm.cidflag.value = "y";
                       document.getElementById('sponsearchc').innerHTML = "<div><span><img src='image/accept.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>Verified!  </b></font></span></div>";
					   }
					   else if (member_pos_type == "4") {
                      frm.confirm_cid2.value = frm.c_username2.value;
                       frm.cidflag.value = "y";
                       document.getElementById('sponsearchc2').innerHTML = "<div><span ><img src='image/accept.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>Verified!  </b></font></span></div>";

						}
                  }
           }else{
                   alert("Unavailable : "+httpRequest.status);
           }
     }
}



function check_bbpay(){
   var frm  = document.join_form;
   var check_bba= frm.bba.value;

		if (check_bba == "")
		{
           alert("Enter BBPAY Address.");
		}
		else if (frm.bba.value.length < 8)
		{
			frm.bba.value = '';
           alert("Must have at least 8 characters.");
		}
        else if(check_bba.search(/\W|\s/g) > -1){
           alert("No symbol, space or punctuation.");
           frm.bba.value = "";
           frm.bba.focus();
        }
		else
		{
	   var ul = "check_bbpay.php?id="+check_bba;
	   load_bba(ul);
		}
}

function load_bba(url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = viewMessage_bba;
     httpRequest.send(null);
}


function viewMessage_bba(){
	 var frm = document.join_form;
     if(httpRequest.readyState == 4){
           if(httpRequest.status == 200){
//                  alert(httpRequest.responseText);
                  if(httpRequest.responseText == 0 ){
                           frm.confirm_bit.value = "";
						   frm.bba.value = "";
                           document.getElementById('bbok').innerHTML = "<div><span ><img src='image/delete.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#CC0000'><b>Unavailable!  </b></font></span></div>";

                           frm.c_username.focus();

                  }else{
                      frm.confirm_bit.value = frm.bba.value;

                       document.getElementById('bbok').innerHTML = "<div><span ><img src='image/accept.gif' width='20' height='18' border='0' /><img src='image/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>Verified!  </b></font></span></div>";

                  }
           }else{
                   alert("Unavailable : "+httpRequest.status);
           }
     }
}



function select_price(values){
  	var frm = document.cuponsellfrm;


	   var ul = "calc_cupons.php?price="+values+"&pos="+frm.coin_pos.value;
	   load_cupons(ul);
}

function load_cupons(url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = viewMessage_cupons;
     httpRequest.send(null);
}


function viewMessage_cupons(){
	 var frm = document.cuponsellfrm;
     if(httpRequest.readyState == 4){
           if(httpRequest.status == 200){
//                  alert(httpRequest.responseText);
                  if(httpRequest.responseText == 0 ){
                           frm.sell_qty.value = "0";
								alert("해당 가격에 팔수량이 없습니다.")

                  }else{
                       frm.sell_qty.value = httpRequest.responseText;

                  }
           }else{
                   alert("Unavailable : "+httpRequest.status);
           }
     }
}




function select_sell(pos,item_id){

		if (document.getElementById(item_id).checked)
		{
		   var ul = "check_cupon.php?idx="+pos+"&type=1";
		   load_sell(ul);
		}
		else
		{
		   var ul = "check_cupon.php?idx="+pos+"&type=2";
		   load_sell(ul);

		}
}
function load_sell(url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
	 httpRequest.onreadystatechange = viewMessage_sell;
     httpRequest.send(null);
}

function viewMessage_sell(){
     if(httpRequest.readyState == 4){
           if(httpRequest.status == 200){
//                  alert(httpRequest.responseText);
                  if (httpRequest.responseText == 1)
                  {
					 alert("처리되었습니다.");
					location.href='?menu=5&sub_menu=5';


                  }
                  if (httpRequest.responseText == 2)
                  {
					 alert("상태를 확인하세요.");
					 location.href='?menu=5&sub_menu=5'	;
                  }
           }else{
                   alert("Unavailable : "+httpRequest.status);
           }
     }
}


function coin_load(_url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = check_coin_xml_ok;
     httpRequest.send(null);
}
function check_coin_xml_ok()
{
	var frm = document.join_form;

	if(httpRequest.readyState == 4)
	{
		if(httpRequest.status == 200)
		{
//			alert(httpRequest.responseText);
			if(httpRequest.responseText == "1")
			{
				frm.confirm_cid.value =  frm.c_username.value;
				frm.cidflag.value = "y";
				document.getElementById('sponsearchc').innerHTML = "<span><img src='images/accept.gif' width='20' height='18' border='0' /><img src='images/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>Verified!   </b></font></span>";
			}
			else
			{
				frm.c_username.value = "";
				document.getElementById('sponsearchc').innerHTML = "<span ><img src='images/delete.gif' width='20' height='18' border='0' /><img src='images/white_spacer.gif' width='5' height='2' border='0'><font color='#CC0000'><b>Unavailable! </b></font></span>";
				frm.c_username.focus();
			}
		}
	}
}


function check_bit()
{
	var frm = document.join_form;

	if (checkchar(frm.c_username.value))
	{
		frm.s_username.value = "";
		alert("Must have at least 3-12 characters");

	}

	if(frm.c_username.value == "")
	{
		alert("Ener Your ID");
	}
	else if(frm.c_username.value.length > 12 || frm.c_username.value.length < 3)
	{
		frm.c_username.value='';
			alert("Must have at least 3-12 characters");
	}
	else
	{
			var url = "check_bit.php?uid="+frm.c_username.value;
			bit_load(url);
	}
}

function bit_load(_url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = check_bit_xml_ok;
     httpRequest.send(null);
}
function check_bit_xml_ok()
{
	var frm = document.join_form;

	if(httpRequest.readyState == 4)
	{
		if(httpRequest.status == 200)
		{
//			alert(httpRequest.responseText);
			if(httpRequest.responseText != "")
			{
				frm.confirm_cid.value =  frm.c_username.value;
				frm.cidflag.value = "y";
				frm.bit_addr.value = httpRequest.responseText;
				document.getElementById('sponsearchc').innerHTML = "<span><img src='images/accept.gif' width='20' height='18' border='0' /><img src='images/white_spacer.gif' width='5' height='2' border='0'><font color='#003909'><b>Verified!   </b></font></span>";
			}
			else
			{

				document.getElementById('sponsearchc').innerHTML = "<span ><img src='images/delete.gif' width='20' height='18' border='0' /><img src='images/white_spacer.gif' width='5' height='2' border='0'><font color='#CC0000'><b>Unavailable! </b></font></span>";
				frm.c_username.focus();
			}
		}
	}
}


function check_hcode()
{
	var frm = document.join_form;

	if (frm.h_username.value == "")
	{
		alert("Enter Placement ID");

	}
	else
	{
		var url = "preview_plan.php?spon_id="+frm.h_username.value;
			window.open(url,"sponsor's","width=750,height=500");
	}
}


function load_balance()
{
	var url ="coin_balance.php";
	coin_load(url);
}



function coin_load(_url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = check_coin_xml_ok;
     httpRequest.send(null);
}


function check_coin_xml_ok()
{
	var frm = document.join_form;

	if(httpRequest.readyState == 4)
	{
		if(httpRequest.status == 200)
		{
			var datas		= httpRequest.responseText;
			var data_array	= datas.split("/");
			var nepas		= data_array[1];


			document.getElementById('btcprices').innerHTML	= data_array[0];
			document.getElementById('nepasprice').innerHTML = data_array[1];

		}
	}
}


function load_sms()
{
	var frm = document.join_form;


	if (frm.email.value == "")
	{
		alert("Enter Email");

	}
	else
	{
		var url ="send_sms.php?email="+frm.email.value;
		sms_load(url);
	}
}



function sms_load(_url)
{
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = check_sms_xml_ok;
     httpRequest.send(null);
}


function check_sms_xml_ok()
{
	var frm = document.join_form;

	if(httpRequest.readyState == 4)
	{
		if(httpRequest.status == 200)
		{
				var codes = httpRequest.responseText;
				codes = codes.replace(TRIM_PATTERN, "");

				codes = codes.replace(/\n/g, "");//행바꿈제거

				codes = codes.replace(/\r/g, "");//엔터제거

			if (codes == "0")
			{
				alert("send is fail");
			}
			else
			{
				alert("input Certified Number");
				frm.phone_code.value		=codes;
			}
		}
	}
}




function pack_load(_url)
{
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = check_pack_ok;
     httpRequest.send(null);
}


function check_pack_ok()
{
	var frm = document.packagefrm;


	if(httpRequest.readyState == 4)
	{

		if(httpRequest.status == 200)
		{
			if (httpRequest.responseText == "0")
			{
				alert("not enough lanx");
			}
			else
			{
				alert(httpRequest.responseText);

			}
		}
	}

}

function send_email()
{

	var frm =  document.join_form;

	if (frm.email.value == "")
	{
		alert("Enter Eamil");
	}
	else if (checkMail(frm.email.value) == false){

		frm.email.value = "";
		alert("Email format is wrong");
	}
	else
	{
		var url ="send_email.php?send_email="+frm.email.value;
		email_load(url);

	}


}

function email_load(_url)
{
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", _url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = send_email_ok;
     httpRequest.send(null);
}

function send_email_ok()
{
	var frm =  document.join_form;

	if(httpRequest.readyState == 4)
	{
		if(httpRequest.status == 200)
		{
			if (httpRequest.responseText == "")
			{
				alert("try again");
			}
			else
			{
				alert("email was sent. check your email");
 				frm.veri_code.value		= httpRequest.responseText;
			}
		}
	}

}



var member_type = '';
function check_spon2(type){
   var frm  = document.packagefrm;
   var id = "";
   var c_id = "";
   var check_id= "";

	id = frm.h_username.value;
	c_id = frm.confirm_hid.value;
	check_id = frm.h_username;





	   var ul = "check_spon.php?id="+id+"&type="+type;
	   member_type = type;
	   load2(ul);
}



function load2(url){
     httpRequest = getXMLHttpRequest();
     httpRequest.open("GET", url, true);
     httpRequest.setRequestHeader("If-Modified-Since", "Sat, 1 Jan 2000 00:00:00 GMT");
     httpRequest.onreadystatechange = viewMessage2;
     httpRequest.send(null);
}


function viewMessage2(){
	 var frm = document.packagefrm;
     if(httpRequest.readyState == 4){
           if(httpRequest.status == 200){
//                  alert(httpRequest.responseText);


                  if(httpRequest.responseText == 0  || httpRequest.responseText =="" || httpRequest.responseText == 2){
	                       frm.h_username.value = "";
                           frm.hidflag.value = "n";
						   frm.confirm_hid.value = "";
                          frm.sponsearchh.value = "";
							alert('Check your sponsor.');
                           frm.h_username.focus();
                  }else{
                      frm.confirm_hid.value = frm.h_username.value;
                       frm.hidflag.value = "y";
                          frm.sponsearchh.value = httpRequest.responseText;

                  }
           }else{
                   alert("Unavailable : "+httpRequest.status);
           }
     }
}

