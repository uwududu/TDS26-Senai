<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cad. Produto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="formulario">
        <form  method="post" action="nota.php">
            <h1>Calculador de Media</h1>
            <h3>Nome do Aluno</h3> 
            <input type="text" class="cad" name="nome">
            <h3>Nota 1</h3> 
            <input type="decimal" class="cad" name="nota1">
            <h3>Nota 2</h3>
            <input type="decimal" class="cad" name="nota2">
            <br><br>
            <input type="submit" value="Cadastrar Produto" class="cadastro" >
        </form>
    </div>

         <?php
            $linhas = file("media.txt", FILE_IGNORE_NEW_LINES);
            $resultado = null;
           ?>

     <table border="1">
        <tr>
            <th>Nome</th>
            <th>Nota 1</th>
            <th>Nota 2</th>
            <th>Média</th>
            <th>Aprovado ou Reprovado</th>
        </tr>
        <?php foreach($linhas as $linha){
            $notas = explode(" | ", $linha);

            $nota1 = (float) $notas[1];
            $nota2 = (float) $notas[2];
            $media = ($nota1 + $nota2) / 2;

            if($media >= 6.75){
                $resultado = "Aprovado";
                $cor_fundo = '#113D63';
            }
            else{
                $resultado = "Reprovado";
                $cor_fundo = '#FF0000';
            }
        ?>
        <tr>
            <td><?= $notas[0] ?></td>
            <td><?= $notas[1] ?></td>
            <td><?= $notas[2] ?></td>
            <td style="color: <?= $cor_fundo; ?>"; ><?= $media ?></td>
            <td style="color: <?= $cor_fundo; ?>"; ><?= $resultado ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>