<?php
echo "<h3>Menyelesaikan Tes Deret</h3>";

// Deret a: 4, 6, 9, 13, 18, ?
echo "<b>a.</b><br>";
$a = [4];
for ($i = 1; $i < 8; $i++) {
    if ($i == 1) $a[$i] = 6;
    else $a[$i] = $a[$i-1] + ($i + 1);
    echo $a[$i-1] . " ";
}
echo "<br><br>";

// Deret b: 2, 2, 3, 3, 4, ?
echo "<b>b.</b><br>";
$b = [2, 2, 3, 3, 4];
for ($i = 0; $i < count($b); $i++) {
    echo $b[$i] . " ";
}
for ($i = 0; $i < 2; $i++) {
    $next = end($b) + 1;
    $b[] = $next;
    echo $next . " ";
}
echo "<br><br>";

// Deret c: 1, 9, 2, 10, 3, ?
echo "<b>c.</b><br>";
$c = [1, 9, 2, 10, 3];
for ($i = 0; $i < count($c); $i++) {
    echo $c[$i] . " ";
}
for ($i = 0; $i < 2; $i++) {
    $next = ($i % 2 == 0) ? end($c) + 1 : end($c) + 7;
    $c[] = $next;
    echo $next . " ";
}
?>
