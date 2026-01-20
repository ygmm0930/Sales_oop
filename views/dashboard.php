<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Fontawesome CDN Link -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<body class="bg-light">


    <?php include "navbar.php"; ?>


    <div class="row justify-content-center">
        <div class="col-6">
            <h2 class="text-staet fw-bold">Product List</h2>
            <i class="fa-solid fa-plus fa-2x text-info"></i>

            <table class="table table-hover align-middle bg-dark text-white">
                <thead>
                    <tr>
                        <th></th>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_users as $user) { ?>
                        <tr>
                            <td><?php echo $user['id']; ?> </td>
                            <td><?php echo $user['product_name']; ?></td>
                            <td><?php echo $user['price']; ?></td>
                            <td><?php echo $user['quantit']; ?></td>
                            <td>
                                <?php if ($user['id'] == $_SESSION['id']) { ?>
                                    <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn btn-primary">Edit</a>
                                    <a href="delete.php" class="btn btn-danger">Delete</a>
                                <?php } ?>
                            </td>
                            <td><button class="btn btn-warning"><i class="fa-solid fa-pen"></i></button></td>
                            <td><button class="btn btn-danger"><i class="fa-solid fa-trash"></i></button></td>
                            <td></td>
                            <td></td>
                            <td><button class="btn btn-secondary"><i class="fa-solid fa-cash-register"></i></button></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</body>

</html>