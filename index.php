<?php
include 'db.php';
$sql = "SELECT r.*, c.name as category_name FROM recipes r LEFT JOIN categories c ON r.category_id = c.id ORDER BY r.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recipe App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Recipe App</h1>
</header>
<div class="container">
    <a href="add.php" class="button">Add New Recipe</a>
    <table>
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Category</th>
            <th>Ingredients</th>
            <th>Instructions</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td>
                <?php if($row['image']): ?>
                    <img src="uploads/<?php echo $row['image']; ?>" class="recipe-image">
                <?php else: ?>
                    No Image
                <?php endif; ?>
            </td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['category_name']; ?></td>
            <td><?php echo nl2br($row['ingredients']); ?></td>
            <td><?php echo nl2br($row['instructions']); ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>