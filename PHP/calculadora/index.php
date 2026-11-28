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
        <form  method="post" action="salvar.php">
            <h1>Calculadora</h1>
            <h3>Primeiro Valor</h3> 
            <input type="number" class="cad" name="n1" required>
            <h3>Segundo Valor</h3> 
            <input type="number" class="cad" name="n2" required>
            <h3>Operação</h3>
            <select name="oper" class="cad" required>
                <option value="soma">Soma</option>
                <option value="subtracao">Subtração</option>
                <option value="multiplicacao">Multiplicação</option>
                <option value="divisao">Divisão</option>
            </select>
            <br><br>
            <input type="submit" value="Calcular" class="cadastro" >
        </form>
    </div>

         <?php
            $linhas = file("soma.txt", FILE_IGNORE_NEW_LINES);
            $valorF = 0;
           ?>

     <table border="1">
        <tr>
            <th>Primeiro Valor</th>
            <th>Segundo Valor</th>
            <th>Operação</th>
            <th>Resultado</th>
        </tr>
        <?php foreach($linhas as $calculo){
            $soma = explode(" | ", $calculo);

            $n1 = (int) $soma[0];
            $n2 = (int) $soma[1];


            if($soma[2] == 'soma'){
                $valorF = $n1 + $n2;
            }
            else if ($soma[2] == 'subtracao'){
                $valorF = $n1 - $n2;
            }
            else if ($soma[2] == 'multiplicacao'){
                $valorF = $n1 * $n2;
            }
            else{
                $valorF = $n1 / $n2;
            }
        ?>
        <tr>
            <td><?= $soma[0] ?></td>
            <td><?= $soma[1] ?></td>
            <td><?= $soma[2] ?></td>
            <td><?= $valorF ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>