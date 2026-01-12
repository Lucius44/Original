<?php
$plain_password = "123123123";
$hashed_password = password_hash($plain_password, PASSWORD_BCRYPT);
echo "Use this hash in your SQL query:<br><strong>$hashed_password</strong>";
die();
?>