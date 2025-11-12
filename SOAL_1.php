<?php
$result = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $year = intval($_POST['year']);
    if ($year <= 0) {
        $result = "Masukkan tahun yang valid.";
    } else {
        // aturan tahun kabisat: habis dibagi 400 atau (habis dibagi 4 dan tidak habis dibagi 100)
        if ( ($year % 400 == 0) || ( ($year % 4 == 0) && ($year % 100 != 0) ) ) {
            $result = "$year adalah tahun kabisat.";
        } else {
            $result = "$year bukan tahun kabisat.";
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Soal 1 - Cek Tahun Kabisat</title></head>
<body>
<h2>Soal 1: Cek Tahun Kabisat</h2>
<form method="post">
    Masukkan tahun: <input type="number" name="year" required>
    <button type="submit">Submit</button>
</form>
<?php if($result!==""): ?>
    <p><strong>Hasil:</strong> <?php echo htmlspecialchars($result); ?></p>
<?php endif; ?>
</body>
</html>