<!DOCTYPE html>
<html>
<body>

<form method="post">
  Enter a word:
  <input type="text" name="word" required>
  <button type="submit">Reverse</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $word = $_POST["word"];
    $rev = "";

    for ($i = strlen($word) - 1; $i >= 0; $i--) {
        $rev .= $word[$i];
    }

    echo "Reversed: $rev";
}
?>

</body>
</html>
