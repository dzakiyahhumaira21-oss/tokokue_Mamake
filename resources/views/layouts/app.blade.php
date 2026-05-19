<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Toko Kue Mamake</title>

<script src="https://cdn.tailwindcss.com"></script>

<!-- FONT AESTHETIC -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
}

/* judul biar elegan */
h1, h2 {
    font-family: 'Playfair Display', serif;
}

/* HERO BG */
.hero {
    background-image: url("{{ asset('images/bg-kue.jpg') }}");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100vh;
    position: relative;
}

/* overlay soft */
.hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(255,255,255,0.55);
}

/* konten */
.hero-content {
    position: relative;
    z-index: 2;
}
</style>
</head>

<body class="bg-[#F8F5F0] text-[#3E2F23]">

<!-- NAVBAR -->
<nav class="bg-white/80 backdrop-blur shadow-sm p-4 flex justify-between items-center">
    <h1 class="text-[#5A4634] font-semibold text-lg">🍰 Mamake</h1>

    <div class="space-x-6 text-sm">
        <a href="/" class="hover:text-[#C68B59] transition">Home</a>
        <a href="/profil" class="hover:text-[#C68B59] transition">Profil</a>
        <a href="/produk" class="hover:text-[#C68B59] transition">Produk</a>
        <a href="/galeri" class="hover:text-[#C68B59] transition">Galeri</a>
        <a href="/kontak" class="hover:text-[#C68B59] transition">Kontak</a>
    </div>
</nav>

<!-- HERO (HANYA UNTUK HOME) -->
@if(request()->routeIs('home'))
<section class="hero flex items-center">
    <div class="hero-content max-w-6xl mx-auto px-6">

        <h1 class="text-4xl md:text-5xl font-semibold mb-4 leading-tight">
            Manisnya Momen,<br>
            Dalam Setiap Gigitan
        </h1>

        <p class="mb-6 text-sm md:text-base text-[#5A4634] max-w-md">
            Nikmati kelezatan kue tradisional di toko kue Mamake yang lembut, gurih, dan manis
            dengan kualitas terbaik — cocok untuk camilan, acara, maupun 
            hantaran spesial ✨
        </p>

        <a href="/produk" 
        class="inline-block bg-[#C68B59] text-white px-6 py-2 rounded-full text-sm 
        transform transition-all duration-300 
        hover:bg-[#A47148] hover:scale-105 hover:-translate-y-2 hover:shadow-xl active:scale-95">
            Lihat Menu 🍩
    </a>

    </div>
</section>
@endif

<!-- ISI HALAMAN LAIN -->
@yield('content')

</body>
</html>