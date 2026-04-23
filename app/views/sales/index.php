<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card card-modern">
            <div class="card-body">
                <h5 class="fw-semibold mb-3">บันทึกการขาย</h5>
                <form method="post" action="/sales" class="d-grid gap-3">
                    <?= csrf_field() ?>
                    <div>
                        <label class="form-label">สินค้า</label>
                        <select class="form-select" name="product_id" required>
                            <option value="">เลือกสินค้า</option>
                            <?php foreach ($products as $product): ?>
                                <option value="<?= e((string) $product['id']) ?>"><?= e($product['name']) ?> (คงเหลือ <?= e((string) $product['stock']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">จำนวน</label>
                        <input class="form-control" type="number" name="qty" min="1" required>
                    </div>
                    <button class="btn btn-primary">ยืนยันการขาย</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-modern">
            <div class="card-body table-responsive">
                <h5 class="fw-semibold mb-3">ประวัติการขาย</h5>
                <table class="table align-middle">
                    <thead><tr><th>#</th><th>สินค้า</th><th>จำนวน</th><th>รวม</th><th>พนักงาน</th><th>เวลา</th></tr></thead>
                    <tbody>
                    <?php foreach ($sales as $sale): ?>
                        <tr>
                            <td><?= e((string) $sale['id']) ?></td>
                            <td><?= e($sale['product_name']) ?></td>
                            <td><?= e((string) $sale['qty']) ?></td>
                            <td class="fw-bold text-success">฿<?= number_format((float) $sale['total_price'], 2) ?></td>
                            <td><?= e($sale['cashier_name']) ?></td>
                            <td><?= e($sale['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
