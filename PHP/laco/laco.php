<h1>Gerador de Tabuada</h1>
<form method="post">
    <input type="number" name="numero" placeholder="v1" required><br><br>
    <input type="number" name="numero2" placeholder="v2" required>
    <br><br>
    <button type="submit">sim</button>
</form>
<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $numero = $_POST['numero'];
    $numero2 = $_POST['numero2'];
    for($j = $numero; $j <= $numero2; $j++){
    echo "<br>";
        for($i = 1; $i <= 10; $i++){
            echo "$j x $i = " . ($j * $i) . "<br>";
        }
    }
}
?>