<?php

$op;
$num1;
$num2;

if ($_POST) {
    echo son($_POST['n1'], $_POST['n2'], $_POST['op']);
}

function son($num1, $num2, $op) {
    switch ($op) {
        case '+': return $num1 + $num2;
        case '-': return $num1 - $num2;
        case '*': return $num1 * $num2;
        case '/': return $num1 / $num2;
        default: return "Inválido";
    }
}

?>