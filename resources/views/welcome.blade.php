<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        // Mengambil data dari tabel setting_seos yang kamu isi di Admin
        $seo = \App\Models\SettingSeo::first();
    @endphp

    <title>{{ $seo->meta_title ?? 'TabithaSphere | Masa Depan AI' }}</title>
    <meta name="description" content="{{ $seo->meta_description ?? 'Portal Berita AI Terpercaya' }}">
    <meta name="keywords" content="{{ $seo->keywords ?? 'AI, Technology, Medan' }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .glass-nav { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        .hero-gradient { background: radial-gradient(circle at top right, #fff5f2, #ffffff); }
        .card-hover:hover { transform: translateY(-8px); }
        
        /* Custom Swiper Style */
        .swiper-button-next, .swiper-button-prev { color: #ea580c !important; }
        .swiper-pagination-bullet-active { background: #ea580c !important; }
    </style>
</head>
<body class="bg-[#FAFAFA] text-[#1A1A1A]">

    <nav class="glass-nav sticky top-0 z-50 border-b border-gray-100/50 p-4">
        <div class="container mx-auto flex justify-between items-center px-4 lg:px-20">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-orange-600 rounded-lg flex items-center justify-center font-bold text-white shadow-lg shadow-orange-600/30">T</div>
                <h1 class="text-xl font-extrabold tracking-tighter uppercase">Tabitha<span class="text-orange-600">Sphere</span></h1>
            </div>
            
            <div class="hidden lg:flex flex-1 justify-center px-10">
                <form action="/" method="GET" class="relative w-full max-w-md">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Cari inovasi AI..." 
                           class="w-full bg-gray-100/50 border-none rounded-2xl px-5 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 transition-all outline-none">
                    <button type="submit" class="absolute right-3 top-2.5 text-gray-400 hover:text-orange-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </form>
            </div>

            <div class="hidden md:flex items-center space-x-6 text-sm font-semibold">
                <a href="/" class="{{ !request('category') ? 'text-orange-600' : 'hover:text-orange-600' }} transition">Beranda</a>
                <div class="relative group">
                    <button class="flex items-center gap-1 {{ request('category') ? 'text-orange-600' : 'hover:text-orange-600' }} transition outline-none">
                        Kategori
                        <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <div class="absolute right-0 mt-2 w-56 bg-white border border-gray-100 rounded-2xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 overflow-hidden">
                        <div class="py-2">
                            @foreach($categories as $cat)
                                <a href="/?category={{ $cat->slug }}" 
                                   class="block px-6 py-3 text-sm {{ request('category') == $cat->slug ? 'bg-orange-50 text-orange-600' : 'text-gray-600 hover:bg-gray-50 hover:text-orange-600' }} transition">
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <a href="/admin" class="bg-black text-white px-5 py-2.5 rounded-xl hover:bg-gray-800 transition-all shadow-md">Admin</a>
            </div>
        </div>
    </nav>

    <header class="hero-gradient pt-20 pb-12 px-4 text-center">
        <div class="container mx-auto">
            <h2 class="text-5xl lg:text-7xl font-extrabold mb-6 tracking-tight leading-[1.1]">
                Menyingkap <span class="bg-clip-text text-transparent bg-gradient-to-r from-orange-600 to-orange-400">Kecerdasan</span> Masa Depan
            </h2>
            <p class="text-gray-500 max-w-2xl mx-auto text-lg leading-relaxed">
                Platform kurasi berita AI tercanggih bersama <strong>Tabitha Martha Agustine Panjaitan, S.Kom.</strong> Jelajahi inovasi digital setiap hari.
            </p>
        </div>
    </header>

    @if($banners->count() > 0 && !request('search') && !request('category'))
    <section class="container mx-auto px-4 lg:px-20 mb-20">
        <div class="relative rounded-[2.5rem] shadow-2xl h-[400px] lg:h-[550px] overflow-hidden">
            <div class="swiper mySwiper h-full">
                <div class="swiper-wrapper">
                    @foreach($banners as $banner)
                    <div class="swiper-slide">
                        <img src="{{ asset('storage/' . $banner->image) }}" class="w-full h-full object-cover" alt="{{ $banner->title }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex flex-col justify-end p-8 lg:p-16">
                            <div class="max-w-3xl">
                                <h2 class="text-white text-4xl lg:text-6xl font-extrabold mb-6 leading-tight">{{ $banner->title }}</h2>
                                @if($banner->link)
                                    <a href="{{ $banner->link }}" class="inline-flex items-center gap-3 bg-white text-black px-8 py-4 rounded-2xl font-bold hover:bg-orange-600 hover:text-white transition-all transform hover:scale-105">
                                        Baca Artikel Utama
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>
    </section>
    @endif

    <main class="container mx-auto pb-32 px-4 lg:px-20">
        <div class="flex items-center justify-between mb-12">
            <div>
                @if(request('search'))
                    <h3 class="text-3xl font-extrabold tracking-tight">Hasil Pencarian: <span class="text-orange-600">"{{ request('search') }}"</span></h3>
                @elseif(request('category'))
                    <h3 class="text-3xl font-extrabold tracking-tight">Kategori: <span class="text-orange-600">{{ $posts->first()->category->name ?? 'Tidak Ditemukan' }}</span></h3>
                @else
                    <h3 class="text-3xl font-extrabold tracking-tight">Eksplorasi <span class="text-orange-600">Terbaru</span></h3>
                @endif
                <div class="h-1.5 w-20 bg-orange-600 mt-2 rounded-full"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($posts as $post)
                <article class="card-hover group bg-white rounded-[2rem] border border-gray-100 shadow-sm transition-all duration-500 overflow-hidden">
                    <div class="relative aspect-[4/3] overflow-hidden">
                        <a href="/?category={{ $post->category->slug ?? '' }}" 
                           class="absolute top-4 left-4 z-10 px-4 py-2 bg-white/90 backdrop-blur text-orange-600 text-[10px] font-extrabold uppercase rounded-xl shadow-sm hover:bg-orange-600 hover:text-white transition-all">
                            {{ $post->category->name ?? 'AI News' }}
                        </a>
                        @if($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="{{ $post->title }}">
                        @endif
                    </div>

                    <div class="p-8">
                        <p class="text-gray-400 text-[11px] font-bold mb-3 uppercase tracking-widest">
                            {{ $post->published_at ? \Carbon\Carbon::parse($post->published_at)->format('d M, Y') : $post->created_at->format('d M, Y') }}
                        </p>
                        <h4 class="text-xl font-bold mb-4 leading-tight group-hover:text-orange-600 transition">
                            <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                        </h4>
                        <p class="text-gray-500 text-sm leading-relaxed mb-6 line-clamp-3">
                            {{ Str::limit(strip_tags($post->content), 120) }}
                        </p>
                        <a href="{{ route('post.show', $post->slug) }}" class="inline-flex items-center font-bold text-orange-600 gap-2 group-hover:gap-4 transition-all">
                            Selengkapnya 
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full py-24 text-center bg-white rounded-[3rem] border border-dashed border-gray-200 shadow-sm">
                    <div class="flex flex-col items-center">
                        <p class="text-gray-500 font-medium text-lg">Waduh Beb, tidak ada berita yang ditemukan.</p>
                        <a href="/" class="mt-6 text-orange-600 font-bold hover:underline">← Kembali lihat semua berita</a>
                    </div>
                </div>
            @endforelse
        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 pt-20 pb-10">
        <div class="container mx-auto px-4 lg:px-20 text-center">
            <div class="mb-10 flex flex-col items-center">
                <div class="w-12 h-12 bg-black rounded-2xl flex items-center justify-center font-bold text-white mb-4 shadow-lg shadow-black/20">T</div>
                <h3 class="text-2xl font-bold tracking-tighter uppercase mb-2">Tabitha<span class="text-orange-600">Sphere</span></h3>
                <p class="text-gray-400 max-w-sm text-sm italic leading-relaxed">Eksperimen digital dalam mengolah data menjadi informasi bermakna.</p>
            </div>
            <div class="border-t border-gray-50 pt-8 flex flex-col md:flex-row justify-between items-center text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] gap-4">
                <p>&copy; 2026 Tabitha Martha Agustine Panjaitan, S.Kom.</p>
                <p>UAS Pengembangan Web | Medan, Indonesia</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            autoplay: {
                delay: 4500,
                disableOnInteraction: false,
            },
            pagination: { el: ".swiper-pagination", clickable: true },
            navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
        });
    </script>
</body>
</html>