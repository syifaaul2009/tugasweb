<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Keranjang - Glamour Salon</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Segoe UI', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-800">Keranjang</h1>
            <a href="index.php" class="font-medium text-gray-700 hover:text-primary">Kembali ke Beranda</a>
        </div>
    </header>

    <!-- Keranjang Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div id="cart-items" class="space-y-4"></div>
            <div class="mt-6">
                <button id="checkout" class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600">Checkout</button>
            </div>
        </div>
    </section>

    <script>
        // Fungsi untuk menampilkan item di keranjang
        function displayCart() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const cartItemsContainer = document.getElementById('cart-items');

            if (cart.length === 0) {
                cartItemsContainer.innerHTML = '<p class="text-gray-600">Keranjang Anda kosong.</p>';
                return;
            }

            cartItemsContainer.innerHTML = cart.map(item => `
                <div class="flex justify-between items-center border-b py-2">
                    <div>
                        <h2 class="font-bold">${item.name}</h2>
                        <p>Jumlah: ${item.quantity}</p>
                        <p>Harga: Rp ${item.price.toLocaleString()}</p>
                    </div>
                    <div>
                        <p>Total: Rp ${(item.price * item.quantity).toLocaleString()}</p>
                    </div>
                </div>
            `).join('');
        }

        // Fungsi untuk checkout
        document.getElementById('checkout').addEventListener('click', function() {
            window.location.href = 'checkout.php'; // Ganti dengan URL halaman checkout Anda
        });

        // Tampilkan item di keranjang saat halaman dimuat
        document.addEventListener('DOMContentLoaded', displayCart);
    </script>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>© 2023 Glamour Salon. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
