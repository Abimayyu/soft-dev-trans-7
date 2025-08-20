<?php
$baris = $_POST['baris'] ?? 0;
$output = "";

if (isset($_POST['simpan']) && $baris > 0) {
    $a = 0; $b = 1;
    for ($i=1; $i <= $baris; $i++) {
        $deret = [];
        for ($j=0; $j < $i; $j++) {
            $deret[] = $b;
            [$a, $b] = [$b, $a+$b];
        }
        $output .= implode(" ", $deret) . "<br>";
    }
}
?>
<!doctype html>
<html>
<head>
    <title>Deret Fibonacci Bertingkat</title>
    <style>
        body { font-family: Arial; text-align: center; margin: 40px; }
        form { margin-bottom: 20px; text-align: left; }

        .box { margin-top:15px; padding:10px; border:1px solid #ccc; width:300px; }
    </style>
</head>
<body>
<form method="post">
    Jumlah Baris: 
    <input type="number" name="baris" value="<?= $baris ?>" min="1">
    <button type="submit" name="simpan">Simpan</button>
</form>

<div class="box">
    <?= $output ?>
</div>
</body>
</html>
