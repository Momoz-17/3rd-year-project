<?php
  $hostname = "localhost";
  $username = "root";
  $password = "";
  $dbname = "chatapp";

  $conn = mysqli_connect("localhost","DB_USERNAME","DB_PASSWORD","DB_NAME");  
  if(!$conn){
    echo "Database connection error".mysqli_connect_error();
  }
?>
