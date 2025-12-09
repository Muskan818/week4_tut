<!DOCTYPE html>
<html>
<body>

<form method="POST">
    <label>Full Name:</label>
    <input type="text" name="fullname"><br><br>

    <label>Email:</label>
    <input type="text" name="email"><br><br>

    <button type="submit">Submit</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);

    // Validation
    if ($fullname == "" || $email == "") {
        echo "<p style='color:red;'>Both fields are required!</p>";
    } else {
        echo "<h3 style='color:green'>\"All good!\"</h3>";
       
    }
}
?>

</body>
</html>
