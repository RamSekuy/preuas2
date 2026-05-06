<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Products extends BaseController
{
    public function index(): string
    {
        $productModel = new ProductModel();
        $data['products'] = $productModel->findAll();
        $data['title'] = 'All Products';

        return view('products/index', $data);
    }

    public function detail(int $id): string
    {
        $productModel = new ProductModel();
        $data['product'] = $productModel->find($id);

        if (!$data['product']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Product not found');
        }

        $data['title'] = $data['product']['name'];

        return view('products/detail', $data);
    }
}