<?php
require 'connect.php';

$exampets = $pdo->query("SELECT * FROM exampets");
?>
<!DOCTYPE html>
<html>
<head>
    <title>PETS CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>PETS</h2>
<a href="add.php">Add pets</a>
<h2>Pets</h2>
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Species</th>
</tr>
<?php foreach ($exampets as $exampet) { ?>
<tr>
    <td><?php echo $exampet['petID']; ?></td>
    <td><?php echo htmlspecialchars($exampet['petName']); ?></td>
    <td><?php echo htmlspecialchars($exampet['species']); ?></td>
</tr>
<?php } ?>

</table>
</body>
</html>