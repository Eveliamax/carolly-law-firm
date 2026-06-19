<?php

$conn = new mysqli(
"localhost",
"root",
"",
"lawfirm"
);

if($conn->connect_error){
die("Connection failed");
}

?>
