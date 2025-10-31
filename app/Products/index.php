<?php
include_once '../../layout/header.php';
include_once '../../layout/navbar.php';
include_once '../../connection/config.php';
// List All Products
$counter = 0;
$products = mysqli_query($connection, "SELECT * FROM `products` ");
// Delete 
// if (isset($_GET['product_id'])) {
//     $id = $_GET['product_id'];
//     $deleteproduct = "DELETE FROM `products` WHERE `id` = '$id'";
//     mysqli_query($connection, $deleteproduct);
//     header("Location: index.php");
// }
?>

<div class="container col-md-8">
    <h4>
        List Products
        <a href="create.php" class="float-end btn btn-sm btn-secondary">
            Add Product
        </a>
    </h4>
    <table class="table table-secondary">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
                <th colspan="2" class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td><?= ++$counter ?></td>
                <td><img src="uploads/<?= $product['image'] ?>" width="40px" height="40px" class="rounded-circle"
                        alt=""></td>
                <td><?= $product['title'] ?></td>
                <td><?= $product['description'] ?></td>
                <td><?= $product['price'] ?></td>
                <td><a href="edit.php?product_id=<?= $product['id'] ?>" class="btn btn-sm btn-warning">Edit</a></td>
                <td><a onclick="return confirm('Are U Want To Delete Product?')"
                        href="index.php?product_id=<?= $product['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
include_once '../../layout/footer.php';
?>