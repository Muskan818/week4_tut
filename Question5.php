<!DOCTYPE html>
<html>
<body>

<form method="POST">
    Enter a sentence:
    <input type="text" name="sentence" required>
    <button type="submit">Count Vowels</button>
</form>

<?php
if (isset($_POST['sentence'])) {
    $sentence = strtolower($_POST['sentence']); 
    $vowels = ['a', 'e', 'i', 'o', 'u'];
    $count = 0;

   
    for ($i = 0; $i < strlen($sentence); $i++) {
        if (in_array($sentence[$i], $vowels)) {
            $count++;
        }
    }

    echo "<h3>Sentence: $sentence</h3>";
    echo "<h3>Total Vowels: $count</h3>";
}
?>

</body>
</html>
