<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
     <div class="formulario">
        <form  method="post">
            <h1>Media de notas</h1>
            <h3 style="color:white; font-weight:bold;">Nome do Primeiro Aluno</h3> 
            <input type="text" class="cad" name="nmAluno1">
            <h3>Primeira nota do Primeiro Aluno</h3> 
            <input type="decimal" class="cad" name="nota1A1">
            <h3>Segunda nota do Primeiro Aluno</h3>
            <input type="decimal" class="cad" name="nota2A1">
            <h3 style="color:white; font-weight:bold;">Nome do Segundo Aluno</h3>
            <input type="text" class="cad" name="nmAluno2">
            <h3>Primeira nota do Segundo Aluno</h3>
            <input type="decimal" class="cad" name="nota1A2">
            <h3>Segunda nota do Segundo Aluno</h3>
            <input type="decimal" class="cad" name="nota2A2">
            <br><br>
            <input type="submit" value="" class="cadastro" >
        </form>
    </div>

    <?php

// PARTE QUE CRIA O ARQUIVO TXT COM OS NOMES, NOTAS, MEDIAS E MEDIA TOTAL DOS DOIS ALUNOS

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $nmAluno1 = $_POST['nmAluno1'];
        $nota1A1 = $_POST['nota1A1'];
        $nota2A1 = $_POST['nota2A1'];
        $mediaA1 = ($nota1A1 + $nota2A1) / 2;
        $nmAluno2 = $_POST['nmAluno2'];
        $nota1A2 = $_POST['nota1A2'];
        $nota2A2 = $_POST['nota2A2'];
        $mediaA2 = ($nota1A2 + $nota2A2) / 2;
        $mediaT = ($mediaA1 + $mediaA2)  /2;

        // CRIAÇÃO DO ARQUIVO TXT

        $linha = $nmAluno1 . " | " . $nota1A1 . " | " . $nota2A1 . " | " . $mediaA1 . " | "
        . $nmAluno2 . " | " . $nota1A2 . " | " . $nota2A2 . " | " . $mediaA2 . " | " . $mediaT . PHP_EOL;
        file_put_contents('forLixo.txt', $linha, FILE_APPEND);
    }
?>

<!-- PARTE DA TABELA COM OS DADOS DO TXT -->
    <table border="1">
    <tr>
        <th>Nome Aluno 1</th>
        <th>Nota 1 Aluno 1</th>
        <th>Nota 2 Aluno 1</th>
        <th>Média Aluno 1</th>
        <th>Nome Aluno 2</th>
        <th>Nota 1 Aluno 2</th>
        <th>Nota 2 Aluno 2</th>
        <th>Média Aluno 2</th>
        <th>Média Total</th>
    </tr>

    <?php
        $linhas = file("forLixo.txt", FILE_IGNORE_NEW_LINES);
    ?>
    <?php foreach($linhas as $linha){
        $notas = explode (" | ", $linha);

// PARTE DE DEFINIR COR DAS NOTAS,

        $notasTotais = [1, 2, 5, 6];
        $corNotas = [];

        for($i = 0; $i < count($notasTotais); $i++){
            $idx = $notasTotais[$i];

            if((float)$notas[$idx] < 6){
                $corNotas[$idx] = '#FF0000';
            }
            else{
                $corNotas[$idx] = '#ffffff';
            }
        }

        $mediaA1 = (float) $notas[3];
        $mediaA2 = (float) $notas[7];
        $mediaT = (float) $notas[8];

        if($mediaA1  <=6.45 && $mediaA2 <=6.45 && $mediaT <=7){
            $bg_color = '#FF0000';
        }
        else{
            $bg_color = '#21b200';
        }

    ?>

    <tr>
        <td><?= $notas[0] ?></td>
        <td style="background-color: <?= $corNotas[1]; ?>"; ><?= $notas[1] ?></td>
        <td style="background-color: <?= $corNotas[2] ?>"; ><?= $notas[2] ?></td>
        <td style="background-color: <?= $bg_color; ?>"; ><?= $notas[3] ?></td>
        <td><?= $notas[4] ?></td>
        <td style="background-color: <?= $corNotas[5]; ?>"; ><?= $notas[5] ?></td>
        <td style="background-color: <?= $corNotas[6]; ?>"; ><?= $notas[6] ?></td>
        <td style="background-color: <?= $bg_color; ?>"; ><?= $notas[7] ?></td>
        <td style="background-color: <?= $bg_color; ?>"; ><?= $notas[8] ?></td>
    </tr>
    <?php } ?>
    </table>
</body>
</html>