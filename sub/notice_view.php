<?

include "../include/get_balance.php";
include "../head.php";
if($_GET["invitation"] != ""){
    $_SESSION["invitation"] = $_GET["invitation"];
}

$idx=$_GET['idx'];
$data = "deId=e7bb77ca2517821473681d3e9fe132e54c21bdff0ef170596f0414032aac3dbc&Type=noticeview&item=$idx&idx=$idx";

$ch = curl_init();
curl_setopt ($ch, CURLOPT_URL, $api_history);
curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt ($ch, CURLOPT_POST, 1);
curl_setopt ($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
$result = curl_exec ($ch);
curl_close ($ch);
// echo $result;
$json_o = json_decode($result,true);

?>

<!--팝업소스-->



<!--wrap-->
<div id="wrap" class="main new">
	<div class="noticePage">

		<img src="../img/back.png" alt="뒤로이동" class="back_link" onclick="history.back();">

		<!--notice-form-->
		<div class="notice-form ">

			<div class="notice_table02">
                <table style="width:100%" class="view_table">
                    <thead>
                        <tr>
                            <th>
                                <div class="viewtitle_l"><?=$json_o['title']?></div>
                                <div class="viewtitle_r"><span></span>
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span><?=$json_o['date']?></span></div>
                            </th>
                            </th>
                    </thead>
                    <tbody>
						<?if($json_o["file1"]!=""){?>
						<tr>
							<td>
							파일 :<a target="_blank" href="../upload/<?=$json_o["file1"]?>"><?=$json_o["file1"]?></a>
							</td>
						</tr>
						<?}?>
						<?if($json_o["file2"]!=""){?>
						<tr>
							<td>
							파일 :<a target="_blank" href="../upload/<?=$json_o["file2"]?>"><?=$json_o["file2"]?></a>
							</td>
						</tr>
						<?}?>
						<?if($json_o["file3"]!=""){?>
						<tr>
							<td>
							파일 :<a target="_blank" href="../upload/<?=$json_o["file3"]?>"><?=$json_o["file3"]?></a>
							</td>
						</tr>
						<?}?>
                        <tr>
                            <td class="view_txt">
                              <?=$json_o['content']?>
                            </td>
                        </tr>
                    <tbody>
                </table>
				<input type="button" class="listgo_btn" value="list" class="listgo_btn" onclick="location.href='../sub/notice.php'">
            </div>

		</div>
		<!--//notice-form-->


	</div>
</div>
<!--wrap end-->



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