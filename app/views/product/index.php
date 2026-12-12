<?php include(VIEWS.'inc'.DS.'header.php'); ?>

<h1 class="text-center my-4 my-md-5 py-3 h2 h-md1">View All Products</h1>

<div class="container-fluid container-lg">
    <div class="row">
        <div class="col-12 col-lg-10 mx-auto p-3 p-md-4 border mb-5">

            <?php if (isset($success)): ?>
                <h3 class="alert alert-success text-center"><?php echo $success; ?></h3>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <h3 class="alert alert-danger text-center"><?php echo $error; ?></h3>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col" class="text-nowrap">Price</th>
                            <th scope="col" class="d-none d-md-table-cell">Description</th>
                            <th scope="col">Qty</th>
                            <th scope="col" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($products as $row): ?>
                            <tr>
                                <td><?php echo $i; $i++; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td class="text-nowrap"><?php echo $row['price']; ?> $</td>
                                <td class="d-none d-md-table-cell"><?php echo $row['description']; ?></td>
                                <td><?php echo $row['qty']; ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="<?php url('products/edit/' . $row['id']); ?>" class="btn btn-info btn-sm">Edit</a>
                                    <a href="<?php url('products/delete/' . $row['id']); ?>" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php include(VIEWS.'inc'.DS.'footer.php'); ?>
