<?php

require __DIR__ . "/../model/Product.php";

class ProductController{
    public function showProduct(){
        $product=new Product("TV", 598.36);
        require_once __DIR__ . '/../view/productView.php';
    }

    public function showProductList(){
        $product = [
            new Product ('Ordinateur',287.23),
            new Product ('Table',17.28),
            new Product ('Chaise',29.37),
        ];

        require_once __DIR__ . '/../view/productListView.php';
    }
}