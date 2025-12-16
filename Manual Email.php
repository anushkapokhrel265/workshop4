<?php
$email = "test@gmail.com";

if (
    strpos($email, "@") > 0 &&
    strpos($email, ".") !== false
) {
    echo "Email format OK";
} else {
    echo "Email format incorrect (basic check)";
}
?>
