@extends('layouts.app')

@section('title', 'Tentang Kami - AmikomEventHub')

@section('content')
<!-- Header -->
<div class="bg-white border-b border-slate-200 py-12">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-4xl font-bold text-slate-800 mb-3">Tentang Kami</h1>
        <p class="text-slate-600 text-lg max-w-2xl mx-auto">
            Platform event terpercaya untuk mahasiswa dan profesional Indonesia
        </p>
    </div>
</div>

<!-- About -->
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 mb-4">Siapa Kami?</h2>
            <p class="text-slate-600 leading-relaxed mb-4">
                <strong>AmikomEventHub</strong> adalah platform reservasi tiket event online yang dirancang untuk memudahkan mahasiswa, profesional, dan penyelenggara event.
            </p>
            <p class="text-slate-600 leading-relaxed">
                Dari seminar, workshop, konser musik, hingga hackathon - kami menyediakan akses mudah ke berbagai event berkualitas.
            </p>
        </div>
        <div class="flex items-center justify-center">
            <div class="w-32 h-32 bg-indigo-600 rounded-2xl flex items-center justify-center text-white text-5xl font-bold">
                AH
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-16">
        <div class="text-center p-6 bg-slate-50 rounded-xl">
            <p class="text-4xl font-bold text-indigo-600 mb-2">{{ $stats['events'] }}</p>
            <p class="text-slate-600 font-medium">Event Tersedia</p>
        </div>
        <div class="text-center p-6 bg-slate-50 rounded-xl">
            <p class="text-4xl font-bold text-purple-600 mb-2">{{ $stats['categories'] }}</p>
            <p class="text-slate-600 font-medium">Kategori</p>
        </div>
        <div class="text-center p-6 bg-slate-50 rounded-xl">
            <p class="text-4xl font-bold text-pink-600 mb-2">{{ $stats['partners'] }}</p>
            <p class="text-slate-600 font-medium">Partner</p>
        </div>
        <div class="text-center p-6 bg-slate-50 rounded-xl">
            <p class="text-4xl font-bold text-orange-600 mb-2">{{ $stats['tickets'] }}</p>
            <p class="text-slate-600 font-medium">Tiket Terjual</p>
        </div>
    </div>

    <!-- Vision & Mission -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <div class="p-8 border border-slate-200 rounded-xl">
            <h3 class="text-xl font-bold text-slate-800 mb-4">Visi</h3>
            <p class="text-slate-600 leading-relaxed">
                Menjadi platform event terdepan di Indonesia yang menghubungkan penyelenggara event berkualitas dengan peserta yang antusias.
            </p>
        </div>
        <div class="p-8 border border-slate-200 rounded-xl">
            <h3 class="text-xl font-bold text-slate-800 mb-4">Misi</h3>
            <ul class="space-y-2 text-slate-600">
                <li class="flex items-start gap-2">
                    <span class="text-indigo-600 font-bold">✓</span>
                    <span>Platform mudah dan aman</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-indigo-600 font-bold">✓</span>
                    <span>Menjangkau audiens luas</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-indigo-600 font-bold">✓</span>
                    <span>Pengalaman terbaik</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Why Choose Us -->
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-slate-800 text-center mb-8">Mengapa Memilih Kami?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 border border-slate-200 rounded-xl text-center">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-slate-800 mb-2">Pembayaran Aman</h3>
                <p class="text-slate-600 text-sm">Transaksi terjamin keamanannya</p>
            </div>
            <div class="p-6 border border-slate-200 rounded-xl text-center">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-slate-800 mb-2">Proses Cepat</h3>
                <p class="text-slate-600 text-sm">Pemesanan mudah dan cepat</p>
            </div>
            <div class="p-6 border border-slate-200 rounded-xl text-center">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M12 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-slate-800 mb-2">Event Berkualitas</h3>
                <p class="text-slate-600 text-sm">Hanya event terbaik</p>
            </div>
        </div>
    </div>
</div>
@endsection