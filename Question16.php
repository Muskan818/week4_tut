<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

   
    if ($username === "admin" && $password === "1234@admin") {
        $message = "<span style='color:green;'>Welcome Admin</span>";
    } else {
        $message = "<span style='color:red;'>Invalid credentials</span>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Login Simulation</title>
</head>
<body>

<h2>Login Form</h2>

<form method="post">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

<br>

<?php
if (!empty($message)) {
    echo $message;
}
?>

</body>
</html>
