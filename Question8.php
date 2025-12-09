<!DOCTYPE html>
<html>
<body>

<form method="POST">
    Enter Email:
    <input type="text" name="email" required>
    <button type="submit">Check Email</button>
</form>

<?php
if (isset($_POST['email'])) {
    $email = trim($_POST['email']);

   
    $hasAt = strpos($email, "@");
    $hasDot = strpos($email, ".");

    if ($hasAt !== false && $hasAt > 0 && $hasDot !== false) {
        echo "<h3>Valid Email Format ✔</h3>";
    } else {
        echo "<h3 style='color:red;'>Email format incorrect (basic check).</h3>";
    }
}
?>

</body>
</html>
