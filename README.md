# 🥖 BunBam Bakery - ระบบสั่งซื้อและจัดการร้านขนมปัง (BunBam)

ระบบเว็บแอปพลิเคชันสำหรับสั่งซื้อขนมและจัดการร้านขนมปัง (**BunBam Bakery**) พัฒนาด้วย **HTML5/CSS3/JavaScript** สำหรับฝั่ง Front-end และ **PHP (PDO) / MySQL** สำหรับฝั่ง Back-end ออกแบบให้รองรับการทำงานแบบ Mobile-Responsive

---

## 📌 คุณสมบัติของระบบ (Features)

### 👤 ระบบสำหรับลูกค้า (Customer / User Side)
- **เข้าสู่ระบบ / สมัครสมาชิก**: ระบบยืนยันตัวตนความปลอดภัยสูงด้วยการแฮชรหัสผ่าน (`password_hash`)
- **จัดการข้อมูลส่วนตัว**: เพิ่ม/แก้ไข ที่อยู่ เบอร์โทรศัพท์ สำหรับจัดส่งและติดต่อ
- **เลือกซื้อสินค้า**: ดูรายการขนมปัง ราคา และรูปภาพสินค้าในรูปแบบ Mobile-friendly
- **ระบบตะกร้าสินค้า**: คำนวณราคาทั้งหมด เลือกวันและเวลาสำหรับการรับสินค้า (Pickup Date & Time)
- **ติดตามสถานะคำสั่งซื้อ**: เช็คสถานะการเตรียมสินค้าและการจัดส่งเรียลไทม์

### 🛠️ ระบบสำหรับผู้ดูแลระบบ (Admin Side)
- **จัดการสินค้า**: เพิ่ม, แก้ไข (ราคา/ชื่อ/รูปภาพ), และลบรายการสินค้าในร้าน
- **จัดการคำสั่งซื้อ**: ตรวจสอบรายการสั่งซื้อของลูกค้า อัปเดตสถานะสินค้า (กำลังเตรียม, เสร็จสิ้น)
- **จัดการผู้ใช้งาน**: ดูรายชื่อผู้ใช้งาน เพิ่มผู้ดูแลระบบ และจัดการสิทธิ์ผู้ใช้งาน (`admin_users.php`)

---

## 📁 โครงสร้างโปรเจกต์ (Project Structure)

```text
bunbam/
├── admin/                  # ระบบผู้ดูแลระบบ (Admin Dashboard & Management)
│   ├── admin_orders.php    # จัดการและดูสถานะคำสั่งซื้อ
│   ├── admin_products.php  # เพิ่ม / แก้ไข / ลบ สินค้า
│   └── admin_users.php     # จัดการข้อมูลและสิทธิ์ผู้ใช้งาน
├── db/                     # ส่วนเชื่อมต่อฐานข้อมูล & Backend APIs (PHP PDO)
│   ├── db.php              # สคริปต์เชื่อมต่อ MySQL Database
│   ├── schema.sql          # ไฟล์สร้างฐานข้อมูล bunbam_db และข้อมูลเริ่มต้น
│   ├── login.php / register.php      # API ยืนยันตัวตน
│   ├── get_products.php / add_product.php / update_product.php / delete_product.php
│   ├── create_order.php / get_orders.php / update_order_status.php / finish_order.php
│   └── get_profile.php     # API ดึงข้อมูลส่วนตัว
├── images/                 # โฟลเดอร์เก็บรูปภาพสินค้าและสื่อต่างๆ (Uploads & Assets)
└── user/                   # หน้าเว็บฝั่งลูกค้า (Customer Frontend)
    ├── home.html           # หน้าแรกสั่งซื้อสินค้า
    ├── cart.html           # หน้าตะกร้าสินค้า & ชำระเงิน/เลือกเวลารับ
    ├── OrderTracking.html  # หน้าติดตามสถานะคำสั่งซื้อ
    ├── login.html          # หน้าเข้าสู่ระบบ
    ├── register.html       # หน้าลงทะเบียนสมาชิก
    └── profile.html        # หน้าโปรไฟล์ผู้ใช้
```

