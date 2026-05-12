<?php

namespace Database\Seeders;

use App\Models\Job;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            ['Admin Data Entry', 'PT Teknologi Maju', 'Jakarta', 'Rp4.000.000 - Rp5.500.000', ['Microsoft Office', 'Analisis Data']],
            ['Customer Service Digital', 'WorkerPro Partner', 'Bandung', 'Rp3.800.000 - Rp5.000.000', ['Komunikasi', 'Teamwork']],
            ['Junior Data Analyst', 'Nusa Data', 'Remote', 'Rp5.000.000 - Rp7.000.000', ['Analisis Data', 'Spreadsheet']],
            ['Staff Administrasi', 'PT Sumber Rejeki', 'Surabaya', 'Rp3.500.000 - Rp4.800.000', ['Microsoft Office', 'Administrasi']],
            ['Social Media Admin', 'Kreatif Digital', 'Yogyakarta', 'Rp3.000.000 - Rp5.000.000', ['Komunikasi', 'Konten']],
            ['IT Support', 'PT Solusi Teknologi', 'Jakarta', 'Rp4.500.000 - Rp6.500.000', ['Komputer', 'Troubleshooting']],
            ['Operator Produksi', 'PT Industri Maju', 'Bekasi', 'Rp4.000.000 - Rp5.200.000', ['Teamwork', 'Disiplin']],
            ['Staff Gudang', 'Logistik Nusantara', 'Tangerang', 'Rp3.800.000 - Rp5.000.000', ['Stok Barang', 'Teamwork']],
            ['Receptionist', 'Hotel Nusantara', 'Bali', 'Rp3.500.000 - Rp4.800.000', ['Komunikasi', 'Customer Service']],
            ['Kasir Retail', 'Mart Sejahtera', 'Semarang', 'Rp3.000.000 - Rp4.200.000', ['Komunikasi', 'Teliti']],
            ['Marketing Online', 'Digital Growth ID', 'Remote', 'Rp4.000.000 - Rp8.000.000', ['Komunikasi', 'Digital Marketing']],
            ['Content Writer', 'Media Kreatif', 'Remote', 'Rp3.500.000 - Rp6.000.000', ['Menulis', 'Konten']],
            ['Admin Marketplace', 'Toko Online Makmur', 'Jakarta', 'Rp3.800.000 - Rp5.500.000', ['Marketplace', 'Microsoft Office']],
            ['HR Admin', 'PT Humanika', 'Depok', 'Rp4.000.000 - Rp6.000.000', ['Administrasi', 'Komunikasi']],
            ['Finance Staff', 'PT Finansia Prima', 'Jakarta', 'Rp4.500.000 - Rp6.500.000', ['Spreadsheet', 'Teliti']],
            ['Junior Web Developer', 'KodeKita Studio', 'Remote', 'Rp5.000.000 - Rp8.500.000', ['HTML', 'CSS', 'Laravel']],
            ['Graphic Designer', 'Studio Visual', 'Bandung', 'Rp4.000.000 - Rp7.000.000', ['Desain', 'Kreatif']],
            ['Quality Control Staff', 'PT Manufaktur Jaya', 'Karawang', 'Rp4.200.000 - Rp5.800.000', ['Teliti', 'Disiplin']],
            ['Sales Executive', 'PT Niaga Abadi', 'Jakarta', 'Rp4.000.000 - Rp9.000.000', ['Komunikasi', 'Negosiasi']],
            ['Call Center Agent', 'ContactPro Indonesia', 'Yogyakarta', 'Rp3.200.000 - Rp5.000.000', ['Komunikasi', 'Customer Service']],
            ['Data Entry Freelance', 'Nusa Data', 'Remote', 'Rp2.500.000 - Rp4.500.000', ['Microsoft Office', 'Analisis Data']],
            ['Admin Sekolah', 'Yayasan Cerdas', 'Malang', 'Rp3.000.000 - Rp4.500.000', ['Administrasi', 'Komunikasi']],
            ['Staff Operasional', 'PT Logistik Cepat', 'Tangerang', 'Rp3.800.000 - Rp5.500.000', ['Teamwork', 'Operasional']],
            ['Junior Auditor', 'KAP Mandiri', 'Jakarta', 'Rp5.000.000 - Rp7.500.000', ['Analisis Data', 'Teliti']],
            ['E-Commerce Specialist', 'Retail Digital', 'Surabaya', 'Rp4.500.000 - Rp7.000.000', ['Marketplace', 'Analisis Data']],
        ];

        foreach ($jobs as [$title, $company, $location, $salary, $tags]) {
            Job::updateOrCreate(
                ['title' => $title, 'company' => $company],
                [
                    'location' => $location,
                    'salary' => $salary,
                    'tags' => $tags,
                    'description' => 'Lowongan '.$title.' untuk kandidat yang memiliki kemampuan '.implode(', ', $tags).'.',
                    'is_active' => true,
                ]
            );
        }
    }
}
