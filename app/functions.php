<?php 

session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define('DB_SERVER', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'glowing_beauty');
date_default_timezone_set("Asia/Colombo");

function db(){
    $conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);
    return $conn;
}

function postData($data){

    if(empty($_POST[$data])){
        return "";
    }
    $return = mysqli_real_escape_string(db(), $_POST[$data]);

    return "$return";
}

function getData($data){

    if(empty($_GET[$data])){
        return "";
    }
    $return = mysqli_real_escape_string(db(), $_GET[$data]);

    return "$return";
}

function redirect($url)
{
    echo "<script>window.location.href = '$url';</script>";
    die();
}

function alert($message) {
    echo "<script>alert('$message')</script>";
}

function isLogged(){
    if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"]){
        return true;
    } else{ 
        return false;
    }
}

function getLoggedRole(){
    if(!isLogged()){
        return "N/A";
    }

    return $_SESSION['role'];
}

function getLoggedMail(){
    if(!isLogged()){
        return "N/A";
    }

    return $_SESSION['email'];
}

function fetchEmployees(){
    $sql = "SELECT * FROM `users` WHERE role = 'admin' " ;
    $data = db()->query($sql);

    return $data;
}

function fetchFeedbacks(){
    $sql = "SELECT * FROM `feedbacks` " ;
    $data = db()->query($sql);

    return $data;
}

function fetchBookings(){
    $sql = "SELECT * FROM `booking` " ;
    $data = db()->query($sql);

    return $data;
}
function fetchProducts(){
    $sql = "SELECT * FROM `products` " ;
    $data = db()->query($sql);

    return $data;
}

function fetchBridalReservations(){
    $sql = "SELECT * FROM `bridalreservations` " ;
    $data = db()->query($sql);

    return $data;
}

function fetchOffers() {
    $sql = "SELECT * FROM `promotions` " ;
    $data = db()->query($sql);

    return $data;
}
