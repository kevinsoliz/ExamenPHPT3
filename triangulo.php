<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial;
            
        }
        form {
            width: 50%;
            margin-bottom: 10px;
        }
        label {
            display: block;
        }
        input {
            border: 1px solid grey;
            padding: 5px 10px;
        }
        button {
            background: dodgerblue;
            color: white;
            border: none;
            padding: 10px 15px;
        }
        button:hover{
            background: darkblue;
        }
    </style>
</head>
<body>
    <legend>Calcular área</legeend>
    <br>
    <br>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="base">Base</label>
        <input type="text" id="base" name="base">
        <br>
        <br>
        <label for="altura">Altura</label>
        <input type="text" id="altura" name="altura">
        <br>
        <br>
        <button type="submit">Calcular</button>
    </form>
</body>
</html>

<?php
include_once 'funciones.php';
if ($_POST){
    $base = $_POST['base'];
    $altura = $_POST['altura'];

    try {
        if (empty($base) || empty($altura)) //Verifico que ambas variables no estén vacías.
            throw new Exception ("Rellena el formulario.");
        
        else if (!is_numeric($base) || !is_numeric($altura)) //Verifico que ambas variables no sean cadenas de texto.
            throw new Exception ("Los valores deben ser numéricos.");
        
        else if ($base < 0 || $altura < 0) //Verifico que los números no sean negativos.
            throw new Exception ("Los valores no pueden ser negativos.");

        else 
            $area = calcularAreaTriangulo($base, $altura);
            echo "El área del triángulo es: $area cm2.";
        
    }
    catch (Exception $e){
        echo "<p style='font-weight: bold; color: red;'> Error: " . htmlspecialchars($e -> getMessage()) . "</p>";
        header('refresh: 3 url=triangulo.php');
    }
}
?>