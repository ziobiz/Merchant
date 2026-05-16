<?

include "../include/get_balance.php";

include "../head.php";

// $main = curl_c($api_history, "&Type=shop&sdate=$sdate&edate=$edate&userid=" . $_SESSION['member_id']);
// $main = json_decode($main, true);

$pop = curl_c($api_history, "&Type=pop&sdate=$sdate&edate=$edate&userid=" . $_SESSION['member_code']);
$pop = json_decode($pop, true);

// $top_banner = curl_c($api_history, "&Type=slide&sdate=$sdate&edate=$edate&userid=" . $_SESSION['member_code'] . "&gubun=0");
// $top_banner = json_decode($top_banner, true);

// $mid_banner = curl_c($api_history, "&Type=slide&sdate=$sdate&edate=$edate&userid=" . $_SESSION['member_code'] . "&gubun=1");
// $mid_banner = json_decode($mid_banner, true);

// $bottom_banner = curl_c($api_history, "&Type=slide&sdate=$sdate&edate=$edate&userid=" . $_SESSION['member_code'] . "&gubun=2");
// $bottom_banner = json_decode($bottom_banner, true);

$best = curl_c($api_history, "&Type=shop&cate1=$cate1_se&cate2=$cate2_se&cate3=$cate3_se&tag=1");
$best = json_decode($best, true);
// $new = curl_c($api_history, "&Type=shop&cate1=$cate1_se&cate2=$cate2_se&cate3=$cate3_se&tag=2");
// $new = json_decode($new, true);
// $brand = curl_c($api_history, "&Type=shop&cate1=$cate1_se&cate2=$cate2_se&cate3=$cate3_se&tag=3");
// $brand = json_decode($brand, true);

$event = curl_c($api_history, "&Type=notice&cate1=$cate1_se&cate2=$cate2_se&cate3=$cate3_se&gubun=EVENT");
$event = json_decode($event, true);


?>
<? foreach ($pop as $key => $value) {

    $idx = $value["idx"];

?>
    <div id="divpop<?= $idx ?>" class="divpop" style="    box-shadow: 5px 5px 10px #00000082;display: none;">
        <table border="0" cellspacing="0" cellpadding="0" background="#330099" align="center">
            <tr>
                <td align=center border=0 colspan="2"><a href="https://Icopay .cafe24.com/sub/community_file_view.php?idx=<?= $idx ?>"><?= nl2br($value["content"]) ?></a></td>
            </tr>

            <tr>
                <td align="right" bgcolor="#333333" width="100%" height="30" colspan="2" style="padding:0px;">
                    <input type="checkbox" name="chkbox<?= $idx ?>" id="todaycloseyn<?= $idx ?>" value="checkbox" onFocus="this.blur();" onClick="closeWin(<?= $idx ?>);">
                    <font color="#ffffff" style="font-size:12px;">하루 동안 이 창을 열지 않습니다.
                        <b onClick="closeWin(<?= $idx ?>);return false" style="cursor:pointer;">[닫기]</b>
                    </font>&nbsp;
                </td>
            </tr>
        </table>
    </div>
<? } ?>


<script>
    //쿠키설정
    function setCookie(name, value, expiredays) {
        var todayDate = new Date();
        todayDate.setDate(todayDate.getDate() + expiredays);
        document.cookie = name + '=' + escape(value) + '; path=/; expires=' + todayDate.toGMTString() + ';'
    }

    //쿠키 불러오기
    function getCookie(name) {
        var obj = name + "=";
        var x = 0;
        while (x <= document.cookie.length) {
            var y = (x + obj.length);
            if (document.cookie.substring(x, y) == obj) {
                if ((endOfCookie = document.cookie.indexOf(";", y)) == -1)
                    endOfCookie = document.cookie.length;
                return unescape(document.cookie.substring(y, endOfCookie));
            }
            x = document.cookie.indexOf(" ", x) + 1;

            if (x == 0) break;
        }
        return "";
    }

    //닫기 버튼 클릭시
    function closeWin(key) {

        if ($("#todaycloseyn" + key).prop("checked")) {
            setCookie('divpop' + key, 'Y', 1);
        }
        $("#divpop" + key + "").hide();
    }

    $(function() {

        <? foreach ($pop as $key => $value) {
        ?>

            if (getCookie("divpop<?= $value['idx'] ?>") != "Y") {

                $("#divpop<?= $value['idx'] ?>").show();
            }
        <?
        } ?>
    });
