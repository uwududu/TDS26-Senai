<?php
    $km = $_POST['km'];
    $L = $_POST['L'];

    $linha = $km . " | " . $L . " | " . PHP_EOL;

    file_put_contents('kms_l.txt', $linha, FILE_APPEND);

    header('Location: index.php');
    exit;