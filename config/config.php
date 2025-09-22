<?php 
  $host = "localhost";
  $user = "root";
  $password = "";
  $database = "indomaret";

  $conn = mysqli_connect($host, $user, $password, $database);

  // condition check
  if(!$conn) {
    die("Connection failed: " . mysqli_connect_error());
  }

