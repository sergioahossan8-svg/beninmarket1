<?php
$hostname="localhost";
$username="root";
$password="";
$database="marchinesBenin";

$connexion = mysqli_connect($hostname, $username, $password, $database);

if(!$connexion){
    die("Connexion échoué : ".mysqli_connect_error());
}

?>