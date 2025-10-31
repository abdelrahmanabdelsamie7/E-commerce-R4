<?php
include_once '../../layout/header.php';
include_once '../../layout/navbar.php';
include_once '../../connection/config.php';
// Add New Category ? 
if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $addCategory = "INSERT INTO `categories`( `title`, `description`) VALUES ('$title', '$description');";
    mysqli_query($connection, $addCategory);
    header("Location: index.php");
}
?>
<div class="container col-md-8">
    <h4>
        Add Category
        <a href="index.php" class="float-end btn btn-sm btn-secondary">
            List Categories
        </a>
    </h4>
    <form method="post">
        <div class="form-group my-1">
            <label for="title">Title *</label>
            <input type="text" id="title" name="title" required class="form-control">
        </div>
        <div class="form-group my-1">
            <label for="description">Description *</label>
            <input type="text" id="description" name="description" required class="form-control">
        </div>
        <button name="submit" class="btn btn-sm btn-secondary mx-auto d-block">Add Now</button>
    </form>
</div>
<?php
include_once '../../layout/footer.php';
?>