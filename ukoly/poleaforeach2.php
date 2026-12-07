<h1>Úkol E</h1>

<?php
$product = ["Název" => "Vejce", "Kategorie" => "1", "Cena" => "0 Kč", "Skladem" => "Ano"];
echo "<h2>Produkty</h2>";
echo "<table border='1'>";
foreach ($product as $key => $value) {
    echo "<tr><td>" . $key . "</td><td>" . $value . "</td></tr>";
}
echo "</table>";
?>

<h1>Úkol F</h1>

<?php
$coupons = ["LETO20", "STUDENT15", "VIP50"];
$enteredCoupon = "STUDENT15";
if (in_array($enteredCoupon, $coupons)) {
    echo "přijat!";
} else {
    echo "neplatné!";
}
?>

<h1>Úkol G</h1>

<?php
$points = [12, 18, 25, 30];
print_r($points); //původně echo $points
echo "<br>";
foreach ($points as $point) { //původně $points as $points
echo "Body: $point<br>";
}
echo "Poslední hodnota: " . $points[3]; //původně 4 což je mimo hranici pole
?>

<h1>Úkol H</h1>

<?php
for ($i = 1; $i <= 10; $i++) {
    for ($j = 1; $j <= 10; $j++) {
        echo $i . " * " . $j . " = ";
        $vys = $i * $j;
        echo $vys . "<br>";
    }
    echo "<br>";
}
?>
