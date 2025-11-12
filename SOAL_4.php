<?php
$month = date('n'); // 1..12
$year = date('Y');
$days = 0;
switch ($month) {
    case 1: // Januari
    case 3:
    case 5:
    case 7:
    case 8:
    case 10:
    case 12:
        $days = 31;
        break;
    case 4:
    case 6:
    case 9:
    case 11:
        $days = 30;
        break;
    case 2:
        // cek kabisat
        if ( ($year % 400 == 0) || ( ($year % 4 == 0) && ($year % 100 != 0) ) ) {
            $days = 29;
        } else {
            $days = 28;
        }
        break;
    default:
        $days = 0;
        break;
}
$monthName = date('F', mktime(0,0,0,$month,1,$year));
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Soal 4 - Hari pada Bulan Ini</title></head>
<body>
<h2>Soal 4: Jumlah Hari dalam Bulan (menggunakan SWITCH)</h2>
<p>Bulan saat ini: <strong><?php echo $monthName . " " . $year; ?></strong></p>
<p>Jumlah hari: <strong><?php echo $days; ?></strong></p>
</body>
</html>