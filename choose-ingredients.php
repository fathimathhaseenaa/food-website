ht<?php
$conn = new mysqli("localhost", "root", "", "food_db");

// Get all ingredients from database (optional)
$ingredientsList = $conn->query("SELECT ingredients FROM recipes");
$allIngredients = [];

while ($row = $ingredientsList->fetch_assoc()) {
    $items = explode(",", $row['ingredients']);
    foreach ($items as $item) {
        $item = trim($item);
        if (!in_array($item, $allIngredients)) {
            $allIngredients[] = $item;
        }
    }
}
sort($allIngredients);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Ingredients</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Select Ingredients You Have</h1>

<form action="show-recipes.php" method="GET">
    <div class="ingredients-box">
        <?php foreach ($allIngredients as $ingredient): ?>
            <label class="checkbox-item">
                <input type="checkbox" name="ingredients[]" value="<?= $ingredient ?>">
                <?= ucfirst($ingredient) ?>
            </label>
        <?php endforeach; ?>
    </div>

    <button type="submit" class="btn">Find Recipes</button>
</form>

</body>
</html>
