<?php
$server = "localhost";
$username = "root"; // Default WAMP user
$password = "";     // Default WAMP password (empty string, no space)
$database = "bluebirdhotel";

$conn = mysqli_connect($server, $username, $password, $database);

if(!$conn){
    die("<script>alert('Connection Failed: " . mysqli_connect_error() . "')</script>");
}
// Note: It's better to remove the 'connection successfully' alert 
// once you know it works, or it will pop up on every page load.
?>