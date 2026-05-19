@extends('layouts.app')

@section('content')

<div class="bg-gradient-to-b from-[#F8F5F0] via-[#F3E9DD] to-[#EADBC8] min-h-screen flex items-center">

<div class="max-w-5xl mx-auto px-6 py-16 w-full">

    <!-- HEADER -->
    <div class="text-center mb-14">
        <h2 class="text-3xl font-semibold text-[#5A4634] mb-3">
            Hubungi Toko Kue Mamake 📞
        </h2>

        <div class="flex items-center justify-center gap-3 mb-4">
            <span class="w-10 h-[2px] bg-[#C68B59]"></span>
            <span class="text-[#C68B59] text-sm">✿</span>
            <span class="w-10 h-[2px] bg-[#C68B59]"></span>
        </div>

        <p class="text-[#7A6651] text-sm">
            Yuk order atau tanya-tanya dulu, kami siap bantu 🤍
        </p>
    </div>

    <!-- GRID -->
    <div class="grid md:grid-cols-2 gap-10">

        <!-- KIRI -->
        <div class="bg-white/70 backdrop-blur rounded-3xl p-8 shadow-md border border-[#EADBC8]">

            <h3 class="text-lg font-semibold text-[#5A4634] mb-6 text-center">
                Kontak Kami 💌
            </h3>

            <!-- WHATSAPP -->
            <a href="https://wa.me/6281234567890?text=Halo%20mau%20pesan%20kue%20Mamake%20😊"
               target="_blank"
               class="flex items-center gap-4 bg-[#FFF8F2] p-4 rounded-2xl mb-4 
               hover:scale-105 hover:shadow transition">

                <div class="bg-[#C68B59] text-white w-10 h-10 flex items-center justify-center rounded-full">
                    📲
                </div>

                <div>
                    <p class="text-sm text-[#7A6651]">WhatsApp</p>
                    <p class="text-[#5A4634] font-medium">Chat Sekarang</p>
                </div>

            </a>

            <!-- TELEPON -->
            <a href="tel:081234567890"
               class="flex items-center gap-4 bg-[#FFF8F2] p-4 rounded-2xl mb-4 
               hover:scale-105 hover:shadow transition">

                <div class="bg-[#C68B59] text-white w-10 h-10 flex items-center justify-center rounded-full">
                    📞
                </div>

                <div>
                    <p class="text-sm text-[#7A6651]">Telepon</p>
                    <p class="text-[#5A4634] font-medium">0812-3456-7890</p>
                </div>

            </a>

            <!-- ALAMAT -->
            <div class="flex items-center gap-4 bg-[#FFF8F2] p-4 rounded-2xl">

                <div class="bg-[#C68B59] text-white w-10 h-10 flex items-center justify-center rounded-full">
                    📍
                </div>

                <div>
                    <p class="text-sm text-[#7A6651]">Alamat</p>
                    <p class="text-[#5A4634] font-medium">
                        Jl. Contoh No. 123, Kota Kamu
                    </p>
                </div>

            </div>

            <!-- JAM -->
            <p class="text-center text-sm text-[#7A6651] mt-6">
                ⏰ Buka setiap hari 08.00 - 20.00
            </p>

        </div>

        <!-- KANAN MAP -->
        <div class="rounded-3xl overflow-hidden shadow-md border border-[#EADBC8]">

            <iframe 
                src="https://maps.google.com/maps?q=Jl%20Contoh%20No%20123%20Kota%20Kamu&t=&z=15&ie=UTF8&iwloc=&output=embed"
                class="w-full h-full min-h-[350px]"
                style="border:0;"
                allowfullscreen=""
                loading="lazy">
            </iframe>

        </div>

    </div>

</div>

</div>

@endsection