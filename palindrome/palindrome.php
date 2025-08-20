<?php
$kalimat = $_POST['teks'] ?? '';
$hasil = '';
$jumlahVokal = 0;
$jumlahKonsonan = 0;

if (isset($_POST['simpan'])) {
    $teks = strtoupper(str_replace(' ', '', $kalimat));

    $reverse = strrev($teks);
    $isPalindrome = ($teks == $reverse);
    $vokal = ['A','I','U','E','O'];
    $jumlahVokal = 0;
    $jumlahKonsonan = 0;
    for ($i=0; $i<strlen($teks); $i++) {
        $char = $teks[$i];
        if (ctype_alpha($char)) {
            if (in_array($char, $vokal)) {
                $jumlahVokal++;
            } else {
                $jumlahKonsonan++;
            }
        }
    }
    
    $hasil .= "Kalimat \"$kalimat\" ";
    $hasil .= $isPalindrome ? "termasuk palindrome<br>" : "tidak termasuk palindrome<br>";
    $hasil .= "Jumlah Konsonan: $jumlahKonsonan<br>";
    $hasil .= "Jumlah Vokal: $jumlahVokal<br>";
}
?>
<!doctype html>
<html>
<head>
    <title>Cek Palindrome</title>
</head>
<body>
<form method="post">
    <input type="text" name="teks" value="<?= htmlspecialchars($kalimat) ?>">
    <button type="submit" name="simpan">Proses</button>
</form>
<br>
    <?php if ($hasil): ?>
        <div class="hasil"><?= $hasil ?></div>
    <?php endif; ?>
</body>
</html>
