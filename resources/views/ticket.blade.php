@extends('layouts.app')

@section('title', 'E-Ticket - ' . $transaction->order_id)

@section('content')
<!-- CSS Khusus untuk Print/PDF -->
<style>
    @media print {
        /* Sembunyikan Navbar, Footer, dan Tombol */
        nav, footer, .no-print {
            display: none !important;
        }
        
        /* Reset Background Body agar putih bersih */
        body {
            background: white !important;
            margin: 0;
            padding: 0;
        }

        /* Hilangkan background gradient ungu di halaman */
        .bg-gradient-to-br {
            background: white !important;
            padding: 20px 0 !important;
            min-height: auto !important;
        }

        /* Rapikan Tampilan Tiket saat di-print */
        .bg-white.rounded-3xl {
            box-shadow: none !important;
            border: 2px dashed #cbd5e1 !important;
            margin: 0 auto !important;
            max-width: 600px !important;
            page-break-inside: avoid; /* Mencegah tiket terpotong di tengah */
        }

        /* Hilangkan efek hover/transform */
        * {
            transform: none !important;
        }
    }
</style>

<div class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        
        <!-- Success Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full mb-6 border-4 border-white/30 shadow-2xl">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-black text-white mb-2">Pembayaran Berhasil! 🎉</h1>
            <p class="text-indigo-100 text-lg">Tiket Anda telah terbit dan siap digunakan.</p>
        </div>

        <!-- E-Ticket Card -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden mb-6">
            <!-- Ticket Header -->
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 text-center relative overflow-hidden">
                <p class="text-indigo-100 text-xs font-bold uppercase tracking-widest mb-2 relative z-10">E-Ticket Resmi</p>
                <h2 class="text-2xl font-black text-white leading-tight relative z-10">{{ $transaction->event->title }}</h2>
                
                <!-- Decorative circles -->
                <div class="absolute -left-6 bottom-0 w-12 h-12 bg-white rounded-full"></div>
                <div class="absolute -right-6 bottom-0 w-12 h-12 bg-white rounded-full"></div>
            </div>

            <!-- Ticket Body -->
            <div class="p-8 space-y-6">
                <!-- Event Info Grid -->
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-slate-50 p-4 rounded-2xl">
                        <p class="text-slate-400 text-xs font-bold uppercase mb-1">Nama Pembeli</p>
                        <p class="font-bold text-slate-800 text-lg">{{ $transaction->customer_name }}</p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-2xl">
                        <p class="text-slate-400 text-xs font-bold uppercase mb-1">Tanggal & Waktu</p>
                        <p class="font-bold text-slate-800 text-lg">{{ $transaction->event->date->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-2xl">
                        <p class="text-slate-400 text-xs font-bold uppercase mb-1">Order ID</p>
                        <p class="font-bold text-indigo-600 font-mono text-lg">{{ $transaction->order_id }}</p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-2xl">
                        <p class="text-slate-400 text-xs font-bold uppercase mb-1">Lokasi</p>
                        <p class="font-bold text-slate-800 text-lg">{{ $transaction->event->location }}</p>
                    </div>
                </div>

                <!-- QR Code Section -->
                <div class="bg-gradient-to-br from-slate-50 to-slate-100 p-8 rounded-2xl border-2 border-dashed border-slate-300 flex flex-col items-center">
                    <p class="text-slate-500 text-xs font-bold uppercase mb-4 tracking-wider">Scan QR untuk Check-in</p>
                    
                    <!-- QR Code Placeholder -->
                    <div class="w-48 h-48 bg-white p-4 rounded-xl shadow-inner mb-4">
                        <div class="w-full h-full bg-slate-900 flex flex-wrap p-2 rounded">
                            <div class="w-1/3 h-1/3 bg-white m-1 rounded"></div>
                            <div class="w-1/3 h-1/3 bg-slate-900 m-1 rounded"></div>
                            <div class="w-1/3 h-1/3 bg-white m-1 rounded"></div>
                            <div class="w-1/3 h-1/3 bg-slate-900 m-1 rounded"></div>
                            <div class="w-1/3 h-1/3 bg-white m-1 rounded flex items-center justify-center">
                                <div class="w-1/2 h-1/2 bg-slate-900 rounded"></div>
                            </div>
                            <div class="w-1/3 h-1/3 bg-slate-900 m-1 rounded"></div>
                            <div class="w-1/3 h-1/3 bg-white m-1 rounded"></div>
                            <div class="w-1/3 h-1/3 bg-slate-900 m-1 rounded"></div>
                            <div class="w-1/3 h-1/3 bg-white m-1 rounded"></div>
                        </div>
                    </div>
                    
                    <p class="font-mono font-bold text-slate-700 text-sm">{{ $transaction->order_id }}</p>
                </div>

                <!-- Status Badge -->
                <div class="text-center">
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider 
                        @if($transaction->status === 'Success') bg-green-100 text-green-700 border-2 border-green-200
                        @elseif($transaction->status === 'Pending') bg-yellow-100 text-yellow-700 border-2 border-yellow-200
                        @else bg-red-100 text-red-700 border-2 border-red-200 @endif">
                        Status: {{ $transaction->status }}
                    </span>
                </div>
            </div>

            <!-- Ticket Footer (Tombol Cetak) -->
            <div class="px-8 pb-8 space-y-3 no-print">
                <button onclick="window.print()" 
                    class="w-full py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl font-bold shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Cetak / Simpan PDF
                </button>
                <a href="{{ route('home') }}" 
                    class="block text-center py-3 text-slate-500 font-bold hover:text-indigo-600 transition">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>

        <!-- Info Card -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center no-print">
            <p class="text-indigo-100 text-sm mb-2"> E-Ticket telah dikirim ke email Anda</p>
            <p class="text-indigo-200 text-xs">{{ $transaction->customer_email }}</p>
        </div>

    </div>
</div>
@endsection