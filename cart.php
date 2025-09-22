<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Keranjang - Titi Salon</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Segoe UI', sans-serif; }
        .cute-bg { background-color: #fff0f5; } /* Lavender blush */
        .cute-card { background-color: #ffffff; border: 2px solid #ffb6c1; border-radius: 1rem; }
        .cute-button { background-color: #ff69b4; transition: all 0.3s ease; }
        .cute-button:hover { background-color: #ff1493; transform: scale(1.05); }
    </style>
</head>
<body class="cute-bg min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-pink-600">🛒 Keranjang</h1>
            <a href="index.php" class="text-gray-600 hover:text-pink-500 transition">← Kembali ke Beranda</a>
        </div>
    </header>

    <!-- Keranjang Section -->
    <main class="flex-1 py-10">
        <div class="container mx-auto px-4 max-w-3xl">
            <div id="cart-items" class="space-y-4"></div>

            <!-- Total & Checkout -->
            <div class="mt-6 flex justify-between items-center border-t border-pink-200 pt-4">
                <span class="font-bold text-lg">Total:</span>
                <span id="cart-total" class="font-bold text-pink-600 text-lg">Rp 0</span>
            </div>
            <div class="mt-6 text-center">
                <button id="checkout" class="cute-button text-white px-6 py-3 rounded-full shadow-md text-lg font-medium">
                    ✅ Checkout
                </button>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-pink-600 text-white py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            © <span id="year"></span> Titi Salon. All rights reserved.
        </div>
    </footer>

<script>
// Tampilkan keranjang
function displayCart() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const container = document.getElementById('cart-items');
    const totalElem = document.getElementById('cart-total');

    if(cart.length === 0){
        container.innerHTML = '<p class="italic text-gray-500 text-center">Keranjang kosong 💔</p>';
        totalElem.textContent = 'Rp 0';
        return;
    }

    let total = 0;
    container.innerHTML = cart.map((item,index) => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        return `
        <div class="cute-card p-4 flex justify-between items-center">
            <div>
                <h2 class="font-bold text-pink-600 text-lg">${item.name}</h2>
                <p class="text-gray-600">Jumlah: ${item.quantity}</p>
                <p class="text-gray-600">Harga: Rp ${item.price.toLocaleString()}</p>
            </div>
            <div class="text-right flex flex-col items-end">
                <span class="font-semibold text-pink-500">Rp ${itemTotal.toLocaleString()}</span>
                <button onclick="removeItem(${index})" class="mt-2 text-red-600 hover:text-red-800 text-sm font-medium">❌ Hapus</button>
            </div>
        </div>`;
    }).join('');
    totalElem.textContent = "Rp " + total.toLocaleString();
}

function removeItem(index){
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.splice(index,1);
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCart();
}

// Checkout -> kirim ke checkout.php
document.getElementById('checkout').addEventListener('click', () => {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    if(cart.length === 0){
        alert('Keranjang kosong!');
        return;
    }

    // Cek apakah pengguna sudah login
    const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>; // Menggunakan PHP untuk memeriksa status login

    if (!isLoggedIn) {
        alert('Anda harus login terlebih dahulu sebelum checkout!');
        window.location.href = 'login.php'; // Arahkan ke halaman login
        return;
    }

    // Hapus cart dulu
    localStorage.removeItem('cart');

    // Buat form POST
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'checkout.php';

    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'cart';
    input.value = JSON.stringify(cart);
    form.appendChild(input);

    document.body.appendChild(form);
    form.submit();
});

document.addEventListener('DOMContentLoaded', displayCart);
</script>
</body>
</html>
