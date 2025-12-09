<!DOCTYPE html>
<html>
<body>

<form method="POST">
    Enter a word: 
    <input type="text" name="word" required>
    <button type="submit">Reverse</button>
</form>

<?php
if (isset($_POST['word'])) {
    $word = $_POST['word'];
    $reversed = "";

   
    for ($i = strlen($word) - 1; $i >= 0; $i--) {
        $reversed .= $word[$i];
    }

    echo "<h3>Original Word: $word</h3>";
    echo "<h3>Reversed Word: $reversed</h3>";
}
?>

</body>
</html>
