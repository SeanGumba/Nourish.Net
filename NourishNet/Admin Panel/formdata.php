<?php
    include("connection.php");
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $unique_id = uniqid("ID_", true);
        $fullname = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $donorloc = htmlspecialchars($_POST['donorLocation']);
        $placetodonate = htmlspecialchars($_POST['donationPlace']);
        $pickupdate = htmlspecialchars($_POST['pickup-date']);
        $pickuptime = htmlspecialchars($_POST['time']);
        $foodtype = htmlspecialchars($_POST['foodType']);
        $quantity = htmlspecialchars($_POST['quantity']);
        $expiration = htmlspecialchars($_POST['expiration']);
    }

    $data = "Unique ID: $unique_id\nFull Name: $fullname\nEmail: $email\nDonor Location: $donorloc\nPlace to Donate: $placetodonate\nPickup Date: $pickupdate\nPickup Time: $pickuptime\nFood Type: $foodtype\nQuantity: $quantity\nExpiration: $expiration\n\n";
    $file = 'formdata.txt';

    file_put_contents($file, $data, FILE_APPEND | LOCK_EX);

    $sqlnames = "INSERT INTO names (fullname) VALUES ('$fullname')";
    $sqldhistory = "INSERT INTO dhistory (fullname, email, donorloc, placetodonate, pickupdate, pickuptime, foodtype, quantity, expiration) 
    VALUES ('$fullname', '$email', '$donorloc', '$placetodonate', '$pickupdate', '$pickuptime', '$foodtype', '$quantity', '$expiration')";

    if ($connect == True){
        mysqli_query($connect, $sqlnames);
        mysqli_query($connect, $sqldhistory);
    }
    $connect->close();
    header("Location: thankyou.php");
    exit();
?>