<?php
require 'connect.php';

if (isset($_POST['add'])) {
    $stmt = $pdo->prepare(
        "INSERT INTO exampets(name, species)
         VALUES (?, ?, ?)"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['species'],
    ]);
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add pet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add pet</h2>
<form method="POST">
    Name:
    <input type="text" name="name" required>
    <br><br>
    Species:
    <input type="species" name="species" required>
    <br><br>
    <button type="submit" name="add">Add </button>
</form>
<a href="index.php">Back</a>
</body>
</html>