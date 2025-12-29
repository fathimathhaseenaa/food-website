<?php
$conn = new mysqli("localhost", "root", "", "food_db");

if (!isset($_GET['ingredients'])) {
    echo "No ingredients selected!";
    exit;
}

$selected = $_GET['ingredients'];
$conditions = [];

foreach ($selected as $item) {
    $conditions[] = "ingredients LIKE '%$item%'";
}

$query = "SELECT * FROM recipes WHERE " . implode(" AND ", $conditions);
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recipes You Can Cook</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Recipes You Can Make</h1>

<?php if ($result->num_rows > 0): ?>
    <div class="recipe-grid">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="recipe-card">
                <img src="<?= $row['image'] ?>" width="200">
                <h2><?= $row['title'] ?></h2>
                <p><?= $row['ingredients'] ?></p>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <p>No recipes found matching your ingredients</p>
<?php endif; ?>

</body>
</html>