</script>
<!--팝업소스-->
<style>
    #wrap {
        font-family: 'NanumBarunGothic', sans-serif;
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
<div id="wrap" class="main new">
    <!--wrap-->
    <!-- 상단 Top -->
    <?

    include "../top.php";

    ?>
    <!-- // 상단 Top -->


    <div class="swiper mySwiper">
        <div class="swiper-wrapper">

            <? foreach ($top_banner as $key => $value) {
                // print_r($value);
                if ($value["link"] != "") {
                    if ($value["target"] == 0) {
                        $top_banner_a = "<a href='$value[link]' target='_self'>";
                        $top_banner_a2 = "</a>";
                    } else {
                        $top_banner_a = "<a href='$value[link]' target='_blank'>";
                        $top_banner_a2 = "</a>";
                    }
                } else {
                    $top_banner_a = "";
                    $top_banner_a2 = "";
                }
            ?>
                <div class="swiper-slide">
					<?= $top_banner_a ?><img onclick="location.href='../sub/ord_registration.php';" src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $value['file'] ?>"><?= $top_banner_a2 ?>
				</div>
            <? } ?>

			<!--
            <div class="swiper-slide">
            	<img class="m_hide" src="../img/visual01.jpg">
            	<img class="pc_hide" src="../img/m-visual01.jpg">
				<div class="inner">
					<div class="visual-txt">
						<p class="txt-1">좋은 커피, <br> 좋은 사람들이 함께 합니다!</p>
						<div class="more-Btn">
							<a href="../sub/ord_registration.php?cate1_se=01">
								<img src="../img/main-moreBtn.png" />
							</a>
						</div>
					</div>
				</div>
            </div>
			-->

			<div class="swiper-slide">
            	<img src="../img/visual01.png" class="m_hide">
            	<img src="../img/visual01_m.png" class="pc_hide">
            </div>
			<div class="swiper-slide">
            	<img src="../img/visual02.png" class="m_hide">
            	<img src="../img/visual02_m.png" class="pc_hide">
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>




    <!-- Best Seller -->
    <div class="section_new02" style="width:100%;">
        <div class="main-seller-bg">
            <div class="pc_inner">
                <div class="title">
                    <p class="tit02">Best Seller</p>
                </div>

						<div class="swiper proBox-n contents_new02">
							<div class="swiper-wrapper">
								<? foreach ($best as $key => $value) {
									if ($key > 20) {
										break;
									}
								?>
								<div class="swiper-slide">
									<div class="prroduct_01">
										<div class="product_img"><a href="../sub/ord_registration_shop.php?code=<?= $value["code"] ?>"><img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $value['pr_img'] ?>" alt="상품 이미지" style="width: 100%;"></a></div>


										<div class="product_info">
											<p class="product_nm"><?=$value['pname']?></p>
											<?if($_SESSION["member_code"] != ""){


											?>
											<?if ($value["price"] > $value["prices"] && $value["prices"] != 0) {
													$percent = ($value["price"]-$value["prices"])/$value["price"]*100;
													?>
													<p class="product-mem">
														<span class="product_percent">
														<?=floor($percent*1)/1?>%
														</span>
														<span class="product_price"><del><?=number_format($value["price"])?></del></span>
														<span class="product_selling"><?=number_format($value["prices"])?> 원</span>
													</p>
												<?} else {?>
													<!-- <p><?=number_format($value["price"])?> 원</p> -->
													<p class="product-mem"><span class="product_selling"><?=number_format($value["price"])?> 원</span></p>
												<?}?>
											<?}else{?>
												<p class="product-nomem">
													<span class="product_price">소비자가</span>
													<span class="product_selling"><?=number_format($value["price"])?></span>
												</p>
											<?}?>
										</div>
									</div>
								</div>

								<? } ?>

							</div>
						</div>

            </div>
        </div>
    </div>
    <!-- Best Seller  END-->

    <div class="intro_banner">
			<img src="../img/banner01.png" class="m_hide">
			<img src="../img/banner01_m.png" class="pc_hide">
	</div>

	<!-- MD추천 -->
    <div class="section_new02" style="width:100%;">
        <div class="main-seller-bg">
            <div class="pc_inner">
                <div class="title">
                    <p class="tit02">MD 추천상품</p>
                </div>

						<div class="swiper proBox-n contents_new03">
							<div class="swiper-wrapper">
								<? foreach ($best as $key => $value) {
									if ($key > 20) {
										break;
									}
								?>
								<div class="swiper-slide">
									<div class="prroduct_01">
										<div class="product_img"><a href="../sub/ord_registration_shop.php?code=<?= $value["code"] ?>"><img src="<?=$_SERVER["HTTP_X_FORWARDED_PROTO"]?>://<?=$_SERVER['HTTP_HOST']?>/upload/<?= $value['pr_img'] ?>" alt="상품 이미지" style="width: 100%;"></a></div>


										<div class="product_info">
											<p class="product_nm"><?=$value['pname']?></p>
											<?if($_SESSION["member_code"] != ""){


											?>
											<?if ($value["price"] > $value["prices"] && $value["prices"] != 0) {
													$percent = ($value["price"]-$value["prices"])/$value["price"]*100;
													?>
													<p class="product-mem">
														<span class="product_percent">
														<?=floor($percent*1)/1?>%
														</span>
														<span class="product_price"><del><?=number_format($value["price"])?></del></span>
														<span class="product_selling"><?=number_format($value["prices"])?> 원</span>
													</p>
												<?} else {?>
													<!-- <p><?=number_format($value["price"])?> 원</p> -->
													<p class="product-mem"><span class="product_selling"><?=number_format($value["price"])?> 원</span></p>
												<?}?>
											<?}else{?>
												<p class="product-nomem">
													<span class="product_price">소비자가</span>
													<span class="product_selling"><?=number_format($value["price"])?></span>
												</p>
											<?}?>
										</div>
									</div>
								</div>

								<? } ?>
							</div>

						</div>

            </div>
        </div>
    </div>
    <!-- MD추천  END-->


