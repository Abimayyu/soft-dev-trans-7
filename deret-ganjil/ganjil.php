<?php
$n = $_POST['n'] ?? '';
$output = '';

if (isset($_POST['run']) && (int)$n > 0) {
    for ($i = 1; $i <= (int)$n; $i++) {
        $x = 2 * $i - 1;
        $habisdibagi3 = $x % 3 == 0;
        $angka3 = strpos((string)$x, '3') !== false;

        if ($habisdibagi3 && $angka3) {
            $output .= "SEVEN<br>";
        } elseif ($habisdibagi3 || $angka3) {
            $output .= "TRANS<br>";
        } else {
            $output .= $x . "<br>";
        }
    }
}
?>
<!doctype html>
<html>
<head><title>Deret Ganjil</title></head>
<body>
<form method="post">
    n: <input type="number" name="n" value="<?= htmlspecialchars($n) ?>" min="1">
    <button type="submit" name="run">Run</button>
</form>

<div>
    <?= $output ?>
</div>
</body>
</html>
