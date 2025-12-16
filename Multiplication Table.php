<!DOCTYPE html>
<html>
<body>

<form method="post">
  Enter a number:
  <input type="number" name="num" required>
  <button type="submit">Generate</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = $_POST["num"];
    for ($i = 1; $i <= 10; $i++) {
        echo "$num x $i = " . ($num * $i) . "<br>";
    }
}
?>

</body>
</html>
