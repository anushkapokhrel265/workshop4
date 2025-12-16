<!DOCTYPE html>
<html>
<body>

<form method="post">
  Name: <input type="text" name="name" required><br><br>
  Age: <input type="number" name="age" required><br><br>
  Favorite Language: <input type="text" name="lang" required><br><br>
  <button type="submit">Preview</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h3>Preview</h3>";
    echo "Name: ".$_POST["name"]."<br>";
    echo "Age: ".$_POST["age"]."<br>";
    echo "Language: ".$_POST["lang"];
}
?>

</body>
</html>
