<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Konvertues Monedhesh</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h2 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #4CAF50;
        }
        label {
            font-size: 16px;
            margin: 10px 0 5px;
            display: block;
            color: #555;
        }
        select, input[type="number"], input[type="submit"] {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 8px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .result {
            background-color: #e8f5e9;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
            font-size: 18px;
            color: #388e3c;
            border: 1px solid #4CAF50;
        }
        .error {
            background-color: #ffebee;
            color: #d32f2f;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Konvertues Monedhesh</h2>

        <form method="POST">
            <label for="fromCurrency">Nga Monedha:</label>
            <select name="fromCurrency" id="fromCurrency" required>
                <option value="EUR" <?= (isset($_POST['fromCurrency']) && $_POST['fromCurrency'] == 'EUR') ? 'selected' : '' ?>>Euro (EUR)</option>
                <option value="USD" <?= (isset($_POST['fromCurrency']) && $_POST['fromCurrency'] == 'USD') ? 'selected' : '' ?>>Dollar (USD)</option>
                <option value="JPY" <?= (isset($_POST['fromCurrency']) && $_POST['fromCurrency'] == 'JPY') ? 'selected' : '' ?>>Jen (JPY)</option>
                <option value="ALL" <?= (isset($_POST['fromCurrency']) && $_POST['fromCurrency'] == 'ALL') ? 'selected' : '' ?>>Lek (ALL)</option>
            </select>

            <label for="toCurrency">Në Monedhën:</label>
            <select name="toCurrency" id="toCurrency" required>
                <option value="EUR" <?= (isset($_POST['toCurrency']) && $_POST['toCurrency'] == 'EUR') ? 'selected' : '' ?>>Euro (EUR)</option>
                <option value="USD" <?= (isset($_POST['toCurrency']) && $_POST['toCurrency'] == 'USD') ? 'selected' : '' ?>>Dollar (USD)</option>
                <option value="JPY" <?= (isset($_POST['toCurrency']) && $_POST['toCurrency'] == 'JPY') ? 'selected' : '' ?>>Jen (JPY)</option>
                <option value="ALL" <?= (isset($_POST['toCurrency']) && $_POST['toCurrency'] == 'ALL') ? 'selected' : '' ?>>Lek (ALL)</option>
            </select>

            <label for="amount">Shuma:</label>
            <input type="number" step="0.01" name="amount" id="amount" value="<?= isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : '' ?>" required />

            <input type="submit" value="Konverto" />
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $ratesToALL = [
                "EUR" => 107.00,
                "USD" => 101.50,
                "JPY" => 0.68,
                "ALL" => 1
            ];

            $from = $_POST['fromCurrency'];
            $to = $_POST['toCurrency'];
            $amount = floatval($_POST['amount']);
            $error = '';

            if ($amount <= 0) {
                $error = "Ju lutemi jepni një shumë të vlefshme më të madhe se zero.";
            }

            if (!isset($ratesToALL[$from]) || !isset($ratesToALL[$to])) {
                $error = "Monedha e zgjedhur nuk mbështetet.";
            }

            if ($error) {
                echo "<div class='error'>$error</div>";
            } else {
                // Convert from source currency to ALL
                $amountInALL = $amount * $ratesToALL[$from];
                // Convert from ALL to target currency
                $convertedAmount = $amountInALL / $ratesToALL[$to];
                $convertedAmount = round($convertedAmount, 2);

                echo "<div class='result'>{$amount} {$from} është {$convertedAmount} {$to}.</div>";
            }
        }
        ?>

    </div>

</body>
</html>
