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
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="nota">Nota</label>
        <input type="text" id="nota" name="nota">
        <br>
        <br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>

<?php
include_once 'funciones.php';
if($_POST){
    $nota = $_POST['nota'];

    try {

        if(empty($nota)) //Verifico que la variable no esté vacía.
            throw new Exception ("Introduce tu nota.");

        else if(!is_numeric($nota)) //Verifico que la variable no sea una cadena de texto.
            throw new Exception ("El valor debe ser un número.");

        else 
            evaluarNota($nota);
    }
    catch (Exception $e){
        echo "<p style='font-weight: bold; color: red;'> Error: " . htmlspecialchars($e -> getMessage()) . "</p>";
        header('refresh: 3 url=notas.php');
    }
}
?>