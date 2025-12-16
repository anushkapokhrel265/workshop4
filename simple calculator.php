<?php
$a = 10;
$b = 5;
$op = "multiply";

switch ($op) {
    case "add":
        echo $a + $b;
        break;
    case "subtract":
        echo $a - $b;
        break;
    case "multiply":
        echo $a * $b;
        break;
    case "divide":
        echo $a / $b;
        break;
    default:
        echo "Invalid operation";
}
?>
