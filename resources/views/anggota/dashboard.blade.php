<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Digital Library Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

/* 🔥 LAYOUT FLEX (BIAR NYATU) */
body {
  display: flex;
  height: 100vh;
  background: #f4f6fb;
}

/* SIDEBAR */
.sidebar {
  width: 320px;
  height: 100vh;
  display: flex;
  flex-direction: column;
  box-shadow: 5px 0 25px rgba(59,130,246,0.25);
}

/* ATAS */
.sidebar-top {
  background: #C6DCE2;
  padding: 30px 20px;
  text-align: center;
}

.logo-img {
  width: 110px;
  margin-bottom: 10px;
}

.logo h2 {
  font-size: 22px;
  font-weight: 600;
  color: #1e3a8a;
}

.logo small {
  font-size: 13px;
}

/* BAWAH */
.sidebar-bottom {
  flex: 1;
  background: #1F83C6;
  padding: 25px 20px;
}

.menu-title {
  margin-bottom: 15px;
  font-size: 13px;
  color: white;
  opacity: 0.8;
}

.menu button {
  width: 100%;
  padding: 14px;
  margin-bottom: 14px;
  border: none;
  border-radius: 12px;
  background: #6FD8FB;
  font-size: 14px;
  cursor: pointer;
  transition: 0.3s;
}

.menu button.active {
  font-weight: 600;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.menu button:hover {
  transform: scale(1.05);
}

/* MAIN */
.main {
  flex: 1;
  display: flex;
  flex-direction: column;
}

/* 🔥 NAVBAR NEMPEL */
.topbar {
  width: 100%;
  height: 90px;
  background: white;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 40px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* SEARCH */
.search {
  width: 350px;
  height: 45px;
  border-radius: 25px;
  border: none;
  background: #f0f2f7;
  padding: 0 20px;
  font-size: 14px;
}

/* PROFILE */
.profile {
  display: flex;
  align-items: center;
  gap: 12px;
}

.avatar {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background: #ddd;
}

/* CONTENT */
.content {
  padding: 40px;
}

/* CARDS */
.cards {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 30px;
}

.card {
  height: 180px;
  background: white;
  border-radius: 25px;
  box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

  <div class="sidebar-top">
    <div class="logo">
      <img src="images/logo.png" class="logo-img">
      <h2>DigitalLibrary</h2>
      <small>Anggota</small>
    </div>
  </div>

  <div class="sidebar-bottom">
    <div class="menu-title">MENU UTAMA</div>
    <div class="menu">
      <button class="active">Daftar Buku</button>
      <button>Riwayat Peminjaman</button>
      <button>Riwayat Pengembalian</button>
    </div>
  </div>

</div>

<!-- MAIN -->
<div class="main">

  <!-- 🔥 NAVBAR (SUDAH NEMPEL) -->
  <div class="topbar">
    <h2>☰ Dashboard</h2>

    <input type="text" class="search" placeholder="Cari...">

    <div class="profile">
      <div class="avatar"></div>
      <div>
        <strong>Nama anggota</strong><br>
        <small>Anggota</small>
      </div>
    </div>
  </div>

  <!-- CONTENT -->
  <div class="content">
    <div class="cards">
      <div class="card"></div>
      <div class="card"></div>
      <div class="card"></div>
      <div class="card"></div>
      <div class="card"></div>
      <div class="card"></div>
      <div class="card"></div>
      <div class="card"></div>
    </div>
  </div>

</div>

<script>
const buttons = document.querySelectorAll(".menu button");

buttons.forEach(button => {
  button.addEventListener("click", () => {
    buttons.forEach(btn => btn.classList.remove("active"));
    button.classList.add("active");
  });
});
</script>

</body>
</html>