<!--
	<div id="divpop2" style="box-shadow: rgba(0, 0, 0, 0.51) 3px 3px 10px; display: block;">
			<table border="0" cellspacing="0" cellpadding="0" background="#330099" align="center">
				<tr>
					<td class="pop-cont" align="center" border="0" colspan="2">
						<img src="../img/20230120.jpg" />
					</td>
				</tr>

				<tr>
					<td align="right" bgcolor="#333333" width="100%" height="30" colspan="2" style="padding:0px;">
					<label class="poplabel"><input type="checkbox" name="chkbox2" id="chkbox2" value="checkbox" onfocus="this.blur();" onclick="hideMe(2);">
					<font color="#ffffff" style="font-size:12px;color:#ffffff;padding-right: 10px;">하루 동안 이 창을 열지 않습니다.</font></label><font color="#ffffff" style="font-size:12px;color:#ffffff;padding-right: 10px;">
					<b onclick="hideMe(2);return false" style="cursor:pointer;">[닫기]</b></font>&nbsp;</td>
				</tr>
			</table>
	</div>
-->

<!-- 하단 Bot -->
<?

include "../bottom-new.php";

?>
<!-- // 하단 Bot -->

</div>
<!--wrap end-->





<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper('.swiper-container3', {
        direction: 'vertical',
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        autoplay: {
            delay: 500,
            disableOnInteraction: false,
        },
        slidesPerView: 5,
    });
</script>


<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper('.swiper-container2', {
        direction: 'vertical',
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        slidesPerView: 4,
    });
</script>


<script>
    var volume = "<?= $json_balance['volume'] ?>";
    var bonus = "<?= $json_balance["bonus_total"] ?>";

    var per = bonus / (volume * 3) * 100;

    if (per > 300) {
        per = 300;
    }
    var val = per / 3 * 0.01;

    if (isNaN(val)) {
        val = 0;
    }
    $('.circle01').circleProgress({
        value: per / 100,
        size: 100,
        fill: {
            gradient: ["#fb8c25"]
        }
    }).on('circle-animation-progress', function(event, progress) {
        $(this).find('strong').html(parseInt(per) + '<i>%</i>');
    });

    function getRandomArbitrary(min, max) {
        return Math.random() * (max - min) + min;
    }
</script>




<script>
    var swiper = new Swiper(".mySwiper", {
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
		autoplay: {
          delay: 5000,
            disableOnInteraction: false,
        },
		slidesPerView: 1,
		speed : 1000,
    });
</script>

<script>
    var swiper = new Swiper(".contents_new02", {
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
		autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
		breakpoints: {
        1: {
          slidesPerView: 1.5,
		  slidesPerGroup: 1,
			  delay: 3000,
            disableOnInteraction: false,
        },
        1024: {
          slidesPerView: 5,
			  delay: 3000,
            disableOnInteraction: false,
        },
      }
    });
</script>
<script>
    var swiper = new Swiper(".contents_new03", {
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
		autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
		breakpoints: {
        1: {
          slidesPerView: 1.5,
		  slidesPerGroup: 1,
			  delay: 3000,
            disableOnInteraction: false,
        },
        1024: {
          slidesPerView: 5,
			  delay: 3000,
            disableOnInteraction: false,
        },
      }
    });
</script>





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
</script>

<!--팝업소스-->
<script language="Javascript">
function setcookie( name, value, expirehours ) {
var todayDate = new Date();
todayDate.setHours( todayDate.getHours() + expirehours );
document.cookie = name + "=" + escape( value ) + "; path=/; expires=" + todayDate.toGMTString() + ";"
}
function closeWin() {
if ( document.notice_form.chkbox.checked ){
setcookie( "maindiv", "done" , 24 );
}
document.all['divpop'].style.display = "none";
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