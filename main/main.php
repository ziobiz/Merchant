<?

// phpinfo();exit;
include "../include/get_balance.php";
include "../include/login_check.php";
// print_r($_SESSION);exit;
include "../head.php";
if($_GET["invitation"] != ""){
    $_SESSION["invitation"] = $_GET["invitation"];
}

$pop = curl_c($api_history, "&Type=pop&sdate=$sdate&edate=$edate&userid=" . $_SESSION['member_code']);
$pop = json_decode($pop, true);

$notice = curl_c($api_history, "&Type=notice&gubun=notice");
$notice = json_decode($notice,true);
// print_r($json_balance);
?>

<!--팝업소스-->
<style>
    #wrap {
        position: relative;
        overflow: hidden;
    }

    .bx-wrapper .bx-prev {
        left: 10px;
        background: url(images/controls.png) no-repeat 0 -32px;
        display: none;
    }

    .bx-wrapper .bx-next {
        right: 10px;
        background: url(images/controls.png) no-repeat -43px -32px;
        display: none;
    }

    .bx-wrapper .bx-pager {
        display: none;
    }

    .bx-wrapper {
        -moz-box-shadow: none;
        -webkit-box-shadow: none;
        box-shadow: none;
        border: none;
        background: transparent;
        margin-bottom: 0px;
    }
	input[type=text]:read-only {
    background-color: #f7f7f7 !important;
	}
</style>
<script>
    $('.sub-menu ul').hide();
    $(".sub-menu a").click(function() {
        $(this).parent(".sub-menu").children("ul").slideToggle("100");
        $(this).find(".right").toggleClass("fa-caret-up fa-caret-down");
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $(".menu").click(function() {
            $("#m_nav").animate({
                "left": "0%"
            }, 500);
        });
        $(".close").click(function() {
            $("#m_nav").animate({
                "left": "-150%"
            }, 500);
        });
    });



    function copy_to_clipboard() {

        var urlAddress = $('#reffer');
        var copyText = document.getElementById("reffer"); // 복사할 TEXT BOX ID
        urlAddress.css('display', 'block')
        copyText.select();
        document.execCommand("COPY");
        urlAddress.css('display', 'none')

        alert('<?= $ma1 ?>');
    }

    function copy_to_clipboard3() {

        var urlAddress = $('#reffer1');
        var copyText = document.getElementById("reffer1"); // 복사할 TEXT BOX ID
        urlAddress.css('display', 'block')
        copyText.select();
        document.execCommand("COPY");
        urlAddress.css('display', 'none')

        alert('COPY');
    }
