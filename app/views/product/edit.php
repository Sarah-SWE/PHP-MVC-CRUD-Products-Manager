<?php include(VIEWS . 'inc' . DS . 'header.php'); ?>

<h1 class="text-center  mt-5 mb-2 py-3">Edit The Product </h1>

<div class="container">
    <div class="row">
        <div class="col-8 mx-auto">

            <?php if (isset($success)): ?>
                <p class="alert alert-success text-center">
                    <?php echo $success; ?>
                </p>
            <?php endif; ?>


            <form class="p-5 border mb-5" method="POST" action="<?php url('products/update/'.$row['id']); ?>">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" required name="name" class="form-control" id="name" value="<?php echo $row['name'] ?>">
                </div>
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="text" required class="form-control" name="price" id="price"
                    value="<?php echo $row['price'] ?>">
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <input type="text" required class="form-control" name="description" id="description" value="<?php echo $row['description'] ?>">
                </div>

                <div class="form-group">
                    <label for="qty">Quantity</label>
                    <input type="number" required class="form-control" name="qty" id="qty" value="<?php echo $row['qty'] ?>">
                </div>
                <button type=" submit" name="submit" class="btn btn-primary">Submit</button>
            </form>

        </div>
    </div>
</div>

<?php include(VIEWS . 'inc' . DS . 'footer.php'); ?>