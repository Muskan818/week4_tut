<?php
$users = [
    ["email" => "ram@gmail.com"],
    ["email" => "sita@gmail.com"],
    ["email" => "hari@gmail.com"]
];

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $newEmail = trim($_POST["email"]);
    $found = false;

    foreach ($users as $user) {
        if ($user["email"] === $newEmail) {
            $found = true;
            break;
        }
    }

    if ($found) {
        $message = "<span style='color:red;'>Email already exists</span>";
    } else {
        $message = "<span style='color:green;'>Email available</span>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Email Finder</title>
</head>
<body>

<h2>Email Search (Array Finder)</h2>

<form method="post">
    <label>Enter Email:</label><br>
    <input type="email" name="email" required>
    <button type="submit">Check</button>
</form>

<br>

<?php
if (!empty($message)) {
    echo $message;
}
?>

</body>
</html>
