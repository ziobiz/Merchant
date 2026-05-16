<?

include "../include/get_balance.php";
$notice = curl_c($api_history, "&Type=notice&gubun=notice");
$notice = json_decode($notice,true);

include "../head.php";
if($_GET["invitation"] != ""){
    $_SESSION["invitation"] = $_GET["invitation"];
}
?>

<!--팝업소스-->



<!--wrap-->
<div id="wrap" class="main new">
	<div class="noticePage">

		<img src="../img/back.png" alt="뒤로이동" class="back_link" onclick="location.href='../login.php'">

		<!--notice-form-->
			<div class="notice-form ">

				<ul>
					<?
					$num = count($notice);
					foreach ($notice as $key => $value) {

						$idx = $value['idx'];

						if($value["date"] == "")continue;
						?>
					<!--한줄-->
					<li onclick="location.href='../sub/notice_view.php?idx=<?=$idx?>'">
						<div class="noticeArea">
							<div class="txt">
								<?=$value["title"]?>
							</div>
							<div class="noticeinfo">
								<div class="num"><?=$num?></div>
								<p class="date"><?=$value["date"]?></p>
							</div>
						</div>
					</li>
					<!--//한줄-->
					<?$num--;}?>
				</ul>
			</div>
			<!--//notice-form-->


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