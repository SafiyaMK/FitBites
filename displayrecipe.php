<?php
// Include database connection
include "connection.php";

// Get recipe ID from query string
$recipeId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch recipe data
$query = "SELECT name, image, ingredients, instructions ,category_id FROM recipes WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $recipeId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Recipe not found.");
}

$recipe = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($recipe['name']); ?></title>
    <link rel="stylesheet" href="StyleDis.css">
</head>
<body>
    <header>
        <button onclick="location.href='recipies.php?category_id=<?php echo htmlspecialchars($recipe['category_id']); ?>'">Back</button>
    </header>
    <h1><?php echo htmlspecialchars($recipe['name']); ?></h1>
    <div id="ingG">
        <div id="ideal">
                <img src="<?php echo htmlspecialchars($recipe['image']); ?>" alt="Recipe Image" height="500px" width="500px">
            </a>
        </div>

        <div id="Ing">   
            <h2>Ingredients:</h2>
            <p><?php echo nl2br(htmlspecialchars($recipe['ingredients'])); ?></p>
        </div>
    </div>

    <div id="cook">
        <h2>Instructions:</h2>
        <p><?php echo nl2br(htmlspecialchars($recipe['instructions'])); ?></p>
    </div>

    <div class="rating-container">
        <div class="good-rating">
            <button class="good">Good</button>
        </div>

        <div class="bad-rating">
            <button class="bad">Bad</button>
        </div>
    </div>
</body>
</html>
