<h1>Úkol A</h1>
<?php
$movies = ["film1", "film2", "film3", "film4"];
echo "$movies[0] </br>";
echo "$movies[3] </br>";
$movies[] = "film5";

echo "celkový počet filmů: ";
print_r(count($movies));
echo "</br>";
?>

<h1>Úkol B</h1>
<?php
echo "<ol>";
foreach ($movies as $movie) {
    echo "<li>$movie</li>";
}
echo "</ol>";
?>

<h1>Úkol C</h1>
<?php
$grades = [1, 2, 1, 3, 2, 1, 4];
$sum = 0;
foreach ($grades as $grade) {
    $sum += $grade;
}
$average = $sum / count($grades);
round($average, 2);
echo "$average</br>";
?>

<h1>Úkol D</h1>
<?php
$temperatures = [18, 22, 25, 19, 27, 24, 16];
$n = 0;
foreach ($temperatures as $temperature) {
    if ($temperature >= 23) {
        echo "$temperature</br>";
        $n++;
    }
}
echo "kolik takových dnů v týdnu bylo: $n</br>";
?>