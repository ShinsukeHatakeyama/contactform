<?php

mb_internal_encoding("utf8");
$PDO = new PDO("mysql:dbname=lesson01;host=localhost;","root","");

$SQL = "INSERT INTO contactform(name,mail,age,comments)VALUES(?,?,?,?);";
$STMT = $PDO->prepare($SQL);
$STMT->bindValue(1,$_POST['name']);
$STMT->bindValue(2,$_POST['mail']);
$STMT->bindValue(3,$_POST['age']);
$STMT->bindValue(4,$_POST['comments']);
$STMT->execute();


?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォームを作る</title>
    <link rel="stylesheet" type="text/css" href="style2.css">
</head>

<body>
    <h1>お問い合わせフォーム</h1>
    <div class="confirm">
        <p>お問い合わせありがとうございました。
            <br>3営業日以内にご連絡いたします。
        </p>

        <div class="buttons">
            <form action="index.html">
                <input type="submit" class="button1" value="戻る"/>
            </form>
        </div>