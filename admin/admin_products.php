<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Products</title>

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

/* HEADER */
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

/* FORM */
.form { padding: 0 15px; }

.input {
  width: 100%;
  margin-bottom: 10px;
  padding: 10px;
  border-radius: 15px;
  border: none;
  background: #E8E2D3;
}

.button {
  width: 100%;
  padding: 12px;
  background: #8B5E3C;
  color: white;
  border: none;
  border-radius: 20px;
  cursor: pointer;
}

/* LIST */
.container { padding-bottom: 120px; }

.card {
  display: flex;
  background: #FFFDF9;
  margin: 10px 15px;
  padding: 10px;
  border-radius: 15px;
  align-items: center;
}

.card img {
  width: 70px;
  height: 70px;
  border-radius: 10px;
  object-fit: cover;
  margin-right: 10px;
}

.detail { flex: 1; }

.name { font-weight: bold; }
.price { color: #8B5E3C; }

.actions button {
  margin-left: 5px;
  border: none;
  padding: 5px 8px;
  border-radius: 8px;
  cursor: pointer;
}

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
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.tab {
  font-size: 12px;
  cursor: pointer;
  padding: 8px 12px;
  border-radius: 20px;
}

.tab:hover {
  background: #eee;
}

.tab.active {
  background: #8B5E3C;
  color: white;
}

.edit { background: orange; color: white; }
.delete { background: red; color: white; }
</style>
</head>

<body>

<div class="app">

<!-- HEADER -->
<div class="header">
  <div class="topbar">
    <img src="../images/logo.png" class="logo">
    <div class="text">
      <div class="subtitle">Admin Panel</div>
      <div class="title">Product Management</div>
    </div>
  </div>
</div>

<!-- FORM -->
<div class="form">
  <input type="text" id="name" class="input" placeholder="ชื่อสินค้า">
  <input type="number" id="price" class="input" placeholder="ราคา">
  <input type="file" id="image" class="input">

  <button class="button" onclick="saveProduct()">💾 บันทึกสินค้า</button>
</div>

<div class="tabbar">
  <div class="tab active" onclick="go('admin_products.php')">🏠 Dashboard</div>
  <div class="tab" onclick="go('admin_orders.php')">📄 Orders</div>
  <div class="tab" onclick="go('admin_users.php')">👤 Profile</div>
  <div class="tab" onclick="logout()">🚪 logout</div>
</div>

<!-- LIST -->
<div class="container" id="productList"></div>

</div>

<script>
if (localStorage.getItem("role") !== "admin") {
    alert("เฉพาะผู้ดูแลระบบเท่านั้น");
    window.location.href = "../user/login.html";
}

let editId = null;

// โหลดสินค้า
async function loadProducts(){
  const res = await fetch("../db/get_products.php");
  const data = await res.json();
  render(data);
}

// แสดงสินค้า
function render(list){
  const container = document.getElementById("productList");
  container.innerHTML = "";

  list.forEach(p => {
    const cleanImg = (p.image || "").replace(/^(\.\.\/)?(images\/)?/, "");
    const imgSrc = cleanImg ? "../images/" + cleanImg : "../images/no-image.png";

    container.innerHTML += `
      <div class="card">

        <img src="${imgSrc}" 
            onerror="this.src='../images/no-image.png'">

        <div class="detail">
          <div class="name">${p.name}</div>
          <div class="price">${p.price} บาท</div>
        </div>

        <div class="actions">
          <button class="edit" onclick="editProduct(${p.id}, '${p.name}', ${p.price})">แก้</button>
          <button class="delete" onclick="deleteProduct(${p.id})">ลบ</button>
        </div>
      </div>
    `;
  });
}

// เพิ่ม / แก้
async function saveProduct(){

  const name = document.getElementById("name").value;
  const price = document.getElementById("price").value;
  const image = document.getElementById("image").files[0];

  const formData = new FormData();
  formData.append("id", editId);
  formData.append("name", name);
  formData.append("price", price);

  if(image){
    formData.append("image", image);
  }

  const url = editId 
    ? "../db/update_product.php" 
    : "../db/add_product.php";

  await fetch(url, {
    method: "POST",
    body: formData
  });

  editId = null;

  document.getElementById("name").value = "";
  document.getElementById("price").value = "";
  document.getElementById("image").value = "";

  loadProducts();
}

// แก้สินค้า
function editProduct(id, name, price){
  editId = id;
  document.getElementById("name").value = name;
  document.getElementById("price").value = price;
}

// ลบสินค้า
async function deleteProduct(id){
  if(!confirm("ลบสินค้านี้?")) return;

  await fetch("../db/delete_product.php", {
    method: "POST",
    headers: {"Content-Type":"application/json"},
    body: JSON.stringify({ id })
  });

  loadProducts();
}

function go(page){
  window.location.href = page;
}

function logout(){
  if(confirm("ออกจากระบบ?")){
    localStorage.clear();
    window.location.href = "../user/login.html";
  }
}

// โหลดตอนเปิดหน้า
loadProducts();

</script>

</body>
</html>