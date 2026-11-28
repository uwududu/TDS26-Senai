<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>idk</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="formulario">
        <form  method="post" action="salvar.php">
            <h1>Kilometros por Litro</h1>
            <h3>KMs Rodados</h3> 
            <input type="number" class="cad" name="km" required>
            <h3>Litros no Tanque</h3> 
            <input type="number" class="cad" name="L" required>
            <br><br>
            <input type="submit" value="Calcular" class="cadastro" >
        </form>
    </div>

         <?php
            $linhas = file("kms_l.txt", FILE_IGNORE_NEW_LINES);
           ?>

     <table border="1">
        <tr>
            <th>KMs Rodados</th>
            <th>Litros no Tanque</th>
            <th>Resultado</th>
        </tr>
        <?php foreach($linhas as $calculo){
            $resultado = explode(" | ", $calculo);

            $km = (float) $resultado[0];
            $L = (int) $resultado[1];
            $media = $km / $L;


            if($media < 10){
                $cor_fundo = '#FF0000';
            }
            else if ($media <= 11){
                $cor_fundo = '#fffb00';
            }
            else{
                $cor_fundo = '#26ff00';
            }
        ?>
        <tr>
            <td><?= $km ?></td>
            <td><?= $L ?></td>
            <td style="background-color: <?= $cor_fundo; ?>;"><?= $media ?> Km/L</td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>