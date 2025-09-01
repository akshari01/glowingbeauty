<?php

include("functions.php");



$adminPages = array("addBooking.php", "addEmployee.php", "addProduct.php", "manageBookings.php", "manageEmployees.php", "manageFeedback.php", "manageProducts.php", "manageBridalReservations.php");

$currentPage = basename($_SERVER['PHP_SELF']);

if(($currentPage != 'login.php') & ($currentPage != 'register.php') & ($currentPage != 'logout.php') & ($currentPage != 'index.php') ){
    if(!isLogged()){  
        alert ("Error: You do not have permission to access this page.");
        redirect("login.php"); 
    }
}

if(isLogged()){  
    $role = $_SESSION['role'];
    if(in_array($currentPage, $adminPages)) {
        if($role !== 'admin') {
            alert ("Error: You do not have permission to access this page.");
            redirect("login.php");
        }
    }
}
