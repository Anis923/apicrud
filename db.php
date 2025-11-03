<?php 

$conn = mysqli_connect("localhost","root","","db_api");

if(mysqli_connect_errno()){
           echo "connection failed" . mysqli_connect_error();
}

?>