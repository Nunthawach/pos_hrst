# POS HRST (PHP PDO + Route + Bootstrap 5)

ระบบ POS แบบใช้งานได้จริง สร้างด้วย PHP (PDO) พร้อม Route, UI Bootstrap 5, และสิทธิ์ผู้ใช้งาน 2 ระดับ (admin/user)

## ฟีเจอร์หลัก

- Authentication (Login/Logout)
- Route system แบบแยกไฟล์ (`routes/web.php`)
- แยกสิทธิ์
  - `admin`: จัดการสินค้า, จัดการผู้ใช้งาน, ดูและบันทึกการขาย
  - `user`: บันทึกการขาย, ดูสินค้า, ดู Dashboard
- Dashboard สรุปยอดขายประจำวัน
- จัดการสินค้า (เพิ่มสินค้า/ดูสต๊อก)
- POS ขายสินค้า (ตัดสต๊อกอัตโนมัติด้วย transaction)
- จัดการผู้ใช้งาน (admin เท่านั้น)
- แยกโครงสร้างไฟล์ชัดเจน: `Core / Controllers / Models / views / routes / config`

## เทคโนโลยี

- PHP 8+
- PDO
- SQLite (ค่าเริ่มต้น) หรือ MySQL
- Bootstrap 5 + Bootstrap Icons

## โครงสร้าง

```text
public/index.php
app/
  Core/
  Controllers/
  Models/
  views/
config/
routes/web.php
database/init.php
storage/database.sqlite
```

## วิธีรัน

```bash
php -S localhost:8000 -t public
```

จากนั้นเปิด `http://localhost:8000`

## บัญชีเริ่มต้น

- Username: `admin`
- Password: `admin1234`

> ระบบจะสร้างฐานข้อมูลและ seed ข้อมูลอัตโนมัติในครั้งแรก

## เปลี่ยนเป็น MySQL

กำหนด environment variables:

- `DB_DRIVER=mysql`
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

หากไม่กำหนดจะใช้ SQLite อัตโนมัติ
