<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="row justify-content-center align-items-center" style="min-height: calc(100vh - 120px)">
    <div class="col-md-5">
        <div class="card card-modern glass">
            <div class="card-body p-4 p-lg-5">
                <h3 class="fw-bold mb-1">เข้าสู่ระบบ POS</h3>
                <p class="text-muted mb-4">ระบบขายหน้าร้านพร้อมสิทธิ์แยกตามบทบาท</p>
                <form method="post" action="/login" class="d-grid gap-3">
                    <?= csrf_field() ?>
                    <div>
                        <label class="form-label">ชื่อผู้ใช้</label>
                        <input type="text" name="username" class="form-control form-control-lg" value="<?= e(old('username')) ?>" required>
                    </div>
                    <div>
                        <label class="form-label">รหัสผ่าน</label>
                        <input type="password" name="password" class="form-control form-control-lg" required>
                    </div>
                    <button class="btn btn-primary btn-lg">เข้าสู่ระบบ</button>
                </form>
                <hr>
                <div class="small text-muted">บัญชีเริ่มต้น: <code>admin</code> / <code>admin1234</code></div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
