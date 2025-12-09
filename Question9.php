<?php
$errors = [];
$password = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST["password"];

    // Rule 1: Minimum 8 characters
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }

    // Rule 2: At least one number
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain at least one number.";
    }

    // Rule 3: At least one special character
    if (!preg_match('/[\W_]/', $password)) {
        $errors[] = "Password must contain at least one special character.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Password Validator</title>
</head>
<body>

<h2>Password Rule Validator</h2>

<form method="post">
    <label>Password:</label><br>
    <input type="password" name="password" value="<?= htmlspecialchars($password) ?>"><br><br>
    <button type="submit">Validate</button>
</form>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
    <h3>Validation Results:</h3>

    <?php if (empty($errors)): ?>
        <p style="color: green;">Password is valid ✔</p>
    <?php else: ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

<?php endif; ?>

</body>
</html>
