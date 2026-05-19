@extends('layouts.app')

@section('content')

<!-- PRODUK PREVIEW -->
<section class="py-20 px-6 max-w-6xl mx-auto">

    <h2 class="text-3xl text-center mb-3 text-[#5A4634]">
        Menu Favorit 🤍
    </h2>

    <div class="flex justify-center items-center gap-2 mb-12">
        <span class="w-10 h-[2px] bg-[#C68B59]"></span>
        <span class="text-[#C68B59] text-sm">✿</span>
        <span class="w-10 h-[2px] bg-[#C68B59]"></span>
    </div>

    <div class="grid md:grid-cols-3 gap-8">

        <!-- CARD 1 -->
        <div class="bg-white/80 rounded-3xl p-4 shadow-md hover:shadow-xl transition border border-[#EADBC8]">
            <img src="/images/onde.jpg" class="w-full h-64 object-cover rounded-2xl mb-4">
            <h3 class="font-semibold text-lg text-[#5A4634]">Onde-Onde</h3>
            <p class="text-sm text-[#7A6651] mb-2">Manis & lembut di dalam</p>
            <span class="text-[#C68B59] font-semibold">Rp 15.000</span>
        </div>

        <!-- CARD 2 -->
        <div class="bg-white/80 rounded-3xl p-4 shadow-md hover:shadow-xl transition border border-[#EADBC8]">
            <img src="/images/pastel.jpg" class="w-full h-64 object-cover rounded-2xl mb-4">
            <h3 class="font-semibold text-lg text-[#5A4634]">Pastel</h3>
            <p class="text-sm text-[#7A6651] mb-2">Gurih & renyah</p>
            <span class="text-[#C68B59] font-semibold">Rp 10.000</span>
        </div>

        <!-- CARD 3 -->
        <div class="bg-white/80 rounded-3xl p-4 shadow-md hover:shadow-xl transition border border-[#EADBC8]">
            <img src="/images/klepon.jpg" class="w-full h-64 object-cover rounded-2xl mb-4">
            <h3 class="font-semibold text-lg text-[#5A4634]">Klepon</h3>
            <p class="text-sm text-[#7A6651] mb-2">Kenyal & gula lumer</p>
            <span class="text-[#C68B59] font-semibold">Rp 12.000</span>
        </div>

    </div>

</section>


<!-- KEUNGGULAN -->
<section class="bg-gradient-to-b from-[#FFF8F2] to-[#F3E9DD] py-20 px-6 text-center">

    <h2 class="text-3xl mb-3 text-[#5A4634]">
        Kenapa Pilih Mamake? 🤍
    </h2>

    <div class="flex justify-center items-center gap-2 mb-12">
        <span class="w-10 h-[2px] bg-[#C68B59]"></span>
        <span class="text-[#C68B59] text-sm">✿</span>
        <span class="w-10 h-[2px] bg-[#C68B59]"></span>
    </div>

    <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">

        <div class="bg-white p-6 rounded-2xl shadow-sm hover:scale-105 transition">
            <p class="text-3xl mb-2">🍃</p>
            <h3 class="font-semibold text-[#5A4634]">Fresh</h3>
            <p class="text-sm text-[#7A6651]">Dibuat setiap dipesan</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm hover:scale-105 transition">
            <p class="text-3xl mb-2">💖</p>
            <h3 class="font-semibold text-[#5A4634]">Homemade</h3>
            <p class="text-sm text-[#7A6651]">Tanpa pengawet</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm hover:scale-105 transition">
            <p class="text-3xl mb-2">🚚</p>
            <h3 class="font-semibold text-[#5A4634]">Delivery</h3>
            <p class="text-sm text-[#7A6651]">Bisa antar ke rumahmu</p>
        </div>

    </div>

</section>


<!-- CTA -->
<section class="py-20 text-center">

    <h2 class="text-3xl mb-3 text-[#5A4634]">
        Yuk Pesan Sekarang! 🤎
    </h2>

    <p class="text-sm text-[#7A6651] mb-6">
        Kue tradisional lezat siap menemani harimu ✨
    </p>

    <a href="/produk"
        class="bg-[#C68B59] text-white px-8 py-3 rounded-full 
        hover:bg-[#A47148] hover:scale-105 hover:-translate-y-1
        active:scale-95 active:translate-y-0
        transition-all duration-300 shadow-md hover:shadow-xl cursor-pointer">
        Lihat Semua Menu
    </a>

</section>


<!-- 🔥 FLOATING SCROLL TOP -->
<button id="scrollTopBtn"
   class="fixed bottom-6 right-6 bg-[#C68B59] text-white px-5 py-3 
   rounded-full shadow-xl hover:bg-[#A47148] 
   transition-all duration-300 z-50 text-sm opacity-0 pointer-events-none">
    ↑
</button>

<!-- 📱 FLOATING WHATSAPP -->
<a href="https://wa.me/6281234567890" target="_blank"
   class="fixed bottom-20 right-6 bg-green-500 text-white p-3 
   rounded-full shadow-lg hover:bg-green-600 transition z-50">
    💬
</a>


<!-- SCRIPT -->
<script>
    const scrollBtn = document.getElementById("scrollTopBtn");

    window.addEventListener("scroll", function () {
        if (window.scrollY > 200) {
            scrollBtn.classList.remove("opacity-0","pointer-events-none");
            scrollBtn.classList.add("opacity-100");
        } else {
            scrollBtn.classList.add("opacity-0","pointer-events-none");
        }
    });

    scrollBtn.addEventListener("click", function () {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });
</script>

@endsection