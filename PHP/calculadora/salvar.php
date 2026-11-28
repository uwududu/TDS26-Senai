<?php
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    $oper = $_POST['oper'];

    $linha = $n1 . " | " . $n2 . " | " . $oper . PHP_EOL;

    file_put_contents('soma.txt', $linha, FILE_APPEND);

    header('Location: index.php');
    exit;