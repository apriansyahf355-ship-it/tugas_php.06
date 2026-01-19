<?php
function hitungTotalNilai($nilai) {
    $total = 0;
    foreach ($nilai as $n) {
        $total += $n;
    }
    return $total;
}

// Contoh pemanggilan
$nilai = array(80, 70, 90, 85);
echo "Total nilai: " . hitungTotalNilai($nilai);
?>
