<?php
    $server = "localhost";
    $username = "root";
    $password = "";
    $databasename = "nourish";
    $conn = "";
    $success = null;

    try {
        $connect = mysqli_connect($server,
                              $username,
                              $password,
                              $databasename);
    }
    catch(mysqli_sql_exception) {
        echo "Could not connect to the database";
    }
    
    if($connect) {
       $success = true;
    }
    else{
       $success = false;
    }
?>