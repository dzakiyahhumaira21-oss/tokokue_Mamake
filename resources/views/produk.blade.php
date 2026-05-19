@extends('layouts.app')

@section('content')

<div class="bg-gradient-to-b from-[#F8F5F0] via-[#F3E9DD] to-[#EADBC8] min-h-screen">

<div class="max-w-6xl mx-auto px-6 py-14">

    <!-- HEADER -->
    <div class="text-center mb-14">
        <h2 class="text-3xl font-semibold text-[#5A4634] mb-3">
            Menu Kue Mamake 🍰
        </h2>

        <!-- GARIS GEMES -->
        <div class="flex items-center justify-center gap-3 mb-4">
            <span class="w-10 h-[2px] bg-[#C68B59] rounded"></span>
            <span class="text-[#C68B59] text-sm">✿</span>
            <span class="w-10 h-[2px] bg-[#C68B59] rounded"></span>
        </div>

        <p class="text-[#7A6651] text-sm">
            Pilih kue favoritmu, semuanya dibuat fresh & penuh cinta 💕
        </p>
    </div>

    <!-- GRID PRODUK -->
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-8">

        <!-- CARD -->
        @php
        $produk = [
            ['nama'=>'Chocolate Cake','harga'=>'Rp 50.000','img'=>'chocolate-cake'],
            ['nama'=>'Strawberry Cake','harga'=>'Rp 55.000','img'=>'strawberry-cake'],
            ['nama'=>'Cupcake','harga'=>'Rp 25.000','img'=>'cupcake'],
            ['nama'=>'Brownies','harga'=>'Rp 35.000','img'=>'brownies'],
            ['nama'=>'Donat','harga'=>'Rp 20.000','img'=>'donut'],
            ['nama'=>'Birthday Cake','harga'=>'Rp 120.000','img'=>'birthday-cake']
        ];
        @endphp

        @foreach($produk as $p)
        <div class="bg-white/80 rounded-3xl shadow-md overflow-hidden 
                    hover:shadow-xl hover:-translate-y-1 transition duration-300 border border-[#EADBC8]">

            <!-- GAMBAR -->
            <div class="overflow-hidden">
                <img src="https://source.unsplash.com/400x300/?{{ $p['img'] }}" 
                    class="w-full h-64 object-cover hover:scale-110 transition duration-300" 
                >
            </div>

            <!-- ISI -->
            <div class="p-5 text-[#5A4634]">

                <h3 class="font-semibold text-lg mb-1">
                    {{ $p['nama'] }}
                </h3>

                <p class="text-sm text-[#7A6651] mb-3">
                    Lembut, manis, dan bikin nagih 😋
                </p>

                <div class="flex justify-between items-center">
                    <span class="text-[#C68B59] font-semibold">
                        {{ $p['harga'] }}
                    </span>

                    <a href="#" 
                       class="bg-[#C68B59] text-white px-4 py-1 rounded-full text-xs 
                       hover:bg-[#A47148] transition">
                        Pesan
                    </a>
                </div>

            </div>
        </div>
        @endforeach

    </div>

</div>

</div>

@endsection