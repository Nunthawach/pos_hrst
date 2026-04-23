<?php require __DIR__ . '/../layouts/header.php'; ?>
<h2 class="fw-bold mb-4">Dashboard</h2>
<div class="row g-3">
    <div class="col-md-3">
        <div class="card card-modern">
            <div class="card-body">
                <div class="text-muted">จำนวนสินค้า</div>
                <div class="display-6 fw-bold"><?= e((string) $productCount) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-modern">
            <div class="card-body">
                <div class="text-muted">ใกล้หมดสต๊อก</div>
                <div class="display-6 fw-bold text-warning"><?= e((string) $lowStockCount) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-modern">
            <div class="card-body">
                <div class="text-muted">ออเดอร์วันนี้</div>
                <div class="display-6 fw-bold text-info"><?= e((string) $totalOrders) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-modern">
            <div class="card-body">
                <div class="text-muted">ยอดขายวันนี้</div>
                <div class="display-6 fw-bold text-success">฿<?= number_format($totalSales, 2) ?></div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
