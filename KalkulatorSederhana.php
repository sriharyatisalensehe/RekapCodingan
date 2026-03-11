<?php

function kalkulator(float $a, string $op, float $b): float|string {

    switch ($op) {

        case "+":
            return $a + $b;

        case "-":
            return $a - $b;

        case "*":
            return $a * $b;

        case "/":
            return ($b == 0) ? "Error: Pembagian dengan nol tidak diperbolehkan." : $a / $b;

        case "%":
            return ($b == 0) ? "Error: Modulus dengan nol tidak diperbolehkan." : $a % $b;

        default:
            return "Operator tidak valid";
    }
}

// penjumlahan
echo kalkulator(10, "+", 5);

// pembagian
echo "\n";
echo kalkulator(10, "/", 2);

// operator salah
echo "\n";
echo kalkulator(10, "?", 2);

?>