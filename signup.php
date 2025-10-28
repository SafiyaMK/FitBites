<?php

include "connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'signup') {
   
    $user = htmlspecialchars(trim($_POST['username'])); 
    $pass = htmlspecialchars(trim($_POST['password']));  
    $email = htmlspecialchars(trim($_POST['email']));   

    if (empty($user) || empty($pass) || empty($email)) {
        echo "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {  
        echo "Invalid email format.";
    } else {

        $stmt = $conn->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $user, $pass, $email); 


        if ($stmt->execute()) {
            echo "$user && $pass && $email";
            header("Location: FitBites.html");
            exit(); 
        } else {

            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}


$conn->close();
?>


<?php
require_once 'connection.php';

if ( isset($_POST["username"]) && !empty($_POST["username"])
    && isset($_POST["password"]) && !empty($_POST["password"])
    &&isset($_POST["email"]) && !empty($_POST["email"])
) {
    extract($_POST);

    $query ="SELECT * FROM user WHERE username= '$username'";
    
    $result= $conn->query($query);
    if($result-> $num_row>0){
        header("Location:FitBites.html");
    } 
    else{
        $query2="INSERT INTO `user`(`username`, `password`, `email`, `phone`, `role_id`)
         VALUES ('$username','$password','$email','$phone',2) ";
        $conn->query ($query2);
        header("Location:FitBites.html");
    }
}

?>