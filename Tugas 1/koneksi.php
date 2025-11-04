<?php

//ini utk Protokol TCP/IP
$ipserver = "localhost";
$port = 3306;

//ini utk MYSQL Handshake
$username = "root";
$password = "";
$database = "tugas1prakpw";

$connection = null;

try {
    $connection = new mysqli($ipserver, $username, $password, $database, $port);

   
} catch(Exception $e) {
    
}