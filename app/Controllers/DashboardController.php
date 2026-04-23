<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Product;
use App\Models\Sale;

class DashboardController extends BaseController
{
    public function index(): void
    {
        $productModel = new Product($this->db);
        $saleModel = new Sale($this->db);

        $products = $productModel->all();
        $summary = $saleModel->todaySummary();
        $lowStock = array_filter($products, static fn ($item) => (int) $item['stock'] <= 5);

        view('dashboard/index', [
            'productCount' => count($products),
            'lowStockCount' => count($lowStock),
            'totalOrders' => (int) $summary['total_orders'],
            'totalSales' => (float) $summary['total_sales'],
        ]);
    }
}
