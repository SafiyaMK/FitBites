<?php

include "connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $email = htmlspecialchars(trim($_POST['email']));
    $pass = htmlspecialchars(trim($_POST['password']));

    if (empty($email) || empty($pass)) {
        echo json_encode(["error" => "Email and password are required."]);
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["error" => "Invalid email format."]);
    } else {

        $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($storedPassword);
            $stmt->fetch();

            if ($pass === $storedPassword) {
                // Send the redirection response
                echo json_encode(["redirect" => "FitBites.html"]);
            } else {
                echo json_encode(["error" => "Invalid credentials."]);
            }
        } else {
            echo json_encode(["error" => "No user found with this email."]);
        }

        $stmt->close();
    }
}

$conn->close();
?>
