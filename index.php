<?php
$user = $_GET["user"];
echo "Hello " . $user;
$id = $_GET["id"];
$q = "SELECT * FROM users WHERE id = '$id'";
mysqli_query($conn, $q);
