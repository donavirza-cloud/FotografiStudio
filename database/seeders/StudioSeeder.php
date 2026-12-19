<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Roles
        $roles = [
            ['name' => 'Klien', 'slug' => 'klien', 'description' => 'Memesan paket, membayar, dan mengunduh hasil foto'],
            ['name' => 'Fotografer', 'slug' => 'fotografer', 'description' => 'Melihat jadwal pemotretan dan mengunggah hasil mentah'],
            ['name' => 'Editor', 'slug' => 'editor', 'description' => 'Mengedit foto dan mengunggah hasil akhir'],
            ['name' => 'Admin', 'slug' => 'admin', 'description' => 'Mengelola pesanan, paket, jadwal, dan data induk'],
            ['name' => 'Pemilik', 'slug' => 'pemilik', 'description' => 'Melihat laporan dan menyetujui diskon/refund besar'],
        ];
        foreach ($roles as $r) {
            DB::table('roles')->updateOrInsert(['slug' => $r['slug']], array_merge($r, ['created_at' => $now, 'updated_at' => $now]));
        }
        $roleIds = DB::table('roles')->pluck('id', 'slug');

        // 2. Permissions
        $permissions = [
            ['name' => 'Kelola Data Induk', 'slug' => 'master.manage', 'module' => 'master'],
            ['name' => 'Buat Pemesanan', 'slug' => 'booking.create', 'module' => 'transaksi'],
            ['name' => 'Kelola Jadwal', 'slug' => 'schedule.manage', 'module' => 'transaksi'],
            ['name' => 'Verifikasi Pembayaran', 'slug' => 'payment.verify', 'module' => 'transaksi'],
            ['name' => 'Unggah Foto Mentah', 'slug' => 'photo.upload_raw', 'module' => 'produksi'],
            ['name' => 'Edit & Unggah Final', 'slug' => 'photo.edit_final', 'module' => 'produksi'],
            ['name' => 'Setujui Diskon/Refund Besar', 'slug' => 'approval.owner', 'module' => 'persetujuan'],
            ['name' => 'Lihat Laporan & Audit', 'slug' => 'report.view', 'module' => 'laporan'],
        ];
        foreach ($permissions as $p) {
            DB::table('permissions')->updateOrInsert(['slug' => $p['slug']], array_merge($p, ['created_at' => $now, 'updated_at' => $now]));
        }

        // 3. Users (password: password)
        $users = [
            ['name' => 'Rina Putri (Klien)', 'email' => 'klien@studio.test', 'role' => 'klien', 'phone' => '081234567801'],
            ['name' => 'Budi Santoso (Fotografer)', 'email' => 'fotografer@studio.test', 'role' => 'fotografer', 'phone' => '081234567802'],
            ['name' => 'Sari Dewi (Editor)', 'email' => 'editor@studio.test', 'role' => 'editor', 'phone' => '081234567803'],
            ['name' => 'Andi Wijaya (Admin)', 'email' => 'admin@studio.test', 'role' => 'admin', 'phone' => '081234567804'],
            ['name' => 'Hendra Kusuma (Pemilik)', 'email' => 'pemilik@studio.test', 'role' => 'pemilik', 'phone' => '081234567805'],
        ];
        foreach ($users as $u) {
            DB::table('users')->updateOrInsert(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'role_id' => $roleIds[$u['role']],
                    'phone' => $u['phone'],
                    'password' => Hash::make('password'),
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $fotograferUserId = DB::table('users')->where('email', 'fotografer@studio.test')->value('id');
        DB::table('photographers')->updateOrInsert(
            ['user_id' => $fotograferUserId],
            [
                'specialty' => 'Wedding & Prewedding',
                'bio' => 'Fotografer senior spesialis pencahayaan natural dan studio.',
                'hourly_rate' => 350000,
                'is_available' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // 4. Categories
        $categories = [
            ['name' => 'Wedding', 'slug' => 'wedding', 'description' => 'Dokumentasi akad dan resepsi pernikahan'],
            ['name' => 'Wisuda', 'slug' => 'wisuda', 'description' => 'Sesi foto kelulusan individu dan keluarga'],
            ['name' => 'Produk', 'slug' => 'produk', 'description' => 'Foto katalog produk UMKM dan komersial'],
            ['name' => 'Prewedding', 'slug' => 'prewedding', 'description' => 'Sesi foto pra-nikah indoor maupun outdoor'],
        ];
        foreach ($categories as $c) {
            DB::table('categories')->updateOrInsert(['slug' => $c['slug']], array_merge($c, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now]));
        }
        $catIds = DB::table('categories')->pluck('id', 'slug');

        // 5. Packages
        $packages = [
            [
                'category_id' => $catIds['wedding'],
                'name' => 'Paket Wedding Gold',
                'slug' => 'wedding-gold',
                'description' => 'Full day coverage, 2 fotografer, album eksklusif.',
                'image_url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80',
                'price' => 8500000,
                'dp_percentage' => 30,
                'duration_minutes' => 480,
                'photo_quota' => 250,
            ],
            [
                'category_id' => $catIds['wedding'],
                'name' => 'Paket Wedding Platinum',
                'slug' => 'wedding-platinum',
                'description' => '2 hari coverage (akad & resepsi), 3 fotografer, drone, dan photobook premium.',
                'image_url' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=800&q=80',
                'price' => 14500000,
                'dp_percentage' => 30,
                'duration_minutes' => 720,
                'photo_quota' => 450,
            ],
            [
                'category_id' => $catIds['wisuda'],
                'name' => 'Paket Wisuda Studio',
                'slug' => 'wisuda-studio',
                'description' => 'Sesi studio 90 menit untuk wisudawan dan keluarga.',
                'image_url' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=800&q=80',
                'price' => 750000,
                'dp_percentage' => 50,
                'duration_minutes' => 90,
                'photo_quota' => 30,
            ],
            [
                'category_id' => $catIds['wisuda'],
                'name' => 'Paket Wisuda Outdoor Kampus',
                'slug' => 'wisuda-outdoor',
                'description' => 'Sesi foto di area kampus bersama teman dan keluarga, cetak 2 frame.',
                'image_url' => 'https://images.unsplash.com/photo-1627556704290-2b1f5853ff78?auto=format&fit=crop&w=800&q=80',
                'price' => 1100000,
                'dp_percentage' => 50,
                'duration_minutes' => 120,
                'photo_quota' => 50,
            ],
            [
                'category_id' => $catIds['produk'],
                'name' => 'Paket Foto Produk UMKM',
                'slug' => 'produk-umkm',
                'description' => '20 SKU produk dengan pencahayaan studio komersial.',
                'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80',
                'price' => 1500000,
                'dp_percentage' => 50,
                'duration_minutes' => 180,
                'photo_quota' => 60,
            ],
            [
                'category_id' => $catIds['produk'],
                'name' => 'Paket Katalog Fashion & Kuliner',
                'slug' => 'produk-fashion-kuliner',
                'description' => 'Konsep flatlay & model untuk brand fashion atau menu restoran.',
                'image_url' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=800&q=80',
                'price' => 2750000,
                'dp_percentage' => 40,
                'duration_minutes' => 240,
                'photo_quota' => 100,
            ],
            [
                'category_id' => $catIds['prewedding'],
                'name' => 'Paket Prewedding Outdoor',
                'slug' => 'prewedding-outdoor',
                'description' => 'Sesi outdoor setengah hari dengan 2 konsep busana.',
                'image_url' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=800&q=80',
                'price' => 3500000,
                'dp_percentage' => 30,
                'duration_minutes' => 240,
                'photo_quota' => 100,
            ],
            [
                'category_id' => $catIds['prewedding'],
                'name' => 'Paket Prewedding Studio Elegan',
                'slug' => 'prewedding-studio',
                'description' => 'Sesi indoor ber-AC dengan 3 latar tematik dan makeup artist.',
                'image_url' => 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=800&q=80',
                'price' => 2900000,
                'dp_percentage' => 30,
                'duration_minutes' => 180,
                'photo_quota' => 80,
            ],
        ];
        foreach ($packages as $pkg) {
            DB::table('packages')->updateOrInsert(['slug' => $pkg['slug']], array_merge($pkg, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now]));
        }

        // 6. Equipment
        $equipment = [
            ['name' => 'Sony A7 IV Body', 'code' => 'CAM-001', 'category' => 'Kamera', 'condition' => 'baik', 'status' => 'tersedia'],
            ['name' => 'Canon EOS R5', 'code' => 'CAM-002', 'category' => 'Kamera', 'condition' => 'baik', 'status' => 'tersedia'],
            ['name' => 'Godox AD600Pro Lighting Kit', 'code' => 'LGT-001', 'category' => 'Lighting', 'condition' => 'baik', 'status' => 'tersedia'],
        ];
        foreach ($equipment as $eq) {
            DB::table('equipment')->updateOrInsert(['code' => $eq['code']], array_merge($eq, ['created_at' => $now, 'updated_at' => $now]));
        }

        // 7. Locations
        $locations = [
            ['name' => 'Studio Utama Polinela', 'type' => 'studio', 'address' => 'Jl. Soekarno Hatta No. 10, Bandar Lampung', 'extra_fee' => 0],
            ['name' => 'Taman Wisata Lembah Hijau', 'type' => 'outdoor', 'address' => 'Jl. Raden Imba Kesuma Ratu, Bandar Lampung', 'extra_fee' => 350000],
        ];
        foreach ($locations as $loc) {
            DB::table('locations')->updateOrInsert(['name' => $loc['name']], array_merge($loc, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now]));
        }

        // 8. System Settings
        DB::table('system_settings')->updateOrInsert(
            ['key' => 'owner_approval_threshold'],
            ['value' => '500000', 'description' => 'Batas nominal diskon/refund (Rp) yang wajib disetujui Pemilik', 'created_at' => $now, 'updated_at' => $now]
        );
    }
}
