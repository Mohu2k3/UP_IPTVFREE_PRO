<?php
$conn = new mysqli("localhost","root","","filesite");
if($conn->connect_error){
    die("DB Error");
}
?>