<?
include "com.php";
$print=$_POST["print"];
?>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta http-equiv="refresh" content="180;url=">
<!doctype html>
<html lang="ko">
<link href="./css/print.css?v=15" rel="stylesheet">

<head>
    <title>Icopay </title>

    <style type="text/css">
    body {
        width: 100%;
        height: 100%;
        margin: 0;
        padding: 0;
        background-color: #FAFAFA;
        font: 12pt "Tahoma";
    }

    * {
        box-sizing: border-box;
        -moz-box-sizing: border-box;
        margin: 0px;
        padding: 0px;
    }

    .sp6 {
        height: 6px;
        clear: both;
    }

    .page {
        width: 210mm;
        min-height: 297mm;
        padding: 10mm 10mm;
        margin: 10mm auto;
        border: 1px #D3D3D3 solid;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgb(0 0 0 / 10%);
    }

    .subpage {
        height: 257mm;
    }

    @page {
        size: A4;
        margin: 0;
    }

    @media print {

        html,
        body {
            width: 210mm;
            height: 297mm;
        }

        .page {
            margin: 0;
            border: initial;
            border-radius: initial;
            width: initial;
            min-height: initial;
            box-shadow: initial;
            background: initial;
            page-break-after: always;
        }
    }
    tr td:nth-child(2){
        font-size: 11px;
        text-align: left;
        padding-left: 10px;
    }
    </style>

</head>

