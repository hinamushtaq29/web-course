<?php
/**
 * Week 01 - Exercise 3: Simple PHP Calculator
 * Demonstrates HTML form submission (POST), input validation, and arithmetic in PHP.
 */

$firstNumber = "";
$secondNumber = "";
$operation = "add";
$resultMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rawFirst = $_POST["first_number"] ?? "";
    $rawSecond = $_POST["second_number"] ?? "";
    $operation = $_POST["operation"] ?? "add";

    $firstNumber = htmlspecialchars($rawFirst);
    $secondNumber = htmlspecialchars($rawSecond);

    if (!is_numeric($rawFirst) || !is_numeric($rawSecond)) {
        $errorMessage = "Please enter valid numeric values in both fields.";
    } else {
        $num1 = (float) $rawFirst;
        $num2 = (float) $rawSecond;

        switch ($operation) {
            case "add":
                $resultMessage = "$num1 + $num2 = " . ($num1 + $num2);
                break;
            case "subtract":
                $resultMessage = "$num1 - $num2 = " . ($num1 - $num2);
                break;
            case "multiply":
                $resultMessage = "$num1 × $num2 = " . ($num1 * $num2);
                break;
            case "divide":
                if ($num2 == 0.0) {
                    $errorMessage = "Division by zero is not allowed.";
                } else {
                    $resultMessage = "$num1 ÷ $num2 = " . round($num1 / $num2, 4);
                }
                break;
            default:
                $errorMessage = "Invalid operation selected.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Calculator - Week 01</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f9;
            color: #222;
            margin: 0;
            padding: 32px 16px;
        }
        .card {
            max-width: 500px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #dce1e7;
            border-radius: 8px;
            padding: 24px 28px;
        }
        h1 {
            margin-top: 0;
            color: #1f4e79;
        }
        label {
            display: block;
            margin-top: 14px;
            margin-bottom: 6px;
            font-weight: bold;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            font-size: 15px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            margin-top: 18px;
            background-color: #1f4e79;
            color: #ffffff;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: #163a59;
        }
        .output {
            margin-top: 18px;
            padding: 12px;
            border-radius: 4px;
            font-weight: bold;
        }
        .success {
            background-color: #e6f4ea;
            color: #137333;
        }
        .error {
            background-color: #fce8e6;
            color: #c5221f;
        }
        .back-link {
            display: inline-block;
            margin-top: 18px;
            color: #1f4e79;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Simple PHP Calculator</h1>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="first_number">First Number</label>
            <input type="text" id="first_number" name="first_number" value="<?php echo $firstNumber; ?>" required>

            <label for="second_number">Second Number</label>
            <input type="text" id="second_number" name="second_number" value="<?php echo $secondNumber; ?>" required>

            <label for="operation">Operation</label>
            <select id="operation" name="operation">
                <option value="add" <?php echo $operation === "add" ? "selected" : ""; ?>>Addition (+)</option>
                <option value="subtract" <?php echo $operation === "subtract" ? "selected" : ""; ?>>Subtraction (-)</option>
                <option value="multiply" <?php echo $operation === "multiply" ? "selected" : ""; ?>>Multiplication (×)</option>
                <option value="divide" <?php echo $operation === "divide" ? "selected" : ""; ?>>Division (÷)</option>
            </select>

            <button type="submit">Calculate</button>
        </form>

        <?php if ($resultMessage !== ""): ?>
            <div class="output success">Result: <?php echo htmlspecialchars($resultMessage); ?></div>
        <?php endif; ?>

        <?php if ($errorMessage !== ""): ?>
            <div class="output error"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>

        <a class="back-link" href="index.php">&larr; Back to Home</a>
    </div>
</body>
</html>
