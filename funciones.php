<?php

function calcularAreaTriangulo($base, $altura){
    return $base * $altura / 2; //Devuelve la fórmula del área.
}

function evaluarNota($nota){
    $mensaje = "";
    //La estructura ifelse permite asignar un mensaje distinto según la nota.
    if($nota < 5)
        $mensaje .= "suspenso";
    
    else if($nota >= 5 && $nota < 7)
        $mensaje .= "bien";

    else if($nota >= 7 && $nota < 9)
        $mensaje .= "notable";
    
    else if($nota >= 9 && $nota === 10)
        $mensaje .= "sobresaliente";
    
    else 
        $mensaje .= "Tu nota se sale del rango calificable.";

    echo "Tu nota es: $mensaje";
}

function imprimirPrimerosNPares($n){
    
    $pares = [];
    for($i = 0; $i < $n; $i++){

        if($i % 2 === 0){
           $pares[] = $i;
        }
        else {
            $i--;
        }
    }
    return $pares;
}

function procesarTiradas($array, $n){
    $valoresDados = [];
    for($i = 0; $i < $n; $i++){
        $valoresDados[$i] = rand(1, 6);
    }

    $nuevoArray = [];
    $nuevoArray = array_rand($array, $n);
    return $nuevoArray;

}

function esAnagrama($palabra1, $palabra2){
    

}