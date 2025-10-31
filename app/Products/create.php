<?php
include_once '../../layout/header.php';
include_once '../../layout/navbar.php';
include_once '../../connection/config.php';
// Select All Categories
$categories = mysqli_query($connection, "SELECT * FROM `categories` ");

// Add New Product ? 
if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $image_name = time() . "_" . $_FILES['image']['name'];
    $image_tmp_tname = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_tmp_tname, 'uploads/' . $image_name);
    $addProduct = "INSERT INTO `products`( `title`, `description`, `price`, `image`, `category_id`) VALUES ('$title', '$description', '$price', '$image_name', '$category_id');";
    mysqli_query($connection, $addProduct);
    header("Location: index.php");
}
?>
<div class="container col-md-8">
    <h4>
        Add Poduct
        <a href="index.php" class="float-end btn btn-sm btn-secondary">
            List Products
        </a>
    </h4>
    <form method="post" enctype="multipart/form-data">
        <div class="form-group my-1">
            <label for="title">Title *</label>
            <input type="text" id="title" name="title" required class="form-control">
        </div>
        <div class="form-group my-1">
            <label for="description">Description *</label>
            <input type="text" id="description" name="description" required class="form-control">
        </div>
        <div class="form-group my-1">
            <label for="price">Price *</label>
            <input type="number" id="price" name="price" required class="form-control">
        </div>
        <div class="form-group my-1">
            <label for="image">image *</label>
            <input type="file" id="image" name="image" required class="form-control">
        </div>
        <select name="category_id" class="form-control">
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"><?= $category['title'] ?></option>
            <?php endforeach; ?>
        </select>
        <button name=" submit" class="btn btn-sm btn-secondary mx-auto d-block">Add Now</button>
    </form>
</div>
<?php
include_once '../../layout/footer.php';
?>