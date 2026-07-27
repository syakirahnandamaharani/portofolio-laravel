<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = [
            'name' => 'Syakirah Nanda Maharani',
            'school' => 'SMK Telkom Makassar',
            'role' => 'Desktop Application Developer',
            'slogan' => 'Building reliable, high-performance desktop applications that solve real-world problems.',
            'career_goals' => 'Menjadi Senior Desktop & Systems Software Engineer yang mampu merancang aplikasi berskala besar, efisien dalam manajemen memori, dan memberikan pengalaman pengguna (UX) yang responsif serta intuitif.'
        ];

        $skills = [
            'Programming Languages' => ['C#', 'C++', 'Python', 'Java', 'SQL'],
            'Frameworks & Libraries' => ['.NET Core / WPF', 'Qt Framework', 'JavaFX', 'Electron'],
            'Tools & Databases' => ['Visual Studio Code', 'Visual Studio', 'Git & GitHub', 'SQLite', 'PostgreSQL']
        ];

        $projects = [
            [
                'title' => 'Smart Inventory Manager Pro',
                'category' => 'Desktop App (.NET / C#)',
                'description' => 'Aplikasi manajemen inventaris toko berbasis desktop dengan fitur pencatatan stok real-time, pencetakan struk transaksi, dan analisis laporan penjualan harian.',
                'tech' => ['C#', '.NET WPF', 'SQLite', 'MetroSet UI']
            ],
            [
                'title' => 'School Library Management System',
                'category' => 'Desktop App (Java)',
                'description' => 'Sistem perpustakaan sekolah untuk pengolahan data peminjaman buku, denda otomatis, pencetakan kartu anggota, dan statistik bacaan siswa.',
                'tech' => ['Java', 'JavaFX', 'PostgreSQL', 'SceneBuilder']
            ],
            [
                'title' => 'System Performance & Network Monitor',
                'category' => 'Desktop Utility (C++ / Qt)',
                'description' => 'Aplikasi monitoring performa komputer yang menampilkan penggunaan CPU, RAM, disk usage, serta lalu lintas jaringan secara real-time dengan grafik interaktif.',
                'tech' => ['C++', 'Qt Framework', 'Win32 API', 'QCustomPlot']
            ]
        ];

        return view('portfolio', compact('profile', 'skills', 'projects'));
    }
}