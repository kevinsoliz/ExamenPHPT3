<?php
include_once 'funciones.php';
if($_POST){
    $n = $_POST['n'];

        try {

            if(empty($n)) //Verifico que la variable no esté vacía.
                throw new Exception ("Introduce tu nota.");

            else if(!is_numeric($n)) //Verifico que la variable no sea una cadena de texto.
                throw new Exception ("El valor debe ser un número.");
            
            else if($n < 1 ||  $n > 5){
                 throw new Exception ("Eliege otro valor.");
            }

            else {
                $miPoker = [
                    'N' => 'Nueve',
                    'R' => 'Diez',
                    'J' => 'Jota',
                    'Q' => 'Reina',
                    'K' => 'Rey'

                ];
                $claves = procesarTiradas($miPoker, $n);
                
                foreach($claves as $clave){
                    echo $miPoker[$clave] . "<br>";
                }
            }
        }
        catch (Exception $e){
            echo "<p style='font-weight: bold; color: red;'> Error: " . htmlspecialchars($e -> getMessage()) . "</p>";
            header('refresh: 3 url=notas.php');
        }
        
}