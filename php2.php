<?php
$items = array(
    "tricko" => array("Tričko", 200),
    "kalhoty" => array("Kalhoty", 500),
    "boty" => array("Boty", 1200)
);

$selected = array();
$total = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["items"]) && is_array($_POST["items"])) {
        foreach ($_POST["items"] as $item) {
            if (isset($items[$item])) {
                $selected[] = $items[$item];
                $total += $items[$item][1];
            }
        }
    }
}
?>

<!DOCTYPE html> 
<html>
<head>
</head>
<body>

<h1>Nákupní Košík</h1>

<form method="post" action="<?php echo $_SERVER["PHP_SELF"];?>">
    <input type="checkbox" name="items[]" value="tricko"> Tričko - 200 Kč<br>
    <input type="checkbox" name="items[]" value="kalhoty"> Kalhoty - 500 Kč<br>
    <input type="checkbox" name="items[]" value="boty"> Boty - 1200 Kč<br>
    <input type="submit" value="Přidat do košíku">
</form>

<?php
if (count($selected) > 0) {
    echo "<h2>Váš košík:</h2>";
    foreach ($selected as $item) {
        echo $item[0] . " - " . $item[1] . " Kč<br>";
    }
    echo "<h3>Celkem: " . $total . " Kč</h3>";
}
?>

</body>
</html>