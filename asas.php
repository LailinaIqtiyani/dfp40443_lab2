
<?php

const LULUS = 50;

$markah = [78, 45, 90];

$pelajar = [
    'nama' => 'Aisyah',
    'aktif' => true
];

echo "<h2>PHP Fundamentals Review</h2>";

echo "<h3>Comparison Operators</h3>";

var_dump('5' == 5);
echo "<br>";

var_dump('5' === 5);
echo "<br><br>";

echo "<h3>Student Results</h3>";

echo "<h4>Keputusan {$pelajar['nama']}</h4>";

foreach ($markah as $i => $m) {

    $gred = $m >= LULUS ? 'Lulus' : 'Gagal';

    echo 'Ujian ' . ($i + 1) . ": $m ($gred)<br>";
}

// Pass by value
function tambah(int $n, int $bonus = 5): int
{
    return $n + $bonus;
}

// Pass by reference
function naikkan(int &$n, int $bonus = 5): void
{
    $n += $bonus;
}

$a = 70;

echo "<br><h3>Functions</h3>";

echo 'tambah(): ' . tambah($a) . ", a = $a<br>";

naikkan($a);

echo "naikkan(): a = $a<br>";

?>
