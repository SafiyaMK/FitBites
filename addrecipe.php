<?php
if (isset($_POST['add'])) {
    include "connection.php";

    $name = htmlspecialchars($_POST['name']);
    $calories = (int)$_POST['calories'];
    $ingredients = htmlspecialchars($_POST['ingredients']);
    $instructions = htmlspecialchars($_POST['instructions']);
    $category = htmlspecialchars($_POST['category_id']);
    $image = $_FILES['image'];

   
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($image['name']);


    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true); 
    }

    if (move_uploaded_file($image['tmp_name'], $targetFile)) {
        

        $query = "INSERT INTO recipes (name, calories, image, ingredients, instructions, category_id) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sisssi", $name, $calories, $targetFile, $ingredients, $instructions, $category);

        if ($stmt->execute()) {
            echo json_encode(["redirect" => "recipies.html"]);
            echo "Recipe added successfully!";
        } else {
            echo "$category";
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error uploading the image.";
    }

    $conn->close();
}
?>
