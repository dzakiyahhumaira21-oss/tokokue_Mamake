@extends('layouts.app')

@section('content')

<div class="bg-gradient-to-b from-[#F8F5F0] via-[#F3E9DD] to-[#EADBC8] min-h-screen">

<div class="max-w-6xl mx-auto px-6 py-14">

    <!-- HEADER -->
    <div class="text-center mb-14">
        <h2 class="text-3xl font-semibold text-[#5A4634] mb-3">
            Tentang Toko Kue Mamake 🧁
        </h2>

        <!-- GARIS HIAS -->
        <div class="flex items-center justify-center gap-3 mb-4">
            <span class="w-10 h-[2px] bg-[#C68B59] rounded"></span>
            <span class="text-[#C68B59] text-sm">✿</span>
            <span class="w-10 h-[2px] bg-[#C68B59] rounded"></span>
        </div>

        <p class="text-[#7A6651] max-w-xl mx-auto text-sm">
            Kue rumahan dengan rasa lembut, dibuat dari bahan pilihan
            dan penuh cinta untuk setiap momen spesialmu 💕
        </p>
    </div>

    <!-- ABOUT -->
    <div class="bg-white/60 backdrop-blur rounded-3xl p-8 md:p-10 shadow-md mb-16 border border-[#EADBC8]">

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <img src="https://source.unsplash.com/600x400/?cake,bakery" 
                 class="rounded-2xl shadow-md">

            <div class="text-[#5A4634]">
                <p class="mb-4 leading-relaxed">
                    Toko Kue Mamake merupakan usaha rumahan yang menghadirkan
                    berbagai kue lezat dengan tekstur lembut dan rasa yang pas.
                </p>

                <p class="leading-relaxed">
                    Setiap kue dibuat secara fresh dengan bahan berkualitas,
                    tanpa pengawet, sehingga tetap aman dan nikmat saat dikonsumsi.
                </p>
            </div>

        </div>

    </div>

    <!-- VISI MISI -->
    <div class="grid md:grid-cols-2 gap-8 mb-16">

        <div class="bg-[#F3E9DD] p-6 rounded-2xl shadow hover:scale-105 transition border border-[#EADBC8]">
            <h3 class="mb-3 font-semibold text-[#C68B59]">🎯 Visi</h3>
            <p class="text-sm text-[#5A4634] leading-relaxed">
                Menjadi usaha kue rumahan yang dikenal luas dengan kualitas terbaik
                dan pelayanan yang memuaskan.
            </p>
        </div>

        <div class="bg-[#F3E9DD] p-6 rounded-2xl shadow hover:scale-105 transition border border-[#EADBC8]">
            <h3 class="mb-3 font-semibold text-[#C68B59]">💡 Misi</h3>
            <ul class="text-sm text-[#5A4634] list-disc ml-4 space-y-1">
                <li>Menyediakan kue berkualitas & terjangkau</li>
                <li>Menjaga konsistensi rasa</li>
                <li>Memberikan pelayanan terbaik</li>
            </ul>
        </div>

    </div>

    <!-- GARIS PEMBATAS -->
    <div class="flex items-center justify-center mb-14">
        <div class="w-1/2 h-[1px] bg-gradient-to-r from-transparent via-[#C68B59] to-transparent"></div>
    </div>

    <!-- KEUNGGULAN -->
    <div class="text-center">
        <h3 class="text-xl mb-8 text-[#5A4634] font-semibold">
            Kenapa Harus Toko Kue Mamake? 🤍
        </h3>

        <div class="grid md:grid-cols-3 gap-6">

            <div class="bg-white/80 p-6 rounded-2xl shadow-md hover:scale-105 transition border border-[#EADBC8]">
                <p class="text-3xl mb-2">🍰</p>
                <h4 class="font-semibold text-[#5A4634]">Fresh Daily</h4>
                <p class="text-sm text-[#7A6651]">Dibuat saat dipesan</p>
            </div>

            <div class="bg-white/80 p-6 rounded-2xl shadow-md hover:scale-105 transition border border-[#EADBC8]">
                <p class="text-3xl mb-2">💖</p>
                <h4 class="font-semibold text-[#5A4634]">Homemade</h4>
                <p class="text-sm text-[#7A6651]">Tanpa pengawet</p>
            </div>

            <div class="bg-white/80 p-6 rounded-2xl shadow-md hover:scale-105 transition border border-[#EADBC8]">
                <p class="text-3xl mb-2">🚚</p>
                <h4 class="font-semibold text-[#5A4634]">Delivery</h4>
                <p class="text-sm text-[#7A6651]">Bisa diantar</p>
            </div>

        </div>
    </div>

</div>

</div>

@endsection