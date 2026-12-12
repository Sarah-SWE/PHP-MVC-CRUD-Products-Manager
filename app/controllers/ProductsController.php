<?php

class ProductsController
{

    public function index()
    {
        $db = new Product();
        $data['products'] = $db->getAllProducts();

        View::load('product/index', $data);
    }

    // add new products - veiw add page
    public function add()
    {
        View::load('product/add');
    }


    // get data from form & store products info
    public function store()
    {
        if (isset($_POST['submit'])) {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $description = $_POST['description'];
            $qty = $_POST['qty'];

            $data = array(
                "name" => $name,
                "price" => $price,
                "description" => $description,
                "qty" => $qty
            );

            $db = new Product();
            if ($db->insertFunction($data)) {
                View::load('product/add', ["success" => "Data Created Successfully"]);
            } else {
                View::load('product/add');
            }
        }
    }

    // update exist product - veiw edit page
    public function edit($id)
    {

        $db = new Product();
        if ($db->getRow($id)) {
            $data['row'] = $db->getRow($id);
            View::load('product/edit', $data);
        } else {
            echo 'error';
        }

    }

    public function update($id)
    {
        if (isset($_POST['submit'])) {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $description = $_POST['description'];
            $qty = $_POST['qty'];

            $dataInsert = array(
                "name" => $name,
                "price" => $price,
                "description" => $description,
                "qty" => $qty
            );

            $db = new Product();
            if ($db->updateFunction($id, $dataInsert)) {
                View::load('product/edit', [
                    "success" => "product updated Successfully",
                    "row" => $db->getRow($id)
                ]);
            } else {
                View::load('product/edit', [
                    "row" => $db->getRow($id)
                ]);
            }
        }
    }

    // delete exist product - veiw delete page
    public function delete($id)
    {
        $db = new Product();
        if ($db->deleteFunction($id)) {

            View::load('product/delete');
        } else {
            echo "Error";
        }
    }
}