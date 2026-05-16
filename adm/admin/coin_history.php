<?php

        if (isset($_GET['currency']))
        {
                $currency = $_GET['currency'];
        }
        else
        {
                $currency = 'BTC';
        }

        if (isset($_GET['deId']))
        {
                $deId = $_GET['deId'];
        }
        else
        {
                $deId = 'klgl094jglsj2fgqamnvu9y';
        }

        if (isset($_GET['account']))
        {
                $account = $_GET['account'];
        }
        else
        {
                $account = '*';
        }

?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

        <title>BTC</title>


<style>
h1 {
    border-bottom: 3px solid #cc9900;
    color: #996600;
    font-size: 30px;
}
table, th , td {
    border: 1px solid grey;
    border-collapse: collapse;
    padding: 5px;
}
table tr:nth-child(odd) {
    background-color: #f1f1f1;
}
table tr:nth-child(even) {
    background-color: #ffffff;
}
</style>

</head>

<body>
<h1>내역</h1>
<br>
* 계정예) coin , hello@coin.com , ...
<br><br>
<form action="coin_history.php" method="get">
계정: <input type="text" name="account" value="<?=$account?>"><br>
 
<br>
<input type="submit" value="확인">
</form>
<br>

<?php

	$list_api		=  "http://btc.10kan.io/Mobile/Wallet/lists";

        $ch = curl_init();
        curl_setopt ($ch, CURLOPT_URL, $list_api);

        curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 1);

        curl_setopt ($ch, CURLOPT_POST, 1);
        curl_setopt ($ch, CURLOPT_POSTFIELDS, 'deId='.$deId.'&bitAccount='.$account);

        curl_setopt ($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec ($ch);
        curl_close ($ch);
        $json_o = json_decode($result, true);


        $arr = $json_o['data'];


        echo '<table>';
        echo '<tr><td>번호</td><td>account</td><td>address</td><td align=center>거래날짜</td><td>category</td><td>otheraccount</td><td>금액('.$currency.')</td><td>fee</td><td>confirmations</td><td>Blockchain</td></tr>';

        $num = 0;
        foreach($arr as $ex)
        {
                $num = $num + 1;

                echo '<tr>';

                echo '<td>'.$num.'</td>';
                echo '<td align=center>'.$ex['account'].'</td>';
                echo '<td align=center>'.$ex['address'].'</td>';
                echo '<td>'.date('Y-m-d H:i:s', $ex['time']).'</td>';
                echo '<td align=center>'.$ex['category'].'</td>';
                echo '<td align=right>'.$ex['otheraccount'].'</td>';
                echo '<td align=right>'.number_format($ex['amount'],8,".",",").'</td>';

                if ($ex['fee']) {
                        echo '<td align=right>'.number_format($ex['fee'],8,".",",").'</td>';
                } else {
                        echo '<td align=right></td>';
                }

                echo '<td align=right>'.$ex['confirmations'].'</td>';
                if ($ex['txid']) {
                        echo '<td align=right><a href="https://blockchain.info/tx/'.$ex['txid'].'">Blockchain</a></td>';
                } else {
                        echo '<td align=right></td>';
                }

                echo '</tr>';
        }

        echo '</table>';



?>

</body>
</html>