<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Product;

class ProductController extends BaseController
{
    public function index(): void
    {
        $productModel = new Product($this->db);
        view('products/index', ['products' => $productModel->all()]);
    }

    public function store(): void
    {
        validate_csrf();

        $name = trim($_POST['name'] ?? '');
        $sku = trim($_POST['sku'] ?? '');
        $price = (float) ($_POST['price'] ?? 0);
        $stock = (int) ($_POST['stock'] ?? 0);

        if ($name === '' || $sku === '' || $price <= 0 || $stock < 0) {
            flash('error', 'กรอกข้อมูลสินค้าให้ถูกต้อง');
            redirect('/products');
        }

        $productModel = new Product($this->db);
        $productModel->create([
            'name' => $name,
            'sku' => $sku,
            'price' => $price,
            'stock' => $stock,
        ]);

        flash('success', 'เพิ่มสินค้าสำเร็จ');
        redirect('/products');
    }
}
