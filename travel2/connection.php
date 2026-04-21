<?php
try {
    $con = @mysqli_connect("localhost", "root", "");
    try {
        if ($con) {
            $con->select_db("travel");
        }
    } catch (Exception $e) {
        echo "Error: Error in selecting database";
    }
    // $q = "create database travel";
    // try {
    //      if ($con->query($q)) {
    //          echo "Database created successfully";
    //      }
    // } 
    // catch (Exception $e) {
    //      echo "Error: Error in creating database";
    // }
    
} 
catch (Exception $e) {
    echo "Error: Error in connection";
}