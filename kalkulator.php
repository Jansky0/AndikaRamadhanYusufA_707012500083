<?php
// Fungsi kalkulator dengan semua operator
function kalkulator(float $a, string $op, float $b): float|int|string {
    switch ($op) {
        // Penjumlahan
        case "+":
            return $a + $b;

        // Pengurangan
        case "-":
            return $a - $b;

        // Perkalian
        case "*":
            return $a * $b;

        // Pembagian
        case "/":
            return ($b == 0) ? "Error: Pembagian dengan nol tidak diperbolehkan." : $a / $b;

        // Modulus (Sisa Bagi)
        case "%":
            return ($b == 0) ? "Error: Modulus dengan nol tidak diperbolehkan." : fmod($a, $b);

        // Perpangkatan
        case "^":
            return pow($a, $b);

        // Input tidak benar
        default:
            return "Operator tidak valid";
    }
}

// --- Contoh Penggunaan ---

# Penjumlahan
echo "Hasil 3 + 5 = " . kalkulator(3, "+", 5); // Output: 8

# Pembagian
echo "\n" . "Hasil 10 / 20 = " . kalkulator(10, "/", 20); // Output: 0.5

# Tidak Valid
echo "\n" . "Hasil 10 x 20 = " . kalkulator(10, "x", 20); // Output: Operator tidak valid

?>