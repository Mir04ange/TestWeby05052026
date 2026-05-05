<?php
session_start();
?>
<?php
$ratings = array(
    'Výborná' => 5,
    'Dobrá' => 4,
    'Průměrná' => 3,
    'Špatná' => 2,
    'Bavi me to' => 100000
);

$ratingColors = array(
    'Výborná' => 'green',
    'Dobrá' => 'blue',
    'Průměrná' => 'orange',
    'Špatná' => 'red',
    'Bavi me to' => 'purple'
);

$result = 0;
$error = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['rating']) && array_key_exists($_POST['rating'], $ratings)) {
        $selectedRating = $_POST['rating'];
        $numericRating = $ratings[$selectedRating];
        
        $result = [
            'textRating' => $selectedRating,
            'numericRating' => $numericRating,
            'message' => "Vaše hodnocení: $selectedRating (číslo: $numericRating/5)"
        ];
    } else {
        $error = 'Prosím vyberte platné hodnocení';
    }
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dotazník - Hodnocení výuky PHP</title>
   
</head>
<body>
    <div class="container">
        <h1>Jak hodnotíš výuku PHP?</h1>
        <h4>Má odpověd: Hodnotim PHP Velice dobre ovsem pro me je lepsi pouzivat TSX na frontend..</h4>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST">




            <div class="form-group">
                <div class="radio-group">
                    <?php foreach ($ratings as $option => $value): ?>


                        <div class="radio-option">
                            <input 



                                type="radio" 
                                id="rating_<?php echo htmlspecialchars($option); ?>" 
                                name="rating" 
                                value="<?php echo htmlspecialchars($option); ?>"
                            >
                            <label for="rating_<?php echo htmlspecialchars($option); ?>">
                                <?php echo htmlspecialchars($option); ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="button-group">
                <button type="submit" class="submit-btn">Odeslat</button>
                <button type="reset" class="reset-btn">Vymazat</button>
            </div>
        </form>
        
        <?php if ($result): ?>
          
            <div class="result">


                <h2>Výsledek:</h2>
                <div class="result-item" style="color: <?php echo $ratingColors[$result['textRating']]; ?>">
                    <strong>Slovní hodnocení:</strong > <?php  echo htmlspecialchars($result['textRating']); ?>


                </div>
                <div class="result-item">

                    <strong>Číselné hodnocení:</strong> <?php echo htmlspecialchars($result['numericRating']); ?>/5
                </div>
                <div class="result-message">



                    <?php echo htmlspecialchars($result['message']); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>