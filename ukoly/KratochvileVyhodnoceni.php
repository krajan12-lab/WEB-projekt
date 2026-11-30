<h1>Vyhodnocení písemného testu</h1>

<h2>A – Základní údaje</h2>
<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[] = 24;
echo "Celkový počet žáků: <b>" . count($points) . "</b><br>";
echo "<br>";
echo "První výsledek: <b>" . $points[0] . " bodů</b><br>";
echo "<br>";
echo "Poslední výsledek: <b>" . $points[8] . " bodů</b><br>";
?>

<h2>B – Seznam výsledků</h2>
<?php
echo "<ol>";
foreach ($points as $point) {
    echo "<li>$point bodů</li>";
}
echo "</ol>";
?>

<h2>C – Součet a průměr</h2>
<?php
$sum = 0;
foreach ($points as $point) {
    $sum += $point;
}
$average = $sum / count($points);
round($average / 2);

echo "Celkový součet bodů: <b>" . $sum . "</b><br>";
echo "<br>";
echo "Průměrný součet bodů: <b>" . $average . "</b><br>";
?>

<h2>D – Úspěšnost žáků</h2>
<?php
$us = 0;
$ne = 0;
foreach ($points as $point) {
    if ($point >= 15) {
        $us++;
    } else {
        $ne++;
    }
}
echo "Test splnilo (⪰ 15 bodů): <b>" . $us . " žáků</b><br>";
echo "<br>";
echo "Test nesplnilo (< 15 bodů): <b>" . $ne . " žáků</b><br>"
?>

<h2>E – Výborní a maximum</h2>
<?php
$n = 0;
foreach ($points as $point) {
    if ($point >= 25) {
        $n++;
    }
}
echo "Počet výborných žáků (⪰ 25 bodů): <b>" . $n . "</b><br>";
echo "<br>";

$max = max($points);
echo "Nejvyšší dosažený počet bodů: <b>" . $max . " bodů</b><br>";
?>
