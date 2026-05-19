@extends('layouts.app')

@section('content')

<style>
@keyframes fadeUp {
    from { opacity:0; transform: translateY(30px); }
    to { opacity:1; transform: translateY(0); }
}
.fade-up {
    animation: fadeUp 0.8s ease forwards;
}
</style>

<div class="bg-gradient-to-b from-[#F8F5F0] via-[#F3E9DD] to-[#EADBC8] min-h-screen">

<div class="max-w-6xl mx-auto px-6 py-16">

    <!-- HEADER -->
    <div class="text-center mb-16 fade-up">
        <h2 class="text-4xl font-semibold text-[#5A4634] mb-3">
            Galeri Kue Mamake ✨
        </h2>

        <div class="flex items-center justify-center gap-3 mb-4">
            <span class="w-12 h-[2px] bg-[#C68B59]"></span>
            <span class="text-[#C68B59]">✿</span>
            <span class="w-12 h-[2px] bg-[#C68B59]"></span>
        </div>

        <p class="text-[#7A6651]">
            Setiap kue dibuat dengan cinta — dan terlihat seindah rasanya 💕
        </p>
    </div>

    <!-- GRID WOW -->
    <div class="grid md:grid-cols-3 gap-6">

        @php
        $galeri = [
            ['img'=>'chocolate-cake','judul'=>'Chocolate Cake'],
            ['img'=>'cupcake','judul'=>'Cupcake'],
            ['img'=>'birthday-cake','judul'=>'Birthday Cake'],
            ['img'=>'donut','judul'=>'Donat'],
            ['img'=>'brownies','judul'=>'Brownies'],
            ['img'=>'strawberry-cake','judul'=>'Strawberry Cake']
        ];
        @endphp

        @foreach($galeri as $i => $g)
        <div class="group relative overflow-hidden rounded-3xl shadow-lg fade-up"
             style="animation-delay: {{ $i * 0.15 }}s">

            <!-- GAMBAR -->
            <img src="https://source.unsplash.com/600x700/?{{ $g['img'] }}" 
                 class="w-full h-[280px] object-cover transition duration-700 group-hover:scale-110">

            <!-- GRADIENT OVERLAY -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent 
                        opacity-80 group-hover:opacity-100 transition duration-500"></div>

            <!-- TEKS -->
            <div class="absolute bottom-0 left-0 p-5 translate-y-6 
                        group-hover:translate-y-0 transition duration-500">

                <h3 class="text-white text-xl font-semibold mb-1">
                    {{ $g['judul'] }}
                </h3>

                <p class="text-white/80 text-sm opacity-0 
                          group-hover:opacity-100 transition duration-500">
                    Lembut & cantik 🍰
                </p>

            </div>

        </div>
        @endforeach

    </div>

</div>

</div>

@endsection