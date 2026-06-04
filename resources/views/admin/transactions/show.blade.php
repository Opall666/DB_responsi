@extends('layouts.admin')

@section('title', 'Detail Transaksi - Admin')
@section('page_title', 'Detail Transaksi')
@section('page_subtitle', 'Order ID: ' . $transaction->order_id)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center gap-2 text-indigo-600 font-bold mb-6 hover:underline">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Kembali ke Daftar Transaksi
    </a>

    <!-- Transaction Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden mb-6">
        <!-- Header dengan Gradient -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 text-white">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-indigo-100 text-sm font-bold uppercase tracking-wider mb-2">Order ID</p>
                    <h2 class="text-2xl font-black font-mono">{{ $transaction->order_id }}</h2>
                    <p class="text-indigo-100 text-sm mt-2">
                        Dibuat: {{ $transaction->created_at->format('d M Y, H:i') }} WIB
                    </p>
                </div>
                <span class="px-4 py-2 rounded-full text-sm font-bold uppercase
                    @if($transaction->status === 'Success') bg-green-500
                    @elseif($transaction->status === 'Pending') bg-yellow-500
                    @elseif($transaction->status === 'Failed') bg-red-500
                    @else bg-slate-500 @endif">
                    {{ $transaction->status }}
                </span>
            </div>
        </div>

        <!-- Body -->
        <div class="p-8 space-y-8">
            
            <!-- Event Info -->
            <div>
                <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </span>
                    Informasi Event
                </h3>
                <div class="bg-slate-50 rounded-2xl p-6">
                    @if($transaction->event)
                        <h4 class="font-bold text-slate-800 text-xl mb-4">{{ $transaction->event->title }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                            <div>
                                <p class="text-slate-500 mb-1">📅 Tanggal</p>
                                <p class="font-bold text-slate-800">{{ $transaction->event->date->format('d M Y, H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-slate-500 mb-1">📍 Lokasi</p>
                                <p class="font-bold text-slate-800">{{ $transaction->event->location }}</p>
                            </div>
                            <div>
                                <p class="text-slate-500 mb-1">🏷️ Kategori</p>
                                <p class="font-bold text-slate-800">{{ $transaction->event->category->name ?? '-' }}</p>
                            </div>
                        </div>
                    @else
                        <p class="text-slate-500 italic">Event sudah dihapus</p>
                    @endif
                </div>
            </div>

            <!-- Customer Info -->
            <div>
                <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </span>
                    Informasi Pembeli
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-slate-50 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs font-bold uppercase mb-1">Nama</p>
                        <p class="font-bold text-slate-800">{{ $transaction->customer_name }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs font-bold uppercase mb-1">Email</p>
                        <p class="font-bold text-slate-800 break-all">{{ $transaction->customer_email }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-2xl p-4">
                        <p class="text-slate-500 text-xs font-bold uppercase mb-1">No. Telepon</p>
                        <p class="font-bold text-slate-800">{{ $transaction->customer_phone }}</p>
                    </div>
                </div>
            </div>

            <!-- Payment Info -->
            <div>
                <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </span>
                    Informasi Pembayaran
                </h3>
                <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-6 border border-indigo-100">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-slate-600 font-medium">Total Pembayaran</span>
                        <span class="text-3xl font-black text-indigo-600">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t border-indigo-200 pt-4 text-sm text-slate-500 space-y-1">
                        <p>🕐 Transaksi dibuat: <span class="font-bold text-slate-700">{{ $transaction->created_at->format('d M Y, H:i') }}</span></p>
                        <p>🔄 Terakhir diupdate: <span class="font-bold text-slate-700">{{ $transaction->updated_at->format('d M Y, H:i') }}</span></p>
                    </div>
                </div>
            </div>

            <!-- Update Status -->
            <div>
                <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </span>
                    Update Status Transaksi
                </h3>
                <form action="{{ route('admin.transactions.updateStatus', $transaction->id) }}" method="POST" class="bg-slate-50 rounded-2xl p-6">
                    @csrf
                    @method('PUT')
                    <div class="flex flex-col md:flex-row gap-4">
                        <select name="status" class="flex-1 px-5 py-3 bg-white border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium">
                            <option value="Pending" {{ $transaction->status === 'Pending' ? 'selected' : '' }}>⏳ Pending (Menunggu)</option>
                            <option value="Success" {{ $transaction->status === 'Success' ? 'selected' : '' }}>✅ Success (Berhasil)</option>
                            <option value="Failed" {{ $transaction->status === 'Failed' ? 'selected' : '' }}>❌ Failed (Gagal)</option>
                            <option value="Cancelled" {{ $transaction->status === 'Cancelled' ? 'selected' : '' }}>🚫 Cancelled (Dibatalkan)</option>
                        </select>
                        <button type="submit" 
                            onclick="return confirm('Apakah Anda yakin ingin mengubah status transaksi ini?')"
                            class="px-8 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition whitespace-nowrap">
                            Update Status
                        </button>
                    </div>
                    <div class="mt-4 p-3 bg-yellow-50 border-l-4 border-yellow-400 rounded-lg">
                        <p class="text-xs text-slate-700">
                            <strong>⚠️ Catatan Penting:</strong> Mengubah status dari <span class="font-bold">Success</span> ke <span class="font-bold">Failed/Cancelled</span> akan otomatis mengembalikan stok tiket event.
                        </p>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection