<?php

$conn = new mysqli("localhost", "root","", "jazmin.");
if ($conn-> connect_error){

die(">connection failes:". $conn->connect_error);
}
?>