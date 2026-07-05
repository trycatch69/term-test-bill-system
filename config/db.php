<?php

$conn = mysqli_connect(
"localhost",
"root",
"",
"term_test_bill"
);

mysqli_set_charset($conn, "utf8mb4");

if(!$conn){
    die("Connection Failed");
}