</script>
<!--wrap-->
<div id="wrap" class="main new">
	<div class="user_content">
		<div class="contentTop">
			<p class="t1"><span><?=$json_balance['C_NAME']?></span> 님 환영합니다.</p>
			<p class="t2"><?=$json_balance['C_ANAME']?></p>
			<a href="../logout.php" class="logout">로그아웃</a>
		</div>

		<!--section01-->
			<div class="section01">
				<div class="swiper mySwiper notice-swiper">
					<img class="notice_mainIcon" src="../img/main_notice.png" />
					<ul class="swiper-wrapper">
					<?foreach ($notice as $key => $value) {?>
                    <li class="swiper-slide" onclick="location.href='../sub/notice_view.php?idx=<?=$value['idx']?>&board_gubun=notice'">
						<span class="notit"><?=$value["title"]?></span>
							<span class="date"><?=substr($value["date"],0,10)?></span>
                    </li>
                <?}?>
					</ul>
					<a href="../sub/notice.php" class="noitce_more">MORE</a>
				</div>
			</div>
			<!--//section01-->

		<div class="contentBody">
			<p class="tit">내 정보</p>
			<!--item_area-->
			<div class="item_area">
				<div class="form_box line2">
					<div class="input_form">
						<p class="input_title">상위업체</p>
						<div class="w100">
							<input type="text" class="index_input01" name=""  id="" value="<?=$json_balance['C_C_ID']?>" readonly>
						</div>
					</div>
					<div class="input_form">
						<p class="input_title">업체구분</p>
						<div class="w100">
							<input type="text" class="index_input01" name=""  id="" value="<?=$json_balance["C_DIV"] == "4" ? "대리점" : "가맹점"?>" readonly>
						</div>
					</div>
				</div>
				<div class="form_box line2">
					<div class="input_form">
						<p class="input_title">업체명</p>
						<div class="w100">
							<input type="text" class="index_input01" name=""  id=""  value="<?=$json_balance['C_ANAME']?>"  readonly>
						</div>
					</div>
					<div class="input_form">
						<p class="input_title">업체전화번호</p>
						<div class="w100">
							<input type="text" class="index_input01" name=""  id="" value="<?=$json_balance['C_ATEL']?>"  readonly>
						</div>
					</div>
				</div>
				<div class="form_box line2">
					<div class="input_form">
						<p class="input_title">사업장구분</p>
						<div class="radio_box">
							<label class="label_01"><input disabled <?=$json_balance['C_ADIV'] == "0" ? " checked " : ""?> type="radio"><span>법인사업자</span></label>
							<label class="label_01"><input  disabled<?=$json_balance['C_ADIV'] == "1" ? " checked " : ""?> type="radio"><span>개인</span></label>
						</div>
					</div>
					<div class="input_form">
						<p class="input_title">사업자등록번호 혹은 주민등록번호</p>
						<div class="w100">
							<input type="text" class="index_input01" name=""  id=""   value="<?=$json_balance['C_AREG']?>"  readonly>
						</div>
					</div>
				</div>
				<div class="form_box">
					<div class="input_form">
						<p class="input_title">주소</p>
						<div class="w100 mb-10">
							<input type="text" value="<?=$json_balance["C_ZIP"]?>" class="index_input01" name="C_ZIP" readonly  id="C_ZIP">
						</div>
						<div class="w100 mb-10">
							<input type="text" value="<?=$json_balance["C_ADDR"]?>" class="index_input01" name="C_ADDR" readonly  id="C_ADDR">
						</div>
						<div class="w100">
							<input type="text" value="<?=$json_balance["C_ADDR2"]?>" class="index_input01" readonly name="C_ADDR2 readonly" id="C_ADDR2" placeholder="상세주소">
						</div>
					</div>
				</div>
				<div class="form_box line2">
					<div class="input_form">
						<p class="input_title">대표자명</p>
						<div class="w100">
							<input type="text" class="index_input01" id="name" name="name"  value="<?=$json_balance["C_NAME"]?>"  readonly>
						</div>
					</div>
					<div class="input_form">
						<p class="input_title">대표자 번호</p>
						<div class="w100">
							<div class="m-phone">
								<input type="text" class="index_input02 numberic" name="tel_1" id="tel1" <?=$readonly?>  value="<?=substr($json_balance['C_HAND'],0,3)?>" maxlength='3' oninput="maxLengthCheck(this)" readonly>
								<input type="text" class="index_input02 numberic" name="tel_2" id="tel2" <?=$readonly?>  value="<?=substr($json_balance['C_HAND'],3,4)?>" maxlength='4' oninput="maxLengthCheck(this)" readonly>
								<input type="text" class="index_input02 numberic" name="tel_3" id="tel3" <?=$readonly?>  value="<?=substr($json_balance['C_HAND'],7,4)?>" maxlength='4' oninput="maxLengthCheck(this)" readonly>
							</div>
						</div>
					</div>
				</div>
				<div class="form_box line2">
					<div class="input_form">
						<p class="input_title">은행명</p>
						<div class="w100">
							<input type="text" class="index_input01" name=""  id="" value="<?=$json_balance['C_BANK']?>" readonly>
						</div>
					</div>
					<div class="input_form">
						<p class="input_title">계좌번호</p>
						<div class="w100">
							<input type="tel" name="C_BANKNUM" id="C_BANKNUM" value="<?=$json_balance['C_BANKNUM']?>"  placeholder="계좌번호를 입력해주세요" class="index_input01 numric"  readonly onkeyup="  $(this).val($(this).val().replace(/[^0-9]/g, ""));">
						</div>
					</div>
				</div>
				<div class="form_box">
					<div class="input_form">
						<p class="input_title">예금주</p>
						<div class="w100">
							<input type="text" class="index_input01" name=""  id="" value="<?=$json_balance['C_BANKNAME']?>" readonly>
						</div>
					</div>
				</div>
				<div class="form_box">
					<div class="input_form">
						<p class="input_title">수수료</p>
						<div class="w100">
							<input type="text" class="index_input01" name=""  id="" value="<?=$json_balance['c_sendfee']?>원" readonly>
						</div>
					</div>
				</div>
			</div>
			<!--//item_area-->
		</div>
	</div>
