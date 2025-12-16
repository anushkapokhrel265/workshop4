<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"]) || empty($_POST["email"])) {
        echo "All fields are required";
    } else {
        echo "Form submitted successfully";
    }
}
?>

<form method="post">
  Full Name: <input type="text" name="name"><br><br>
  Email: <input type="email" name="email"><br><br>
  <button type="submit">Submit</button>
</form>
