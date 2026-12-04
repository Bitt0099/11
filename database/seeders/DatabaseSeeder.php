<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintHandling;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin Sarpras
        $admin = User::firstOrCreate(
            ['email' => 'admin@kampus.ac.id'],
            [
                'name' => 'Administrator Sarpras',
                'nim' => null,
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // 2. Akun Mahasiswa Demo
        $mahasiswa = User::firstOrCreate(
            ['email' => 'mahasiswa@kampus.ac.id'],
            [
                'name' => 'Ahmad Fadhil',
                'nim' => '2210114001',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
            ]
        );

        // 3. Kategori Sarana & Prasarana Kampus
        $categories = [
            [
                'name' => 'Kelistrikan & Penerangan',
                'description' => 'Lampu mati, korsleting stopkontak, saklar rusak, dan panel listrik.',
                'icon' => 'bi-lightning-charge',
            ],
            [
                'name' => 'AC & Pendingin Ruangan',
                'description' => 'AC tidak dingin, bocor air, berisik, atau remote hilang/rusak.',
                'icon' => 'bi-snow',
            ],
            [
                'name' => 'Meubeler & Sarana Kelas',
                'description' => 'Kursi kuliah patah, meja rusak, papan tulis rusak, dan pintu/jendela.',
                'icon' => 'bi-door-closed',
            ],
            [
                'name' => 'Sanitasi & Toilet',
                'description' => 'Kran air bocor, kloset mampet, saluran air tersumbat, dan bau toilet.',
                'icon' => 'bi-droplet-half',
            ],
            [
                'name' => 'Proyektor & Multimedia',
                'description' => 'Layar proyektor buram, kabel HDMI tidak terdeteksi, sound system error.',
                'icon' => 'bi-projector',
            ],
            [
                'name' => 'Jaringan Internet & Wi-Fi',
                'description' => 'Access Point Wi-Fi kampus down, koneksi lambat, atau tidak bisa konek.',
                'icon' => 'bi-wifi',
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[] = Category::firstOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'icon' => $cat['icon'],
                ]
            );
        }

        // 4. Sample Data Aduan Awal untuk Demo
        $sampleComplaint1 = Complaint::firstOrCreate(
            ['ticket_number' => 'TKT-' . date('Ymd') . '-0001'],
            [
                'category_id' => $categoryModels[1]->id, // AC
                'user_id' => $mahasiswa->id,
                'reporter_name' => 'Ahmad Fadhil',
                'reporter_nim' => '2210114001',
                'reporter_email' => 'mahasiswa@kampus.ac.id',
                'reporter_phone' => '081234567890',
                'location' => 'Gedung Viktor Lt. 5 Ruang 502',
                'description' => 'AC bagian depan dekat meja dosen meneteskan air cukup deras dan menggenang di lantai kelas.',
                'evidence_photo' => null,
                'status' => 'diproses',
                'priority' => 'tinggi',
            ]
        );

        ComplaintHandling::firstOrCreate(
            ['complaint_id' => $sampleComplaint1->id, 'current_status' => 'diproses'],
            [
                'user_id' => $admin->id,
                'previous_status' => 'diajukan',
                'handling_notes' => 'Laporan diterima. Tim teknisi AC (Pak Joko) telah ditugaskan untuk mengecek pipa drainase siang ini.',
                'action_photo' => null,
            ]
        );

        $sampleComplaint2 = Complaint::firstOrCreate(
            ['ticket_number' => 'TKT-' . date('Ymd') . '-0002'],
            [
                'category_id' => $categoryModels[4]->id, // Proyektor
                'user_id' => null,
                'reporter_name' => 'Siti Nurhaliza',
                'reporter_nim' => '2210114055',
                'reporter_email' => 'siti@gmail.com',
                'reporter_phone' => '089876543210',
                'location' => 'Gedung Utama Lt. 3 Lab Komputer 2',
                'description' => 'Proyektor warna tampilannya bergaris-garis ungu dan kabel HDMI kendor.',
                'evidence_photo' => null,
                'status' => 'selesai',
                'priority' => 'sedang',
            ]
        );

        ComplaintHandling::firstOrCreate(
            ['complaint_id' => $sampleComplaint2->id, 'current_status' => 'selesai'],
            [
                'user_id' => $admin->id,
                'previous_status' => 'diproses',
                'handling_notes' => 'Kabel HDMI telah diganti dengan unit baru dan kalibrasi lensa proyektor telah selesai. Siap digunakan perkuliahan.',
                'action_photo' => null,
            ]
        );
    }
}
