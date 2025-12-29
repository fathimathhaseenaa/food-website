<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "food_db");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Collect form data
$title = $_POST['title'] ?? '';
$ingredients = $_POST['ingredients'] ?? '';
$steps = $_POST['steps'] ?? '';
$category = $_POST['category'] ?? '';

// File upload
$image = "";
if (!empty($_FILES['image']['name'])) {
    $image = "images/" . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], "../" . $image);
}

// Insert into database
$stmt = $conn->prepare("INSERT INTO recipes (title, ingredients, steps, category, image) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $title, $ingredients, $steps, $category, $image);

if ($stmt->execute()) {
    echo "Recipe submitted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
