<!DOCTYPE html>
<html>
<body>

<form method="POST">
    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Age:</label>
    <input type="number" name="age" required><br><br>

    <label>Favorite Programming Language:</label>
    <input type="text" name="language" required><br><br>

    <button type="submit">Preview</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $age = trim($_POST['age']);
    $language = trim($_POST['language']);

    // Validation
    if ($name == "" || $age == "" || $language == "") {
        echo "<p style='color:red;'>All fields are required!</p>";
    } elseif (!is_numeric($age) || $age <= 0) {
        echo "<p style='color:red;'>Age must be a valid positive number!</p>";
    } else {
        // Show preview
        echo "<h3>Preview:</h3>";
        echo "Name: $name <br>";
        echo "Age: $age <br>";
        echo "Favorite Programming Language: $language <br>";
    }
}
?>

</body>
</html>
