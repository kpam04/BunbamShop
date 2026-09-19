<?php
session_start();
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Users</title>

<style>
* { box-sizing: border-box; font-family: "Segoe UI", Arial; }

body {
  margin: 0;
  background: linear-gradient(to bottom, #F5F3EF, #EDE7DC);
  display: flex;
  justify-content: center;
}

.app {
  width: 100%;
  max-width: 420px;
  min-height: 100vh;
}

.userSection {
  text-align: center;
  margin-top: 25px;
}

.avatar {
  width: 110px;
  height: 110px;
  border-radius: 50%;
  background: #E8E2D3;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 50px;
  margin: auto;
}

.title {
  margin-top: 12px;
  font-size: 20px;
  font-weight: bold;
}

/* CARD */
.card {
  background: #FFFDF9;
  margin: 20px;
  border-radius: 25px;
  padding: 20px;
  box-shadow: 0 8px 18px rgba(0,0,0,0.08);
}

.input {
  width: 100%;
  margin-bottom: 10px;
  padding: 12px;
  border-radius: 20px;
  border: none;
  background: #E8E2D3;
}

.button {
  width: 100%;
  padding: 12px;
  border-radius: 25px;
  border: none;
  background: #8B5E3C;
  color: white;
  cursor: pointer;
}

.button:hover { background: #6f472c; }

.success {
  text-align: center;
  color: green;
  margin-top: 10px;
}

/* LIST ADMIN */
.admin-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #f7f4ee;
  padding: 10px 15px;
  border-radius: 15px;
  margin-bottom: 10px;
}

.admin-name {
  font-weight: bold;
}

.delete-btn {
  background: red;
  color: white;
  border: none;
  padding: 6px 12px;
  border-radius: 15px;
  cursor: pointer;
}

.delete-btn:hover {
  background: darkred;
}

/* TABBAR */
.tabbar {
  position: fixed;
  bottom: 10px;
  width: 92%;
  max-width: 400px;
  height: 75px;
  background: #FFFDF9;
  display: flex;
  justify-content: space-around;
  align-items: center;
  border-radius: 30px;
}

.tab {
  font-size: 12px;
  cursor: pointer;
}

.tab.active {
  color: white;
  background: #8B5E3C;
  padding: 6px 12px;
  border-radius: 20px;
}
</style>
</head>

<body>

<div class="app">

<div class="userSection">
  <div class="avatar">👤</div>
  <div class="title">Admin Management</div>
</div>

<!-- FORM -->
<div class="card">

  <input type="text" id="username" class="input" placeholder="Username">
  <input type="email" id="email" class="input" placeholder="Email">
  <input type="password" id="password" class="input" placeholder="Password">

  <button class="button" onclick="addAdmin()">➕ เพิ่มแอดมิน</button>

  <div id="msg" class="success"></div>

</div>

<!-- LIST -->
<div class="card">
  <div style="font-weight:bold; margin-bottom:10px;">👥 รายชื่อแอดมิน</div>
  <div id="adminList"></div>
</div>

</div>

<!-- TABBAR -->
<div class="tabbar">
  <div class="tab" onclick="go('admin_products.php')">🏠 Dashboard</div>
  <div class="tab" onclick="go('admin_orders.php')">📄 Orders</div>
  <div class="tab active">👤 Users</div>
  <div class="tab" onclick="logout()">🚪 Logout</div>
</div>

<script>
if (localStorage.getItem("role") !== "admin") {
    alert("เฉพาะผู้ดูแลระบบเท่านั้น");
    window.location.href = "../user/login.html";
}

function go(page){
  window.location.href = page;
}

function logout(){
  localStorage.clear();
  window.location.href = "../user/login.html";
}

// 🔥 โหลด admin
async function loadAdmins(){

  const res = await fetch("../db/get_admins.php");
  const data = await res.json();

  const container = document.getElementById("adminList");
  container.innerHTML = "";

  data.forEach(admin => {

    container.innerHTML += `
      <div class="admin-item">
        <div class="admin-name">${admin.username}</div>
        <button class="delete-btn" onclick="deleteAdmin(${admin.id})">ลบ</button>
      </div>
    `;
  });
}

// 🔥 เพิ่ม
async function addAdmin(){

  let username = document.getElementById("username").value.trim();
  let email = document.getElementById("email").value.trim();
  let password = document.getElementById("password").value.trim();

  if(!username || !email || !password){
    alert("กรอกข้อมูลให้ครบ");
    return;
  }

  const res = await fetch("../db/add_admin.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ username, email, password })
  });

  const data = await res.json();

  if(data.status === "success"){
    document.getElementById("msg").innerText = "✅ เพิ่มสำเร็จ";
    loadAdmins();
  }
}

// 🔥 ลบ
async function deleteAdmin(id){

  if(!confirm("ลบแอดมินนี้?")) return;

  const res = await fetch("../db/delete_admin.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id })
  });

  const data = await res.json();

  if(data.status === "success"){
    loadAdmins();
  }
}

// โหลดตอนเปิดหน้า
window.onload = loadAdmins;

</script>

</body>
</html>