<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pelanggan') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$user_query = mysqli_query($conn, "SELECT * FROM tb_users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($user_query);

// Proses update profil
if (isset($_POST['update'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    mysqli_query($conn, "UPDATE tb_users SET nama='$nama', alamat='$alamat' WHERE id='$user_id'");
    header("Location: profil.php?success=1"); // Hapus checkout param
    exit;
}

// Ambil riwayat transaksi
$transaksi_query = mysqli_query($conn, "SELECT * FROM tb_transaksi WHERE id_pelanggan = '$user_id' ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Profil Pengguna</title>
    <style>

      /* 🌸 Header Style */
header {
  background: linear-gradient(90deg, #ffb6d9, #ff7eb9, #ff4f8b);
  padding: 15px 30px;
  border-bottom: 4px dashed #fff0f5;
  box-shadow: 0 5px 15px rgba(255, 100, 150, 0.3);
  border-radius: 0 0 25px 25px;
}

header .logo {
  font-size: 28px;
  font-weight: bold;
  color: #fff;
  text-shadow: 2px 2px 6px rgba(0,0,0,0.15);
}

nav {
  display: flex;
  justify-content: center;
  gap: 20px;
  margin-top: 10px;
}

nav a {
  background: #fff;
  color: #ff4f8b;
  padding: 10px 20px;
  border-radius: 25px;
  text-decoration: none;
  font-weight: bold;
  transition: 0.3s;
  box-shadow: 0 4px 8px rgba(255, 100, 150, 0.2);
}

nav a:hover {
  background: #ff4f8b;
  color: #fff;
  transform: translateY(-2px) scale(1.05);
  box-shadow: 0 6px 12px rgba(255, 50, 120, 0.3);
}

      /* 🎀 Warna Utama Pastel Cute */
      :root {
        --background: #fff0f5;  /* pink muda */
        --primary: #ffffff;     /* putih bersih */
        --secondary: #ffe4f0;   /* pink soft */
        --accent: #ff7eb9;      /* pink cerah */
        --accent-dark: #ff4f8b; /* pink tua untuk hover */
        --text-color: #444;     /* abu gelap */
      }

      body {
        font-family: 'Comic Sans MS', 'Segoe UI', cursive, sans-serif;
        background-color: var(--background);
      }

      .container {
        max-width: 800px;
        background: var(--primary);
        margin: 40px auto;
        padding: 30px;
        border-radius: 25px;
        box-shadow: 0 10px 25px rgba(255, 105, 180, 0.2);
        border: 3px dashed #ffb6d9;
      }

      h2 {
        text-align: center;
        color: var(--accent);
        font-size: 30px;
        margin-bottom: 5px;
        font-weight: bold;
      }

      .welcome {
        text-align: center; 
        font-size: 18px; 
        font-weight: bold; 
        color: #666; 
        margin-bottom: 20px;
      }

      .profile-form {
        background: var(--secondary);
        padding: 20px;
        border-radius: 20px;
        box-shadow: inset 0 2px 8px rgba(255,182,193,0.3);
      }

      label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
        color: var(--accent);
      }

      input[type="text"],
      input[type="email"],
      textarea {
        width: 100%;
        padding: 12px;
        margin-top: 5px;
        border: 2px solid #ffd6e8;
        border-radius: 12px;
        font-size: 14px;
        background: #fff;
        transition: 0.3s;
      }

      input:focus, textarea:focus {
        border-color: var(--accent);
        outline: none;
        box-shadow: 0 0 8px rgba(255,182,193,0.6);
      }

      button {
        margin-top: 20px;
        padding: 12px 25px;
        background: var(--accent);
        color: #fff;
        border: none;
        border-radius: 30px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: 0.3s;
        box-shadow: 0 6px 12px rgba(255, 100, 150, 0.2);
      }

      button:hover {
        background: var(--accent-dark);
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 8px 15px rgba(255, 50, 120, 0.3);
      }

      .success {
        margin-top: 15px;
        color: #ff69b4;
        text-align: center;
        font-weight: bold;
        font-size: 16px;
      }

      hr {
        margin: 40px 0;
        border: none;
        border-top: 3px dotted #ffb6d9;
      }

      .nav-links {
        margin-top: 20px;
        text-align: center;
      }

      .nav-links a {
        margin: 0 12px;
        font-weight: bold;
        color: var(--accent);
        text-decoration: none;
        transition: 0.3s;
      }

      .nav-links a:hover {
        color: var(--accent-dark);
      }

      .checkout-box {
        text-align: center;
        margin-top: 20px;
        padding: 20px;
        background: var(--secondary);
        border-radius: 15px;
        box-shadow: 0 6px 12px rgba(255,182,193,0.3);
      }

      .checkout-box h3 {
        color: var(--accent);
        margin-bottom: 10px;
      }

      .btn-checkout {
        display: inline-block;
        margin-top: 10px;
        padding: 12px 25px;
        background: var(--accent);
        color: #fff;
        border-radius: 30px;
        font-weight: bold;
        text-decoration: none;
        transition: 0.3s;
        box-shadow: 0 6px 12px rgba(255, 100, 150, 0.2);
      }

      .btn-checkout:hover {
        background: var(--accent-dark);
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 8px 15px rgba(255, 50, 120, 0.3);
      }
      
    </style>
</head>
<body>
  <!-- Header -->
<header>
  <div class="logo">🌸 Glamour Salon 🌸</div>
   <nav class="hidden md:flex space-x-3 font-medium text-sm">
            <a href="index.php" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Beranda</a>
            <a href="haircut.php" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Haircut</a>
            <a href="hair_styling.php" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Hair Style</a>
            <a href="eyelash.php" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Eyelash</a>
            <a href="produk.php" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Produk</a>
            <a href="index.php#testimonials" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Testimoni</a>
            <a href="index.php#contact" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Kontak</a>
        </nav>
</header>


<div class="container">
    <h2>🌸 Profil Saya 🌸</h2>
    <p class="welcome">Selamat datang, <b><?= htmlspecialchars($user['nama']) ?></b> 🐰💕</p>

    <?php if (isset($_GET['success'])): ?>
        <p class="success">✨✅ Profil berhasil diperbarui! ✨</p>
    <?php endif; ?>

    <div class="profile-form">
        <form method="post">
            <label>Nama:</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required>

            <label>Email:</label>
            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>

            <label>Alamat:</label>
            <textarea name="alamat" rows="3" required><?= htmlspecialchars($user['alamat']) ?></textarea>

            <label>No HP:</label>
            <input type="text" value="<?= htmlspecialchars($user['hp']) ?>" readonly>

            <button type="submit" name="update">💾 Simpan Perubahan</button>
        </form>
    </div>

    <hr>
    
    <div class="checkout-box">
        <h3>🎀 Siap melanjutkan ke Checkout? 🎀</h3>
        <a href="cart.php" class="btn-checkout">🛒 Lanjut ke Checkout</a>
    </div>

    <div class="nav-links">
        <a href="index.php">🏠 Halaman Utama</a> | 
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>
</body>
</html>
<?php
// Ambil riwayat transaksi
$transaksi_query = mysqli_query($conn, "
    SELECT * FROM tb_transaksi 
    WHERE id_pelanggan = '$user_id' 
    ORDER BY tanggal DESC
");
?>
<hr>

<div class="checkout-riwayat" id="riwayat"> <!-- ✅ Tambahkan id di sini -->
    <h3>📜 Riwayat Transaksi & Invoice 📜</h3>
    <table border="0" cellpadding="10" cellspacing="0" width="100%" 
           style="background:#fff;border-radius:15px;overflow:hidden;box-shadow:0 4px 10px rgba(255,182,193,0.3);">
        <tr style="background:#ffe4f0;color:#444;">
            <th>No</th>
            <th>Tanggal</th>
            <th>Total Harga</th>
            <th>Aksi</th>
        </tr>
        <?php 
        $no = 1;
        if (mysqli_num_rows($transaksi_query) > 0): 
            while ($row = mysqli_fetch_assoc($transaksi_query)): ?>
            <tr align="center">
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['tanggal']) ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                <td>
                    <a href="invoice.php?id=<?= $row['id_transaksi'] ?>" target="_blank" 
                       style="padding:6px 12px;background:#ff7eb9;color:#fff;border-radius:20px;text-decoration:none;font-size:14px;font-weight:bold;">
                       🧾 Lihat Invoice
                    </a>
                </td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="4" style="text-align:center;color:#888;padding:15px;">Belum ada transaksi</td></tr>
        <?php endif; ?>
    </table>
</div>
