<?php

$conn = mysqli_connect("localhost","root","","ab_pet_grooming");

if(!$conn){
die("Connection failed: ".mysqli_connect_error());
}

?>