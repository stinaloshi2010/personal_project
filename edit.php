<?php
include 'db.php';
session_start();

// Protect page
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

// Get recipe ID
if(!isset($_GET['id'])){
    header("Location: add.php"); // go to add page if no ID
    exit;
}

$id = intval($_GET['id']);

// Fetch recipe data
$sql = "SELECT * FROM recipes WHERE id=$id";
$result = $conn->query($sql);

if($result->num_rows == 0){
    echo "Recipe not found!";
    exit;
}

$row = $result->fetch_assoc();

// Fetch categories
$categories = $conn->query("SELECT * FROM categories");

// Handle form submission
if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $ingredients = $_POST['ingredients'];
    $instructions = $_POST['instructions'];
    $category_id = $_POST['category'];

    // Handle image upload
    $image = $row['image']; // keep old image by default
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $image = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$image);
    }

    $update = "UPDATE recipes SET title='$title', ingredients='$ingredients', instructions='$instructions', category_id=$category_id, image='$image' WHERE id=$id";
    if($conn->query($update)){
        header("Location: add.php"); // redirect after editing
        exit;
    } else {
        echo "Error updating recipe: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Recipe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Edit Recipe</h1>
    <form method="post" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" value="<?php echo $row['title']; ?>" required>

        <label>Category:</label>
        <select name="category" required>
            <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?php echo $cat['id']; ?>" <?php if($cat['id']==$row['category_id']) echo 'selected'; ?>>
                    <?php echo $cat['name']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Ingredients:</label>
        <textarea name="ingredients" required><?php echo $row['ingredients']; ?></textarea>

        <label>Instructions:</label>
        <textarea name="instructions" required><?php echo $row['instructions']; ?></textarea>

        <label>Image:</label>
        <input type="file" name="image">
        <?php if($row['image']): ?>
            <img src="uploads/<?php echo $row['image']; ?>" class="recipe-image">
        <?php endif; ?>

        <input type="submit" name="submit" value="Update Recipe">
    </form>
    <a href="add.php">Back</a>
</div>
</body>
</html>