<body onload=print()>
    <!--page-->
    <div class="book">
        <?
        foreach ($print as $key => $value) {
            $total_pv=0;
			$sql = "select * from product_order where idx='$value'  ";
			$db->get($sql, $rs, $rn);
			$member_code = $rs[0]['c_code'];
			$order_code = $rs[0]['order_code'];
            $total_pv =$total_pv+ $rs[0]['pv'];
			$sql = "select * from cust_member where C_CODE='$member_code'  ";
			$db->get($sql, $ms, $mn);
			?>

<?

for($kk=0; $kk<=0;$kk++){?>
        <div class="page">
            <!--page01-->
            <div class="page01">
                <p class="tit01">거래명세서</p>
                <div class="table-form01">

                    <!--top-head-->
                    <div class="top-head">
                        <div class="L-item" style="    width: calc(100% - 248px);">

                            <div class="line1 ber-b">
                                <dl class="dl-form">
                                    <dt class="title">주문번호</dt>
                                    <dd class="textform"><input style="font-size:6px !important;" type="text" value="<?=$rs[0]["order_code"]?>">
                                    </dd>
                                </dl>

                            </div>

                            <div class="line1 ber-b">
                            <dl class="dl-form">
                                    <dt class="title">주문일자</dt>
                                    <dd class="textform">
										<input type="text" value="<?=substr($rs[0]["c_date"], 0, 10)?>">
                                    </dd>
                                </dl>
                            </div>

                            <div class="line1 ber-b">
                                <dl class="dl-form">
                                    <dt class="title">아이디</dt>
                                    <dd class="textform ber-r"><input type="text" value="<?=$ms[0]["C_ID"]?>"></dd>
                                </dl>
                                <dl class="dl-form">
                                    <dt class="title">회원명</dt>
                                    <dd class="textform"><input type="text" value="<?=mb_substr($ms[0]["C_NAME"],0,1,"utf-8")."ㅇ".mb_substr($ms[0]["C_NAME"],2,1,"utf-8")?>"></dd>
                                </dl>
                            </div>

                            <div class="line1 ber-b">
                                <dl class="dl-form">
                                    <dt class="title">수령인</dt>
                                    <dd class="textform ber-r"><input type="text" value="<?=$rs[0]["r_name"]?>"></dd>
                                </dl>
                                <dl class="dl-form">
                                    <dt class="title">연락처</dt>
                                    <dd class="textform"><input type="text" value="<?=mb_substr($rs[0]["buy_tel"],0,4,"utf-8")."ㅇㅇㅇㅇ".mb_substr($rs[0]["buy_tel"],8,5,"utf-8")?>"></dd>
                                </dl>
                            </div>

							<div class="line1 ber-b">
                            <dl class="dl-form" style="width:100%;">
                                    <dt class="title">주소</dt>
                                   <dd class="textform"><input type="text"
                                        value="(<?=$rs[0]['r_zip']?>) <?=$rs[0]["r_addr"]?> <?=$rs[0]["r_addr2"]?>">
                                </dd>
                                </dl>
                            </div>
                        </div>
                        <div class="R-item" style="width:248px;">
                            <p class="t1">주식회사 Icopay  &nbsp 대표이사 : 신동훈</p>
                            <p>사업자번호 : 805-88-02468</p>
                            <p>주소 : 대전광역시 대덕구 대화로 120, 1006호</p>
                            <p>(대화동, 가온비즈타워)</p>
                            <!-- <p>전화: 00-0000-0000</p> -->
                            <p>이메일주소: icopay@naver.com</p>
                        </div>
                    </div>
                    <!--//top-head-->

                    <div class="sp6"></div>

                    <!--top-body-->
                    <div class="top-body">
                        <table class="table01">
                            <tr>
                                <th class=>상품코드</th>
                                <th>상품명</th>
                                <th>수량</th>
                                <th>단위</th>
                                <th>BP</th>
                                <th>금액</th>
                            </tr>
                            <?php
            $sql = "select a.*,b.pname,b.pr_img,b.c_set,b.set_product from product_buy as a left join product as b on a.code = b.code where a.c_order='$order_code'  order by a.idx desc";

    $db->get($sql, $pros, $pron);

    foreach ($pros as $key => $value) {
        if ($value["c_set"] == 0) {


            // if($value["prices"] > 0 && $value["prices"] <$value["price"]){
            // 	$price=$value["prices"];
            // }else{
            // 	$price=$value["price"];
            // }
            ?>
                            <tr>
                                <td><?=$value["code"]?></td>

                                <td><?=$value['pname']?></td>

                                <td><?=$value['su']?></td>

                                <td>EA</td>

                                <td><?=number_format($value['pv'])?></td>

                                <td><?=number_format($value['total'])?></td>

                            </tr>
                            <?} else {
                                $set_product = explode("^&^", $value["set_product"]);

                                $set_count = count($set_product);

                                ?>
							<tr>
                                <td><?=$value["code"]?></td>

                                <td><?=$value['pname']?></td>

                                <td><?=$value['su']?></td>

                                <td>SET</td>

                                <td><?=number_format($value['pv'])?></td>

                                <td><?=number_format($value['total'])?></td>

                            </tr>

<?php
foreach ($set_product as $kkk => $v) {
    $v = explode("//", $v);
    $code = $v[0];
    $su = $v[1];
    $s = "select * from product where 1=1 and code='$code' order by idx desc";

    $db->get($s, $ps, $pn);

    if ($kkk==$set_count-1) {
        $st="border-left: 1px solid #1e607d;border-right: 1px solid #1e607d;border-bottom: 1px solid #1e607d;";
    } else {
        $st="border-left: 1px solid #1e607d;border-right: 1px solid #1e607d;";
    }


    ?>

							 <tr>
                                <td><?=$ps[0]["code"]?></td>

                                <td>&nbsp;&nbsp;><?=$ps[0]['pname']?></td>

                                <td><?=$su*$value['su']?></td>

                                <td>SUB</td>

                                <!-- <td><?=$ps[0]['price']?></td> -->
                                <td>0</td>

                                <!-- <td><?=number_format($value['total'])?></td> -->
                                <td>0</td>

                            </tr>
<?}
}
    }
    ?>


                        </table>
                    </div>
                    <!--//top-body-->

                    <div class="sp6"></div>

                    <!--합계-->
                    <div class="top-bottom">
                        <table class="table02">
                            <tr>
                                <td>합계</td>
                                <!-- <td></td> -->
                                <td></td>
                                <td><?=number_format($rs[0]["pv"])?>BP</td>
                                <td><?=number_format($rs[0]["totalPrice"])?></td>
                            </tr>
                        </table>
                    </div>
                    <!--//합계-->

                    <div class="sp6"></div>

                    <!--top-bottom-->
                    <div class="top-bottom">
                        <table class="table03">
                            <tr>
                                <td>인 수 방 법</td>
                                <td>택배수령</td>
                                <td>담 당 자</td>
                                <td></td>
                            </tr>
                        </table>
                    </div>
                    <!--//top-bottom-->

                    <!--top-bottom-->
                    <div class="top-bottom" style="height:51px;border-top:none;">
                        <table class="table04">
                            <tr>
                                <td rowspan="2" class="td01">비고</td>
                                <td rowspan="2" class="td02"></td>
                                <td class="td03 ber-b">인 수 자 확 인</td>
                                <td class="td04 ber-b"><span>(인)</span></td>
                            </tr>
                            <tr>
                                <td class="td03">출 고 확 인</td>
                                <td class="td04"><span>(인)</span></td>
                            </tr>
                        </table>
                    </div>
                    <!--//top-bottom-->
					 <div class="sp6"></div>
					<!--전표정보-->
					<div class="section-b">
						<p class="tit">현금영수증 / 신용카드매출전표</p>
						<div class="box-1">
							<ul>
								<li>
									<p class="p1">가맹점번호</p>
									<p></p>
								</li>
								<li>
									<p class="p1">카드번호</p>
									<p></p>
								</li>
								<li>
									<p class="p1">카드종류</p>
									<p></p>
								</li>
							</ul>
							<ul>
								<li>
									<p class="p1">주문일자</p>
									<p></p>
								</li>
								<li>
									<p class="p1">거래종류</p>
									<p></p>
								</li>
								<li>
									<p class="p1"></p>
									<p></p>
								</li>
							</ul>
							<ul>
								<li>
									<p class="p1">승인번호</p>
									<p></p>
								</li>
								<li>
									<p class="p1">공급가액</p>
									<p></p>
								</li>
								<li>
									<p class="p1">부가가치세</p>
									<p></p>
								</li>
							</ul>
							<ul>
								<li>
									<p class="p1">할부</p>
									<p></p>
								</li>
								<li>
									<p class="p1">승인일자</p>
									<p></p>
								</li>
								<li>
									<p class="p1">합계</p>
									<p></p>
								</li>
							</ul>
						</div>
					</div>

                </div>
            </div>
            <!--//page01-->
        </div>
		<?}?>

        <div class="page">
            <!--page01-->
            <div class="page01">
                <div class="table-form01">

                    <!--top-head-->
                    <div class="termsBox">
                        * 상품 대금의 지급시기 및 방법 * 청약철회 등의 효과<br>
                        회원은 주문과 동시에 상품 대금 전액을 신용카드, 입금의 방법으로 Icopay (이하 “회사”라 칭함)에 지불하여야 합니다.<br>
                        <br>
                        * 상품의 인도시기 또는 용역의 제공시기<br>
                        배달 수령: 상품 대금의 입금확인 후 영업일 기준으로 통상 5일 이내에 주문 시 신청된 주소로 배달됩니다.<br>
                        <br>
                        * 상품의 품질보증 및 사후관리<br>
                        소비자기본법 제 55조의 규정에 의거 회사의 상품구입 또한 사용한 회원은 동 상품으로 인한 피해의 구제를 한국소비자보호원에 청구할 수 있습니다.<br>
						회사 소비자상담실에서는 상품 및 사업과 관련하여 회원 스스로를 해결할 수 없는 분쟁이 발생되었을 경우 전담하여 처리하고 있습니다.
                        <br>
                        * 공지사항<br>
                        1. 상품 주문 시 상품 대금 외에 일체의 가입비를 받지 않습니다.<br>
                        2. 입금의 경우 주문자와 동명을 사용하여야 합니다.<br>
                        3. 카드 매출의 청약철회는 7일 경과 후 카드사에 확인하시기 바랍니다.<br>
                        4. 청약철회 시 교부 받은 상품구매계약서, 청약철회신청서, 신분증, 카드 전표, 본인이 수령한 상품을 갖추어 신청하십시오.<br>
                        <br>
                        * 청약철회 등<br>
                        이미 인수받은 상품을 반환하여야 하며 회사는 상품을 반환 받은 날로부터 3영업일 이내 대금을 환급하여야 합니다. <br>회사가 3영업일 이내에
                        환급하지 않을 경우에는 지연이자를 가산한 금액을 환급 받을 수 있습니다. 단,<br>
                        상품의 인도일로부터 14일내 가능 합니다.<br>
                        <br>
                        * 청약철회 등을 할 수 없는 경우<br>
                        1.반품하고자 하는 상품이 구매계약을 체결한 날로부터 14일을 초과하는 경우<br>
                        2. 회원의 책임 있는 사유로 재화 등이 멸실 또는 훼손된 경우<br>
                        4. 복제할 수 있는 재화 등의 포장을 훼손한 경우<br>
                        5. 회원의 주문에 의하여 개별적으로 생산되는 재화 등에 대한 것으로서 청약철회 등을 인정하면 회사에 회복할 수 없는 중대한 피해가 예상되는 경우<br>
                        <br>
                        * 교환<br>
                        교환이라 함은 회원이 회사에서 구입한 상품을 정당한 사유로 동일상품으로 교환하는 것을 말하며, 타 상품으로의 교환을 의미하지 않습니다.<br>
                    </div>
                    <!--//top-head-->

					<!--termsBox2-->
					<div class="termsBox2">
						<p class="h-tit">청약 철회 신청서</p>
						<p class="s-tit">수신자 인적사항 및 연락처</p>
						<div class="table_box">
							<table>
								<tr>
									<td class="s1">성명</td>
									<td class="s2"><input type="text"></td>
								</tr>
								<tr>
									<td class="s1">주소</td>
									<td class="s2"><input type="text"></td>
								</tr>
								<tr>
									<td class="s1">연락처</td>
									<td class="s2"><input type="text"></td>
								</tr>
							</table>
						</div>
						<p class="s-tit">반품신청서</p>
						<div class="table_box">
							<table>
								<tr>
									<td class="s1">주문날짜</td>
									<td class="s2"><input type="text"></td>
								</tr>
								<tr>
									<td class="s1">제품명</td>
									<td class="s2"><input type="text"></td>
								</tr>
								<tr>
									<td class="s1">제품수량</td>
									<td class="s2"><input type="text"></td>
								</tr>
								<tr>
									<td class="s1">금액</td>
									<td class="s2"><input type="text"></td>
								</tr>
								<tr>
									<td class="s1">반품 사유</td>
									<td class="s2"><input type="text"></td>
								</tr>
							</table>
						</div>
						<div class="terms_sine">
							<p>‘방문판매 등에 관한 법률’ 제8조, 제17조 및 제29조 제3항에 따라 위와 같이 청약을 철회하거나 계약을 해제함을 알립니다. </p>
							<ul class="date_ul">
								<li>년</li>
								<li>월</li>
								<li>일</li>
							</ul>
							<div style="margin-top: 15px;">
								<p style="float:left;">성명</p>
								<p style="float:right;">(서명 혹은 인)</p>
							</div>
						</div>
					</div>
					<!--//termsBox2-->

                    <div class="sp6"></div>



                    <div class="sp6"></div>

                    <!--합계-->
					<!--
                    <div class="top-bottom">
                        <table class="table02">
                            <tr>
                                <td>합계</td>
                                <td></td>
                                <td><?=number_format($total_pv)?>PV</td>
                                <td><?=number_format($rs[0]["totalPrice"])?></td>
                            </tr>
                        </table>
                    </div>
					-->
                    <!--//합계-->

                    <div class="sp6"></div>

                    <!--top-bottom-->
					<!--
                    <div class="top-bottom">
                        <table class="table03">
                            <tr>
                                <td>인 수 방 법</td>
                                <td>택배수령</td>
                                <td>담 당 자</td>
                                <td></td>
                            </tr>
                        </table>
                    </div>
					-->
                    <!--//top-bottom-->

                    <!--top-bottom-->
					<!--
                    <div class="top-bottom" style="height:51px;border-top:none;">
                        <table class="table04">
                            <tr>
                                <td rowspan="2" class="td01">비고</td>
                                <td rowspan="2" class="td02"></td>
                                <td class="td03 ber-b">인 수 자 확 인</td>
                                <td class="td04 ber-b"><span>(인)</span></td>
                            </tr>
                            <tr>
                                <td class="td03">출 고 확 인</td>
                                <td class="td04"><span>(인)</span></td>
                            </tr>
                        </table>
                    </div>
					-->
                    <!--//top-bottom-->

                </div>
            </div>
            <!--//page01-->
        </div>

    </div>
    <?}?>
    <!--//page-->


</body>

</html>