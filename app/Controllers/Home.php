<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        $productModel = new ProductModel();
        $data['products'] = $productModel->findAll(3);
        return view('home', $data);
    }
}
