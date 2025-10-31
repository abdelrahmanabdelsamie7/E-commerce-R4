<?php
include_once '../../layout/header.php';
include_once '../../layout/navbar.php';
include_once '../../connection/config.php';
if (isset($_GET['category_id'])) {
    $id = $_GET['category_id'];
    $getCategory = "SELECT * FROM `categories` WHERE `id` = '$id'";
    $result = mysqli_query($connection, $getCategory);
    $category = mysqli_fetch_assoc($result);

    if (isset($_POST['submit'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $updateCategory = "UPDATE `categories` SET `title` =  '$title' , `description`= '$description' WHERE `id` = '$id'";
        mysqli_query($connection, $updateCategory);
        header("Location: index.php");
    }

}


?>
<div class="container col-md-8">
    <h4>
        Edit Category
        <a href="index.php" class="float-end btn btn-sm btn-secondary">
            List Categories
        </a>
    </h4>
    <form method="post">
        <div class="form-group my-1">
            <label for="title">Title *</label>
            <input type="text" value="<?= $category['title'] ?>" id="title" name="title" required class="form-control">
        </div>
        <div class="form-group my-1">
            <label for="description">Description *</label>
            <input type="text" value="<?= $category['description'] ?>" id="description" name="description" required
                class="form-control">
        </div>
        <button name="submit" class="btn btn-sm btn-warning mx-auto d-block">Update Now</button>
    </form>
</div>

<?php
include_once '../../layout/footer.php';
?>