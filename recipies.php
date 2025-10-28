<?php
include "connection.php";

// Capture the category_id from the URL
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : 0;  // Default to 0 if no category_id is passed

// Modify the query to fetch recipes based on the category_id
$sql = "SELECT id, name, calories, image FROM recipes WHERE category_id = $category_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe List</title>
    <link rel="stylesheet" href="styleR.css">
</head>
<body>
    <header>
        <button onclick="location.href='FitBites.html'">Back</button>
    </header>
    <button id="addRecipe" onclick="location.href='addrecipe.html'">+</button>
    <div id="brfs" class="image-grid" style="display: flex; flex-wrap: wrap; gap: 20px; padding: 40px;">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <div class="recipe-preview">
                    <a href="displayrecipe.php?id=' . $row['id'] . '" style="text-decoration: none">
                    <img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '" height="200" width="200">
                    <h4>' . htmlspecialchars($row['name']) . '</h4>
                    <h5>' . htmlspecialchars($row['calories']) . ' kcal</h5>
                </div>';
            }
        } else {
            echo '<p>No recipes found.</p>';
        }
        ?>
    </div>
    
</body>
</html>

<?php
$conn->close();
?>
