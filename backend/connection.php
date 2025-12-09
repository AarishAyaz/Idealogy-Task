<?php
session_start();

$host="localhost";
$user="root";
$pass= "";
$db ="idealogydb";

$conn = mysqli_connect("127.0.0.1:4000", "root", "", "idealogydb");

if(!$conn){
    die("Database connection failed". mysqli_connect_error());
}

?>