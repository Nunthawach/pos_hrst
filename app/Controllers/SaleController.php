<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Product;
use App\Models\Sale;

class SaleController extends BaseController
{
    public function index(): void
    {
        $saleModel = new Sale($this->db);
        $productModel = new Product($this->db);

        view('sales/index', [
            'sales' => $saleModel->all(),
            'products' => $productModel->all(),
        ]);
    }

    public function store(): void
    {
        validate_csrf();

        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty = (int) ($_POST['qty'] ?? 0);

        if ($productId <= 0 || $qty <= 0) {
            flash('error', 'ข้อมูลการขายไม่ถูกต้อง');
            redirect('/sales');
        }

        $productModel = new Product($this->db);
        $product = $productModel->find($productId);

        if (!$product) {
            flash('error', 'ไม่พบสินค้า');
            redirect('/sales');
        }

        $saleModel = new Sale($this->db);
        $success = $saleModel->create([
            'user_id' => $_SESSION['user']['id'],
            'product_id' => $productId,
            'qty' => $qty,
            'price' => (float) $product['price'],
        ]);

        if (!$success) {
            flash('error', 'สต๊อกสินค้าไม่เพียงพอ');
            redirect('/sales');
        }

        flash('success', 'บันทึกการขายสำเร็จ');
        redirect('/sales');
    }
}
