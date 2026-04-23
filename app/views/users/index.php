<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card card-modern">
            <div class="card-body">
                <h5 class="fw-semibold mb-3">เพิ่มพนักงาน</h5>
                <form method="post" action="/users" class="d-grid gap-2">
                    <?= csrf_field() ?>
                    <input class="form-control" type="text" name="name" placeholder="ชื่อ - นามสกุล" required>
                    <input class="form-control" type="text" name="username" placeholder="Username" required>
                    <input class="form-control" type="password" name="password" placeholder="Password (อย่างน้อย 4 ตัว)" required>
                    <select class="form-select" name="role" required>
                        <option value="user">พนักงาน (user)</option>
                        <option value="admin">เจ้าของร้าน (admin)</option>
                    </select>
                    <button class="btn btn-primary">เพิ่มผู้ใช้งาน</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-modern">
            <div class="card-body table-responsive">
                <h5 class="fw-semibold mb-3">รายชื่อผู้ใช้งาน</h5>
                <table class="table align-middle">
                    <thead><tr><th>#</th><th>ชื่อ</th><th>Username</th><th>Role</th><th>สร้างเมื่อ</th></tr></thead>
                    <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= e((string) $user['id']) ?></td>
                            <td><?= e($user['name']) ?></td>
                            <td><?= e($user['username']) ?></td>
                            <td><span class="badge <?= $user['role'] === 'admin' ? 'text-bg-primary' : 'text-bg-secondary' ?>"><?= e($user['role']) ?></span></td>
                            <td><?= e($user['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
