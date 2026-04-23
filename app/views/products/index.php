<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold m-0">จัดการสินค้า</h2>
</div>
<div class="row g-3">
    <?php if (can('admin')): ?>
    <div class="col-lg-4">
        <div class="card card-modern">
            <div class="card-body">
                <h5 class="fw-semibold mb-3">เพิ่มสินค้าใหม่</h5>
                <form method="post" action="/products" class="d-grid gap-2">
                    <?= csrf_field() ?>
                    <input class="form-control" type="text" name="name" placeholder="ชื่อสินค้า" required>
                    <input class="form-control" type="text" name="sku" placeholder="SKU" required>
                    <input class="form-control" type="number" step="0.01" name="price" placeholder="ราคา" required>
                    <input class="form-control" type="number" name="stock" placeholder="จำนวนสต๊อก" required>
                    <button class="btn btn-primary">บันทึกสินค้า</button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <div class="<?= can('admin') ? 'col-lg-8' : 'col-12' ?>">
        <div class="card card-modern">
            <div class="card-body table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr><th>#</th><th>สินค้า</th><th>SKU</th><th>ราคา</th><th>คงเหลือ</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= e((string) $product['id']) ?></td>
                            <td class="fw-semibold"><?= e($product['name']) ?></td>
                            <td><span class="badge text-bg-light"><?= e($product['sku']) ?></span></td>
                            <td>฿<?= number_format((float) $product['price'], 2) ?></td>
                            <td><span class="badge <?= (int) $product['stock'] <= 5 ? 'text-bg-warning' : 'text-bg-success' ?>"><?= e((string) $product['stock']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
