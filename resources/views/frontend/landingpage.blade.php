<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Fadea Apps - Premium Digital Experience</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
--primary: #6366F1;
--primary-dark: #4F46E5;
--secondary: #10B981;
--secondary-dark: #059669;
--accent: #F59E0B;
--dark: #1F2937;
--dark-light: #374151;
}

body {
font-family: 'Inter', sans-serif;
scroll-behavior: smooth;
overflow-x: hidden;
}

.gradient-bg {
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.glass-effect {
background: rgba(255, 255, 255, 0.1);
backdrop-filter: blur(10px);
border: 1px solid rgba(255, 255, 255, 0.2);
}

.card-hover {
transition: all 0.3s ease;
}

.card-hover:hover {
transform: translateY(-5px);
box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.text-gradient {
background: linear-gradient(135deg, #667eea 0%, #9b4de8 100%);
-webkit-background-clip: text;
-webkit-text-fill-color: transparent;
background-clip: text;
}
.text-gradient2 {
background: linear-gradient(135deg, #d8fe04 0%, #d7f10f 100%);
-webkit-background-clip: text;
-webkit-text-fill-color: transparent;
background-clip: text;
}


@keyframes float {
0%, 100% { transform: translateY(0); }
50% { transform: translateY(-10px); }
}

.animate-float {
animation: float 6s ease-in-out infinite;
}

.nav-link {
position: relative;
}

.nav-link::after {
content: '';
position: absolute;
bottom: -5px;
left: 0;
width: 0;
height: 2px;
background: var(--primary);
transition: width 0.3s ease;
}

.nav-link:hover::after {
width: 100%;
}



/* Cart Sidebar */
.cart-sidebar {
transform: translateX(100%);
transition: transform 0.3s ease;
}

.cart-sidebar.active {
transform: translateX(0);
}

/* Overlay untuk cart */
.cart-overlay {
position: fixed;
top: 0;
left: 0;
right: 0;
bottom: 0;
background: rgba(0, 0, 0, 0.5);
z-index: 45;
opacity: 0;
visibility: hidden;
transition: all 0.3s ease;
}

.cart-overlay.active {
opacity: 1;
visibility: visible;
}

/* Modal */
.modal {
opacity: 0;
visibility: hidden;
transition: all 0.3s ease;
overflow-y: auto;
    max-height: 100vh;
}

.modal > div.bg-white {
    max-height: 90vh; /* biar ada sedikit jarak dari atas bawah */
    overflow-y: auto;
  }

.modal.active {
opacity: 1;
visibility: visible;
}

/* Overlay untuk modal */
.modal-overlay {
position: fixed;
top: 0;
left: 0;
right: 0;
bottom: 0;
background: rgba(0, 0, 0, 0.5);
z-index: 50;
opacity: 0;
visibility: hidden;
transition: all 0.3s ease;
  position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
}

.modal-overlay.active {
opacity: 1;
visibility: visible;
}

/* Variant Selection */
.variant-option {

}

.variant-option.selected {
transform: translateX(0);
}
.checkout-modal {
transition: transform 0.3s ease, opacity 0.3s ease;
transform: translateY(100%);
opacity: 0;
}

.checkout-modal.active {
transform: translateY(0);
opacity: 1;
}

/* Animasi tambahan */
.animate-slide-up {
animation: slideUp 0.3s ease forwards;
}

@keyframes slideUp {
from {
transform: translateY(40px);
opacity: 0;
}
to {
transform: translateY(0);
opacity: 1;
}
}

</style>
</head>
<body class="bg-gray-50">
<!-- Header & Navigation -->
<header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md shadow-sm">
<div class="container mx-auto px-4 py-3 flex justify-between items-center">
<div class="flex items-center space-x-3">
<div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center">
<i class="fas fa-rocket text-white text-lg"></i>
</div>
<div>
<span class="text-xl font-bold text-gray-800">Fadea Apps</span>
<span class="text-xs text-purple-600 font-medium block -mt-1">Premium Digital Experience</span>
</div>
</div>

<!-- Desktop Navigation -->
<nav class="hidden lg:flex space-x-8">
<a href="#home" class="nav-link text-gray-700 font-medium hover:text-purple-600 transition-colors">Beranda</a>
<a href="#products" class="nav-link text-gray-700 font-medium hover:text-purple-600 transition-colors">Aplikasi</a>
<a href="#how-to" class="nav-link text-gray-700 font-medium hover:text-purple-600 transition-colors">Cara Berlangganan</a>
<a href="#testimonials" class="nav-link text-gray-700 font-medium hover:text-purple-600 transition-colors">Testimoni</a>
</nav>

<div class="flex items-center space-x-4">

  <div class="flex items-center space-x-4">
  <!-- Pending Payment -->
  <button id="pending-btn"
    class="relative p-2 text-gray-700 hover:text-orange-600 transition-colors hidden">
    <i class="fas fa-clock text-xl"></i>
    <span
      class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full animate-pulse">
    </span>
  </button>

<button id="cart-btn" class="relative p-2 text-gray-700 hover:text-purple-600 transition-colors">
<div class="relative">
<i class="fas fa-shopping-cart text-xl"></i>
<span id="cart-count" class="absolute -top-2 -right-2 bg-purple-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold">0</span>
</div>
</button>
<button id="mobile-menu-btn" class="lg:hidden text-gray-700 hover:text-purple-600 transition-colors">
<i class="fas fa-bars text-xl"></i>
</button>
</div>
</div>

<div id="mobile-menu" class="mobile-menu lg:hidden absolute top-16 left-0 w-full bg-white shadow-lg z-50 overflow-hidden max-h-0 transition-all duration-500 ease-in-out">
<div class="p-6">


<nav class="space-y-4">
<a href="#home" class="flex items-center gap-3 text-gray-700 hover:text-purple-600 transition-colors">
<i class="fas fa-home text-purple-500"></i>
<span class="font-medium">Beranda</span>
</a>
<a href="#products" class="flex items-center gap-3 text-gray-700 hover:text-purple-600 transition-colors">
<i class="fas fa-layer-group text-purple-500"></i>
<span class="font-medium">Aplikasi</span>
</a>
<a href="#how-to" class="flex items-center gap-3 text-gray-700 hover:text-purple-600 transition-colors">
<i class="fas fa-lightbulb text-purple-500"></i>
<span class="font-medium">Cara Berlangganan</span>
</a>
<a href="#testimonials" class="flex items-center gap-3 text-gray-700 hover:text-purple-600 transition-colors">
<i class="fas fa-comment-dots text-purple-500"></i>
<span class="font-medium">Testimoni</span>
</a>
</nav>

<div class="mt-8">
<button class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-xl font-medium transition-colors">
Hubungi Kami
</button>
</div>
</div>
</div>

</header>

<!-- Hero Section -->
<section id="home" class="gradient-bg text-white py-16 md:py-24 relative overflow-hidden">
<div class="absolute inset-0 overflow-hidden">
<div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
<div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
</div>

<div class="container mx-auto px-4 text-center relative z-10">
<div class="max-w-3xl mx-auto">
<div class="inline-flex items-center space-x-2 bg-white/10 rounded-full px-4 py-2 mb-6 glass-effect">
<span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
<span class="text-sm font-medium">Premium Digital Solutions</span>
</div>

<h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
Tingkatkan <span class="text-gradient2">Produktivitas</span> dengan Aplikasi Premium
</h1>
<p class="text-lg md:text-xl mb-10 max-w-2xl mx-auto opacity-90">
Dapatkan akses penuh ke aplikasi premium favorit Anda dengan harga terjangkau. Proses cepat, garansi 100%, dan dukungan pelanggan 24/7.
</p>
<div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
<a href="#products" class="bg-white text-purple-600 font-bold py-3 px-6 rounded-xl hover:bg-gray-100 transition duration-300 shadow-lg flex items-center justify-center space-x-2">
<span>Jelajahi Aplikasi</span>
<i class="fas fa-arrow-right"></i>
</a>
<a href="#how-to" class="bg-transparent border-2 border-white text-white font-bold py-3 px-6 rounded-xl hover:bg-white hover:text-purple-600 transition duration-300 flex items-center justify-center space-x-2">
<span>Cara Berlangganan</span>
<i class="fas fa-play-circle"></i>
</a>
</div>
</div>
</div>

<!-- Floating elements -->
<div class="absolute top-20 left-10 w-6 h-6 bg-white/20 rounded-full animate-float"></div>
<div class="absolute top-40 right-20 w-4 h-4 bg-white/30 rounded-full animate-float" style="animation-delay: 1s;"></div>
<div class="absolute bottom-32 left-20 w-5 h-5 bg-white/25 rounded-full animate-float" style="animation-delay: 2s;"></div>
</section>

<!-- Stats Section -->
<section class="py-12 bg-white">
<div class="container mx-auto px-4">
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
<div class="p-4">
<div class="text-2xl md:text-3xl font-bold text-purple-600 mb-2">10K+</div>
<div class="text-gray-600 text-sm md:text-base">Pelanggan Aktif</div>
</div>
<div class="p-4">
<div class="text-2xl md:text-3xl font-bold text-green-500 mb-2">50+</div>
<div class="text-gray-600 text-sm md:text-base">Aplikasi Premium</div>
</div>
<div class="p-4">
<div class="text-2xl md:text-3xl font-bold text-yellow-500 mb-2">99%</div>
<div class="text-gray-600 text-sm md:text-base">Kepuasan Pelanggan</div>
</div>
<div class="p-4">
<div class="text-2xl md:text-3xl font-bold text-purple-600 mb-2">24/7</div>
<div class="text-gray-600 text-sm md:text-base">Dukungan Pelanggan</div>
</div>
</div>
</div>
</section>


<!-- Featured Products -->
<section id="featured-products" class="py-16 bg-gradient-to-b from-white to-gray-50">
<div class="container mx-auto px-4">
<div class="text-center mb-12">
<h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
Aplikasi <span class="text-gradient">Unggulan</span>
</h2>
<p class="text-gray-600 max-w-2xl mx-auto mb-6">
Pilihan aplikasi premium terbaik yang paling banyak diminati oleh pelanggan kami.
</p>

<!-- Kolom Pencarian -->
<!-- Ganti bagian kolom pencarian dengan yang ini -->

<!-- Grid Produk -->
<div id="product-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
@foreach ($products as $product)
<div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover border border-gray-400 relative">


<div class="p-6">
<div class="flex justify-between items-start mb-4">

  @php
    $category = $product->category;
@endphp

<div 
    class="py-1 px-3 rounded-full text-sm font-medium flex items-center"
    style="background-color: {{ $category->color ?? '#e0e7ff' }}; color: white;"
>
    <i class="{{ $category->icon ?? 'fas fa-tags' }} mr-1"></i>
    <span>{{ $category->name ?? 'Tanpa Kategori' }}</span>
</div>
<span class="text-yellow-500 bg-yellow-50 py-1 px-2 rounded-full text-sm">
<i class="fas fa-star"></i> {{ $product->rating ?? '5.0' }}
</span>
</div>

<div class="flex items-center mb-4">
  <div class="w-16 h-16 rounded-xl overflow-hidden shadow-lg flex items-center justify-center bg-gray-100">
    <img 
      src="{{ asset(($product->image ?? 'assets/statis/logo.png')) }}" 
      alt="{{ $product->brand_name }}" 
      class="w-full h-full object-cover transition-transform duration-300 hover:scale-110"
    >
  </div>
  <div class="ml-4">
    <p class="font-bold text-violet-600">{{ $product->brand_name ?? 'Deskripsi singkat produk' }}</p>
  </div>
</div>


<p class="text-gray-600 mb-4 text-left">
{{ $product->brand_description ?? 'Nikmati fitur premium dengan harga terjangkau.' }}
</p>

{{-- Varian --}}
@if($product->variants->count() > 0)
<div class="mb-4">
<label class="block text-sm font-medium text-left text-gray-700 mb-2">Pilih Varian:</label>
<div class="grid grid-cols-2 gap-2">
@foreach ($product->variants as $variant)
<button
    class="variant-option {{ $loop->last ? 'bg-purple-600 text-white selected' : 'bg-gray-100 text-purple-700 border border-purple-300' }} py-2 px-3 rounded-lg text-sm font-medium transition-colors"
    data-id="{{ $variant->id }}"             
    data-product-id="{{ $product->id }}"     
    data-price="{{ $variant->price }}"
    data-product="{{ $variant->name }}"
    data-variant="{{ $product->brand_name }}"
>
    {{ $variant->name }}
</button>
@endforeach
</div>
</div>

<div class="flex justify-between items-center mb-6">
<div>
<span class="text-2xl font-bold text-gray-800 harga">
Rp {{ number_format($product->variants->last()->price ?? 0, 0, ',', '.') }}
</span>
</div>
<div class="text-green-600 font-medium bg-green-50 py-1 px-2 rounded-full text-sm">
<i class="fas fa-shield-alt"></i> Garansi
</div>
</div>
@endif

<div class="flex space-x-2">
<button
class="harga add-to-cart flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-xl font-medium transition duration-300 flex items-center justify-center space-x-2"
data-id="{{ $product->id }}"
data-variant-id="{{ $variant->id }}"
data-product="{{ $variant->name }}"
data-price="{{ $variant->price ?? 0 }}"
data-variant="{{ $product->brand_name }}">
<i class="fas fa-shopping-cart"></i>
<span class="hidden sm:inline">Keranjang</span>
</button>
<button
class=" buy-now-direct bg-green-500 hover:bg-green-600 text-white py-3 px-4 rounded-xl font-medium transition duration-300 flex items-center justify-center space-x-2"
data-id="{{ $product->id }}"
data-variant-id="{{ $variant->id }}"
data-product="{{ $variant->name }}"
data-price="{{ $variant->price ?? 0 }}"
data-variant="{{ $product->brand_name }}">
<i class="fas fa-bolt"></i>
<span class="hidden sm:inline">Beli</span>
</button>
</div>
</div>
</div>
@endforeach
</div>
</div>
</section>

<!-- All Products Section -->
<section id="products" class="py-16 bg-gradient-to-b from-white to-gray-50">
  <div class="container mx-auto px-4">
    <!-- Judul -->
    <div class="text-center mb-12">
      <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
        Katalog <span class="text-gradient">Lengkap</span>
      </h2>
      <p class="text-gray-600 max-w-2xl mx-auto mb-6">
        Jelajahi berbagai aplikasi premium dengan harga terbaik. Semua produk dilengkapi garansi dan dukungan 24/7.
      </p>

      <!-- Kolom Pencarian -->
      <div class="relative max-w-md mx-auto mb-8">
    

    <input
        type="text"
        id="search"
        placeholder="Cari aplikasi atau kategori..."
        class="w-full border border-gray-300 rounded-full py-2 pl-12 pr-12 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
    />
    <button id="clear-search" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 hidden">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z" />
    </svg>
    </button>
</div>
    </div>

    <!-- Tombol kategori -->
    <div class="flex flex-wrap justify-center gap-3 mb-8">
      <button class="category-btn bg-purple-600 text-white py-2 px-4 rounded-full font-medium transition duration-300" data-category="all">
        Semua
      </button>

      @foreach ($categories as $category)
        <button
          class="category-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-2 px-4 rounded-full font-medium transition duration-300"
          data-category="{{ strtolower($category->slug ?? $category->name) }}">
          {{ $category->name }}
        </button>
      @endforeach
    </div>

    <!-- Grid Produk -->
<div id="products-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
  @foreach ($products as $product)
  <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover border border-gray-300 relative hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
    <div class="p-6">
      <div class="flex justify-between items-start mb-4">
        @php
          $category = $product->category;
        @endphp

        <div
          class="py-1 px-3 rounded-full text-sm font-medium flex items-center"
          style="background-color: {{ $category->color ?? '#a78bfa' }}; color: white;">
          <i class="{{ $category->icon ?? 'fas fa-tags' }} mr-1"></i>
          <span>{{ $category->name ?? 'Tanpa Kategori' }}</span>
        </div>

        <span class="text-yellow-500 bg-yellow-50 py-1 px-2 rounded-full text-sm">
          <i class="fas fa-star"></i> {{ $product->rating ?? '5.0' }}
        </span>
      </div>

      <div class="flex items-center mb-4">
        <div class="w-16 h-16 rounded-xl overflow-hidden shadow-lg flex items-center justify-center bg-gray-100">
          <img
            src="{{ asset(($product->image ?? 'assets/statis/logo.png')) }}"
            alt="{{ $product->brand_name }}"
            class="w-full h-full object-cover transition-transform duration-300 hover:scale-110"
          >
        </div>
        <div class="ml-4">
          <p class="font-bold text-violet-600">{{ $product->brand_name ?? 'Produk Premium' }}</p>
        </div>
      </div>

      <p class="text-gray-600 mb-4 text-left">
        {{ $product->brand_description ?? 'Nikmati fitur premium dengan harga terjangkau.' }}
      </p>

      @if($product->variants->count() > 0)
      <div class="mb-4">
        <label class="block text-sm font-medium text-left text-gray-700 mb-2">Pilih Varian:</label>
        <div class="grid grid-cols-2 gap-2">
          @foreach ($product->variants as $variant)
            <button
              class="variant-option {{ $loop->first ? 'bg-purple-600 text-white' : 'bg-gray-100 text-purple-700 border border-purple-300' }} py-2 px-3 rounded-lg text-sm font-medium transition-colors"
              data-id="{{ $variant->id }}"
              data-product-id="{{ $product->id }}"
              data-price="{{ $variant->price }}"
              data-product="{{ $variant->name }}"
              data-variant="{{ $product->brand_name }}">
              {{ $variant->name }}
            </button>
          @endforeach
        </div>
      </div>

      <div class="flex justify-between items-center mb-6">
        <div>
          <span class="text-2xl font-bold text-gray-800 harga">
            Rp {{ number_format($product->variants->first()->price ?? 0, 0, ',', '.') }}
          </span>
        </div>
        <div class="text-green-600 font-medium bg-green-50 py-1 px-2 rounded-full text-sm">
          <i class="fas fa-shield-alt"></i> Garansi
        </div>
      </div>
      @endif

      <div class="flex space-x-2">
        <button
          class="add-to-cart flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-xl font-medium transition duration-300 flex items-center justify-center space-x-2"
          data-id="{{ $product->id }}"
          data-variant-id="{{ $product->variants->first()->id ?? '' }}"
          data-product="{{ $product->brand_name }}"
          data-price="{{ $product->variants->first()->price ?? 0 }}">
          <i class="fas fa-shopping-cart"></i>
          <span class="hidden sm:inline">Keranjang</span>
        </button>
        <button
          class="buy-now-direct bg-green-500 hover:bg-green-600 text-white py-3 px-4 rounded-xl font-medium transition duration-300 flex items-center justify-center space-x-2"
          data-id="{{ $product->id }}"
          data-variant-id="{{ $product->variants->first()->id ?? '' }}"
          data-product="{{ $product->brand_name }}"
          data-price="{{ $product->variants->first()->price ?? 0 }}">
          <i class="fas fa-bolt"></i>
          <span class="hidden sm:inline">Beli</span>
        </button>
      </div>
    </div>
  </div>
  @endforeach
</div>


    <!-- Tombol muat lebih banyak -->
    <div class="text-center mt-12">
      <button id="load-more" class="bg-white border border-purple-600 text-purple-600 hover:bg-purple-600 hover:text-white font-bold py-3 px-8 rounded-xl transition duration-300 shadow-md hover:shadow-lg flex items-center justify-center space-x-2 mx-auto">
        <span>Muat Lebih Banyak</span>
        <i class="fas fa-chevron-down"></i>
      </button>
    </div>
  </div>
</section>


<!-- How It Works -->
<section id="how-to" class="py-16 bg-gradient-to-b from-gray-50 to-white">
<div class="container mx-auto px-4">
<div class="text-center mb-12">
<h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Cara <span class="text-gradient">Berlangganan</span></h2>
<p class="text-gray-600 max-w-2xl mx-auto">Hanya dalam 4 langkah mudah, Anda bisa menikmati aplikasi premium favorit.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
<div class="text-center p-6 bg-white rounded-2xl shadow-lg border border-gray-100 card-hover">
<div class="bg-purple-600 rounded-full w-16 h-16 flex items-center justify-center text-white text-xl font-bold mx-auto mb-6 shadow-lg">1</div>
<h3 class="text-xl font-bold text-gray-800 mb-4">Pilih Aplikasi</h3>
<p class="text-gray-600">Pilih aplikasi premium yang ingin Anda gunakan dari katalog lengkap kami.</p>
</div>

<div class="text-center p-6 bg-white rounded-2xl shadow-lg border border-gray-100 card-hover">
<div class="bg-purple-600 rounded-full w-16 h-16 flex items-center justify-center text-white text-xl font-bold mx-auto mb-6 shadow-lg">2</div>
<h3 class="text-xl font-bold text-gray-800 mb-4">Checkout</h3>
<p class="text-gray-600">Isi data diri dan lanjutkan ke halaman pembayaran dengan proses yang mudah.</p>
</div>

<div class="text-center p-6 bg-white rounded-2xl shadow-lg border border-gray-100 card-hover">
<div class="bg-purple-600 rounded-full w-16 h-16 flex items-center justify-center text-white text-xl font-bold mx-auto mb-6 shadow-lg">3</div>
<h3 class="text-xl font-bold text-gray-800 mb-4">Bayar</h3>
<p class="text-gray-600">Lakukan pembayaran melalui berbagai metode yang tersedia dengan aman.</p>
</div>

<div class="text-center p-6 bg-white rounded-2xl shadow-lg border border-gray-100 card-hover">
<div class="bg-purple-600 rounded-full w-16 h-16 flex items-center justify-center text-white text-xl font-bold mx-auto mb-6 shadow-lg">4</div>
<h3 class="text-xl font-bold text-gray-800 mb-4">Terima Akun</h3>
<p class="text-gray-600">Akun premium akan dikirim ke WhatsApp/email Anda dalam waktu cepat.</p>
</div>
</div>
</div>
</section>

<!-- Testimonials -->
<section id="testimonials" class="py-16 bg-white">
<div class="container mx-auto px-4">
<div class="text-center mb-12">
<h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Apa Kata <span class="text-gradient">Pelanggan</span></h2>
<p class="text-gray-600 max-w-2xl mx-auto">Ribuan pelanggan telah mempercayai Fadea Apps untuk kebutuhan aplikasi premium mereka.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<div class="bg-gradient-to-br from-white to-gray-50 p-6 rounded-2xl shadow-lg border border-gray-100 card-hover">
<div class="flex items-center mb-4">
<div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold mr-4">AP</div>
<div>
<h4 class="font-bold text-gray-800">Andi Pratama</h4>
<div class="text-yellow-500">
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
</div>
</div>
</div>
<p class="text-gray-600">"Prosesnya cepat banget, beli CapCut Pro langsung dapet akunnya. Recommended banget buat yang butuh aplikasi premium!"</p>
</div>

<div class="bg-gradient-to-br from-white to-gray-50 p-6 rounded-2xl shadow-lg border border-gray-100 card-hover">
<div class="flex items-center mb-4">
<div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-600 rounded-full flex items-center justify-center text-white font-bold mr-4">SD</div>
<div>
<h4 class="font-bold text-gray-800">Sari Dewi</h4>
<div class="text-yellow-500">
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
</div>
</div>
</div>
<p class="text-gray-600">"ChatGPT Plus nya original, respon admin cepat dan ramah. Puas banget sama pelayanannya, bakal langganan terus!"</p>
</div>

<div class="bg-gradient-to-br from-white to-gray-50 p-6 rounded-2xl shadow-lg border border-gray-100 card-hover">
<div class="flex items-center mb-4">
<div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full flex items-center justify-center text-white font-bold mr-4">RM</div>
<div>
<h4 class="font-bold text-gray-800">Rizky Maulana</h4>
<div class="text-yellow-500">
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star"></i>
<i class="fas fa-star-half-alt"></i>
</div>
</div>
</div>
<p class="text-gray-600">"Netflix Premium berjalan lancar, ga ada kendala sama sekali. Proses pengiriman akunnya juga cepat. Bakal langganan terus nih."</p>
</div>
</div>
</div>
</section>

<!-- CTA Section -->
<section class="py-16 gradient-bg text-white rounded-3xl mx-4 md:mx-8 lg:mx-16 mb-16 relative overflow-hidden">
<div class="absolute inset-0 overflow-hidden">
<div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
<div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
</div>

<div class="container mx-auto px-4 text-center relative z-10">
<h2 class="text-3xl md:text-4xl font-bold mb-6">Siap Tingkatkan Produktivitas Anda?</h2>
<p class="text-lg md:text-xl mb-10 max-w-2xl mx-auto opacity-90">Bergabung dengan ribuan pelanggan yang telah merasakan manfaat aplikasi premium dari Fadea Apps.</p>
<div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
<a href="#products" class="bg-white text-purple-600 font-bold py-3 px-6 rounded-xl hover:bg-gray-100 transition duration-300 shadow-lg flex items-center justify-center space-x-2">
<span>Mulai Berlangganan</span>
<i class="fas fa-arrow-right"></i>
</a>
<a href="#" class="bg-transparent border-2 border-white text-white font-bold py-3 px-6 rounded-xl hover:bg-white hover:text-purple-600 transition duration-300 flex items-center justify-center space-x-2">
<span>Chat Admin</span>
<i class="fab fa-whatsapp"></i>
</a>
</div>
</div>
</section>

<!-- Footer -->
<footer class="bg-gray-800 text-white py-12">
<div class="container mx-auto px-4">
<div class="grid grid-cols-1 md:grid-cols-4 gap-8">
<div>
<div class="flex items-center space-x-3 mb-4">
<div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center">
<i class="fas fa-rocket text-white text-lg"></i>
</div>
<div>
<span class="text-xl font-bold">Fadea Apps</span>
<span class="text-xs text-purple-400 font-medium block -mt-1">Premium Digital Experience</span>
</div>
</div>
<p class="text-gray-400">Menyediakan aplikasi premium dengan harga terjangkau dan proses yang cepat serta aman.</p>
</div>

<div>
<h3 class="text-lg font-bold mb-4">Tautan Cepat</h3>
<ul class="space-y-2">
<li><a href="#home" class="text-gray-400 hover:text-white transition">Beranda</a></li>
<li><a href="#products" class="text-gray-400 hover:text-white transition">Aplikasi</a></li>
<li><a href="#how-to" class="text-gray-400 hover:text-white transition">Cara Berlangganan</a></li>
<li><a href="#testimonials" class="text-gray-400 hover:text-white transition">Testimoni</a></li>
</ul>
</div>

<div>
<h3 class="text-lg font-bold mb-4">Bantuan</h3>
<ul class="space-y-2">
<li><a href="#" class="text-gray-400 hover:text-white transition">FAQ</a></li>
<li><a href="#" class="text-gray-400 hover:text-white transition">Syarat & Ketentuan</a></li>
<li><a href="#" class="text-gray-400 hover:text-white transition">Kebijakan Privasi</a></li>
<li><a href="#" class="text-gray-400 hover:text-white transition">Hubungi Kami</a></li>
</ul>
</div>

<div>
<h3 class="text-lg font-bold mb-4">Kontak</h3>
<ul class="space-y-3">
<li class="flex items-center">
<i class="fas fa-envelope mr-3 text-purple-400"></i>
<span class="text-gray-400">support@fadeaapps.com</span>
</li>
<li class="flex items-center">
<i class="fab fa-whatsapp mr-3 text-purple-400"></i>
<span class="text-gray-400">+62 812-3456-7890</span>
</li>
<li class="flex items-center">
<i class="fas fa-clock mr-3 text-purple-400"></i>
<span class="text-gray-400">Buka 24/7</span>
</li>
</ul>
</div>
</div>

<div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
<p>&copy; 2023 Fadea Apps. All rights reserved.</p>
</div>
</div>
</footer>

<!-- Cart Sidebar -->
<div id="cart-sidebar" class="cart-sidebar fixed top-0 right-0 h-full w-full md:w-96 bg-white shadow-2xl z-50 overflow-y-auto">
<div class="p-4 border-b flex justify-between items-center">
<h3 class="text-lg font-bold text-gray-800">Keranjang Belanja</h3>
<button id="close-cart" class="text-gray-500 hover:text-gray-700">
<i class="fas fa-times text-xl"></i>
</button>
</div>
<div class="p-4 h-3/4 overflow-y-auto">
<div id="cart-items" class="space-y-4">
<!-- Cart items will be dynamically added here -->
</div>
<div id="empty-cart" class="text-center py-8">
<i class="fas fa-shopping-cart text-4xl text-gray-300 mb-4"></i>
<p class="text-gray-500">Keranjang belanja Anda kosong</p>

</div>
</div>
<div class="absolute bottom-0 left-0 right-0 p-4 border-t bg-white">
<div class="flex justify-between mb-4">
<span class="font-bold text-gray-800">Total:</span>
<span id="cart-total" class="font-bold text-gray-800">Rp 0</span>
</div>
<button id="checkout-btn" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-xl font-medium transition duration-300 shadow-md">
Lanjut ke Checkout
</button>
</div>
</div>

<!-- Overlay untuk cart -->
<div id="cart-overlay" class="cart-overlay"></div>
<!-- Checkout Modal -->
<div id="checkout-modal" class="modal fixed inset-0 z-50 flex items-center justify-center p-4">
  <div class="modal-overlay"></div>

  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative z-50">
    <div class="p-6">
      <h3 class="text-2xl font-bold text-gray-800 mb-6">Checkout</h3>

      <form id="checkout-form" class="space-y-6">

        <!-- NAMA -->
        <div>
          <label class="block text-gray-700 font-medium mb-2" for="customer_name">Nama Lengkap</label>
          <input
            type="text"
           id="customer_name"
            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"
            required
          >
        </div>

        <!-- NOMOR -->
        <div>
          <label class="block text-gray-700 font-medium mb-2" for="customer_phone">Nomor WhatsApp</label>
          <input
            type="tel"
           id="customer_phone"
            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"
            required
          >
        </div>

        <!-- EMAIL -->
        <div>
          <label class="block text-gray-700 font-medium mb-2" for="customer_email">Email (Opsional)</label>
          <input
            type="email"
            id="customer_email"
            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"
          >
        </div>

        <!-- VOUCHER INPUT -->
        <div>
          <label class="block text-gray-700 font-medium mb-2" for="voucher">Kode Voucher</label>
          <div class="flex space-x-2">
            <input
              type="text"
              id="voucher"
              placeholder="Masukkan kode voucher"
              class="flex-1 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"
            >
            <button
              type="button"
              id="apply-voucher"
              class="bg-purple-600 hover:bg-purple-700 text-white px-4 rounded-xl font-medium transition"
            >
              Terapkan
            </button>
          </div>
          <p id="voucher-message" class="text-sm mt-2"></p>
        </div>

        <!-- AUTO-VOUCHER LIST -->
        <div id="voucher-hint">
          <div class="bg-green-50 border border-green-200 rounded-xl p-3 transition-all duration-300">
            <button
              type="button"
              id="voucher-header"
              class="w-full flex items-center justify-between text-green-700 font-semibold"
            >
              <span>🎫 Voucher Tersedia</span>
              <i class="fas fa-chevron-down transition-transform duration-300"></i>
            </button>
            <div id="voucher-body" class="hidden mt-3 space-y-3"></div>
          </div>
        </div>

        <!-- RINGKASAN PESANAN -->
        <div class="border-t pt-4">
          <h4 class="font-bold text-gray-800 mb-3 text-lg sm:text-xl">
            Ringkasan Pesanan
          </h4>

          <div id="order-summary" class="text-gray-600 space-y-2 text-sm sm:text-base">
            <!-- Ringkasan produk akan muncul di sini -->
          </div>

          <div id="voucher-summary" class="text-sm text-gray-700 mt-3 space-y-1"></div>
        </div>

        <!-- TOTAL HARGA -->
        <div class="flex items-center justify-between border-t border-gray-200 pt-3">
          <span class="font-semibold text-gray-800">Total:</span>
          <span id="order-total" class="text-gradient font-bold text-base sm:text-lg ml-auto">
            Rp 0
          </span>
        </div>

        <!-- TOMBOL AKSI -->
        <div class="flex space-x-3">
          <button
            type="button"
            id="cancel-checkout"
            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-xl font-medium transition duration-300"
          >
            Batal
          </button>
          <button
          id="checkout-btn"
            type="submit"
            class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-xl font-medium transition duration-300 shadow-md"
          >
            Bayar Sekarang
          </button>
        </div>

      </form>
    </div>
  </div>
</div>


<!-- Payment Modal -->
<div id="payment-modal" class="modal fixed inset-0 z-50 flex items-center justify-center p-4">
  <div class="modal-overlay"></div>
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative z-50">
    <div class="p-6">
      <h3 class="text-2xl font-bold text-gray-800 mb-6">Detail Belanja</h3>

      <!-- Detail Belanja -->
       <div id="payload" class="text-gray-600 space-y-2 text-sm sm:text-base">
          </div>

      <div class="border-t pt-4 mb-6">
        <div class="flex justify-between mb-2">
          <span class="text-gray-600">Total Pembayaran:</span>
          <span id="payment-total" class="font-bold text-lg text-gray-800">Rp 0</span>
        </div>
      </div>

      <div class="flex space-x-3">
        <button type="button" id="cancel-payment"
          class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-xl font-medium transition duration-300">
          Kembali
        </button>
        <button type="button" id="confirmPayment"
          class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-xl font-medium transition duration-300 shadow-md">
        Bayar Sekarang
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Success Modal -->
<div id="success-modal" class="modal fixed inset-0 z-50 flex items-center justify-center p-4">
<div class="modal-overlay"></div>
<div class="bg-white rounded-2xl shadow-2xl w-full max-w-md text-center p-6 relative z-50">
<div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
<i class="fas fa-check text-green-600 text-2xl"></i>
</div>
<h3 class="text-2xl font-bold text-gray-800 mb-2">Pembayaran Berhasil!</h3>
<p class="text-gray-600 mb-6">Terima kasih telah berbelanja di Fadea Apps. Akun premium Anda sedang diproses dan akan segera dikirim ke WhatsApp/email Anda.</p>
<button id="close-success" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-xl font-medium transition duration-300 shadow-md">
Tutup
</button>
</div>
</div>
<div id="paymentSuccessModal" class="hidden fixed inset-0 flex items-center justify-center bg-black/50 z-50">
  <div class="bg-white p-6 rounded-2xl text-center shadow-lg">
    <h2 class="text-lg font-semibold mb-2">Pembayaran Berhasil 🎉</h2>
    <p class="text-gray-600 mb-4">Anda akan diarahkan ke WhatsApp dalam beberapa detik...</p>
    <div class="loader mx-auto w-6 h-6 border-4 border-green-500 border-t-transparent rounded-full animate-spin"></div>
  </div>
</div>

<!-- Modal Wrapper -->
<div id="globalModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden">
  <div class="bg-white rounded-xl shadow-lg max-w-md w-full p-6 text-center">
    <h2 id="modalTitle" class="text-xl font-semibold mb-3">Konfirmasi</h2>
    <p id="modalMessage" class="text-gray-600 mb-6">Yakin ingin melanjutkan tindakan ini?</p>
    <div class="flex justify-center gap-3">
      <button id="modalCancel" class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-100">Batal</button>
      <button id="modalConfirm" class="px-4 py-2 rounded-lg bg-purple-600 text-white hover:bg-purple-700">Ya</button>
    </div>
  </div>
</div>

<!-- Modal Konfirmasi Batal Pembayaran -->
<div id="cancelPaymentModal"
     class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center">
  <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md text-center">
    <h2 class="text-xl font-semibold mb-3">
      Pembayaran Belum Selesai
    </h2>

    <p class="text-gray-600 mb-6">
      Pembayaran kamu belum selesai.<br>
      Apakah kamu ingin melanjutkan pembayaran?
    </p>

    <div class="flex justify-center gap-3">
      <button
        id="cancelNo"
        class="px-4 py-2 border rounded-lg hover:bg-gray-100">
        Tidak
      </button>

      <button
        id="cancelYes"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        Ya, Lanjutkan
      </button>
    </div>
  </div>
</div>



<script src="https://app.midtrans.com/snap/snap.js"
    data-client-key="Mid-client-BwmSJZwmlPlGEmjM"></script>

 <script>
        // Sample product data dengan varian
        let currentSnapToken = null;
let snapOpened = false;
        const payload = document.getElementById('payload');
        const cartBtn = document.getElementById('cart-btn');
        const cartSidebar = document.getElementById('cart-sidebar');
        const cartOverlay = document.getElementById('cart-overlay');
        const closeCart = document.getElementById('close-cart');
        const cartItems = document.getElementById('cart-items');
        const emptyCart = document.getElementById('empty-cart');
        const cartCount = document.getElementById('cart-count');
        const cartTotal = document.getElementById('cart-total');
        const checkoutBtn = document.getElementById('checkout-btn');
        const checkoutModal = document.getElementById('checkout-modal');
        const checkoutOverlay = document.querySelector('#checkout-modal .modal-overlay');
        const cancelCheckout = document.getElementById('cancel-checkout');
        const checkoutForm = document.getElementById('checkout-form');
        const orderSummary = document.getElementById('order-summary');
        const orderTotal = document.getElementById('order-total');
        const paymentModal = document.getElementById('payment-modal');
        const paymentOverlay = document.querySelector('#payment-modal .modal-overlay');
        const cancelPayment = document.getElementById('cancel-payment');
        const confirmPayment = document.getElementById('confirm-payment');
        const paymentTotal = document.getElementById('payment-total');
        const successModal = document.getElementById('success-modal');
        const successOverlay = document.querySelector('#success-modal .modal-overlay');
        const closeSuccess = document.getElementById('close-success');
        const categoryBtns = document.querySelectorAll('.category-btn');
        const loadMoreBtn = document.getElementById('load-more');

       // ✅ Init cart & direct order globally saat load page
document.addEventListener("DOMContentLoaded", () => {
    window.cart = JSON.parse(localStorage.getItem("cart")) || [];
});


      
class VoucherManager {
    constructor() {
        this.availableVouchers = [];
        this.appliedVoucher = null;
        this.cartItems = [];
        this.directItem = null;
        this.originalTotal = 0;
        this.finalTotal = 0;
        this.discountAmount = 0;
        this.error = null;
    }

    reset() {
    this.appliedVoucher = null;
    this.discountAmount = 0;
    this.finalTotal = this.originalTotal;
    this.error = null;
   
}


    setItems(items, isDirect = false) {
        if (isDirect) {
            this.directItem = items;
            this.cartItems = [];
        } else {
            this.cartItems = items;
            this.directItem = null;
        }
        this.calculateOriginalTotal();
    }
    

    calculateOriginalTotal() {
        const items = this.getItems();
        this.originalTotal = items.reduce((sum, item) => {
            return sum + (item.price * (item.quantity || 1));
        }, 0);
        this.finalTotal = this.originalTotal;
        this.discountAmount = 0;
    }

    getItems() {
        return this.directItem ? [this.directItem] : this.cartItems;
    }

  clearDirectOrder() {
    console.log('🧹 Clearing direct order...');
    this.directItem = null;

    // 🟢 Coba ambil ulang isi keranjang dari localStorage
    try {
        const savedCart = localStorage.getItem('cart');
        if (savedCart) {
            this.cartItems = JSON.parse(savedCart);
            console.log('🛒 Restored cartItems from localStorage:', this.cartItems);
        } else {
            this.cartItems = [];
            console.log('⚠️ No saved cart found in localStorage.');
        }
    } catch (err) {
        console.error('❌ Failed to restore cart from localStorage:', err);
        this.cartItems = [];
    }

    // Recalculate total
    this.calculateOriginalTotal();
}




    async loadAvailableVouchers() {
        try {
            const response = await fetch('/check-voucher?code=auto');
            const result = await response.json();
            
            if (result.success && Array.isArray(result.vouchers)) {
                this.availableVouchers = result.vouchers;
                return this.availableVouchers;
            } else {
                this.error = 'Gagal memuat voucher';
                return [];
            }
        } catch (err) {
            this.error = 'Terjadi kesalahan jaringan';
            console.error('Gagal memuat voucher:', err);
            return [];
        }
    }

  validateVoucher(voucher) {
    const errors = [];
    
    console.log('Validating voucher:', voucher);
    
    // Validasi minimum pembelian
    if (voucher.min_purchase && this.originalTotal < voucher.min_purchase) {
        errors.push(`Minimum pembelian: Rp ${voucher.min_purchase.toLocaleString('id-ID')}`);
    }
    
    // Validasi produk yang berlaku
    if (voucher.applicable_to && voucher.applicable_to.length > 0) {
        const productIds = this.getItems().map(item => String(item.product_id));
        const applicableIds = voucher.applicable_to.map(id => String(id));
        
        console.log('Product IDs in cart:', productIds);
        console.log('Applicable IDs for voucher:', applicableIds);
        
        const hasApplicableProduct = applicableIds.some(id => productIds.includes(id));
        
        console.log('Has applicable product:', hasApplicableProduct);
        
        if (!hasApplicableProduct) {
            errors.push('Voucher tidak berlaku untuk produk di keranjang');
        }
    }
    
    const result = {
        isValid: errors.length === 0,
        errors
    };
    
    console.log('Validation result:', result);
    
    return result;
}

    applyVoucher(voucherCode) {
        this.appliedVoucher = null;
        this.discountAmount = 0;
        this.finalTotal = this.originalTotal;
        
        const voucher = this.availableVouchers.find(v => v.code === voucherCode);
        
        if (!voucher) {
            this.error = 'Voucher tidak ditemukan';
            return false;
        }
        
        const validation = this.validateVoucher(voucher);
        
        if (!validation.isValid) {
            this.error = validation.errors.join(', ');
            return false;
        }
        
        this.calculateDiscount(voucher);
        this.appliedVoucher = voucher;
        this.error = null;
        
        return true;
    }

  calculateDiscount(voucher) {
    console.log('Calculating discount for voucher:', voucher);
    console.log('Items in cart:', this.getItems());
    
    const items = this.getItems();
    let discountAmount = 0;
    let applicableItemsCount = 0;
    
    items.forEach((item, index) => {
        const itemTotal = item.price * (item.quantity || 1);
        let itemDiscount = 0;
        let isApplicable = false;
        
        console.log(`Processing item ${index}:`, item);
        console.log(`Item product_id: ${item.product_id}, variant_id: ${item.variant_id}`);
        console.log(`Item total: ${itemTotal}`);
        
        // Cek apakah voucher berlaku untuk produk ini
        if (voucher.applicable_to && voucher.applicable_to.length > 0) {
            // Konversi ke string untuk perbandingan
            const productId = String(item.product_id);
            const applicableIds = voucher.applicable_to.map(id => String(id));
            
            console.log(`Checking if product ${productId} is in applicable list:`, applicableIds);
            
            isApplicable = applicableIds.includes(productId);
            console.log(`Item applicable: ${isApplicable}`);
        } else {
            // Jika applicable_to kosong, voucher berlaku untuk semua produk (universal)
            isApplicable = true;
            console.log(`Voucher is applicable to all products (universal)`);
        }
        
        // Hitung diskon hanya jika produk berlaku untuk voucher
        if (isApplicable) {
            applicableItemsCount++;
            
            // Hitung diskon berdasarkan tipe
            if (voucher.discount_type === 'percentage') {
                itemDiscount = itemTotal * (parseFloat(voucher.discount_value) / 100);
            } else if (voucher.discount_type === 'fixed') {
                itemDiscount = parseFloat(voucher.discount_value);
            }
            
            // Pastikan diskon tidak melebihi harga item
            if (itemDiscount > itemTotal) {
                itemDiscount = itemTotal;
            }
            
            console.log(`Item ${index} discount: ${itemDiscount}`);
            discountAmount += itemDiscount;
        } else {
            console.log(`Item ${index} not applicable for this voucher, no discount applied`);
        }
    });
    
    this.discountAmount = discountAmount;
    this.finalTotal = this.originalTotal - discountAmount;
    
    if (this.finalTotal < 0) {
        this.finalTotal = 0;
    }
    
    console.log('Final discount calculation:', {
        originalTotal: this.originalTotal,
        discountAmount: this.discountAmount,
        finalTotal: this.finalTotal,
        applicableItemsCount: applicableItemsCount,
        totalItems: items.length
    });
}
  

    removeVoucher() {
        this.appliedVoucher = null;
        this.discountAmount = 0;
        this.finalTotal = this.getTotalBeforeDiscount(); // 🟢 pastikan total kembali ke semula

    }

    getApplicableVouchers() {
    if (!this.availableVouchers.length) return [];
    
    return this.availableVouchers.filter(voucher => {
        const validation = this.validateVoucher(voucher);
        return validation.isValid;
    });
}
 getTotalBeforeDiscount() {
    const items = this.getItems(); // ambil dari directItem atau cartItems
    return items.reduce((sum, item) => sum + (item.price * (item.quantity || 1)), 0);
}


  getDiscountSummary() {
    if (!this.appliedVoucher) return [];
    
    const items = this.getItems();
    const summary = [];
    
    items.forEach(item => {
        const itemTotal = item.price * (item.quantity || 1);
        let itemDiscount = 0;
        let isApplicable = false;
        
        // Cek apakah voucher berlaku untuk produk ini
        if (this.appliedVoucher.applicable_to && this.appliedVoucher.applicable_to.length > 0) {
            // Konversi ke string untuk perbandingan
            const productId = String(item.product_id);
            const applicableIds = this.appliedVoucher.applicable_to.map(id => String(id));
            
            isApplicable = applicableIds.includes(productId);
            console.log(`getDiscountSummary - Product ${item.product} (${productId}) applicable for voucher ${this.appliedVoucher.code}:`, isApplicable);
        } else {
            // Jika applicable_to kosong, voucher berlaku untuk semua produk
            isApplicable = true;
            console.log(`getDiscountSummary - Product ${item.product} applicable for universal voucher:`, isApplicable);
        }
        
        // Hitung diskon hanya jika produk berlaku untuk voucher
        if (isApplicable) {
            if (this.appliedVoucher.discount_type === 'percentage') {
                itemDiscount = itemTotal * (parseFloat(this.appliedVoucher.discount_value) / 100);
            } else if (this.appliedVoucher.discount_type === 'fixed') {
                itemDiscount = parseFloat(this.appliedVoucher.discount_value);
            }
            
            // Pastikan diskon tidak melebihi harga item
            if (itemDiscount > itemTotal) {
                itemDiscount = itemTotal;
            }
            
            if (itemDiscount > 0) {
                summary.push({
                    product: item.product,
                    variant: item.variant,
                    discount: itemDiscount,
                    discountText: this.appliedVoucher.discount_type === 'percentage' 
                        ? `${this.appliedVoucher.discount_value}%` 
                        : `Rp ${this.appliedVoucher.discount_value.toLocaleString('id-ID')}`,
                    isApplicable: true
                });
            }
        } else {
            // Tambahkan produk yang tidak berlaku untuk informasi
            summary.push({
                product: item.product,
                variant: item.variant,
                discount: 0,
                discountText: this.appliedVoucher.discount_type === 'percentage' 
                    ? `${this.appliedVoucher.discount_value}%` 
                    : `Rp ${this.appliedVoucher.discount_value.toLocaleString('id-ID')}`,
                isApplicable: false
            });
        }
    });
    
    console.log('getDiscountSummary result:', summary);
    return summary;
}

   applyVoucher(voucherCode) {
    console.log(`Applying voucher: ${voucherCode}`);
    
    this.appliedVoucher = null;
    this.discountAmount = 0;
    this.finalTotal = this.originalTotal;
    
    const voucher = this.availableVouchers.find(v => v.code === voucherCode);
    
    if (!voucher) {
        this.error = 'Voucher tidak ditemukan';
        console.error('Voucher not found:', voucherCode);
        return false;
    }
    
    console.log('Voucher found:', voucher);
    
    const validation = this.validateVoucher(voucher);
    
    if (!validation.isValid) {
        this.error = validation.errors.join(', ');
        console.error('Voucher validation failed:', validation.errors);
        return false;
    }
    
    this.calculateDiscount(voucher);
    this.appliedVoucher = voucher;
    this.error = null;
    
    console.log('Voucher applied successfully:', {
        originalTotal: this.originalTotal,
        discountAmount: this.discountAmount,
        finalTotal: this.finalTotal
    });
    
    return true;
}

    calculateDiscount(voucher) {
        console.log('Calculating discount for voucher:', voucher);
        console.log('Items in cart:', this.getItems());
        
        const items = this.getItems();
        let discountAmount = 0;
        
        items.forEach(item => {
            const itemTotal = item.price * (item.quantity || 1);
            let itemDiscount = 0;
            
            console.log(`Processing item:`, item);
            console.log(`Item product_id: ${item.product_id}, variant_id: ${item.variant_id}`);
            console.log(`Item total: ${itemTotal}`);
            
            // Cek apakah voucher berlaku untuk produk ini
            if (voucher.applicable_to && voucher.applicable_to.length > 0) {
                // Konversi ke string untuk perbandingan
                const productId = String(item.product_id);
                const applicableIds = voucher.applicable_to.map(id => String(id));
                
                console.log(`Checking if product ${productId} is in applicable list:`, applicableIds);
                
                const isApplicable = applicableIds.includes(productId);
                console.log(`Item applicable: ${isApplicable}`);
                
                if (!isApplicable) return;
            }
            
            // Hitung diskon berdasarkan tipe
            if (voucher.discount_type === 'percentage') {
                itemDiscount = itemTotal * (parseFloat(voucher.discount_value) / 100);
            } else if (voucher.discount_type === 'fixed') {
                itemDiscount = parseFloat(voucher.discount_value);
            }
            
            // Pastikan diskon tidak melebihi harga item
            if (itemDiscount > itemTotal) {
                itemDiscount = itemTotal;
            }
            
            console.log(`Item discount: ${itemDiscount}`);
            discountAmount += itemDiscount;
        });
        
        this.discountAmount = discountAmount;
        this.finalTotal = this.originalTotal - discountAmount;
        
        if (this.finalTotal < 0) {
            this.finalTotal = 0;
        }
        
        console.log('Final discount calculation:', {
            discountAmount: this.discountAmount,
            finalTotal: this.finalTotal
        });
    }
}

class VoucherUI {
    constructor(voucherManager) {
        this.manager = voucherManager;
        this.elements = {
            container: document.getElementById('voucher-hint'),
            input: document.getElementById('voucher'),
            applyBtn: document.getElementById('apply-voucher'),
            message: document.getElementById('voucher-message'),
            summary: document.getElementById('voucher-summary'),
            orderTotal: document.getElementById('order-total'),
            paymentTotal: document.getElementById('payment-total'),
            cartTotal: document.getElementById('cart-total') // Tambahkan ini
        };
        
        this.init();
    }

    init() {
        if (this.elements.applyBtn) {
            this.elements.applyBtn.addEventListener('click', () => this.handleApplyVoucher());
        }
        
        if (this.elements.input) {
            this.elements.input.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    this.handleApplyVoucher();
                }
            });
        }
    }

    async renderAvailableVouchers() {
        await this.manager.loadAvailableVouchers();
        
        const applicableVouchers = this.manager.getApplicableVouchers();
        
        if (applicableVouchers.length === 0) {
            this.renderNoVouchers();
            return;
        }
        
        this.renderVoucherList(applicableVouchers);
    }

    renderNoVouchers() {
        if (!this.elements.container) return;
        
        this.elements.container.innerHTML = `
            <div class="text-gray-500 text-sm py-2">
                Belanja lebih banyak untuk dapat voucher 😄
            </div>
        `;
    }

    renderVoucherList(vouchers) {
        if (!this.elements.container) return;
        
        const existingWrapper = document.getElementById('voucher-wrapper');
        if (existingWrapper) existingWrapper.remove();
        
        const wrapper = document.createElement('div');
        wrapper.id = 'voucher-wrapper';
        wrapper.className = 'bg-green-50 border border-green-200 rounded-xl p-3 transition-all duration-300';
        
        const header = document.createElement('button');
        header.type = 'button'; // <— ini yang penting!
        header.className = 'w-full flex items-center justify-between text-green-700 font-semibold';
        header.innerHTML = `
            <span>🎁 Voucher Tersedia (${vouchers.length})</span>
            <i class="fas fa-chevron-down transition-transform duration-300"></i>
        `;
        
        const body = document.createElement('div');
        body.className = 'hidden mt-3 space-y-3';
        
        vouchers.forEach(voucher => {
            const card = this.createVoucherCard(voucher);
            body.appendChild(card);
        });
        
        header.addEventListener('click', () => {
            body.classList.toggle('hidden');
            const icon = header.querySelector('i');
            if (icon) icon.classList.toggle('rotate-180');
        });
        
        wrapper.appendChild(header);
        wrapper.appendChild(body);
        this.elements.container.innerHTML = '';
        this.elements.container.appendChild(wrapper);
    }

    createVoucherCard(voucher) {
        const card = document.createElement('div');
        card.className = 'bg-white border border-gray-200 rounded-lg p-3 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:shadow-md transition';
        
        const discountText = voucher.discount_type === 'percentage'
            ? `${voucher.discount_value}%`
            : `Rp ${voucher.discount_value.toLocaleString('id-ID')}`;
        
        card.innerHTML = `
            <div>
                <p class="font-semibold text-gray-800">
                    ${voucher.code}
                    <span class="text-sm text-gray-500">(${discountText})</span>
                </p>
                <p class="text-sm text-gray-600">
                    Min. belanja Rp ${voucher.min_purchase.toLocaleString('id-ID')}
                </p>
            </div>
            <button
                type="button"
                class="apply-voucher-btn bg-purple-600 hover:bg-purple-700 text-white px-3 py-1.5 rounded-lg text-sm font-medium transition"
                data-code="${voucher.code}"
            >
                Gunakan Voucher
            </button>
        `;
        
        const applyBtn = card.querySelector('.apply-voucher-btn');
        applyBtn.addEventListener('click', () => {
            this.applyVoucherByCode(voucher.code);
        });
        
        return card;
    }

    async applyVoucherByCode(code) {
        if (this.elements.input) {
            this.elements.input.value = code;
            this.elements.input.classList.add('ring-2', 'ring-purple-500', 'transition');
            setTimeout(() => {
                this.elements.input.classList.remove('ring-2', 'ring-purple-500');
            }, 800);
        }
        
        const success = this.manager.applyVoucher(code);
        
        if (success) {
    this.showMessage(`Voucher "${code}" berhasil diterapkan!`, 'success');
    this.updateTotals();
    this.renderDiscountSummary();
    addRemoveVoucherButton(); // tanpa this
}
 else {
            this.showMessage(this.manager.error || 'Voucher tidak valid', 'error');
        }
    }

    handleApplyVoucher() {
        const code = this.elements.input?.value?.trim();
        
        if (!code) {
            this.showMessage('Masukkan kode voucher terlebih dahulu', 'error');
            return;
        }
        
        const success = this.manager.applyVoucher(code);
        
        if (success) {
    this.showMessage(`Voucher "${code}" berhasil diterapkan!`, 'success');
    this.updateTotals();
    this.renderDiscountSummary();
    addRemoveVoucherButton(); // tanpa this
}
else {
            this.showMessage(this.manager.error || 'Voucher tidak valid', 'error');
        }
    }

    showMessage(message, type = 'info') {
        if (!this.elements.message) return;
        
        this.elements.message.textContent = message;
        this.elements.message.className = `text-sm mt-2 ${
            type === 'success' ? 'text-green-600' : 
            type === 'error' ? 'text-red-600' : 
            'text-gray-600'
        }`;
    }

    updateTotals() {
    // ❌ Jangan sentuh cartTotal di sini
    // if (this.elements.cartTotal) {
    //     this.elements.cartTotal.textContent = `Rp ${this.manager.finalTotal.toLocaleString('id-ID')}`;
    // }

    // ✅ Update orderTotal (total di halaman checkout)
    if (this.elements.orderTotal) {
        this.elements.orderTotal.textContent = `Rp ${this.manager.finalTotal.toLocaleString('id-ID')}`;
    }

    // ✅ Update paymentTotal (total di modal pembayaran)
    if (this.elements.paymentTotal) {
        this.elements.paymentTotal.textContent = `Rp ${this.manager.finalTotal.toLocaleString('id-ID')}`;
    }
}


  renderDiscountSummary() {
    if (!this.elements.summary) return;
    
    const summary = this.manager.getDiscountSummary();
    const voucher = this.manager.appliedVoucher;
    
    if (!voucher) {
        this.elements.summary.innerHTML = '';
        return;
    }
    
    console.log('renderDiscountSummary - voucher:', voucher);
    console.log('renderDiscountSummary - summary:', summary);
    
    let html = '';
    
    // Tampilkan informasi voucher
    const discountText = voucher.discount_type === 'percentage'
        ? `${voucher.discount_value}%`
        : `Rp ${voucher.discount_value.toLocaleString('id-ID')}`;
    
    const applicableText = voucher.applicable_to && voucher.applicable_to.length > 0
        ? `Hanya untuk produk tertentu`
        : `Berlaku untuk semua produk`;
    
    html += `
        <div class="mb-3 p-3 bg-blue-50 rounded-lg border border-blue-200">
            <div class="flex flex-col">
                <div class="flex items-center text-blue-800 font-semibold mb-1">
                    <i class="fas fa-tag mr-2"></i>
                    Voucher: <span class="ml-1">${voucher.code}</span> 
                    <span class="ml-2 text-blue-600">(${discountText})</span>
                </div>
                <div class="text-sm text-blue-600">
                    ${applicableText}
                </div>
            </div>
        </div>
    `;
    
    // Tampilkan ringkasan per produk
    const applicableProducts = summary.filter(item => item.isApplicable);
    const nonApplicableProducts = summary.filter(item => !item.isApplicable);
    
    if (applicableProducts.length > 0) {
        html += '<div class="mb-2"><strong>Produk yang mendapat diskon:</strong></div>';
        
        applicableProducts.forEach(item => {
            html += `
                <div class="flex items-center text-green-700 mb-1 p-2 bg-green-50 rounded">
                    <span class="mr-1">✅</span>
                    <span>
                        <b>${item.product}</b> - diskon ${item.discountText}:
                        <span class="text-red-600 font-medium">-Rp${item.discount.toLocaleString('id-ID')}</span>
                    </span>
                </div>
            `;
        });
    }
    
    if (nonApplicableProducts.length > 0) {
        html += '<div class="mb-2"><strong>Produk yang tidak mendapat diskon:</strong></div>';
        
        nonApplicableProducts.forEach(item => {
            html += `
                <div class="flex items-center text-yellow-700 mb-1 p-2 bg-yellow-50 rounded">
                    <span class="mr-1">⚠️</span>
                    <span>
                        <b>${item.product}</b> - tidak berlaku untuk voucher ini
                    </span>
                </div>
            `;
        });
    }
    
    // Tampilkan total diskon
    html += `
        <div class="mt-3 pt-3 border-t border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-amber-600 font-semibold">
                    💰 Total diskon:
                </span>
                <span class="text-amber-600 font-semibold">
                    Rp${this.manager.discountAmount.toLocaleString('id-ID')}
                </span>
            </div>
            <div class="flex justify-between items-center mt-1">
                <span class="text-green-800 font-bold">
                    💵 Total setelah diskon:
                </span>
                <span class="text-green-800 font-bold">
                    Rp${this.manager.finalTotal.toLocaleString('id-ID')}
                </span>
            </div>
        </div>
    `;
     
    this.elements.summary.innerHTML = html;
    
    console.log('renderDiscountSummary - HTML updated');
}

 removeVoucher() {
    this.manager.removeVoucher();
    this.showMessage('Voucher telah dihapus', 'info');
    
    this.updateTotals(); // 🟢 sekarang nilai total sudah benar
    
    if (this.elements.summary) {
        this.elements.summary.innerHTML = '';
    }
    
    if (this.elements.input) {
        this.elements.input.value = '';
    }

    // 🟢 Hapus tombol hapus voucher jika masih ada
    const existingBtn = document.getElementById('remove-voucher-btn');
    if (existingBtn) existingBtn.remove();
}

} 

  const voucherManager = new VoucherManager();
const voucherUI = new VoucherUI(voucherManager);

    let cart = JSON.parse(localStorage.getItem('cart')) || []; // array of items

      document.addEventListener("DOMContentLoaded", function() {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    let menuOpen = false;

    mobileMenuBtn.addEventListener('click', () => {
        menuOpen = !menuOpen;
        if (menuOpen) {
            mobileMenu.style.maxHeight = mobileMenu.scrollHeight + "px";
        } else {
            mobileMenu.style.maxHeight = "0px";
        }
    });

    // auto-close ketika salah satu link diklik
    document.querySelectorAll('#mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.style.maxHeight = "0px";
            menuOpen = false;
        });
    });
});



   // Fungsi pencarian produk
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    const clearSearchBtn = document.getElementById('clear-search');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        const products = document.querySelectorAll('#products-grid .product-card');

        // Tampilkan atau sembunyikan tombol clear
        clearSearchBtn.classList.toggle('hidden', !searchTerm);

        let hasVisible = false;

        products.forEach(product => {
            const text = product.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                product.style.display = 'block';
                hasVisible = true;
            } else {
                product.style.display = 'none';
            }
        });

        // Cek hasil pencarian
        checkSearchResults(searchTerm, hasVisible);
    });

    clearSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        this.classList.add('hidden');

        const products = document.querySelectorAll('#products-grid .product-card');
        products.forEach(product => {
            product.style.display = 'block';
        });

        const noResults = document.getElementById('no-search-results');
        if (noResults) noResults.remove();
    });

    function checkSearchResults(searchTerm, hasVisible) {
        const existingMessage = document.getElementById('no-search-results');
        if (existingMessage) existingMessage.remove();

        if (!searchTerm || hasVisible) return;

        const message = document.createElement('div');
        message.id = 'no-search-results';
        message.className = 'text-center py-8';
        message.innerHTML = `
            <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">Tidak ada produk yang ditemukan untuk "${searchTerm}"</p>
        `;

        const productsSection = document.getElementById('products');
        const productsGrid = document.getElementById('products-grid');
        productsSection.insertBefore(message, productsGrid);
    }
});


   document.addEventListener("DOMContentLoaded", () => {
    document.body.addEventListener("pointerdown", function (e) {
        if (e.target.classList.contains("variant-option")) {
            const btn = e.target;
            const card = btn.closest(".product-card"); // ✅ bukan .p-6
            if (!card) return;

            const hargaEl = card.querySelector(".harga");
            const allButtons = card.querySelectorAll(".variant-option");

            // Reset semua tombol varian
            allButtons.forEach(b => {
                b.classList.remove("bg-purple-600", "text-white");
                b.classList.add("bg-gray-100", "text-gray-700");
            });

            // Aktifkan tombol yang diklik
            btn.classList.add("bg-purple-600", "text-white");
            btn.classList.remove("bg-gray-100", "text-gray-700");

            // Ambil harga dan ubah tampilannya
            const harga = parseFloat(btn.dataset.price);
            if (hargaEl && !isNaN(harga)) {
                hargaEl.textContent = "Rp " + harga.toLocaleString("id-ID");
            }

            // (opsional) debug
            console.log("Varian diklik:", {
                productId: btn.dataset.productId,
                variantId: btn.dataset.id,
                price: btn.dataset.price,
                variant: btn.dataset.product
            });
        }
    });
});

        // Cart functionality
        cartBtn.addEventListener('click', () => {
            cartSidebar.classList.add('active');
            cartOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        closeCart.addEventListener('click', () => {
            cartSidebar.classList.remove('active');
            cartOverlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        });

        cartOverlay.addEventListener('click', () => {
            cartSidebar.classList.remove('active');
            cartOverlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        });

        // Variant Selection
    document.addEventListener('click', function(e) {
    // === 1️⃣ VARIANT OPTION ===
    if (e.target.classList.contains('variant-option') || e.target.closest('.variant-option')) {
        const option = e.target.classList.contains('variant-option') ? e.target : e.target.closest('.variant-option');
        const productCard = option.closest('.bg-white.rounded-2xl');

        const productId = option.dataset.productId;
        const variantId = option.dataset.id;
        const variantName = option.textContent.trim();
        const variantBrand = option.dataset.variant;
        const price = parseInt(option.dataset.price);

        // Reset semua varian di produk ini
        const allOptions = productCard.querySelectorAll('.variant-option');
        allOptions.forEach(opt => {
            opt.classList.remove('selected', 'bg-purple-600', 'text-white');
            opt.classList.add('bg-gray-100', 'text-gray-700', 'border', 'border-gray-300');
        });

        // Tandai varian ini sebagai terpilih
        option.classList.add('selected', 'bg-purple-600', 'text-white');
        option.classList.remove('bg-gray-100', 'text-gray-700', 'border', 'border-gray-300');

        // Update harga tampilan
        const priceElement = productCard.querySelector('.text-2xl.font-bold.text-gray-800');
        if (priceElement) priceElement.textContent = `Rp ${price.toLocaleString('id-ID')}`;

        // Update tombol Add to Cart & Buy Now
        const addToCartBtn = productCard.querySelector('.add-to-cart');
        const buyNowBtn = productCard.querySelector('.buy-now-direct');

        [addToCartBtn, buyNowBtn].forEach(btn => {
            if (btn) {
                btn.dataset.id = productId;
                btn.dataset.variantId = variantId;
                btn.dataset.price = price;
                btn.dataset.product = variantName;
                btn.dataset.variant = variantBrand;
            }
        });

        console.log('✅ Varian dipilih:', { productId, variantId, variantName, price, variantBrand });
    }

    // === 2️⃣ ADD TO CART ===
    if (e.target.classList.contains('add-to-cart') || e.target.closest('.add-to-cart')) {
        const button = e.target.closest('.add-to-cart');
        const productCard = button.closest('.bg-white.rounded-2xl');
        const selectedVariant = productCard.querySelector('.variant-option.selected');

        const productId = button.dataset.id;
        const variantId = button.dataset.variantId;
        const product = button.dataset.product || selectedVariant?.textContent.trim() || 'Produk';
        const price = parseInt(selectedVariant?.dataset.price || button.dataset.price || 0);
        const variant = selectedVariant?.dataset.variant || button.dataset.variant || 'Default';

        if (!selectedVariant) {
            alert('Silakan pilih varian terlebih dahulu.');
            return;
        }

        console.log('🛒 Add to cart:', { productId, variantId, product, price, variant });
        addToCart(productId, variantId, product, price, variant);
    }

    // === 3️⃣ DIRECT BUY ===
    if (e.target.classList.contains('buy-now-direct') || e.target.closest('.buy-now-direct')) {
        const button = e.target.closest('.buy-now-direct');
        const productCard = button.closest('.bg-white.rounded-2xl');
        const selectedVariant = productCard.querySelector('.variant-option.selected');

        const productId = button.dataset.id;
        const variantId = button.dataset.variantId;
        const product = button.dataset.product || selectedVariant?.textContent.trim() || 'Produk';
        const price = parseInt(selectedVariant?.dataset.price || button.dataset.price || 0);
        const variant = selectedVariant?.dataset.variant || button.dataset.variant || 'Default';

        if (!selectedVariant) {
            alert('Silakan pilih varian terlebih dahulu.');
            return;
        }

        console.log('⚡ Direct order:', { productId, variantId, product, price, variant });
        createDirectOrder(productId, variantId, product, price, variant);
    }
});



        // Cart functions
      function addToCart(productId, variantId, product, price, variant) {
    // Ambil cart dari localStorage kalau ada, jika tidak buat array kosong
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    console.log('addToCart called with:', {
        productId,
        variantId,
        product,
        price,
        variant
    });

    const existingItem = cart.find(
        item => item.product_id === productId && item.variant_id === variantId
    );

    if (existingItem) {
        existingItem.quantity += 1;
        console.log('Item already in cart, increased quantity:', existingItem);
    } else {
        const newItem = {
            product_id: productId,
            variant_id: variantId,
            product: product,
            price: price,
            variant: variant,
            quantity: 1
        };
        
        cart.push(newItem);
        console.log('New item added to cart:', newItem);
    }

    // simpan kembali ke localStorage
    localStorage.setItem("cart", JSON.stringify(cart));
    window.cart = cart; // ✅ sync realtime tanpa refresh
    console.log('Updated cart:', cart);
    updateCart(cart); 
    showNotification(`${variant} - ${product} telah ditambahkan ke keranjang`);
}



async function waitForElement(selector, timeout = 3000) {
  return new Promise((resolve, reject) => {
    const element = document.querySelector(selector);
    if (element) return resolve(element);

    const observer = new MutationObserver(() => {
      const el = document.querySelector(selector);
      if (el) {
        resolve(el);
        observer.disconnect();
      }
    });

    observer.observe(document.body, { childList: true, subtree: true });

    setTimeout(() => {
      observer.disconnect();
      reject(new Error(`Element ${selector} not found within ${timeout}ms`));
    }, timeout);
  });
}

// 🛒 Fungsi Buy Now dengan sistem checkout + voucher
// Fungsi helper buat nunggu elemen muncul
function waitForElement(selector) {
  return new Promise((resolve) => {
    if (document.querySelector(selector)) {
      return resolve(document.querySelector(selector));
    }
    const observer = new MutationObserver(() => {
      if (document.querySelector(selector)) {
        resolve(document.querySelector(selector));
        observer.disconnect();
      }
    });
    observer.observe(document.body, { childList: true, subtree: true });
  });
}

async function createDirectOrder(productId, variantId, product, price, variant) {
    // Tunggu elemen modal siap

        resetCheckoutModal();


    const orderSummary = await waitForElement("#order-summary");
    const orderTotal = await waitForElement("#order-total");
    const paymentTotal = document.getElementById("payment-total");

    orderSummary.innerHTML = "";
    
    // Buat item langsung
    const directItem = {
        product_id: productId,
        variant_id: variantId,
        product: product,
        price: price,
        variant: variant,
        quantity: 1,
    };

        localStorage.setItem("directOrder", JSON.stringify([directItem])); // Simpan sebagai array


    // Set item ke voucher manager
    voucherManager.setItems(directItem, true);
    
    // Render item di ringkasan
    const itemTotal = directItem.price * directItem.quantity;
    const orderItem = document.createElement("div");
    orderItem.className = "flex justify-between items-center mb-2 text-sm md:text-base";
    orderItem.innerHTML = `
        <span>${directItem.variant} - ${directItem.product} x ${directItem.quantity}</span>
        <span class="font-semibold text-purple-700">
            Rp ${itemTotal.toLocaleString("id-ID")}
        </span>  
    `;
    orderSummary.appendChild(orderItem);

    // Render voucher yang tersedia
    await voucherUI.renderAvailableVouchers();
    
    // Update tampilan total
    voucherUI.updateTotals();
    
    // Tambahkan tombol hapus voucher jika ada voucher yang diterapkan
    if (voucherManager.appliedVoucher) {
        addRemoveVoucherButton();
    }

    // Tampilkan modal
    checkoutModal.classList.add("active");
    checkoutOverlay.classList.add("active");
    document.body.style.overflow = "hidden";
}


        function removeFromCart(product, variant) {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    cart = cart.filter(item => !(item.product === product && item.variant === variant));

    localStorage.setItem("cart", JSON.stringify(cart));

    updateCart();
}

   async function updateCart() {
    // Ambil cart dari localStorage dulu
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    window.cart = cart; // tetap simpan ke global biar fungsi lain bisa akses

    console.log('updateCart called with cart:', cart);

    let total = 0;

    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCount.textContent = totalItems;
    cartItems.innerHTML = '';

    if (cart.length === 0) {
        emptyCart.style.display = 'block';
        checkoutBtn.disabled = true;
        cartTotal.textContent = 'Rp 0';
        if (orderTotal) orderTotal.textContent = 'Rp 0';
        if (paymentTotal) paymentTotal.textContent = 'Rp 0';
        document.getElementById("voucher-hint").innerHTML = '';
        return;
    }

    emptyCart.style.display = 'none';
    checkoutBtn.disabled = false;

    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;

        const cartItem = document.createElement('div');
        cartItem.className = 'flex justify-between items-center border-b pb-4';
        cartItem.innerHTML = `
            <div>
                <h4 class="font-medium text-gray-800">${item.variant}</h4>
                <p class="text-gray-600 text-sm">${item.product}</p>
                <p class="text-gray-600 text-sm">Rp ${item.price.toLocaleString('id-ID')} x ${item.quantity}</p>
            </div>
            <div class="flex items-center">
                <span class="font-bold text-gray-800 mr-2">Rp ${itemTotal.toLocaleString('id-ID')}</span>
                <button class="remove-item text-red-500 hover:text-red-700" 
                    data-product="${item.product}" 
                    data-variant="${item.variant}">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        cartItems.appendChild(cartItem);
    });

    // ✅ Cart total selalu dari total asli, tidak pernah terpengaruh voucher
    cartTotal.textContent = `Rp ${total.toLocaleString('id-ID')}`;

    // Siapkan voucherManager tapi jangan update total cart (biar gak berubah)
    voucherManager.setItems(cart, false);

    // ⚡ Jalankan logic voucher hanya di halaman checkout
    const onCheckoutPage =
        document.querySelector('#checkout-form') ||
        document.body.classList.contains('checkout-page');

    if (onCheckoutPage) {
        await voucherUI.renderAvailableVouchers();
        voucherUI.updateTotals(); // ini akan update orderTotal & paymentTotal saja

        if (voucherManager.appliedVoucher) addRemoveVoucherButton();
    } else {
        // Kalau bukan di halaman checkout, pastikan orderTotal & paymentTotal pakai total asli
        if (orderTotal) orderTotal.textContent = `Rp ${total.toLocaleString('id-ID')}`;
        if (paymentTotal) paymentTotal.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    }

    // Tombol hapus item
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.addEventListener('click', function() {
            removeFromCart(this.dataset.product, this.dataset.variant);
        });
    });

    // Kalau ada voucher otomatis dari server (opsional)
    if (window.voucherData && window.voucherData.success && onCheckoutPage) {
        voucherManager.applyVoucher(window.voucherData.code);
        voucherUI.renderDiscountSummary();
    }
}



// Fungsi untuk menambah tombol hapus voucher
function addRemoveVoucherButton() {
    const voucherContainer = document.getElementById('voucher-hint');
    
    if (!voucherContainer) return;
    
    // Hapus tombol yang sudah ada jika ada
    const existingBtn = document.getElementById('remove-voucher-btn');
    if (existingBtn) {
        existingBtn.remove();
    }
    
    const removeBtn = document.createElement('button');
    removeBtn.id = 'remove-voucher-btn';
    removeBtn.className = 'mt-2 text-red-600 hover:text-red-800 text-sm font-medium flex items-center';
    removeBtn.innerHTML = '<i class="fas fa-times-circle mr-1"></i> Hapus Voucher';
    
    // Pastikan event listener terpasang dengan benar
    removeBtn.addEventListener('click', function(e) {
        e.preventDefault();
        voucherUI.removeVoucher();
        this.remove(); // Hapus tombol setelah digunakan
    });
    
    voucherContainer.appendChild(removeBtn);
}

/**
 * 🔍 Fungsi baru: analisa produk satu per satu sebelum men-total
 */

// === Ketika tombol checkout ditekan ===
document.addEventListener("DOMContentLoaded", () => {

  checkoutBtn.addEventListener("click", () => {

    // Ambil cart terbaru dari localStorage
    window.cart = JSON.parse(localStorage.getItem("cart") || "[]");

    if (!window.cart || window.cart.length === 0) {
        alert("Keranjang kosong");
        return;
    }

    const cart = window.cart; // gunakan cart terbaru

    orderSummary.innerHTML = "";
    let total = 0;
    let discountAmount = 0;
    let totalAfterDiscount = 0;

    const voucher = window.voucherData || null;
    const applicableList = voucher && Array.isArray(voucher.applicable_to)
        ? voucher.applicable_to.map(id => String(id))
        : [];

    cart.forEach(item => {
        const itemId = String(item.product_id);
        const itemTotal = item.price * item.quantity;
        let finalItemTotal = itemTotal;
        let itemDiscount = 0;

        if (voucher && (applicableList.length === 0 || applicableList.includes(itemId))) {
            if (voucher.discount_type === "percentage") {
                itemDiscount = itemTotal * (parseFloat(voucher.discount_value) / 100);
                finalItemTotal = itemTotal - itemDiscount;
            } else if (voucher.discount_type === "fixed") {
                itemDiscount = parseFloat(voucher.discount_value);
                finalItemTotal = itemTotal - itemDiscount;
            }
        }

        discountAmount += itemDiscount;
        totalAfterDiscount += finalItemTotal;
        total += itemTotal;

        const orderItem = document.createElement("div");
        orderItem.className = "flex justify-between items-start mb-2 text-sm md:text-base";
        orderItem.innerHTML = `
            <div>
                <span class="font-medium">${item.variant} - ${item.product}</span><br>
                <span class="text-gray-500">Rp ${item.price.toLocaleString("id-ID")} × ${item.quantity}</span>
                ${itemDiscount > 0 
                    ? `<br><span class="text-green-600 text-xs">Diskon: -Rp ${itemDiscount.toLocaleString("id-ID")}</span>` 
                    : "" }
            </div>
            <span class="font-semibold text-purple-700">
                Rp ${finalItemTotal.toLocaleString("id-ID")}
            </span>
        `;
        orderSummary.appendChild(orderItem);
    });

    document.getElementById("order-total").textContent = `Rp ${totalAfterDiscount.toLocaleString("id-ID")}`;
    document.getElementById("payment-total").textContent = `Rp ${totalAfterDiscount.toLocaleString("id-ID")}`;

    window.finalTotal = totalAfterDiscount;
    window.originalTotal = total;

    renderOrderDetails(cart);

    checkoutModal.classList.add("active");
    checkoutOverlay.classList.add("active");
    document.body.style.overflow = "hidden";
  });

});



// 🧾 Fungsi render detail belanja ke modal
function renderOrderDetails(items) {
    const payloadDiv = document.getElementById("payload");
    payloadDiv.innerHTML = "";

    items.forEach(item => {
        const div = document.createElement("div");
        div.className = "flex justify-between text-sm sm:text-base";
        div.innerHTML = `
            <span>${item.product} - ${item.variant} (${item.quantity}x)</span>
            <span>Rp ${(item.price * item.quantity).toLocaleString('id-ID')}</span>
        `;
        payloadDiv.appendChild(div);
    });
}





        function showNotification(message) {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 transform -translate-y-full transition-transform duration-100';
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.classList.remove('-translate-y-full');
            }, 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.classList.add('-translate-y-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 100);
            }, 1000);
        }

        // Open checkout modal from cart
        checkoutBtn.addEventListener('click', openCheckout);

        function openCheckout() {


    if (cart.length === 0) return;


    // Bersihkan dan isi ulang ringkasan pesanan
    orderSummary.innerHTML = '';
    let total = 0;

    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;

        const orderItem = document.createElement('div');
        orderItem.className = 'flex justify-between items-center mb-2 text-sm md:text-base';
        orderItem.innerHTML = `
            <span class="truncate max-w-[60%]">${item.variant} - ${item.product} x ${item.quantity}</span>
            <span class="font-semibold text-purple-700">Rp ${itemTotal.toLocaleString('id-ID')}</span>
        `;

        orderSummary.appendChild(orderItem);
    });

    // Update total
    orderTotal.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    paymentTotal.textContent = `Rp ${total.toLocaleString('id-ID')}`;

    // Tutup cart dan buka checkout dengan animasi halus
    cartSidebar.classList.remove('active');
    cartOverlay.classList.remove('active');
    checkoutModal.classList.add('active', 'animate-slide-up');
    checkoutOverlay.classList.add('active');

    // Scroll ke atas agar modal langsung terlihat
    window.scrollTo({ top: 0, behavior: 'smooth' });

    // Kunci scroll halaman utama
    document.body.style.overflow = 'hidden';

}

document.addEventListener('click', function(e) {
    const modal = document.getElementById('checkout-modal');
    if (modal && e.target === modal) {
        console.log('🧩 Modal checkout closed by outside click');
        
        // Kalau sebelumnya direct order, bersihin dan restore keranjang
        if (voucherManager.directItem) {
            voucherManager.clearDirectOrder();
        }

        // Reset tampilan modal
        resetCheckoutModal({ full: true });
    }
});

 function resetCheckoutModal({ full = false } = {}) {
    console.log('🔄 Resetting checkout modal...', full ? '(FULL RESET)' : '(SOFT RESET)');

    // Kosongkan tampilan pesanan & voucher
    const orderSummary = document.getElementById('order-summary');
    if (orderSummary) orderSummary.innerHTML = '';

    const voucherSummary = document.getElementById('voucher-summary');
    if (voucherSummary) voucherSummary.innerHTML = '';

    // Kosongkan input voucher dan pesan
    const voucherInput = document.getElementById('voucher');
    if (voucherInput) voucherInput.value = '';

    const voucherMessage = document.getElementById('voucher-message');
    if (voucherMessage) voucherMessage.textContent = '';

    const removeVoucherBtn = document.getElementById('remove-voucher-btn');
    if (removeVoucherBtn) removeVoucherBtn.remove();

    // ✅ Hanya clear direct order kalau memang sedang direct order
    if (voucherManager.directItem) {
        console.log('🧹 Detected direct order — clearing and restoring cart...');
        voucherManager.clearDirectOrder();
    }

    if (full) {
        const paymentTotal = document.getElementById('payment-total');
        if (paymentTotal) paymentTotal.textContent = 'Rp 0';
    }

    // Bisa aktifin ini lagi kalau mau update tampilan total langsung
    // if (typeof updateTotals === 'function') {
    //     updateTotals();
    // }
}

function closeCheckoutModal() {
    checkoutModal.classList.remove('active');
    checkoutOverlay.classList.remove('active');
    document.body.style.overflow = 'auto';

    // Reset setelah modal tertutup
    resetCheckoutModal();
}


cancelCheckout.addEventListener('click', closeCheckoutModal);
checkoutOverlay.addEventListener('click', closeCheckoutModal);

        checkoutOverlay.addEventListener('click', () => {
            checkoutModal.classList.remove('active');
            checkoutOverlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        });

        // Submit checkout form
        checkoutForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            // In a real app, you would send the form data to your server here
            // For this demo, we'll just show the payment modal
            
            checkoutModal.classList.remove('active');
            checkoutOverlay.classList.remove('active');
            paymentModal.classList.add('active');
            paymentOverlay.classList.add('active');
        });

        // Cancel payment
        cancelPayment.addEventListener('click', () => {
            paymentModal.classList.remove('active');
            paymentOverlay.classList.remove('active');
            checkoutModal.classList.add('active');
            checkoutOverlay.classList.add('active');
        });

        paymentOverlay.addEventListener('click', () => {
            paymentModal.classList.remove('active');
            paymentOverlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        });

        // Confirm payment
// Confirm payment
document.addEventListener("DOMContentLoaded", () => {
  document.addEventListener("click", async (e) => {
    if (e.target.id !== "confirmPayment") return;

    console.log("✅ Confirm Payment clicked");

    // Ambil data terbaru dari localStorage
    const cart = JSON.parse(localStorage.getItem("cart") || "[]");
    const directOrder = JSON.parse(localStorage.getItem("directOrder") || "null");

    // ✅ TENTUKAN TIPE ORDER DI AWAL (INI YANG PENTING)
    const isDirectOrder = directOrder && Array.isArray(directOrder) && directOrder.length > 0;
    console.log("🔍 Is this a direct order?", isDirectOrder);

    // Ambil data voucher jika ada
    const voucherCode = voucherManager?.appliedVoucher?.code || null;

    // Data pelanggan
    const customerName = document.querySelector("#customer_name")?.value?.trim() || "Guest";
    const customerEmail = document.querySelector("#customer_email")?.value?.trim() || null;
    const customerPhone = document.querySelector("#customer_phone")?.value?.trim() || null;

    // Data total dan diskon
    const finalTotal = voucherManager?.finalTotal ?? 0;
    const discountAmount = voucherManager?.discountAmount ?? 0;

    let payload = {
      method: "midtrans",
      voucher_code: voucherCode,
      amount: finalTotal,
      discount: discountAmount,
      customer_name: customerName,
      customer_email: customerEmail,
      customer_phone: customerPhone,
    };

    // ✅ TENTUKAN ITEMS BERDASARKAN TIPE ORDER
    let items = [];

    if (isDirectOrder) {
      console.log("⚡ Processing direct order:", directOrder);
      items = directOrder.map(item => ({
        product_id: item.product_id,
        variant_id: item.variant_id,
        quantity: item.quantity || 1,
      }));
    } else if (cart.length > 0) {
      console.log("🛒 Processing cart order:", cart);
      items = cart.map(item => ({
        product_id: item.product_id,
        variant_id: item.variant_id,
        quantity: item.quantity || 1,
      }));
    } else {
      alert("Tidak ada produk untuk diproses.");
      return;
    }

    payload.items = items;

    console.log("🟣 Payload final dikirim:", payload);

    try {
      const response = await fetch("/order/store", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify(payload),
      });

      const data = await response.json();

      if (response.ok && data.success) {
        // Simpan pending payment
        localStorage.setItem(
          "pendingPayment",
          JSON.stringify({
            order_number: data.order.order_number,
            total: data.order.amount,
            status: "waiting_confirmation",
          })
        );

        // Hapus direct order setelah diproses
        if (isDirectOrder) {
          localStorage.removeItem("directOrder");
        }

        openSnapPay(data.snap_token, data.order.order_number);

      } else {
        console.error("❌ Gagal membuat order:", data);
        alert(data.message || "Gagal membuat pesanan.");
      }
    } catch (err) {
      console.error("❌ Terjadi kesalahan:", err);
      alert("Terjadi kesalahan saat membuat pesanan.");
    }
  });
});

function openSnapPay(snapToken, orderNumber) {
  if (!snapToken || !orderNumber) {
    console.error("❌ snapToken / orderNumber missing");
    return;
  }

  if (snapOpened) return;
  snapOpened = true;

  localStorage.setItem("pendingPayment", JSON.stringify({
    order_number: orderNumber,
    snap_token: snapToken,
    created_at: Date.now()
  }));

  window.snap.pay(snapToken, {
    onSuccess() {
      snapOpened = false;
    },
    onPending() {
      snapOpened = false;
      startPaymentPolling(orderNumber); // ✅ BARU BOLEH POLLING
    },
    onError() {
      snapOpened = false;
    },
    onClose() {
      snapOpened = false;
      showCancelModal(orderNumber);
    }
  });
}


document.getElementById("cancelYes").onclick = async () => {
  const pending = JSON.parse(localStorage.getItem("pendingPayment") || "null");
  if (!pending?.order_number) return;

  try {
    const res = await fetch(`/api/order/${pending.order_number}/sync`);
    const data = await res.json();

    // ✅ SUDAH BAYAR
    if (data.local_status === "paid") {
      localStorage.removeItem("pendingPayment");
      window.location.href = `/payment/success?order_id=${pending.order_number}`;
      return;
    }

    // ⏳ BELUM BAYAR → LANJUTKAN SNAP
    document
      .getElementById("cancelPaymentModal")
      .classList.add("hidden");

    openSnapPay(pending.snap_token, pending.order_number);

  } catch (e) {
    console.error("❌ Gagal sync status:", e);
    alert("Gagal mengecek status pembayaran.");
  }
};

let paymentPoller = null;

function startPaymentPolling(orderNumber) {
  if (paymentPoller) clearInterval(paymentPoller);

  paymentPoller = setInterval(async () => {
    try {
      const res = await fetch(`/api/order/${orderNumber}/sync`);
      const data = await res.json();

      if (data.local_status === "paid") {
        clearInterval(paymentPoller);
        paymentPoller = null;

        localStorage.removeItem("pendingPayment");

        // 🔥 REDIRECT TANPA REFRESH
        window.location.href =
          `/payment/success?order_id=${orderNumber}`;
      }
    } catch (e) {
      console.warn("Polling error (ignored)");
    }
  }, 2000); // cek tiap 2 detik
}




// === 🟣 Bonus: kalau user reload halaman tapi masih ada pendingPayment ===
window.addEventListener("DOMContentLoaded", async () => {
  const pending = JSON.parse(localStorage.getItem("pendingPayment") || "null");
  if (!pending?.order_number) return;

  try {
    const res = await fetch(`/api/order/${pending.order_number}/sync`);
    const data = await res.json();

    if (data.local_status === "paid") {
      localStorage.removeItem("pendingPayment");

      window.location.href =
        `/payment/success?order_id=${pending.order_number}`;
      return;
    }

    showCancelModal(pending.order_number);

  } catch (err) {
    console.error("❌ Gagal sync status:", err);
  }
});




function showCancelModal(orderNumber) {
  const modal = document.getElementById("cancelPaymentModal");
  if (!modal) return;

  modal.classList.remove("hidden");

  const yesBtn = document.getElementById("cancelYes");
  const noBtn = document.getElementById("cancelNo");

  // 🟢 YA — LANJUTKAN PEMBAYARAN
  yesBtn.onclick = async () => {
    try {
      // 1️⃣ Sinkronkan status order
      const res = await fetch(`/api/order/${orderNumber}/sync`);
      const data = await res.json();

      // 2️⃣ Kalau ternyata sudah dibayar
      if (data?.local_status === "paid") {
        localStorage.removeItem("pendingPayment");
        modal.classList.add("hidden");
        alert("Pesanan sudah dibayar.");
        return;
      }

      modal.classList.add("hidden");

      // 3️⃣ Reset snap state
      snapOpened = false;

      // 4️⃣ Selalu minta token baru (JANGAN percaya token lama)
      console.log("🔁 Membuat ulang sesi pembayaran");
      // console.log('openSnapPay', { snapToken, orderNumber });

      const response = await fetch("/order/recreate-payment", {
  method: "POST",
  headers: {
    "Content-Type": "application/json",
    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
  },
  body: JSON.stringify({
    order_number: orderNumber,
  }),
});


      const result = await response.json();

      if (!result?.snap_token) {
        throw new Error("Snap token tidak tersedia");
      }

      // 5️⃣ Simpan token baru
      currentSnapToken = result.snap_token;

      // 6️⃣ Buka Snap
      openSnapPay(currentSnapToken, orderNumber);

    } catch (err) {
      console.error("❌ Gagal melanjutkan pembayaran:", err);
      alert("Tidak bisa melanjutkan pembayaran. Silakan checkout ulang.");
    }
  };

  // 🔵 TIDAK — BATALKAN PEMBAYARAN
  noBtn.onclick = () => {
    modal.classList.add("hidden");

    snapOpened = false;
    currentSnapToken = null;

    localStorage.removeItem("pendingPayment");

    document.body.style.overflow = "auto";

    console.log("🚫 Pembayaran dibatalkan oleh user");
  };
}

        // Close success modal
        closeSuccess.addEventListener('click', () => {
            successModal.classList.remove('active');
            successOverlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        });

        successOverlay.addEventListener('click', () => {
            successModal.classList.remove('active');
            successOverlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        });

        // Category filtering
        document.addEventListener('DOMContentLoaded', () => {
    // Ambil semua data produk dari Blade ke JS
    const allProducts = @json($products);
    let displayedProducts = [];
    const productsGrid = document.getElementById('products-grid');
    const loadMoreBtn = document.getElementById('load-more');
    const categoryButtons = document.querySelectorAll('.category-btn');
    const itemsPerPage = 6;
    let currentCategory = 'all';

    // 🔹 Fungsi tampilkan produk di grid
    function populateProducts(products) {
        productsGrid.innerHTML = '';
        displayedProducts = products.slice(0, itemsPerPage);
        renderProducts(displayedProducts);
    }

    // 🔹 Fungsi render (tampilkan HTML produk)
   // Di dalam renderProducts (pada bagian akhir skrip)
// --- 1) renderProducts: jangan pasang event listener di dalamnya ---
function renderProducts(products) {
    const productsGrid = document.getElementById('products-grid');
    productsGrid.innerHTML = '';

    products.forEach(product => {
        const variantsHtml = (product.variants || []).map((variant, index, arr) => `
            <button
                class="variant-option ${index === arr.length - 1 ? 'bg-purple-600 text-white selected' : 'bg-gray-100 text-purple-700 border border-purple-300'} py-2 px-3 rounded-lg text-sm font-medium transition-colors"
                data-id="${variant.id}"             
                data-product-id="${product.id}"     
                data-price="${variant.price}"
                data-product="${variant.name}"
                data-variant="${product.brand_name}"
            >
                ${variant.name}
            </button>
        `).join('');

        const lastVariant = (product.variants && product.variants.length > 0)
            ? product.variants[product.variants.length - 1]
            : { price: 0, name: '', id: '' };

        const productCard = `
        <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden card-hover border border-gray-400 relative">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div 
                        class="py-1 px-3 rounded-full text-sm font-medium flex items-center"
                        style="background-color: ${product.category?.color ?? '#e0e7ff'}; color: white;"
                    >
                        <i class="${product.category?.icon ?? 'fas fa-tags'} mr-1"></i>
                        <span>${product.category?.name ?? 'Tanpa Kategori'}</span>
                    </div>
                    <span class="text-yellow-500 bg-yellow-50 py-1 px-2 rounded-full text-sm">
                        <i class="fas fa-star"></i> ${product.rating ?? '5.0'}
                    </span>
                </div>

                <div class="flex items-center mb-4">
                    <div class="w-16 h-16 rounded-xl overflow-hidden shadow-lg flex items-center justify-center bg-gray-100">
                       <img 
    src="/${product.image}" 
    alt="${product.brand_name}" 
    class="w-full h-full object-cover transition-transform duration-300 hover:scale-110"
/>

                    </div>
                    <div class="ml-4">
                        <p class="font-bold text-violet-600">${product.brand_name ?? ''}</p>
                    </div>
                </div>

                <p class="text-gray-600 mb-4 text-left">
                    ${product.brand_description ?? 'Nikmati fitur premium dengan harga terjangkau.'}
                </p>

                ${product.variants && product.variants.length > 0 ? `
                <div class="mb-4">
                    <label class="block text-sm font-medium text-left text-gray-700 mb-2">Pilih Varian:</label>
                    <div class="grid grid-cols-2 gap-2">
                        ${variantsHtml}
                    </div>
                </div>
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <span class="text-2xl font-bold text-gray-800 harga">
                            Rp ${Number(lastVariant.price).toLocaleString('id-ID')}
                        </span>
                    </div>
                    <div class="text-green-600 font-medium bg-green-50 py-1 px-2 rounded-full text-sm">
                        <i class="fas fa-shield-alt"></i> Garansi
                    </div>
                </div>
                ` : ''}

                <div class="flex space-x-2">
                    <button
                        class="harga add-to-cart flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-xl font-medium transition duration-300 flex items-center justify-center space-x-2"
                        data-id="${product.id}"
                        data-variant-id="${lastVariant.id}"
                        data-product="${lastVariant.name}"
                        data-price="${lastVariant.price}"
                        data-variant="${product.brand_name}"
                    >
                        <i class="fas fa-shopping-cart"></i>
                        <span class="hidden sm:inline">Keranjang</span>
                    </button>
                    <button
                        class="buy-now-direct bg-green-500 hover:bg-green-600 text-white py-3 px-4 rounded-xl font-medium transition duration-300 flex items-center justify-center space-x-2"
                        data-id="${product.id}"
                        data-variant-id="${lastVariant.id}"
                        data-product="${lastVariant.name}"
                        data-price="${lastVariant.price}"
                        data-variant="${product.brand_name}"
                    >
                        <i class="fas fa-bolt"></i>
                        <span class="hidden sm:inline">Beli</span>
                    </button>
                </div>
            </div>
        </div>
        `;

        productsGrid.insertAdjacentHTML('beforeend', productCard);
    });
}


// --- 2) Pasang event delegation SATU KALI (mis. saat inisialisasi aplikasi) ---
function setupVariantDelegation() {
    const productsGrid = document.getElementById('products-grid');
    if (!productsGrid) return;

    // gunakan pointerdown untuk deteksi lebih awal (opsional)
    productsGrid.addEventListener('pointerdown', handleVariantClick);
    // tetap bisa juga pakai click:
    // productsGrid.addEventListener('click', handleVariantClick);
}

function handleVariantClick(event) {
    // Cari tombol variant paling dekat
    const btn = event.target.closest('.variant-option');
    if (!btn) return;

    // Debugging cepat (tampilkan sekali di konsol untuk melihat klik pertama)
    console.log('variant click detected ->', {
        text: btn.textContent.trim(),
        dataset: { ...btn.dataset }
    });

    const card = btn.closest('.product-card');
    if (!card) return;

    // Hilangkan selected dari semua varian di card
    const variants = card.querySelectorAll('.variant-option');
    variants.forEach(v => v.classList.remove('selected', 'bg-purple-600', 'text-white'));

    // Set selected pada yang diklik
    btn.classList.add('selected', 'bg-purple-600', 'text-white');

    // Ambil atribut data (dukung beberapa nama: data-variant-id atau data-id)
    const price = btn.dataset.price ?? '0';
    const variantName = btn.dataset.product ?? '';
    const variantId = btn.dataset.variantId ?? btn.dataset.id ?? '';
    const productId = btn.dataset.productId ?? (card.dataset.productId || '');

    // Update tampilan harga di card
    const priceEl = card.querySelector('.product-price');
    if (priceEl) priceEl.textContent = 'Rp ' + Number(price).toLocaleString('id-ID');

    // Update tombol add-to-cart & buy-now dengan varian terpilih
    const addBtn = card.querySelector('.add-to-cart');
    const buyBtn = card.querySelector('.buy-now-direct');
    [addBtn, buyBtn].forEach(button => {
        if (!button) return;
        button.dataset.variantId = variantId;
        button.dataset.price = price;
        button.dataset.product = variantName;
        button.dataset.productId = productId;
    });

    // Prevent default supaya tidak ada efek lain (opsional)
    event.preventDefault();
}

// --- 3) Panggil ini sekali saat load aplikasi ---
document.addEventListener('DOMContentLoaded', () => {
    setupVariantDelegation();

    // contoh: render awal
    // renderProducts(myProductsArray);
});


    // 🔹 Load more button
    loadMoreBtn.addEventListener('click', () => {
        const filteredProducts = currentCategory === 'all'
            ? allProducts
            : allProducts.filter(p => (p.category?.slug ?? '').toLowerCase() === currentCategory);

        const nextProducts = filteredProducts.slice(displayedProducts.length, displayedProducts.length + itemsPerPage);
        renderProducts(nextProducts);
        displayedProducts = displayedProducts.concat(nextProducts);

        if (displayedProducts.length >= filteredProducts.length) {
            loadMoreBtn.style.display = 'none';
        }
    });

    // 🔹 Filter kategori
    categoryButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            categoryButtons.forEach(b => b.classList.remove('bg-purple-600', 'text-white'));
            btn.classList.add('bg-purple-600', 'text-white');

            currentCategory = btn.dataset.category;
            const filteredProducts = currentCategory === 'all'
                ? allProducts
                : allProducts.filter(p => (p.category?.slug ?? '').toLowerCase() === currentCategory);

            populateProducts(filteredProducts);
            loadMoreBtn.style.display = filteredProducts.length > itemsPerPage ? 'block' : 'none';
        });
    });

    // 🔹 Tampilkan semua produk awal
    populateProducts(allProducts);
});
    
        // Initialize the page
        document.addEventListener("DOMContentLoaded", function () {
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    updateCart(cart);
});

// window.addEventListener("DOMContentLoaded", () => {
//   const pending = JSON.parse(localStorage.getItem("pendingPayment") || "null");

//   if (pending?.snap_token) {
//     console.log("🕓 Terdeteksi pembayaran pending:", pending);

//     setTimeout(() => {
//       const modal = document.getElementById("cancelPaymentModal");
//       if (!modal) return console.warn("⚠️ cancelPaymentModal tidak ditemukan di DOM.");

//       modal.classList.remove("hidden");

//       const yesBtn = document.getElementById("cancelYes");
//       const noBtn = document.getElementById("cancelNo");

//       const cleanup = () => {
//         modal.classList.add("hidden");
//         yesBtn.onclick = null;
//         noBtn.onclick = null;
//       };

//       yesBtn.onclick = async () => {
//         cleanup();
//         try {
//           await fetch(`/order/cancel/${pending.order_number}`, {
//             method: "POST",
//             headers: {
//               "Content-Type": "application/json",
//               "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
//             },
//           });
//           localStorage.removeItem("pendingPayment");
//         } catch (err) {
//           console.error("❌ Gagal membatalkan pesanan:", err);
//         }
//       };

//       noBtn.onclick = () => {
//         cleanup();
//         console.log("Membuka kembali Snap popup...");
//         openSnapPay(pending.snap_token);
//       };
//     }, 500);
//   }
// });


function showModal({ title = "Konfirmasi", message = "Yakin?", onConfirm, onCancel }) {
  const modal = document.getElementById("globalModal");
  const modalTitle = document.getElementById("modalTitle");
  const modalMessage = document.getElementById("modalMessage");
  const confirmBtn = document.getElementById("modalConfirm");
  const cancelBtn = document.getElementById("modalCancel");

  modalTitle.textContent = title;
  modalMessage.textContent = message;
  modal.classList.remove("hidden");

  const cleanup = () => {
    modal.classList.add("hidden");
    confirmBtn.onclick = null;
    cancelBtn.onclick = null;
  };

  confirmBtn.onclick = () => {
    cleanup();
    if (typeof onConfirm === "function") onConfirm();
  };

  cancelBtn.onclick = () => {
    cleanup();
    if (typeof onCancel === "function") onCancel();
  };
}


    </script>
</body>
</html>