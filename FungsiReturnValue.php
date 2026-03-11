<?php
function Halo(int $x = 0, int $y = 0): int {
    return $x + $y;
}

// langsung echo
echo Halo(x:2, y:2);

// simpan ke variabel
$z = Halo(x:2, y:2);
echo $z;
?>