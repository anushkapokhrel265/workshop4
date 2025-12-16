<!DOCTYPE html>
<html>
<body>

<form method="post">
  Enter a sentence:
  <input type="text" name="sentence" required>
  <button type="submit">Count Vowels</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sentence = strtolower($_POST["sentence"]);
    $count = 0;

    for ($i = 0; $i < strlen($sentence); $i++) {
        if (in_array($sentence[$i], ['a','e','i','o','u'])) {
            $count++;
        }
    }

    echo "Total vowels: $count";
}
?>

</body>
</html>
