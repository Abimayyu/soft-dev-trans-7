<?php
$vokal = ['a','i','u','e','o'];
$prima = [2,3,5,7,11,13,17,19,23,29];

function encrypt($text, $vokal, $prima) {
    $hasil = "";
    $n = 0; 

    for ($i=0; $i<strlen($text); $i++) {
        $ch = strtolower($text[$i]);
        if (in_array($ch, $vokal)) {
            $pos = array_search($ch, $vokal);
            $baru = ($pos + $prima[$n]) % 5;
            $hasil .= $vokal[$baru];
            $n++;
        } else {
            $hasil .= $ch;
        }
    }
    return $hasil;
}

function decrypt($text, $vokal, $prima) {
    $hasil = "";
    $n = 0;

    for ($i=0; $i<strlen($text); $i++) {
        $ch = strtolower($text[$i]);
        if (in_array($ch, $vokal)) {
            $pos = array_search($ch, $vokal);
            $baru = ($pos - $prima[$n]) % 5;
            if ($baru < 0) $baru += 5;
            $hasil .= $vokal[$baru];
            $n++;
        } else {
            $hasil .= $ch;
        }
    }
    return $hasil;
}

if (isset($_POST['encrypt'])) {
    $hasil = encrypt($_POST['text'], $vokal, $prima);
} elseif (isset($_POST['decrypt'])) {
    $hasil = decrypt($_POST['text'], $vokal, $prima);
} else {
    $hasil = "";
}
?>
<!DOCTYPE html>
<html>
<body>
<h3>Encrypt / Decrypt Vokal</h3>
<form method="post">
    <input type="text" name="text" placeholder="Tulis teks..." required>
    <br><br>
    <button name="encrypt">Encrypt</button>
    <button name="decrypt">Decrypt</button>
</form>
<?php if ($hasil != ""): ?>
    <p>Hasil: <?= htmlspecialchars($hasil) ?></p>
<?php endif; ?>
</body>
</html>
