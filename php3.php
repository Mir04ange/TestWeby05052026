<?php
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $age = $_POST["age"];
    
    if ($age < 15) {
        $error = "Jak říká Yoda: 'Starší být musíš, mladý padawane!'";
   
    } else {
        $user = array(
            "jméno" => $name,
            "email" => $email,
            "věk" => $age
        );
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<form method="post" action="<?php echo $_SERVER["PHP_SELF"];?>">
    Idealne jmeno : <input type="text" name="name"><br>
    Email: <input type="email" name="email"><br>
    Věk: <input type="number" name="age"><br>
    <input type="submit" value="Registrovat">
</form>

<?php


if (isset($user)) {
    echo "<h2>Registrace úspěšná!</h2>";
    echo "Jméno: " . $user["jméno"] . "<br>";
    echo "Email: " . $user["email"] . "<br>";
    echo "Věk: " . $user["věk"] . "<br>";
}
?>

</body>
</html>