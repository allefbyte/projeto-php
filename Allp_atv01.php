<?php

$peso = 80;
$altura = 1.73;
$imc = $peso / ($altura ** 2);

echo "<h2>Resultado do IMC</h2>";
echo "IMC: " . number_format($imc, 2) . "<br>";

if ($imc < 16) {
    echo "Classificação: Magreza grau III";
} 
elseif ($imc < 17) {
    echo "Classificação: Magreza grau II";
} 
elseif ($imc < 18.5) {
    echo "Classificação: Magreza grau I";
} 
elseif ($imc < 25) {
    echo "Classificação: Eutrofia (Normal)";
} 
elseif ($imc < 30) {
    echo "Classificação: Pré-obesidade";
} 
elseif ($imc < 35) {
    echo "Classificação: Obesidade grau I";
} 
elseif ($imc < 40) {
    echo "Classificação: Obesidade grau II";
} 
else {
    echo "Classificação: Obesidade grau III";
}

?>