<?php
function deretGenap($n) {
    $hasil = [];
    for ($i = 1; $i <= $n; $i++) {
        $hasil[] = $i * 2;
    }
    return implode(",", $hasil);
}

function deretPrima($n) {
    $hasil = [];
    $angka = 2;
    while (count($hasil) < $n) {
        $prima = true;
        for ($i=2; $i <= sqrt($angka); $i++) {
            if ($angka % $i == 0) {
                $prima = false; break;
            }
        }
        if ($prima) $hasil[] = $angka;
        $angka++;
    }
    return implode(", ", $hasil);
}

function deretFibonacci($n) {
    $hasil = [];
    $a=0; $b=1;
    for ($i=0; $i<$n; $i++) {
        $hasil[] = $b;
        [$a,$b] = [$b,$a+$b];
    }
    return implode(", ", $hasil);
}

$jumlah = $_POST['jumlah'] ?? 0;
$hasil = ["genap"=>"", "prima"=>"", "fibo"=>""];

if (isset($_POST['simpan']) && $jumlah > 0) {
    $hasil['genap'] = deretGenap($jumlah);
    $hasil['prima'] = deretPrima($jumlah);
    $hasil['fibo']  = deretFibonacci($jumlah);
}
?>
<!doctype html>
<html>
<head>
    <title>Deret Angka</title>
    <style>
        body { font-family: Arial; margin:20px; }
        .box { margin-top:15px; padding:10px; border:1px solid #ccc; width:350px; }
        input[type=text] { width:100%; margin-bottom:10px; }
    </style>
</head>
<body>
<form method="post">
    Jumlah: <input type="number" name="jumlah" value="<?= $jumlah ?>">
    <button type="submit" name="simpan">Tampilkan Deret</button>
    <div class="box">
        <label>Genap</label>
        <input type="text" readonly value="<?= $hasil['genap'] ?>">
        <label>Prima</label>
        <input type="text" readonly value="<?= $hasil['prima'] ?>">
        <label>Fibonacci</label>
        <input type="text" readonly value="<?= $hasil['fibo'] ?>">
    </div>
</form>
</body>
</html>