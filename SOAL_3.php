<?php
$result = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hours = floatval($_POST['hours']);
    $gol = $_POST['golongan'] ?? '';
    $rates = [
        'A' => 4000,
        'B' => 5000,
        'C' => 6000,
        'D' => 7500
    ];
    $overtime_rate = 3000;
    if ($hours < 0 || !isset($rates[$gol])) {
        $result = "Input tidak valid.";
    } else {
        $base_rate = $rates[$gol];
        $normal_hours = min($hours, 48);
        $overtime_hours = max(0, $hours - 48);
        $pay = $normal_hours * $base_rate + $overtime_hours * $overtime_rate;
        $result = "Golongan: $gol (Rp " . number_format($base_rate,0,',','.') . "/jam). Jam kerja: $hours jam. " .
                  "Upah normal = Rp " . number_format($normal_hours * $base_rate,0,',','.') . 
                  ". Upah lembur = Rp " . number_format($overtime_hours * $overtime_rate,0,',','.') .
                  ". Total = Rp " . number_format($pay,0,',','.') . ".";
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Soal 3 - Upah per Golongan</title></head>
<body>
<h2>Soal 3: Hitung Upah Berdasarkan Golongan</h2>
<form method="post">
    Jumlah jam kerja selama seminggu: <input type="number" step="0.5" name="hours" required><br><br>
    Pilih golongan:
    <select name="golongan" required>
        <option value="">--Pilih--</option>
        <option value="A">A (Rp 4.000/jam)</option>
        <option value="B">B (Rp 5.000/jam)</option>
        <option value="C">C (Rp 6.000/jam)</option>
        <option value="D">D (Rp 7.500/jam)</option>
    </select><br><br>
    <button type="submit">Submit</button>
</form>
<?php if($result!==""): ?>
    <p><strong>Hasil:</strong> <?php echo $result; ?></p>
<?php endif; ?>
</body>
</html>