</div>
<!--wrap end-->









<script>

var cookieData = document.cookie;

var cookieValue = "";
for(i=1; i<4; i++){
    if(getCookie("mainPop"+i) == "done"){
        $("#divpop"+i).hide();
    }
    // var start = cookieData.indexOf(cookieName);
}


	$(document).ready(function(){
		$(".event_p01").mouseover(function(){
			$(this).children(".fa_cont").stop().animate({bottom: "0"}, 500)
		});
		$(".event_p01").mouseout(function(){
			$(this).children(".fa_cont").stop().animate({bottom: "-150%"}, 500)
		});
	});

function setcookie( name, value, expirehours ) {
var todayDate = new Date();
todayDate.setHours( todayDate.getHours() + expirehours );
document.cookie = name + "=" + escape( value ) + "; path=/; expires=" + todayDate.toGMTString() + ";"
}

</script>

<script language="JavaScript1.2">
isIE=document.all;
isNN=!document.all&&document.getElementById;
isN4=document.layers;
isHot=false;
function ddInit(e){

  topDog=isIE ? "BODY" : "HTML";
  hotDog=isIE ? event.srcElement : e.target;
  idx=hotDog.id.substr(hotDog.id.length-1,1);
  whichDog=isIE ? eval("document.all.divpop" + idx) : document.getElementById("divpop" + idx);
  while (hotDog.id!=hotDog.id&&hotDog.tagName!=topDog){
    hotDog=isIE ? hotDog.parentElement : hotDog.parentNode;
  }
  if (hotDog.id){
    offsetx=isIE ? event.clientX : e.clientX;
    offsety=isIE ? event.clientY : e.clientY;
    nowX=parseInt(whichDog.style.left);
    nowY=parseInt(whichDog.style.top);
    ddEnabled=true;
    document.onmousemove=dd;
  }
}
function dd(e){
  if (!ddEnabled) return;
  whichDog.style.left=isIE ? nowX+event.clientX-offsetx : nowX+e.clientX-offsetx;
  whichDog.style.top=isIE ? nowY+event.clientY-offsety : nowY+e.clientY-offsety;
  return false;
}
function ddN4(whatDog){
  if (!isN4) return;
  N4=eval(whatDog);
  N4.captureEvents(Event.MOUSEDOWN|Event.MOUSEUP);
  N4.onmousedown=function(e){
    N4.captureEvents(Event.MOUSEMOVE);
    N4x=e.x;
    N4y=e.y;
  }
  N4.onmousemove=function(e){
    if (isHot){
      N4.moveBy(e.x-N4x,e.y-N4y);
      return false;
    }
  }
  N4.onmouseup=function(){
    N4.releaseEvents(Event.MOUSEMOVE);
  }
}
function hideMe(id){
  if ( document.getElementById('chkbox'+id).checked ) {
    setCookie( "mainPop"+id, "done" , 1 );
 document.getElementById('chkbox'+id).checked = false;
  }
  if (isIE||isNN) document.getElementById('divpop'+id).style.visibility="hidden";
  else if (isN4) document.divpop.visibility="hide";
}
function setCookie( name, value, expiredays ) {
  var todayDate = new Date();
  todayDate.setDate( todayDate.getDate() + expiredays );
  document.cookie = name + "=" + escape( value ) + "; path=/; expires=" + todayDate.toGMTString() + ";"
}
document.onmousedown=ddInit;
document.onmouseup=Function("ddEnabled=false");
</script>


<script>
	$(document).ready(function(){
		$(".event_p01 img").mouseover(function(){
			$(this).children(".fa_cont").stop()
				.animate({bottom: "+=150%"}, 1000)
		});
	});
</script>


<script>
		function local(params) {
			location.href="?lang="+params;
		}

		var swiper = new Swiper(".notice-swiper", {
		direction: "vertical",
		slidesPerView: 1,
		pagination: {
			el: ".swiper-pagination",
			clickable: true,
		},
		autoplay: {
			delay: 5000,
			disableOnInteraction: false,
		},
	});
	</script>