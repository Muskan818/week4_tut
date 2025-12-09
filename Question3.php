<!DOCTYPE html>
<html>
<body>

<form method="POST">
    Enter a number: 
    <input type="number" name="num" required>
    <button type="submit">Generate Table</button>
</form>

<?php
if (isset($_POST['num'])) {
    $num = $_POST['num'];

    echo "<h3>Multiplication Table of $num</h3>";

    for ($i = 1; $i <= 10; $i++) {
        echo "$num x $i = " . ($num * $i) . "<br>";
    }
}
?>

</body>
</html>
