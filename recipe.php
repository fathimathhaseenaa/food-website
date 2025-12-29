<?php
$conn = new mysqli("localhost", "root", "", "food_db");
$result = $conn->query("SELECT * FROM recipes ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Recipes</title>
    <style>
        .card {
            width: 300px;
            background: #fff;
            padding: 10px;
            border-radius: 10px;
            margin: 10px;
            box-shadow: 0 0 5px #999;
            display: inline-block;
            vertical-align: top;
        }
        img { width: 100%; height: 200px; object-fit: cover; border-radius: 8px; }
    </style>
</head>

<body>
<h1>All Recipes</h1>

<?php while($row = $result->fetch_assoc()) { ?>
    <div class="card">
        <img src="<?php echo $row['image']; ?>" alt="">
        <h2><?php echo $row['title']; ?></h2>
        <p><b>Category:</b> <?php echo $row['category']; ?></p>

        <a href="view.php?id=<?php echo $row['id']; ?>">
            View Recipe →
        </a>
    </div>
<?php } ?>

</body>
</html>
