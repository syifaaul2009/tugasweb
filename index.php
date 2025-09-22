<?php
include('connection.php');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Titi Salon - Layanan Kecantikan</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <style>
         :root {
            --primary: #ffe4f0;     /* pink pastel */
            --primary-dark: #ff8fb1; /* pink cerah */
            --accent: #cdb4f9;      /* ungu pastel */
        }

        body {
            font-family: 'Comic Sans MS', 'Poppins', cursive, sans-serif;
            background-color: #fff9fb;
        }

        /* ✨ Header Cute */
        header {
            background: linear-gradient(90deg, #ffe4f0, #ffd6f2);
            border-bottom: 3px dashed #ffb6d9;
        }

        .service-card {
            transition: all 0.3s ease;
            border-radius: 1.5rem;
            border: 2px dashed #ffd6e8;
            background: #fff;
        }

        .service-card:hover {
            transform: translateY(-8px) rotate(-1deg);
            box-shadow: 0 10px 25px rgba(255, 143, 177, 0.3);
            background: #fff0f6;
        }

        .carousel-caption {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 1.5rem;
            padding: 0.75rem 1.25rem;
            border: 2px dotted #ffb6d9;
            color: #ff4f8b;
            font-weight: bold;
        }

        /* ✨ Testimoni Card */
        .testi-card {
            border-radius: 1.25rem;
            border: 2px dashed #ffd6e8;
            background: #fff;
            transition: 0.3s;
        }

        .testi-card:hover {
            transform: scale(1.03);
            background: #fff0f7;
            box-shadow: 0 6px 15px rgba(255, 143, 177, 0.25);
        }

        /* ✨ Kontak WA Button */
        .btn-wa {
            display: inline-block;
            background: var(--primary-dark);
            color: #fff;
            padding: 12px 20px;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
            box-shadow: 0 6px 12px rgba(255, 143, 177, 0.25);
        }

        .btn-wa:hover {
            background: #ff4f8b;
            transform: translateY(-2px) scale(1.05);
        }

        /* ✨ Footer */
        footer {
            background: linear-gradient(90deg, #ffe4f0, #ffd6f2);
            border-top: 3px dashed #ffb6d9;
        }
    </style>
</head>
<body>

<!-- Header -->
<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-4 py-2 flex justify-between items-center">
        <div class="flex items-center space-x-2">
           <img src="data:image/webp;base64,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"
                 alt="Logo"
                 class="h-8 w-8 rounded-full border-2 border-pink-300">
            <h1 class="text-xl font-bold text-pink-500">Titi Salon</h1>
        </div>
        <nav class="hidden md:flex space-x-3 font-medium text-sm">
            <a href="index.php" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Beranda</a>
            <a href="haircut.php" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Haircut</a>
            <a href="hair_styling.php" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Hair Style</a>
            <a href="eyelash.php" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Eyelash</a>
            <a href="produk.php" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Produk</a>
            <a href="#testimonials" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Testimoni</a>
            <a href="#contact" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-full shadow-md transition">Kontak</a>
            <a href="profil.php" class="bg-pink-500 hover:bg-pink-600 text-white px-2 py-1.5 rounded-full shadow-md transition">👤</a>
        </nav>
    </div>
</header>



<!-- Carousel -->
    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="        https://i.pinimg.com/736x/3e/0d/c2/3e0dc2ff82049cc97aac309f676ad115.jpg" class="d-block w-100 mx-auto" alt="Eyelash" style="height:80vh; object-fit:cover;">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Salon Kecantikan</h5>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://i.pinimg.com/736x/29/9d/f3/299df3c298a849f94f9e13560c74f025.jpg" class="d-block w-100 mx-auto" alt="Rambut" style="height:80vh; object-fit:cover;">
                <div class="carousel-caption d-none d-md-block">
                    <h5>✂ Rambut</h5>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://i.pinimg.com/736x/ea/1e/84/ea1e84e50827429056b64c5476634bda.jpg" class="d-block w-100 mx-auto" alt="Facial" style="height:80vh; object-fit:cover;">
                <div class="carousel-caption d-none d-md-block">
                    <h5>🌸 Eyelash & Sulam Alis</h5>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Sebelumnya</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Selanjutnya</span>
        </button>
    </div>

<!-- Services -->
<section id="services" class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-pink-500 mb-3">Layanan Kami</h2>
            <p class="text-gray-600 max-w-xl mx-auto">✨ Nikmati pengalaman potong rambut terbaik di Titi Salon, di mana setiap sentuhan gunting menghadirkan gaya baru yang segar dan memukau. Tim hairstylist kami yang berpengalaman siap memberikan layanan yang sesuai dengan bentuk wajah, kepribadian, dan gaya hidup Anda.

Kami menggunakan peralatan steril dan produk rambut berkualitas premium untuk menjaga kesehatan rambut Anda. Baik Anda ingin potongan simpel, gaya modern, atau makeover total, kami siap mewujudkannya.✨</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

        </div>
    </div>
</section>




<!-- Testimoni -->
<section id="testimonials" class="py-16 bg-pink-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-pink-500 mb-3">Testimoni Pelanggan</h2>
            <p class="text-gray-600 max-w-xl mx-auto">💬 Cerita nyata dari pelanggan setia kami 💬</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white shadow-lg rounded-xl p-6">
                <p class="text-gray-600 italic">"Pelayanan sangat ramah, hasil eyelash-nya rapi dan natural. Pasti akan balik lagi!"</p>
                <div class="flex items-center mt-4">
                    <img src="https://i.pravatar.cc/50?img=32" class="w-10 h-10 rounded-full" alt="User">
                    <div class="ml-3">
                        <h4 class="text-gray-800 font-semibold">Dewi</h4>
                        <span class="text-sm text-gray-500">Jakarta</span>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-lg rounded-xl p-6">
                <p class="text-gray-600 italic">"Hair coloring-nya bagus banget! Warna sesuai request dan rambut tetap sehat."</p>
                <div class="flex items-center mt-4">
                    <img src="https://i.pravatar.cc/50?img=56" class="w-10 h-10 rounded-full" alt="User">
                    <div class="ml-3">
                        <h4 class="text-gray-800 font-semibold">Putri</h4>
                        <span class="text-sm text-gray-500">Bandung</span>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-lg rounded-xl p-6">
                <p class="text-gray-600 italic">“Potong rambut di sini selalu bikin puas! Hasil rapi, sesuai keinginan, dan stylistnya super ramah ."</p>
                <div class="flex items-center mt-4">
                    <img src="https://i.pravatar.cc/50?img=12" class="w-10 h-10 rounded-full" alt="User">
                    <div class="ml-3">
                        <h4 class="text-gray-800 font-semibold">Rina</h4>
                        <span class="text-sm text-gray-500">Surabaya</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kontak -->
<section id="contact" class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-pink-500 mb-3">Kontak Kami</h2>
            <p class="text-gray-600 max-w-xl mx-auto">📞 Hubungi kami untuk booking atau informasi lebih lanjut 📞</p>
        </div>
       

          <!-- Info Kontak -->
<div class="bg-white p-6 rounded-xl shadow-md">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">📍 Alamat</h3>
    <p class="inline-block bg-pink-100 text-pink-700 px-3 py-1 rounded-full shadow-sm mb-6">
        Jl. Mawar No. 123, Jakarta Pusat
    </p>

    <h3 class="text-lg font-semibold text-gray-800 mb-4">📞 Telepon</h3>
     <!-- Ganti nomor & pesan sesuai kebutuhan -->
    <a href="https://wa.me/qr/C5S3VAQHH2TDN1 "
       target="_blank"
       class="btn-wa">
       💬 Chat via WhatsApp
    </a>

    <h3 class="text-lg font-semibold text-gray-800 mb-4">✉ Email</h3>
    <p class="inline-block bg-pink-100 text-pink-700 px-3 py-1 rounded-full shadow-sm mb-6">
        info@titisalon.com
    </p>

    <h3 class="text-lg font-semibold text-gray-800 mb-4">🕒 Jam Operasional</h3>
    <p class="inline-block bg-pink-100 text-pink-700 px-3 py-1 rounded-full shadow-sm">
        Senin - Minggu: 09.00 - 20.00
    </p>
</div>


<!-- Footer -->
<footer class="bg-pink-100 text-pink-700 py-8 mt-10">
    <div class="container mx-auto text-center">
        <p>© <?= date('Y') ?> Titi Salon. All rights reserved.</p>
    </div>
</footer>



</body>
</html>


