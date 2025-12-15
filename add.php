<?php
include 'db.php';

$categories = $conn->query("SELECT * FROM categories");

if(isset($_POST['submit'])) {
    $title = $_POST['title'];
    $ingredients = $_POST['ingredients'];
    $instructions = $_POST['instructions'];
    $category_id = $_POST['category'];

    // Upload image
    $image = null;
    if(isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
    }
    
    $sql = "INSERT INTO recipes (title, ingredients, instructions, category_id, image) VALUES ('$title', '$ingredients', '$instructions', $category_id, '$image')";
    if($conn->query($sql)){
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Recipe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Add Recipe</h1>
</header>
<div class="container">
    <form method="post" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" required>

        <label>Category:</label>
        <select name="category" required>
            <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
            <?php endwhile; ?>
        </select>

        <label>Ingredients:</label>
        <textarea name="ingredients" required></textarea>

        <label>Instructions:</label>
        <textarea name="instructions" required></textarea>

        <label>Image:</label>
        <input type="file" name="image">

        <input type="submit" name="submit" value="Add Recipe">
    </form>
    <a href="index.php">Back</a>
</div>
</body>
</html>