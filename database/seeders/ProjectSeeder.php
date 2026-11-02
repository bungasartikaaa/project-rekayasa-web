<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $projects = [
            [
                'title' => 'Sistem Informasi Akademik',
                'description' => 'Aplikasi berbasis web untuk pengelolaan data mahasiswa, jadwal kuliah, dan nilai perkuliahan',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project1.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'E-commerce SEO Optimization',
                'description' => 'Aplikasi optimalisasi struktur heading dan indexing halaman web toko online',
                'teknologi' => 'PHP & Google Search Console',
                'image' => 'project2.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Redesign Cover & Branding',
                'description' => 'Redesign cover buku dan branding untuk meningkatkan daya tarik visual dan identitas merek',
                'teknologi' => 'Adobe Photoshop & Illustrator',
                'image' => 'project3.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Design Prototipe Mobile APP',
                'description' => 'Design prototipe aplikasi mobile untuk meningkatkan用户体验',
                'teknologi' => 'Figma & Adobe XD',
                'image' => 'project4.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Sistem Inventaris Kampus',
                'description' => 'Aplikasi untuk mengelola inventaris di lingkungan kampus',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project5.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Website Company Profile',
                'description' => 'Website profil perusahaan dengan informasi layanan dan formulir kontak',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project6.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Aplikasi Manajemen Keuangan',
                'description' => 'Aplikasi pencatatan pemasukan, pengeluaran, dan laporan keuangan',
                'teknologi' => 'Laravel & MySQL',
                'image' => 'project7.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Sistem Pemesanan Tiket',
                'description' => 'Sistem pemesanan tiket daring dengan pengelolaan jadwal dan data pemesan',
                'teknologi' => 'PHP & MySQL',
                'image' => 'project8.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Dashboard Analitik Penjualan',
                'description' => 'Dashboard untuk memantau transaksi dan tren penjualan secara ringkas',
                'teknologi' => 'Laravel & Chart.js',
                'image' => 'project9.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'Platform E-learning',
                'description' => 'Platform pembelajaran daring dengan materi, kelas, dan pemantauan kemajuan siswa',
                'teknologi' => 'Laravel & Bootstrap',
                'image' => 'project10.jpg',
                'status' => 'selesai',
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['title' => $project['title']], $project);
        }
    }
}
