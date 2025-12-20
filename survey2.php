<?php
require 'functions.php';
try {
    $pdo = new PDO('mysql:host=localhost;dbname=grupp5', 'sqllab', 'Hare#2022');
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $svar = [
        'age' => $_POST['age'] ?? null,
        'sex' => $_POST['sex'] ?? null,
        'question1' => $_POST['question1'] ?? null,
        'question2' => $_POST['question2'] ?? null,
        'question3' => $_POST['question3'] ?? null,
        'question4' => $_POST['question4'] ?? null,
        'question5' => $_POST['question5'] ?? null,
        'question6' => $_POST['question6'] ?? null,
        'question7' => $_POST['question7'] ?? null,
        'question8' => $_POST['question8'] ?? null,
        'question9' => $_POST['question9'] ?? null,
        'question10' => $_POST['question10'] ?? null,
    ];

    if (!in_array(null, $svar, true)) {
        $sql = "INSERT INTO survey (age, sex, question1, question2, question3, question4, question5, question6, question7, question8, question9, question10) VALUES 
        (:age, :sex, :question1, :question2, :question3, :question4, :question5, :question6, :question7, :question8, :question9, :question10)";
        $stmt = $pdo->prepare($sql);
        foreach ($svar as $key => $value) {
            $stmt->bindParam(":$key", $svar[$key]);
        }
        if ($stmt->execute()) {
            echo "<p>Det gick! Tack.</p>";
        } else {
            echo "<p>Vet faktiskt inte vad som gick fel</p>";
        }
    } else {
        echo "<p>SVARA PÅ ALLA FRÅGOR!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <?php renderRegHead('Enkät'); ?>
    <style>
        .survey-form-container {
            max-width: 800px;
            margin: 40px auto;
            background-color: #f5f8fb;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .survey-form-container h1 {
            font-size: 28px;
            color: #2b5797;
            margin-bottom: 20px;
            text-align: center;
        }

        .survey-form-container p {
            text-align: center;
            margin-bottom: 20px;
            color: #555;
        }

        .survey-form-container h3 {
            font-size: 20px;
            color: #2b5797;
            margin-top: 40px;
            margin-bottom: 15px;
        }

        .survey-form .form-group {
            margin-bottom: 25px;
        }

        .survey-form label {
            display: block;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .survey-form textarea {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
            resize: vertical;
        }

        .survey-form .form-group input[type="radio"] {
            margin-right: 10px;
        }

        .survey-form button {
            display: block;
            width: 100%;
            margin-top: 20px;
        }

        .registration-form select {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #333;
            border-radius: 5px;
            background-color: #fff;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <?php
    renderHeaderAndNav();
    ?>

    <!-- Survey Section -->
    <section class="survey-form-container">
        <h1>Delta i vår enkät</h1>
        <p>Vi uppskattar din tid och ditt ärliga svar för att förbättra vår vård.</p>
        <form method="post" action="survey2.php" class="survey-form">
            <div class="form-group">
                <label for="age">Vad är din ålder?</label>
                <input type='number' id="age" name="age" min='13' max='113' placeholder='Ålder' required 
                       style="padding: 4px; font-size: 14px; border-radius: 5px; border: 1px solid #767676; width: 58px;">
            </div>

            <div class="form-group">
                <label for="sex">Kön:</label>
                <select id="sex" name="sex" required>
                    <option value="" disabled selected>Välj kön</option>
                    <option value="Male">Man</option>
                    <option value="Female">Kvinna</option>
                </select>
            </div>

            <h3>Allmänt om ditt besök på vårdcentralen</h3>

            <div class="form-group">
                <label>Fick du möjlighet att ställa frågorna du önskade?</label>
                <label><input type="radio" name="question1" value="Ja" required> Ja</label>
                <label><input type="radio" name="question1" value="Nej"> Nej</label>
            </div>

            <div class="form-group">
                <label>Var det enkelt att ta till sig informationen under vårdmötet?</label>
                <label><input type="radio" name="question2" value="Ja" required> Ja</label>
                <label><input type="radio" name="question2" value="Nej"> Nej</label>
            </div>

            <div class="form-group">
                <label>Är du nöjd med det sätt du kan komma i kontakt med vårdcentralen?</label>
                <label><input type="radio" name="question3" value="Ja" required> Ja</label>
                <label><input type="radio" name="question3" value="Nej"> Nej</label>
            </div>

            <div class="form-group">
                <label>Fick du besöka vårdcentralen inom en rimlig tid?</label>
                <label><input type="radio" name="question4" value="Ja" required> Ja</label>
                <label><input type="radio" name="question4" value="Nej"> Nej</label>
            </div>

            <div class="form-group">
                <label>Var väntan i väntrummet längre än 20 min?</label>
                <label><input type="radio" name="question5" value="Ja" required> Ja</label>
                <label><input type="radio" name="question5" value="Nej"> Nej</label>
            </div>

            <h3>Information och kunskap</h3>

            <div class="form-group">
                <label>Fick du tillräckligt med information om din behandling och eventuella bieffekter?</label>
                <label><input type="radio" name="question6" value="Ja" required> Ja</label>
                <label><input type="radio" name="question6" value="Nej"> Nej</label>
            </div>

            <div class="form-group">
                <label>Om du ställde frågor till vårdpersonalen fick du svar som du förstod?</label>
                <label><input type="radio" name="question7" value="Ja" required> Ja</label>
                <label><input type="radio" name="question7" value="Nej"> Nej</label>
            </div>

            <div class="form-group">
                <label>Förklarade läkaren/sjuksköterskan/annan vårdpersonal behandlingen på ett sätt som du förstod?</label>
                <label><input type="radio" name="question8" value="Ja" required> Ja</label>
                <label><input type="radio" name="question8" value="Nej"> Nej</label>
            </div>

            <div class="form-group">
                <label>Blev du informerad om ett kommande vårdförlopp?</label>
                <label><input type="radio" name="question9" value="Ja" required> Ja</label>
                <label><input type="radio" name="question9" value="Nej"> Nej</label>
            </div>

            <div class="form-group">
                <label for="question10">Är det något från de ovannämnda frågorna som du specifikt vill utveckla?</label>
                <textarea id="question10" name="question10" rows="6" maxlength="2500" placeholder="Skriv din kommentar här..."></textarea>
            </div>

            <button type="submit" class="submit-button">Skicka</button>
        </form>
    </section>

    <!-- Footer -->
    <?php
    renderFooter();
    ?>
</body>

</html>