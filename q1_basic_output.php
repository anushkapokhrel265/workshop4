<?php
echo "<h2>My Name: Anushka</h2>";

echo "<p>Today's Date: " . date("Y-m-d") . "</p>";

$hour = date("H");

if ($hour < 12) {
    echo "<p>Good Morning</p>";
} elseif ($hour < 18) {
    echo "<p>Good Afternoon</p>";
} else {
    echo "<p>Good Evening</p>";
}
?>
