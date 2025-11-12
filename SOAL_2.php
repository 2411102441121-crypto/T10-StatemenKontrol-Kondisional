<?php
$result = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hours = floatval($_POST['hours']);
    if ($hours < 0) {
        $result = "Jam kerja tidak boleh negatif.";
    } else {
        $normal_rate = 2000;
        $overtime_rate = 3000;
        $normal_hours = min($hours, 48);
        $overtime_hours = max(0, $hours - 48);
        $pay = $normal_hours * $normal_rate + $overtime_hours * $overtime_rate;
        $result = "Jam kerja: $hours jam. Upah normal (sampai 48 jam): Rp " . number_format($normal_hours * $normal_rate,0,',','.') .
                  ". Upah lembur: Rp " . number_format($overtime_hours * $overtime_rate,0,',','.') .
                  ". Total upah = Rp " . number_format($pay,0,',','.') . ".";
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Soal 2 - Hitung Upah</title></head>
<body>
<h2>Soal 2: Hitung Upah Karyawan Honorer</h2>
<form method="post">
    Jumlah jam kerja selama satu minggu: <input type="number" step="0.5" name="hours" required>
    <button type="submit">Submit</button>
</form>
<?php if($result!==""): ?>
    <p><strong>Hasil:</strong> <?php echo $result; ?></p>
<?php endif; ?>
</body>
</html>