<?php
function cetak($arr) {
    for ($x = 0; $x < count($arr); $x++) {
        echo "Nama: $arr[$x]\n";
    }
}

$nama = array("Andi", "Budi", "Cecep");

cetak($nama);

echo "Setelah ditambah satu nilai\n";

$nama[] = "Zaim";

cetak($nama);

echo "Setelah ditambah lebih dari satu nilai\n";

array_push($nama, "Mega", "Caca");

cetak($nama);
?>