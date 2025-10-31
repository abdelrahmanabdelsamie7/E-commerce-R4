<?php
include_once '../../layout/header.php';
include_once '../../layout/navbar.php';
include_once '../../connection/config.php';
// List All Categories 
$counter = 0;
$categories = mysqli_query($connection, "SELECT * FROM `categories` ");
// Delete 
if (isset($_GET['category_id'])) {
    $id = $_GET['category_id'];
    $deleteCategory = "DELETE FROM `categories` WHERE `id` = '$id'";
    mysqli_query($connection, $deleteCategory);
    header("Location: index.php");
}
?>

<div class="container col-md-8">
    <h4>
        List Categories
        <a href="create.php" class="float-end btn btn-sm btn-secondary">
            Add Category
        </a>
    </h4>
    <table class="table table-secondary">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th colspan="2" class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= ++ $counter?></td>
                <td><?= $category['title'] ?></td>
                <td><?= $category['description'] ?></td>
                <td><a href="edit.php?category_id=<?= $category['id'] ?>" class="btn btn-sm btn-warning">Edit</a></td>
                <td><a onclick="return confirm('Are U Want To Delete Category?')"
                        href="index.php?category_id=<?= $category['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
include_once '../../layout/footer.php';
?>