---

## 🚀 ขั้นตอนการติดตั้งและใช้งาน (Installation Guide)

### 1. ความต้องการของระบบ (Prerequisites)
- **XAMPP** (Apache Web Server + MySQL / MariaDB)
- **PHP 7.4 ขึ้นไป** (พร้อม PHP Data Objects - PDO Extension)
- Web Browser (Google Chrome, MS Edge, Safari ฯลฯ)

### 2. การติดตั้งโปรเจกต์ (Setup)
1. คัดลอกโฟลเดอร์โปรเจกต์ `bunbam` ไปไว้ที่ directory `htdocs` ของ XAMPP:
   ```text
   C:\xampp\htdocs\bunbam  (สำหรับ Windows)
   ```
2. เปิดใช้งาน **Apache** และ **MySQL** ผ่าน XAMPP Control Panel

### 3. การตั้งค่าฐานข้อมูล (Database Configuration)
1. เปิด Web Browser แล้วไปที่ `http://localhost/phpmyadmin`
2. สร้าง Database ใหม่ชื่อ `bunbam_db` (หรือสามารถ Import ไฟล์ SQL ได้ทันที)
3. Import ไฟล์ `db/schema.sql` เข้าไปในฐานข้อมูล `bunbam_db`
4. ตรวจสอบไฟล์ `db/db.php` สำหรับการตั้งค่าเชื่อมต่อ MySQL:
   ```php
   $host = 'localhost';
   $db   = 'bunbam_db';
   $user = 'root';
   $pass = ''; // กำหนดรหัสผ่านให้ตรงตาม MySQL ของคุณ
   ```

---

## 🔑 การเข้าใช้งานระบบสิทธิ์ผู้ดูแลระบบ (Admin Access & Credentials)

หลังจากการ Import `db/schema.sql` ระบบจะสร้างบัญชีผู้ดูแลระบบเริ่มต้นสำหรับใช้ทดสอบในฐานข้อมูล:

> 🔒 **หมายเหตุความปลอดภัย**: ตัวช่วยแสดงรหัสผ่านถูกนำออกจากหน้าเข้าสู่ระบบ (`user/login.html`) เรียบร้อยแล้ว เพื่อความปลอดภัยของระบบ ข้อมูลรหัสผ่านเริ่มต้นจะถูกจัดเก็บและดูแลผ่านโครงสร้างฐานข้อมูลใน `db/schema.sql` หรือจัดการผ่านเมนูแอดมิน (`admin/admin_users.php`)

| Role | Username | Note |
| :--- | :--- | :--- |
| **Admin** | `admin` | สิทธิ์ผู้ดูแลระบบสูงสุด สามารถเพิ่ม/แก้ไขสินค้าและคำสั่งซื้อ |
| **User** | - | สมัครสมาชิกใหม่ได้จากหน้า `user/register.html` |

---

## 🌐 การเข้าใช้งานระบบ (Access URLs)

- **หน้าร้านค้าสำหรับลูกค้า**: `http://localhost/bunbam/user/home.html`
- **หน้าเข้าสู่ระบบ**: `http://localhost/bunbam/user/login.html`
- **หน้าแอดมินจัดการสินค้า**: `http://localhost/bunbam/admin/admin_products.php`
- **หน้าแอดมินจัดการคำสั่งซื้อ**: `http://localhost/bunbam/admin/admin_orders.php`
- **หน้าแอดมินจัดการผู้ใช้งาน**: `http://localhost/bunbam/admin/admin_users.php`

---

## 🛠️ เทคโนโลยีที่ใช้ (Tech Stack)

- **Frontend**: HTML5, CSS3 (Mobile First Concept), JavaScript (Fetch API / Async Web Requests)
- **Backend**: PHP 7+/8+ (PDO - PHP Data Objects, Secure SQL Prepared Statements)
- **Database**: MySQL / MariaDB
- **Server environment**: Apache (via XAMPP)
