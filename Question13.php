<?php
$name = $email = $password = $confirm = "";
$errors = [];
$preview = false;
$strength = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

 
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];

  
    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    
    if (!empty($password)) {
        if (strlen($password) >= 8 && preg_match("/[0-9]/", $password) && preg_match("/[\W_]/", $password)) {
            $strength = "Strong";
        } else {
            $strength = "Weak";
        }
    }


    if (empty($errors)) {
        $preview = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Preview</title>
</head>
<body>

<h2>Registration Form (Preview Only)</h2>

<form method="post">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="confirm"><br><br>

    <button type="submit">Preview</button>
</form>

<br>

<?php

if (!empty($errors)) {
    echo "<div style='color:red;'><ul>";
    foreach ($errors as $e) {
        echo "<li>$e</li>";
    }
    echo "</ul></div>";
}


if ($preview) {
    echo "<h3>Registration Preview:</h3>";
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Password Strength: <strong>$strength</strong><br>";
}
?>

</body>
</html>
