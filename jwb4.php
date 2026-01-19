<?php
function cekKelulusan($nilai) {
    if ($nilai > 75) {
        return "Lulus";
    } else {
        return "Tidak Lulus";
    }
}

// Contoh pemanggilan
echo cekKelulusan(80);
?>
