<?php

// Store student names in an array
$students = array("Rahul", "Anu", "Vishnu", "Akhil", "Meera");

echo "Original Array:<br>";
print_r($students);

// Sort in ascending order
asort($students);

echo "<br><br>Array in Ascending Order:<br>";
print_r($students);

// Sort in descending order
arsort($students);

echo "<br><br>Array in Descending Order:<br>";
print_r($students);

?>