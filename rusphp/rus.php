<?php
$name = $_POST['name'] ?? 'Guest';
$age = (int) ($_POST['age'] ?? 0);
echo "Hello, " .$name;
echo '<a href="16.HTML"><br>Enter another name</a>';
?>