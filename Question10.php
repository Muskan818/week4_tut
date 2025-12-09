<?php
$result = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $op   = $_POST["operation"];

    switch ($op) {
        case "add":
            $result = $num1 + $num2;
            break;

        case "subtract":
            $result = $num1 - $num2;
            break;

        case "multiply":
            $result = $num1 * $num2;
            break;

        case "divide":
            if ($num2 == 0) {
                $error = "Cannot divide by zero!";
            } else {
                $result = $num1 / $num2;
            }
            break;

        default:
            $error = "Invalid operation selected.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Calculator</title>
</head>
<body>

<h2>Simple Calculator (Switch Case)</h2>

<form method="post">
    <label>Number 1:</label><br>
    <input type="number" name="num1" required><br><br>

    <label>Number 2:</label><br>
    <input type="number" name="num2" required><br><br>

    <label>Choose Operation:</label><br>
    <select name="operation" required>
        <option value="add">Add</option>
        <option value="subtract">Subtract</option>
        <option value="multiply">Multiply</option>
        <option value="divide">Divide</option>
    </select>
    <br><br>

    <button type="submit">Calculate</button>
</form>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
    <h3>Result:</h3>

    <?php if ($error): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php else: ?>
        <p style="color: green;">Answer: <?= $result ?></p>
    <?php endif; ?>
<?php endif; ?>

</body>
</html>
