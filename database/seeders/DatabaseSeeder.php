<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Event;
use App\Models\Transaction;
use App\Models\Partner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Utama
        User::create([
            'name' => 'Admin Amikom',
            'email' => 'admin@amikom.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // User biasa
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 2. Insert Kategori Event
        $categorySeminar = Category::create([
            'name' => 'Seminar IT',
            'slug' => 'seminar-it',
        ]);

        $categoryEntertainment = Category::create([
            'name' => 'Entertainment',
            'slug' => 'entertainment',
        ]);

        $categoryWorkshop = Category::create([
            'name' => 'Workshop',
            'slug' => 'workshop',
        ]);

        $categoryEsport = Category::create([
            'name' => 'E-Sport',
            'slug' => 'e-sport',
        ]);

        $categoryMusic = Category::create([
            'name' => 'Musik',
            'slug' => 'musik',
        ]);

        // 3. Insert Sampel Events (Minimal 6 event sesuai tugas)
        Event::create([
            'category_id' => $categoryMusic->id,
            'title' => 'Jazz Night 2025: A Celebration',
            'description' => 'Nikmati malam yang indah dengan alunan musik jazz yang merdu dari musisi internasional.',
            'date' => '2026-05-10 19:00:00',
            'location' => 'Amikom Auditorium',
            'price' => 150000,
            'stock' => 100,
            'poster_path' => 'posters/jazz-night.png',
        ]);

        Event::create([
            'category_id' => $categorySeminar->id,
            'title' => 'Hackathon - Unleash Your Inner Developer',
            'description' => 'Ayo asah skill coding kamu dan ciptakan solusi inovatif untuk tantangan masa depan!',
            'date' => '2026-05-05 10:00:00',
            'location' => 'Inkubator Amikom',
            'price' => 50000,
            'stock' => 100,
            'poster_path' => 'posters/hackathon.png',
        ]);

        Event::create([
            'category_id' => $categorySeminar->id,
            'title' => 'AI & FUTURE TECH SUMMIT 2026',
            'description' => 'Jelajahi tren terkini dalam kecerdasan buatan dan teknologi masa depan bersama para ahli.',
            'date' => '2026-05-01 13:00:00',
            'location' => 'Cinema Unit 6',
            'price' => 75000,
            'stock' => 150,
            'poster_path' => 'posters/ai-summit.png',
        ]);

        Event::create([
            'category_id' => $categoryWorkshop->id,
            'title' => 'UI/UX Design Masterclass',
            'description' => 'Kuasai Figma dan prinsip desain modern untuk menciptakan aplikasi yang user-friendly.',
            'date' => '2026-05-15 09:00:00',
            'location' => 'Lab Komputer Amikom',
            'price' => 100000,
            'stock' => 50,
            'poster_path' => 'posters/uiux.png',
        ]);

        Event::create([
            'category_id' => $categoryEsport->id,
            'title' => 'E-Sport U-Champ 2026',
            'description' => 'Turnamen e-sport terbesar untuk mahasiswa dengan hadiah total 50 juta rupiah!',
            'date' => '2026-05-20 14:00:00',
            'location' => 'Gedung Serba Guna Amikom',
            'price' => 25000,
            'stock' => 200,
            'poster_path' => 'posters/esport.png',
        ]);

        Event::create([
            'category_id' => $categoryEntertainment->id,
            'title' => 'Comedy Night Live',
            'description' => 'Malam penuh tawa bersama komika-komika ternama Indonesia.',
            'date' => '2026-05-25 20:00:00',
            'location' => 'Teater Terbuka Amikom',
            'price' => 80000,
            'stock' => 120,
            'poster_path' => 'posters/comedy.png',
        ]);

        Event::create([
            'category_id' => $categoryWorkshop->id,
            'title' => 'Web Development Bootcamp',
            'description' => 'Belajar Laravel, React, dan Vue.js dari nol hingga mahir dalam 3 hari intensif.',
            'date' => '2026-06-01 08:00:00',
            'location' => 'Ruang Seminar Amikom',
            'price' => 200000,
            'stock' => 40,
            'poster_path' => 'posters/webdev.png',
        ]);

        Event::create([
            'category_id' => $categoryMusic->id,
            'title' => 'Acoustic Festival 2026',
            'description' => 'Festival musik akustik dengan penampilan band-band indie terbaik.',
            'date' => '2026-06-10 16:00:00',
            'location' => 'Lapangan Amikom',
            'price' => 120000,
            'stock' => 300,
            'poster_path' => 'posters/acoustic.png',
        ]);

        // 4. Insert Sample Transactions
        Transaction::create([
            'event_id' => 1,
            'order_id' => 'TRX-20260501-001',
            'customer_name' => 'Donni Prabowo',
            'customer_email' => 'donni@example.com',
            'customer_phone' => '081234567890',
            'total_price' => 155000,
            'status' => 'Success',
        ]);

        Transaction::create([
            'event_id' => 2,
            'order_id' => 'TRX-20260501-002',
            'customer_name' => 'Maya Sari',
            'customer_email' => 'maya@example.com',
            'customer_phone' => '081234567891',
            'total_price' => 55000,
            'status' => 'Pending',
        ]);

        Transaction::create([
            'event_id' => 3,
            'order_id' => 'TRX-20260501-003',
            'customer_name' => 'Budi Santoso',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '081234567892',
            'total_price' => 75000,
            'status' => 'Success',
        ]);

        // 5. Insert Partners (BARU - untuk Soal 2 & 4)
        Partner::create([
            'name' => 'Universitas Amikom Yogyakarta',
            'logo_url' => 'https://placehold.co/200x80/6366f1/ffffff?text=AMIKOM',
        ]);

        Partner::create([
            'name' => 'Kementerian Pendidikan',
            'logo_url' => 'https://placehold.co/200x80/10b981/ffffff?text=KEMDIKBUD',
        ]);

        Partner::create([
            'name' => 'Midtrans',
            'logo_url' => 'https://placehold.co/200x80/0d9488/ffffff?text=MIDTRANS',
        ]);

        Partner::create([
            'name' => 'Dicoding Indonesia',
            'logo_url' => 'https://placehold.co/200x80/f59e0b/ffffff?text=DICODING',
        ]);

        Partner::create([
            'name' => 'Tokopedia',
            'logo_url' => 'https://placehold.co/200x80/10b981/ffffff?text=TOKOPEDIA',
        ]);

        Partner::create([
            'name' => 'Gojek',
            'logo_url' => 'https://placehold.co/200x80/059669/ffffff?text=GOJEK',
        ]);

        Partner::create([
            'name' => 'Telkom Indonesia',
            'logo_url' => 'https://placehold.co/200x80/e11d48/ffffff?text=TELKOM',
        ]);

        Partner::create([
            'name' => 'Shopee',
            'logo_url' => 'https://placehold.co/200x80/ea580c/ffffff?text=SHOPEE',
        ]);
    }
}