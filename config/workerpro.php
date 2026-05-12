<?php

return [
    'modules' => [
        [
            'slug' => 'dasar-keterampilan-digital',
            'title' => 'Dasar Keterampilan Digital',
            'icon' => '💻',
            'duration' => '2 jam',
            'level' => 'Pemula',
            'lessons' => [
                [
                    'title' => 'Pengenalan Komputer',
                    'duration' => '15 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/gSImFfrlsE0',
                ],
                [
                    'title' => 'Dasar-Dasar Internet',
                    'duration' => '20 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/_fl7wWbV604',
                ],
                [
                    'title' => 'Email & Komunikasi Digital',
                    'duration' => '25 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/2KfvK1WT548',
                ],
            ],
        ],
        [
            'slug' => 'produktivitas-kolaborasi',
            'title' => 'Produktivitas & Kolaborasi',
            'icon' => '🤝',
            'duration' => '3 jam',
            'level' => 'Menengah',
            'lessons' => [
                [
                    'title' => 'Manajemen Waktu Digital',
                    'duration' => '20 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/835XsPEXxPE',
                ],
                [
                    'title' => 'Kolaborasi Online',
                    'duration' => '25 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/se49lozRnOI',
                ],
                [
                    'title' => 'Mengelola Dokumen Bersama',
                    'duration' => '30 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/r5f6IpMpAnQ',
                ],
            ],
        ],
        [
            'slug' => 'analisis-data-sederhana',
            'title' => 'Analisis Data Sederhana',
            'icon' => '📊',
            'duration' => '4 jam',
            'level' => 'Menengah',
            'lessons' => [
                [
                    'title' => 'Mengenal Data dan Tabel',
                    'duration' => '20 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/I69pkWyV3aI',
                ],
                [
                    'title' => 'Rumus Dasar Spreadsheet',
                    'duration' => '30 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/f0aM8mzXUTQ',
                ],
                [
                    'title' => 'Membuat Grafik Sederhana',
                    'duration' => '30 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/FdzvFJ6Dc0U',
                ],
            ],
        ],
        [
            'slug' => 'komunikasi-profesional',
            'title' => 'Komunikasi Profesional',
            'icon' => '💬',
            'duration' => '2 jam',
            'level' => 'Pemula',
            'lessons' => [
                [
                    'title' => 'Etika Komunikasi Kerja',
                    'duration' => '20 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/KVrNyTzO9n8',
                ],
                [
                    'title' => 'Menulis Email Profesional',
                    'duration' => '25 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/0i6pagmdFMM',
                ],
                [
                    'title' => 'Presentasi Singkat',
                    'duration' => '20 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/_OWPjtGZquE',
                ],
            ],
        ],
        [
            'slug' => 'keamanan-kerja-digital',
            'title' => 'Keamanan Kerja Digital',
            'icon' => '🛡️',
            'duration' => '2 jam',
            'level' => 'Pemula',
            'lessons' => [
                [
                    'title' => 'Keamanan Password',
                    'duration' => '15 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/QNzMk6gQg2s',
                ],
                [
                    'title' => 'Mengenali Phishing',
                    'duration' => '20 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/blI9Q7ml8rU',
                ],
                [
                    'title' => 'Backup Data Kerja',
                    'duration' => '20 menit',
                    'type' => 'video',
                    'youtube' => 'https://www.youtube.com/embed/8_CYbzEMpVc',
                ],
            ],
        ],
    ],

    'quiz' => [
        [
            'question' => 'Apa fungsi utama password yang kuat?',
            'options' => [
                'Mempercepat internet',
                'Melindungi akun',
                'Menghapus file',
                'Mematikan komputer',
            ],
            'answer' => 1,
        ],
        [
            'question' => 'Aplikasi spreadsheet biasa digunakan untuk...',
            'options' => [
                'Mengirim paket',
                'Membuat kabel',
                'Mengolah angka dan tabel',
                'Membersihkan laptop',
            ],
            'answer' => 2,
        ],
        [
            'question' => 'Contoh komunikasi digital profesional adalah...',
            'options' => [
                'Pesan tanpa konteks',
                'Spam berulang',
                'Email dengan subjek jelas',
                'Password dibagikan',
            ],
            'answer' => 2,
        ],
        [
            'question' => 'Phishing adalah...',
            'options' => [
                'Jenis printer',
                'Aplikasi edit video',
                'Format dokumen',
                'Teknik memancing data pribadi',
            ],
            'answer' => 3,
        ],
        [
            'question' => 'Folder berguna untuk...',
            'options' => [
                'Merapikan file',
                'Menghapus RAM',
                'Menaikkan sinyal',
                'Mengganti keyboard',
            ],
            'answer' => 0,
        ],
        [
            'question' => 'Saat bekerja online, data penting sebaiknya...',
            'options' => [
                'Dikirim ke semua orang',
                'Dibackup secara berkala',
                'Dihapus langsung',
                'Dibiarkan tanpa nama',
            ],
            'answer' => 1,
        ],
        [
            'question' => 'Kolaborasi online berarti...',
            'options' => [
                'Bekerja tanpa komunikasi',
                'Menyimpan semua file di desktop',
                'Menolak pembagian tugas',
                'Bekerja bersama melalui platform digital',
            ],
            'answer' => 3,
        ],
        [
            'question' => 'Tujuan grafik data adalah...',
            'options' => [
                'Mengunci komputer',
                'Membantu membaca pola data',
                'Menghapus dokumen',
                'Membuka email',
            ],
            'answer' => 1,
        ],
        [
            'question' => 'Email formal sebaiknya memiliki...',
            'options' => [
                'Huruf acak',
                'Tanpa tujuan',
                'Salam, isi jelas, dan penutup',
                'Emoji berlebihan',
            ],
            'answer' => 2,
        ],
        [
            'question' => 'Sebelum menekan link asing, kita perlu...',
            'options' => [
                'Langsung mengisi data',
                'Membagikan password',
                'Memeriksa sumber dan alamat link',
                'Mematikan antivirus',
            ],
            'answer' => 2,
        ],
    ],

    'jobs' => [
        [
            'title' => 'Admin Data Entry',
            'company' => 'PT Teknologi Maju',
            'location' => 'Jakarta',
            'salary' => 'Rp4.000.000 - Rp5.500.000',
            'tags' => ['Microsoft Office', 'Analisis Data'],
        ],
        [
            'title' => 'Customer Service Digital',
            'company' => 'WorkerPro Partner',
            'location' => 'Bandung',
            'salary' => 'Rp3.800.000 - Rp5.000.000',
            'tags' => ['Komunikasi', 'Teamwork'],
        ],
        [
            'title' => 'Junior Data Analyst',
            'company' => 'Nusa Data',
            'location' => 'Remote',
            'salary' => 'Rp5.000.000 - Rp7.000.000',
            'tags' => ['Analisis Data', 'Spreadsheet'],
        ],
    ],
];