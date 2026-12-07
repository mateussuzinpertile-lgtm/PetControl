<?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "petshop";

    $conn = new mysqli($host,$user,$password,$database);
    mysqli_set_charset($conn, "utf8mb4");

    if($conn->connect_error){
        die("Falha na conexão: ".$conn->connect_error);
    }
?>