<?php
require '../db/db.php';

$stmt = $pdo->query("
SELECT 
    o.id AS order_id,
    u.username,
    o.pickup_date,
    o.pickup_time,
    o.status,
    o.created_at
FROM orders o
JOIN users u ON o.user_id = u.id
ORDER BY o.created_at DESC
");

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Orders</title>

<style>
* { box-sizing: border-box; font-family: "Segoe UI", Arial; }

body {
  margin: 0;
  background: linear-gradient(to bottom, #F5F3EF, #EDE7DC);
  display: flex;
  justify-content: center;
  padding-bottom: 110px; /* 🔥 กันโดน tabbar */
}

.app {
  width: 100%;
  max-width: 420px;
  min-height: 100vh;
  padding-bottom: 120px; /* 🔥 เพิ่มพื้นที่ล่าง */
}

.header { padding: 20px; }

.topbar { display: flex; align-items: center; }

.logo { width: 80px; }

.text { margin-left: 10px; }

.title {
  font-size: 18px;
  font-weight: bold;
  color: #3E2C23;
}

.subtitle { font-size: 13px; color: #7a6a58; }

/* CARD */
.card {
  background: #FFFDF9;
  margin: 10px 15px;
  padding: 14px;
  border-radius: 18px;
  box-shadow: 0 5px 12px rgba(0,0,0,0.05);
}

/* ORDER INFO */
.order-id { font-weight: bold; font-size: 15px; }
.meta { font-size: 13px; color: #7a6a58; }

/* STATUS */
.badge {
  display: inline-block;
  padding: 5px 10px;
  border-radius: 20px;
  font-size: 12px;
  margin-top: 5px;
  color: white;
}

.กำลังเตรียม { background: orange; }
.เสร็จแล้ว { background: green; }
.กำลังจัดส่ง { background: blue; }
.เสร็จสิ้น { background: purple; }

/* SELECT */
select {
  width: 100%;
  margin-top: 8px;
  padding: 8px;
  border-radius: 12px;
  border: none;
  background: #E8E2D3;
}

/* LIST */
ul {
  margin-top: 8px;
  padding-left: 18px;
  font-size: 14px;
}

/* 🔥 TOTAL */
.total {
  margin-top: 10px;
  font-weight: bold;
  color: #8B5E3C;
  text-align: right;
}

/* TABBAR */
.tabbar {
  position: fixed;
  bottom: 0;
  width: 92%;
  max-width: 400px;
  height: 75px;
  background: #FFFDF9;
  display: flex;
  justify-content: space-around;
  align-items: center;
  border-radius: 30px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.tab {
  font-size: 12px;
  cursor: pointer;
  padding: 8px 12px;
  border-radius: 20px;
}

.tab.active {
  background: #8B5E3C;
  color: white;
}
</style>
</head>

<body>

<div class="app">

<div class="header">
  <div class="topbar">
    <img src="../images/logo.png" class="logo">
    <div class="text">
      <div class="subtitle">Admin Panel</div>
      <div class="title">Order Management</div>
    </div>
  </div>
</div>

<?php foreach($orders as $o): ?>

<div class="card">

  <div class="order-id">📦 Order #<?= $o['order_id'] ?></div>
  <div class="meta">👤 <?= $o['username'] ?></div>
  <div class="meta">📅 <?= $o['pickup_date'] ?> ⏰ <?= $o['pickup_time'] ?></div>

  <div class="badge <?= $o['status'] ?>">
    <?= $o['status'] ?>
  </div>

  <select onchange="updateStatus(<?= $o['order_id'] ?>, this.value)">
    <option value="กำลังเตรียม" <?= $o['status']=="กำลังเตรียม"?"selected":"" ?>>กำลังเตรียม</option>
    <option value="เสร็จแล้ว" <?= $o['status']=="เสร็จแล้ว"?"selected":"" ?>>เสร็จแล้ว</option>
    <option value="กำลังจัดส่ง" <?= $o['status']=="กำลังจัดส่ง"?"selected":"" ?>>กำลังจัดส่ง</option>
    <option value="เสร็จสิ้น" <?= $o['status']=="เสร็จสิ้น"?"selected":"" ?>>เสร็จสิ้น</option>
  </select>

  <ul>
  <?php
    $items = $pdo->prepare("
    SELECT p.name, p.price, oi.quantity
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
    ");
    $items->execute([$o['order_id']]);

    $total = 0;

    foreach($items as $i){
      $sum = $i['price'] * $i['quantity'];
      $total += $sum;
      echo "<li>{$i['name']} x {$i['quantity']} = {$sum} บาท</li>";
    }
  ?>
  </ul>

  <!-- 🔥 ราคารวม -->
  <div class="total">รวม: <?= $total ?> บาท</div>

</div>

<?php endforeach; ?>

<div class="tabbar">
  <div class="tab" onclick="go('admin_products.php')">🏠 Dashboard</div>
  <div class="tab active">📄 Orders</div>
  <div class="tab" onclick="go('admin_users.php')">👤 Profile</div>
  <div class="tab" onclick="logout()">🚪 logout</div>
</div>

</div>

<script>
if (localStorage.getItem("role") !== "admin") {
    alert("เฉพาะผู้ดูแลระบบเท่านั้น");
    window.location.href = "../user/login.html";
}

async function updateStatus(orderId, status){
  if(!confirm("ยืนยันเปลี่ยนสถานะ?")) return;

  const res = await fetch("../db/update_order_status.php", {
    method:"POST",
    headers:{"Content-Type":"application/json"},
    body: JSON.stringify({order_id: orderId, status})
  });

  const data = await res.json();

  if(data.status === "success"){
    alert("อัปเดตสำเร็จ");
    location.reload();
  }else{
    alert("ผิดพลาด");
  }
}

function go(p){ window.location.href = p; }

function logout(){
  if(confirm("ออกจากระบบ?")){
    localStorage.clear();
    window.location.href = "../user/login.html";
  }
}
</script>

</body>
</html>